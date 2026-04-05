<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isDosen()) {
            return $this->dosenDashboard();
        } else {
            return $this->mahasiswaDashboard();
        }
    }

    private function adminDashboard()
    {
        $stats = [
            'total_dosen' => User::where('role', 'dosen')->count(),
            'total_mahasiswa' => User::where('role', 'mahasiswa')->count(),
            'total_kelas' => Kelas::count(),
            'total_chapters' => Chapter::count(),
        ];

        return view('dashboard.admin', compact('stats'));
    }

    private function dosenDashboard()
    {
        $dosen = auth()->user();
        // Dosen can access all 6 fixed modules
        $kelas = Kelas::orderBy('order')->with('students')->get();

        // Basic Stats
        $totalClasses = $kelas->count();
        $totalStudents = $kelas->sum(fn($k) => $k->students->count());

        // Get all student IDs to filter global attempts
        $studentIds = $kelas->pluck('students')->flatten()->pluck('id')->unique();

        // Quiz Statistics
        $averageScore = 0;
        $totalAttempts = 0;
        $recentActivities = collect();
        $needAttention = 0;

        if ($studentIds->count() > 0) {
            $attempts = \App\Models\QuizAttempt::whereIn('user_id', $studentIds)
                ->with(['user', 'quiz'])
                ->latest()
                ->get();

            $totalAttempts = $attempts->count();
            if ($totalAttempts > 0) {
                $averageScore = round($attempts->avg('score'));
                $recentActivities = $attempts->take(5);

                // Count students with average score < 60 across their attempts
                // Or just count low score attempts for simplicity in dashboard widget
                $needAttention = $attempts->where('score', '<', 60)->count();
            }
        }

        return view('dashboard.dosen', compact(
            'kelas',
            'totalClasses',
            'totalStudents',
            'averageScore',
            'recentActivities',
            'needAttention'
        ));
    }

    private function mahasiswaDashboard()
    {
        $user = auth()->user();

        // Auto-enroll logic fail-safe: Ensure user is enrolled in all fixed modules
        $allClassIds = Kelas::pluck('id')->toArray();
        $enrolledIds = $user->kelasAsStudent()->pluck('kelas_id')->toArray();
        $missingIds = array_diff($allClassIds, $enrolledIds);
        
        if (!empty($missingIds)) {
            $syncData = [];
            foreach ($missingIds as $id) {
                $syncData[$id] = ['status' => 'approved', 'enrolled_at' => now()];
            }
            $user->kelasAsStudent()->syncWithoutDetaching($syncData);
        }

        // Fetch enrolled classes (approved only) with relationships for progress calculation
        $enrolledClasses = $user->enrolledClasses()
            ->with(['chapters.materials', 'quizzes'])
            ->withCount(['students'])
            ->orderBy('kelas.order')
            ->get();

        // Fetch pending enrollment requests
        $pendingClasses = $user->pendingClasses()->with('dosen')->get();

        // Global Stats
        $activeClassesCount = $enrolledClasses->count();
        $completedMaterialsCount = $user->progress()->whereNotNull('completed_at')->count();
        $pendingCount = $pendingClasses->count();

        // Attach global count and calculate specific progress percentage
        foreach ($enrolledClasses as $class) {
            $class->materials_count = $class->chapters->pluck('materials')->flatten()->count();
            $class->module_quizzes_count = $class->quizzes->count();
            
            $totalItems = $class->materials_count + $class->module_quizzes_count;
            
            if ($totalItems > 0) {
                $materialIds = $class->chapters->pluck('materials')->flatten()->pluck('id');
                $completedMaterials = $user->progress()->whereIn('material_id', $materialIds)->whereNotNull('completed_at')->count();
                
                $quizIds = $class->quizzes->pluck('id');
                $completedQuizzes = $user->quizAttempts()->whereIn('quiz_id', $quizIds)->distinct('quiz_id')->count('quiz_id');
                
                $completedItems = $completedMaterials + $completedQuizzes;
                $class->progress_percentage = min(100, round(($completedItems / $totalItems) * 100));
            } else {
                $class->progress_percentage = 0;
            }
        }

        // --- Locked Module Logic ---
        // A module is locked if ANY previous module (by order) has a post-test that the user has NOT completed.
        $lockedModuleIds = [];
        foreach ($enrolledClasses as $class) {
            $previousModules = Kelas::where('order', '<', $class->order)->pluck('id');
            if ($previousModules->isNotEmpty()) {
                $previousPosttests = \App\Models\Quiz::whereIn('kelas_id', $previousModules)
                    ->where('is_posttest', true)
                    ->get();
                foreach ($previousPosttests as $posttest) {
                    $hasCompleted = \App\Models\QuizAttempt::where('user_id', $user->id)
                        ->where('quiz_id', $posttest->id)
                        ->exists();
                    if (!$hasCompleted) {
                        $lockedModuleIds[] = $class->id;
                        break; // One incomplete post-test is enough to lock
                    }
                }
            }
        }

        // --- Leaderboard: Top 5 + current user rank ---
        $allStudents = User::where('role', 'mahasiswa')->get();
        $leaderboard = $allStudents->map(function ($s) {
            $matPts = $s->progress()->whereNotNull('completed_at')->count() * 10;
            $quizPts = $s->quizAttempts()->get()->groupBy('quiz_id')->map(fn($a) => $a->max('score'))->sum();
            $s->total_points = $matPts + $quizPts;
            return $s;
        })->sortByDesc('total_points')->values();

        $topFive = $leaderboard->take(5);
        $myRank = $leaderboard->search(fn($s) => $s->id === $user->id);
        $myRank = $myRank !== false ? $myRank + 1 : null;
        $myPoints = $leaderboard->firstWhere('id', $user->id)->total_points ?? 0;

        // --- Global Certificate Logic ---
        $allModules = Kelas::orderBy('order')->get();
        $missingModules = [];
        $allPosttestsPassed = true;
        
        foreach ($allModules as $mod) {
            $posttests = \App\Models\Quiz::where('kelas_id', $mod->id)->where('is_posttest', true)->get();
            $modPassed = true;
            if ($posttests->isEmpty()) {
                $modPassed = false; // No post-test means not completable
            }
            foreach ($posttests as $pt) {
                $bestAttempt = \App\Models\QuizAttempt::where('user_id', $user->id)
                    ->where('quiz_id', $pt->id)
                    ->orderByDesc('score')
                    ->first();
                if (!$bestAttempt || $bestAttempt->score < $pt->passing_score) {
                    $modPassed = false;
                    break;
                }
            }
            if (!$modPassed) {
                $allPosttestsPassed = false;
                $missingModules[] = $mod;
            }
        }

        $globalCertificate = \App\Models\Certificate::where('user_id', $user->id)
            ->where('type', 'global')
            ->first();

        $banners = \App\Models\Banner::where('is_active', true)->orderBy('order')->get();

        return view('dashboard.mahasiswa', compact(
            'enrolledClasses', 'activeClassesCount', 'completedMaterialsCount',
            'pendingClasses', 'pendingCount',
            'topFive', 'myRank', 'myPoints', 'lockedModuleIds',
            'allPosttestsPassed', 'missingModules', 'globalCertificate', 'banners'
        ));
    }

    public function dosenPreviewDashboard()
    {
        // Fetch all modules — all unlocked for dosen preview
        $enrolledClasses = Kelas::with(['chapters.materials', 'quizzes'])
            ->withCount(['students'])
            ->orderBy('order')
            ->get();

        foreach ($enrolledClasses as $class) {
            $class->materials_count = $class->chapters->pluck('materials')->flatten()->count();
            $class->module_quizzes_count = $class->quizzes->count();
            $class->progress_percentage = 0; // No progress in preview
        }

        // All unlocked — empty locked list
        $lockedModuleIds = [];

        // Dummy data for sidebar (not relevant for dosen preview)
        $activeClassesCount = $enrolledClasses->count();
        $completedMaterialsCount = 0;
        $pendingClasses = collect();
        $pendingCount = 0;
        $topFive = collect();
        $myRank = null;
        $myPoints = 0;
        $allPosttestsPassed = false;
        $missingModules = [];
        $globalCertificate = null;
        $banners = \App\Models\Banner::where('is_active', true)->orderBy('order')->get();
        $isDosenPreview = true;

        return view('dashboard.mahasiswa', compact(
            'enrolledClasses', 'activeClassesCount', 'completedMaterialsCount',
            'pendingClasses', 'pendingCount',
            'topFive', 'myRank', 'myPoints', 'lockedModuleIds',
            'allPosttestsPassed', 'missingModules', 'globalCertificate', 'banners',
            'isDosenPreview'
        ));
    }

    public function leaderboard()
    {
        // Calculate points for all Mahasiswa dynamically:
        // Points = (Completed Materials * 10) + (Sum of highest scores for each unique Quiz attempt)
        
        $students = \App\Models\User::where('role', 'mahasiswa')->get();
        
        $leaderboardData = $students->map(function ($student) {
            $materialPoints = \App\Models\Progress::where('user_id', $student->id)
                ->whereNotNull('completed_at')
                ->count() * 10;
                
            $quizPoints = \App\Models\QuizAttempt::where('user_id', $student->id)
                ->get()
                ->groupBy('quiz_id')
                ->map(function ($attempts) {
                    return $attempts->max('score');
                })
                ->sum();
                
            $totalPoints = $materialPoints + $quizPoints;
            $student->total_points = $totalPoints;
            return $student;
        })->sortByDesc('total_points')->values();
        
        return view('dashboard.leaderboard', compact('leaderboardData'));
    }
}

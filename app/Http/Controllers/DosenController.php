<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Kelas;
use App\Models\Material;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DosenController extends Controller
{
    public function updateClass(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_students' => 'nullable|integer|min:1',
        ]);

        $kelas = Kelas::findOrFail($id);
        $kelas->update($request->only('name', 'description', 'max_students'));

        return back()->with('success', 'Informasi kelas berhasil diperbarui!');
    }

    public function updateCertificateSettings(Request $request, $id)
    {
        $request->validate([
            'cert_no_prefix' => 'nullable|string|max:50',
            'cert_signature' => 'nullable|image|max:2048', // 2MB Max
            'cover_image' => 'nullable|image|max:2048', // 2MB Max
        ]);

        $kelas = Kelas::findOrFail($id);

        $data = $request->only('cert_no_prefix');

        if ($request->hasFile('cert_signature')) {
            // Delete old signature if exists
            if ($kelas->cert_signature) {
                \Storage::disk('public')->delete($kelas->cert_signature);
            }
            $path = $request->file('cert_signature')->store('signatures', 'public');
            $data['cert_signature'] = $path;
        }

        if ($request->hasFile('cover_image')) {
            if ($kelas->cover_image) {
                \Storage::disk('public')->delete($kelas->cover_image);
            }
            $path = $request->file('cover_image')->store('covers', 'public');
            $data['cover_image'] = $path;
        }

        $kelas->update($data);

        return back()->with('success', 'Pengaturan sertifikat berhasil diperbarui!');
    }
    public function storeClass(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:kelas,code',
            'academic_year' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap',
            'max_students' => 'nullable|integer|min:1',
        ]);

        $validated['dosen_id'] = auth()->id();

        Kelas::create($validated);

        return redirect()->route('dashboard')->with('success', 'Kelas berhasil dibuat!');
    }

    public function destroyClass($id)
    {
        $kelas = Kelas::findOrFail($id);

        // Access granted to all dosens for global modules

        // Logic handled by foreign key cascade usually, but explicitly:
        // Delete all chapters (and their materials/quizzes via model events or cascades)
        // Check database migration for foreign key rules. 'onDelete cascade' on chapters->kelas_id is set.

        $kelas->delete();

        return redirect()->route('dashboard')->with('success', 'Kelas berhasil dihapus beserta seluruh datanya.');
    }

    public function showMaterials($id)
    {
        $kelas = Kelas::findOrFail($id);

        // Verify this is the dosen's class
        // Access granted for all dosens

        // Filter Chapters by Class ID
        $chapters = \App\Models\Chapter::with('materials')
            ->where('kelas_id', $id)
            ->orderBy('order')
            ->get();

        // Filter Quizzes by Class ID
        $quizzes = Quiz::where('kelas_id', $id)->with('questions')->get();

        return view('dosen.classes.materials', compact('kelas', 'chapters', 'quizzes'));
    }

    private function transformYoutubeUrl($url)
    {
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }
        return $url;
    }

    public function storeMaterial(Request $request)
    {
        // Merge chapter_id_select into chapter_id if chapter_id is empty
        if (!$request->chapter_id && $request->chapter_id_select) {
            $request->merge(['chapter_id' => $request->chapter_id_select]);
        }

        $validated = $request->validate([
            'chapter_id' => 'required|exists:chapters,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:theory,video,case_study,reflection',
            'content' => 'nullable|string',
            'video_url' => 'nullable',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'order' => 'required|integer|min:1',
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . Str::slug($validated['title']) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('materials', $filename, 'public');
            $validated['file_path'] = $path;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imgName = time() . '_' . Str::slug($validated['title']) . '.' . $image->getClientOriginalExtension();
            $imgPath = $image->storeAs('materials/images', $imgName, 'public');
            $validated['image_path'] = $imgPath;
        }

        // Convert YouTube URL to Embed URL
        if (!empty($validated['video_url'])) {
            $validated['video_url'] = $this->transformYoutubeUrl($validated['video_url']);
        }

        unset($validated['chapter_id_select']);
        Material::create($validated);

        return back()->with('success', 'Materi berhasil ditambahkan!');
    }

    public function updateMaterial(Request $request, $id)
    {
        $material = Material::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order' => 'required|integer|min:1',
            'video_url' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->has('video_url')) {
            $validated['video_url'] = $this->transformYoutubeUrl($request->video_url);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($material->image_path && \Storage::disk('public')->exists($material->image_path)) {
                \Storage::disk('public')->delete($material->image_path);
            }
            $image = $request->file('image');
            $imgName = time() . '_' . Str::slug($validated['title']) . '.' . $image->getClientOriginalExtension();
            $imgPath = $image->storeAs('materials/images', $imgName, 'public');
            $validated['image_path'] = $imgPath;
        }

        $material->update($validated);

        return back()->with('success', 'Materi berhasil diupdate!');
    }

    public function deleteMaterial($id)
    {
        $material = Material::findOrFail($id);

        // Delete file if exists
        if ($material->file_path && \Storage::disk('public')->exists($material->file_path)) {
            \Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return back()->with('success', 'Materi berhasil dihapus!');
    }

    public function storeQuiz(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'title' => 'required|string|max:255',
            'chapter_id' => 'nullable|exists:chapters,id',
            'description' => 'nullable|string',
            'passing_score' => 'required|integer|min:0|max:100',
            'time_limit' => 'nullable|integer|min:1',
            'is_pretest' => 'nullable|in:on,1,true',
            'is_posttest' => 'nullable|in:on,1,true',
            'randomize_questions' => 'nullable|in:on,1,true',
            'randomize_answers' => 'nullable|in:on,1,true',
            'max_attempts' => 'nullable|integer|min:1',
            'show_score' => 'nullable|in:on,1,true',
            'grading_method' => 'required|in:highest,average,last',
        ]);

        $validated['is_pretest'] = $request->has('is_pretest');
        $validated['is_posttest'] = $request->has('is_posttest');
        $validated['randomize_questions'] = $request->has('randomize_questions');
        $validated['randomize_answers'] = $request->has('randomize_answers');
        $validated['show_score'] = $request->has('show_score');
        // max_attempts and grading_method are taken directly from validated array

        // Verify the kelas belongs to the dosen
        $kelas = Kelas::findOrFail($validated['kelas_id']);
        // Access granted to all dosens for global modules

        Quiz::create($validated);

        return back()->with('success', 'Kuis berhasil dibuat! Silakan tambahkan pertanyaan.');
    }

    public function destroyQuiz($id)
    {
        $quiz = Quiz::findOrFail($id);
        
        // Ensure this quiz belongs to one of the dosen't classes or any class since they are an admin/dosen
        // (Following the existing pattern in the controller where dosens have global access to their managed modules)
        
        $quiz->delete();

        return back()->with('success', 'Kuis berhasil dihapus!');
    }

    public function previewClass($id)
    {
        $kelas = Kelas::with(['students'])->findOrFail($id);

        // Scope to Class
        $chapters = Chapter::with(['materials', 'quizzes'])
            ->where('kelas_id', $id)
            ->orderBy('order')
            ->get();

        $quizzes = Quiz::where('kelas_id', $id)->get();

        // Calculate dummy progress for preview (Scoped to Class)
        $totalMaterials = $chapters->pluck('materials')->flatten()->count();
        $progressPercentage = 0;
        
        // Needed for view compatibility with Mahasiswa view
        $lockedMaterials = [];
        $completedMaterials = [];
        $missingModules = [];
        $allPosttestsPassed = false;
        $globalCertificate = null;
        $isPreview = true;

        // Missing array/collections expected by view
        $completedMaterialIds = []; // All materials unlocked/unread for preview
        $quizAttempts = collect();
        $certificates = collect();
        $isEligibleForCertificate = false;
        $missingRequirements = ["Ini Mode Preview (progress tidak tersimpan)"];

        // Fix progressPercent typo (was progressPercentage)
        $progressPercent = $progressPercentage;

        return view('mahasiswa.classes.show', compact(
            'kelas', 'chapters', 'quizzes', 'totalMaterials', 'progressPercent', 
            'lockedMaterials', 'completedMaterials', 'missingModules', 
            'allPosttestsPassed', 'globalCertificate', 'isPreview',
            'completedMaterialIds', 'quizAttempts', 'certificates', 
            'isEligibleForCertificate', 'missingRequirements'
        ));
    }

    public function previewChapter($classId, $chapterId)
    {
        $kelas = Kelas::findOrFail($classId);
        $chapter = Chapter::with(['materials', 'quizzes'])->findOrFail($chapterId);
        $isPreview = true;

        return view('mahasiswa.chapters.show', compact('chapter', 'kelas', 'isPreview'));
    }

    public function previewQuiz($id)
    {
        $quiz = Quiz::with('questions')->findOrFail($id);

        // Clone questions collection to avoid mutating original if needed, 
        // though strictly not necessary for a fresh request.
        $questions = $quiz->questions;

        // Apply Randomization Settings for Preview
        if ($quiz->randomize_questions) {
            $questions = $questions->shuffle()->values();
        }

        if ($quiz->randomize_answers) {
            $questions->transform(function ($question) {
                if ($question->type === 'multiple_choice' && is_array($question->options)) {
                    // We need to preserve the correct answer relationship
                    // Original options: ["A", "B", "C"] (0, 1, 2)
                    // Original correct: "1" (B)

                    $optionsWithKeys = [];
                    foreach ($question->options as $key => $opt) {
                        $isCorrect = (string) $question->correct_answer === (string) $key;
                        $optionsWithKeys[] = ['text' => $opt, 'is_correct' => $isCorrect];
                    }

                    shuffle($optionsWithKeys);

                    // Re-map back to simple array and find new correct index
                    $newOptions = [];
                    $newCorrect = null;

                    foreach ($optionsWithKeys as $idx => $item) {
                        $newOptions[] = $item['text'];
                        if ($item['is_correct']) {
                            $newCorrect = (string) $idx;
                        }
                    }

                    $question->options = $newOptions;
                    $question->correct_answer = $newCorrect;
                }
                return $question;
            });
        }

        return view('quizzes.take_layout', compact('quiz', 'questions'));
    }

    public function previewMaterial($classId, $chapterId, $materialId)
    {
        $kelas = Kelas::findOrFail($classId);
        $chapter = \App\Models\Chapter::findOrFail($chapterId);
        $material = \App\Models\Material::where('chapter_id', $chapterId)->findOrFail($materialId);

        // Navigation Logic (Strict per chapter)
        $nextMaterial = \App\Models\Material::where('chapter_id', $chapterId)
            ->where('order', '>', $material->order)
            ->orderBy('order')
            ->first();

        $prevMaterial = \App\Models\Material::where('chapter_id', $chapterId)
            ->where('order', '<', $material->order)
            ->orderByDesc('order')
            ->first();

        $existingResponse = null; // No response in preview
        
        // Add dummy discussion threads array for case_study views
        $discussionThreads = collect();

        // Add missing sidebar variables expected by the view
        $allChapters = \App\Models\Chapter::where('kelas_id', $kelas->id)
            ->with('materials')
            ->orderBy('order')
            ->get();
            
        $completedMaterialIds = [];

        $isPreview = true;

        return view('mahasiswa.materials.show', compact('chapter', 'material', 'nextMaterial', 'prevMaterial', 'existingResponse', 'discussionThreads', 'kelas', 'allChapters', 'completedMaterialIds', 'isPreview'));
    }

    public function classGrades($id)
    {
        $kelas = Kelas::with(['students'])->findOrFail($id);

        // Access granted to all dosens for global modules

        // 1. Get Course Content (Global)
        // 1. Get Course Content (Class Specific)
        $chapters = Chapter::with(['quizzes', 'materials'])
            ->where('kelas_id', $id)
            ->orderBy('order')
            ->get();

        // Quizzes also need to be filtered by kelas_id, including those legally linked to chapters (redundant check but safe)
        $quizzes = Quiz::where('kelas_id', $id)->get();
        // Or if relying on relationship through chapter:
        // $quizzes = $chapters->pluck('quizzes')->flatten(); 
        // BUT quizzes might not be in a chapter, so independent fetch is safer for "General Quizzes" in that class.

        $materials = $chapters->pluck('materials')->flatten();
        $totalMaterials = $materials->count();

        // 2. Get Student IDs
        $studentIds = $kelas->students->pluck('id');

        // 3. Fetch Student Data
        // Quiz Attempts
        $attempts = \App\Models\QuizAttempt::whereIn('user_id', $studentIds)
            ->whereIn('quiz_id', $quizzes->pluck('id'))
            ->get()
            ->groupBy('user_id');

        // Material Responses
        $responses = \App\Models\MaterialResponse::whereIn('user_id', $studentIds)
            ->get()
            ->groupBy('user_id');

        // Progress (Completed Materials)
        $progress = \App\Models\Progress::whereIn('user_id', $studentIds)
            ->whereNotNull('completed_at')
            ->get()
            ->groupBy('user_id');

        return view('dosen.classes.grades', compact('kelas', 'chapters', 'quizzes', 'materials', 'totalMaterials', 'attempts', 'responses', 'progress'));
    }

    public function studentDetail($id, $studentId)
    {
        $kelas = Kelas::findOrFail($id);
        // Access granted to all dosens for global modules

        $student = \App\Models\User::where('role', 'mahasiswa')->findOrFail($studentId);

        // Verify student is in this class
        if (!$kelas->students()->where('student_id', $studentId)->exists()) {
            abort(404, 'Mahasiswa tidak ditemukan di kelas ini.');
        }

        // Fetch Full Course Data
        $chapters = Chapter::with(['materials', 'quizzes.questions'])->orderBy('order')->get();

        // Fetch Student Activity
        $attempts = \App\Models\QuizAttempt::where('user_id', $studentId)->with('quiz')->orderBy('created_at', 'desc')->get();
        $responses = \App\Models\MaterialResponse::where('user_id', $studentId)->with('material')->get()->keyBy('material_id');
        $completedMaterialIds = \App\Models\Progress::where('user_id', $studentId)->whereNotNull('completed_at')->pluck('material_id')->toArray();

        return view('dosen.classes.student_detail', compact('kelas', 'student', 'chapters', 'attempts', 'responses', 'completedMaterialIds'));
    }

    public function manageStudents($id)
    {
        $kelas = Kelas::with('students')->findOrFail($id);

        // Access granted to all dosens for global modules

        return view('dosen.classes.students', compact('kelas'));
    }

    public function searchStudents(Request $request)
    {
        $query = $request->get('query');

        $students = \App\Models\User::where('role', 'mahasiswa')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->orWhere('nis', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'email', 'nis']);

        return response()->json($students);
    }

    public function addStudent(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        // Access granted to all dosens for global modules

        $validated = $request->validate([
            'student_id' => 'required|exists:users,id'
        ]);

        // Check if already enrolled
        if (!$kelas->students()->where('student_id', $validated['student_id'])->exists()) {
            $kelas->students()->attach($validated['student_id'], ['enrolled_at' => now()]);
            return back()->with('success', 'Mahasiswa berhasil ditambahkan!');
        }

        return back()->with('error', 'Mahasiswa sudah terdaftar di kelas ini.');
    }

    public function removeStudent($id, $studentId)
    {
        $kelas = Kelas::findOrFail($id);

        // Access granted to all dosens for global modules

        $kelas->students()->detach($studentId);

        return back()->with('success', 'Mahasiswa berhasil dihapus dari kelas.');
    }

    // ============= ENROLLMENT APPROVAL =============

    /**
     * Show enrollment requests for a class.
     */
    public function showEnrollmentRequests($id)
    {
        $kelas = Kelas::with('pendingStudents')->findOrFail($id);

        // Access granted to all dosens for global modules

        $pendingStudents = $kelas->pendingStudents;
        $approvedCount = $kelas->approvedStudents()->count();

        return view('dosen.classes.enrollment_requests', compact('kelas', 'pendingStudents', 'approvedCount'));
    }

    /**
     * Approve a student enrollment.
     */
    public function approveEnrollment($classId, $studentId)
    {
        $kelas = Kelas::findOrFail($classId);

        // Access granted to all dosens for global modules

        // Check capacity
        if (!$kelas->hasSpaceForEnrollment()) {
            return back()->with('error', 'Kelas sudah penuh. Tidak bisa menerima mahasiswa lagi.');
        }

        $kelas->students()->updateExistingPivot($studentId, [
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Mahasiswa berhasil disetujui!');
    }

    /**
     * Reject a student enrollment.
     */
    public function rejectEnrollment($classId, $studentId)
    {
        $kelas = Kelas::findOrFail($classId);

        // Access granted to all dosens for global modules

        $kelas->students()->updateExistingPivot($studentId, [
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Permintaan pendaftaran ditolak.');
    }

    // ============= RECAP STUDENTS (ALL DATA) =============

    public function recapStudents(Request $request)
    {
        $query = \App\Models\User::where('role', 'mahasiswa')
            ->withCount('enrolledClasses')
            ->with(['progress', 'quizAttempts', 'enrolledClasses']);

        // Filter by Name
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Filter by Module (Kelas)
        if ($request->filled('kelas_id')) {
            $kelasId = $request->kelas_id;
            $query->whereHas('enrolledClasses', function($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            });
        }

        $students = $query->paginate(15)->withQueryString();
        
        $totalAllMaterials = \App\Models\Material::count();

        // Calculate Metrics
        $students->getCollection()->transform(function ($student) use ($totalAllMaterials) {
            $matPts = $student->progress->whereNotNull('completed_at')->count() * 10;
            $quizPts = $student->quizAttempts->groupBy('quiz_id')->map(fn($a) => $a->max('score'))->sum();
            
            $student->total_points = $matPts + $quizPts;
            $student->avg_quiz = $student->quizAttempts->isNotEmpty() ? $student->quizAttempts->avg('score') : 0;
            $student->completed_mats = $student->progress->whereNotNull('completed_at')->count();
            
            $student->progress_pct = collect($student->enrolledClasses)->count() > 0 && $totalAllMaterials > 0 
                ? round(($student->completed_mats / $totalAllMaterials) * 100, 2)
                : 0;

            return $student;
        });

        $kelases = Kelas::all();

        return view('dosen.students.recap', compact('students', 'kelases'));
    }

    public function exportRecapStudents(Request $request)
    {
        $query = \App\Models\User::where('role', 'mahasiswa')
            ->with(['progress', 'quizAttempts', 'enrolledClasses']);

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->filled('kelas_id')) {
            $kelasId = $request->kelas_id;
            $query->whereHas('enrolledClasses', function($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            });
        }

        $students = $query->get();
        $totalAllMaterials = \App\Models\Material::count();
        
        $exportData = [];
        $no = 1;

        foreach ($students as $student) {
            $matPts = $student->progress->whereNotNull('completed_at')->count() * 10;
            $quizPts = $student->quizAttempts->groupBy('quiz_id')->map(fn($a) => $a->max('score'))->sum();
            $totalPoints = $matPts + $quizPts;
            
            $avgQuiz = $student->quizAttempts->isNotEmpty() ? round($student->quizAttempts->avg('score'), 2) : 0;
            $completedCount = $student->progress->whereNotNull('completed_at')->count();
            
            $progressPct = collect($student->enrolledClasses)->count() > 0 && $totalAllMaterials > 0 
                ? round(($completedCount / $totalAllMaterials) * 100, 2) . '%' 
                : '0%';

            $exportData[] = [
                $no++,
                $student->name,
                $student->nis ?? '-',
                $student->enrolledClasses->pluck('name')->implode(', '),
                $student->login_count ?? 0,
                $student->last_login_at ? \Carbon\Carbon::parse($student->last_login_at)->format('d M Y H:i') : '-',
                $totalPoints,
                $avgQuiz,
                $progressPct
            ];
        }

        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\DosenStudentRecapExport($exportData), 'Rekap_Data_Mahasiswa_'.date('YmdHis').'.xlsx');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicController extends Controller
{
    /**
     * Display all available classes for public browsing
     */
    public function index(Request $request)
    {
        $query = Kelas::with(['dosen', 'students', 'chapters']);

        // Filter by semester if provided
        if ($request->has('semester') && $request->semester != '') {
            $query->where('semester', $request->semester);
        }

        // Filter by academic year if provided
        if ($request->has('academic_year') && $request->academic_year != '') {
            $query->where('academic_year', $request->academic_year);
        }

        // Search by class name or code
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        $classes = $query->orderBy('created_at', 'desc')->get();

        // Get filter options
        $semesters = Kelas::distinct()->pluck('semester');
        $academicYears = Kelas::distinct()->pluck('academic_year');

        return view('public.classes.index', compact('classes', 'semesters', 'academicYears'));
    }

    /**
     * Show class preview with chapters and materials overview
     */
    public function show($id)
    {
        $kelas = Kelas::with(['dosen', 'chapters.materials', 'students'])
            ->findOrFail($id);

        // Check if user is authenticated and already enrolled
        $isEnrolled = false;
        $isPending = false;
        $isRejected = false;
        $canEnroll = false;

        if (Auth::check()) {
            $user = Auth::user();
            // Check all enrollment statuses
            $enrollment = $user->kelasAsStudent()->where('kelas_id', $id)->first();
            if ($enrollment) {
                $isEnrolled = $enrollment->pivot->status === 'approved';
                $isPending = $enrollment->pivot->status === 'pending';
                $isRejected = $enrollment->pivot->status === 'rejected';
            }
            $canEnroll = !$enrollment && $user->role === 'mahasiswa' && $kelas->hasSpaceForEnrollment();
        }

        // Calculate statistics
        $totalChapters = $kelas->chapters->count();
        $totalMaterials = $kelas->chapters->sum(fn($chapter) => $chapter->materials->count());
        $totalStudents = $kelas->approvedStudents()->count();

        return view('public.classes.show', compact(
            'kelas',
            'isEnrolled',
            'isPending',
            'isRejected',
            'canEnroll',
            'totalChapters',
            'totalMaterials',
            'totalStudents'
        ));
    }

    /**
     * Enroll authenticated student in a class
     */
    public function enroll(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('info', 'Silakan login terlebih dahulu untuk join kelas.');
        }

        $user = Auth::user();

        if ($user->role !== 'mahasiswa') {
            return back()->with('error', 'Hanya mahasiswa yang dapat join kelas.');
        }

        $kelas = Kelas::findOrFail($id);

        // Check if already enrolled (any status)
        $existing = $user->kelasAsStudent()->where('kelas_id', $id)->first();
        if ($existing) {
            if ($existing->pivot->status === 'approved') {
                return redirect()->route('mahasiswa.classes.show', $id)
                    ->with('info', 'Anda sudah terdaftar di kelas ini.');
            }
            if ($existing->pivot->status === 'pending') {
                return back()->with('info', 'Permintaan pendaftaran Anda sedang menunggu persetujuan dosen.');
            }
            if ($existing->pivot->status === 'rejected') {
                // Allow re-enrollment by updating status back to pending
                $user->kelasAsStudent()->updateExistingPivot($id, [
                    'status' => 'pending',
                    'enrolled_at' => now(),
                    'approved_at' => null,
                ]);
                return back()->with('success', 'Permintaan pendaftaran ulang berhasil dikirim. Menunggu persetujuan dosen.');
            }
        }

        // Check capacity
        if (!$kelas->hasSpaceForEnrollment()) {
            return back()->with('error', 'Kelas sudah penuh. Tidak bisa mendaftar.');
        }

        // Create enrollment with pending status
        $user->kelasAsStudent()->attach($id, [
            'enrolled_at' => now(),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Permintaan pendaftaran berhasil dikirim! Menunggu persetujuan dosen.');
    }
}

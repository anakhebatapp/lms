@extends('layouts.app')

@section('title', 'Rekap Nilai Lengkap - ' . $kelas->name)

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Rekap Progres & Nilai: {{ $kelas->name }}</h2>
                <p class="text-gray-600">{{ $kelas->code }} | {{ $kelas->students->count() }} Mahasiswa</p>
            </div>
            <a href="{{ route('dashboard') }}" class="text-green-600 hover:text-green-800 font-medium">← Kembali ke
                Dashboard</a>
        </div>

        <!-- Stats Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500 uppercase font-bold">Total Materi</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalMaterials }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500 uppercase font-bold">Total Kuis</p>
                <p class="text-2xl font-bold text-indigo-600">{{ $quizzes->count() }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50 z-10 border-b">
                                Mahasiswa
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Progres Belajar
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Rata-Rata Kuis
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Respon Materi
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Nilai Akhir
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($kelas->students as $student)
                            @php
                                // Data Collections
                                $studentAttempts = $attempts->get($student->id, collect());
                                $studentResponses = $responses->get($student->id, collect());
                                $studentProgress = $progress->get($student->id, collect());

                                // 1. Progress Calculation
                                $completedCount = $studentProgress->unique('material_id')->count();
                                $progressPercent = $totalMaterials > 0 ? round(($completedCount / $totalMaterials) * 100) : 0;

                                // 2. Quiz Calculation
                                $totalScore = 0;
                                $quizCount = 0;
                                foreach ($quizzes as $quiz) {
                                    $bestAttempt = $studentAttempts->where('quiz_id', $quiz->id)->sortByDesc('score')->first();
                                    if ($bestAttempt) {
                                        $totalScore += $bestAttempt->score;
                                        $quizCount++;
                                    }
                                }
                                // Average of ATTEMPTED quizzes (or all quizzes? user said "rekap nilai", usually avg of all available quizzes is fairer, but let's do avg of taken for now or 0 if none)
                                // Better: Average of ALL quizzes (treat untaken as 0? or just show avg of what they did?)
                                // Let's go with: Average of what they did, but show warning if incomplete. 
                                // Actually for proper grading, usually it is Sum / Total Quizzes.
                                $quizAvg = $quizzes->count() > 0 ? round($totalScore / $quizzes->count()) : 0;

                                // 3. Final Grade (Simple Weighted: 40% Progress, 60% Quiz for now, or just Quiz Avg)
                                // Let's just use Quiz Avg as Final Grade for simplicity unless requested otherwise.
                                // User asked for "Nilai Akhir". Let's assume it matches Quiz Avg for now but put in a variable.
                                $finalGrade = $quizAvg; 

                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap sticky left-0 bg-white group-hover:bg-gray-50">
                                    <div class="flex items-center">
                                        <div
                                            class="h-10 w-10 flex-shrink-0 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 font-bold">
                                            {{ substr($student->name, 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $student->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $student->nis ?? 'NIS -' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div
                                        class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-200 max-w-[100px] mx-auto mb-1">
                                        <div class="bg-green-600 h-2.5 rounded-full" style="width: {{ $progressPercent }}%">
                                        </div>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ $progressPercent }}%</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="inline-flex px-3 py-1 rounded-full text-sm font-bold {{ $quizAvg >= 70 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $quizAvg }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-gray-600">
                                    {{ $studentResponses->count() }} Respon
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-lg font-bold text-gray-800">{{ $finalGrade }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('dosen.classes.student.detail', ['id' => $kelas->id, 'studentId' => $student->id]) }}"
                                        class="text-indigo-600 hover:text-indigo-900 font-bold text-sm bg-indigo-50 px-4 py-2 rounded-lg hover:bg-indigo-100 transition">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada mahasiswa di kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
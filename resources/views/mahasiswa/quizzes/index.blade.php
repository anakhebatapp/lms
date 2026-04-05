@extends('layouts.app')

@section('title', 'Daftar Kuis')

@section('content')
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Kuis</h2>
            <a href="{{ route('dashboard') }}" class="text-green-600 hover:text-green-800 font-medium">← Kembali ke
                Dashboard</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($quizzes as $quiz)
                @php
                    $quizAttempts = $allAttempts->get($quiz->id);
                    $attemptCount = $quizAttempts ? $quizAttempts->count() : 0;
                    $effectiveScore = 0;
                    $isPassed = false;
                    $hasAttemptor = $attemptCount > 0;

                    if ($hasAttemptor) {
                        if ($quiz->grading_method === 'average') {
                            $effectiveScore = $quizAttempts->avg('score');
                        } elseif ($quiz->grading_method === 'last') {
                            $effectiveScore = $quizAttempts->last()->score;
                        } else { // highest
                            $effectiveScore = $quizAttempts->max('score');
                        }
                        $isPassed = $effectiveScore >= $quiz->passing_score;
                    }

                    $isLimitReached = $quiz->max_attempts && $attemptCount >= $quiz->max_attempts;
                @endphp
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition border border-gray-100">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <span
                                class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded uppercase tracking-wide">
                                {{ $quiz->chapter ? $quiz->chapter->title : 'Umum' }}
                            </span>
                            @if($hasAttemptor)
                                <span
                                    class="px-2 py-1 rounded text-xs font-bold {{ $isPassed ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $isPassed ? 'Lulus' : 'Belum Lulus' }}
                                </span>
                            @else
                                <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2 py-1 rounded">Belum Dikerjakan</span>
                            @endif
                        </div>

                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $quiz->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $quiz->description ?? 'Tidak ada deskripsi.' }}
                        </p>

                        <div class="flex items-center justify-between text-sm text-gray-500 mb-6">
                            <div class="flex items-center" title="Batas Waktu">
                                <span class="mr-1">⏱️</span> {{ $quiz->time_limit ? $quiz->time_limit . ' Menit' : 'Bebas' }}
                            </div>
                            <div class="flex items-center" title="Syarat Lulus">
                                <span class="mr-1">🎯</span> Min: {{ $quiz->passing_score }}
                            </div>
                            <div class="flex items-center" title="Percobaan">
                                <span class="mr-1">🔄</span> {{ $attemptCount }} /
                                {{ $quiz->max_attempts ? $quiz->max_attempts : '∞' }}
                            </div>
                        </div>

                        @if($isLimitReached)
                            <button disabled
                                class="block w-full text-center px-4 py-2 rounded-lg font-bold bg-gray-100 text-gray-400 cursor-not-allowed">
                                Batas Percobaan Habis
                            </button>
                        @else
                            <a href="{{ route('quizzes.take', $quiz->id) }}"
                                class="block w-full text-center px-4 py-2 rounded-lg font-bold transition {{ $hasAttemptor ? 'bg-white border-2 border-green-500 text-green-600 hover:bg-green-50' : 'bg-green-600 text-white hover:bg-green-700' }}">
                                {{ $hasAttemptor ? 'Ulangi Kuis' : 'Mulai Kuis' }}
                            </a>
                        @endif

                        @if($hasAttemptor)
                            <div class="mt-3 pt-3 border-t border-gray-100 text-center text-xs text-gray-500">
                                @if($quiz->show_score)
                                    Nilai Akhir ({{ ucfirst($quiz->grading_method) }}): <strong
                                        class="text-lg text-gray-800">{{ round($effectiveScore) }}</strong>
                                @else
                                    <span class="italic">Nilai disembunyikan</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div
                    class="col-span-1 md:col-span-3 text-center py-12 bg-white rounded-xl shadow-sm border border-dashed border-gray-300">
                    <div class="text-4xl mb-3">📝</div>
                    <h3 class="text-lg font-medium text-gray-900">Belum ada kuis tersedia</h3>
                    <p class="text-gray-500">Silakan cek kembali nanti atau hubungi dosen Anda.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
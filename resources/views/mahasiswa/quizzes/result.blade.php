@extends('layouts.app')

@section('title', 'Hasil Kuis')

@section('content')
    <div class="max-w-4xl mx-auto py-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-600 to-green-500 p-8 text-center text-white">
                <h2 class="text-3xl font-bold mb-2">{{ $attempt->quiz->title }}</h2>
                <p class="opacity-90">Diselesaikan pada {{ $attempt->completed_at->format('d M Y, H:i') }}</p>
            </div>

            <!-- Score Section -->
            <div class="p-8 text-center border-b border-gray-100">
                @if($attempt->quiz->show_score)
                    <div
                        class="inline-flex items-center justify-center w-40 h-40 rounded-full border-8 mb-6 {{ $attempt->score >= $attempt->quiz->passing_score ? 'border-green-100 text-green-600 bg-green-50' : 'border-red-100 text-red-600 bg-red-50' }}">
                        <div class="text-center">
                            <span class="block text-5xl font-bold">{{ $attempt->score }}</span>
                            <span class="text-sm font-medium uppercase tracking-wider">Nilai Akhir</span>
                        </div>
                    </div>
                @else
                    <div
                        class="inline-flex items-center justify-center w-40 h-40 rounded-full border-8 mb-6 border-gray-100 text-gray-400 bg-gray-50">
                        <div class="text-center">
                            <span class="block text-5xl">🔒</span>
                            <span class="text-sm font-medium uppercase tracking-wider mt-2">Disembunyikan</span>
                        </div>
                    </div>
                @endif

                    @if($attempt->score >= $attempt->quiz->passing_score)
                    <div class="bg-green-100 text-green-800 px-6 py-3 rounded-full inline-block font-bold mb-4">
                        🎉 Selamat! Anda Lulus
                    </div>
                    <p class="text-gray-600 max-w-lg mx-auto">
                        Kerja bagus! Anda telah memahami materi ini dengan baik.
                    </p>
                @else
                    <div class="bg-red-100 text-red-800 px-6 py-3 rounded-full inline-block font-bold mb-4">
                        ❌ Belum Lulus
                    </div>
                    <p class="text-gray-600 max-w-lg mx-auto">
                        Jangan menyerah! Pelajari kembali materi dan coba lagi.
                        @if($attempt->quiz->show_score)
                            Skor minimum untuk lulus adalah <span class="font-bold">{{ $attempt->quiz->passing_score }}</span>.
                        @endif
                    </p>
                @endif

                <!-- Quiz Info Cards -->
                <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-2xl mx-auto">
                    <!-- Passing Score -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-center">
                        <div class="text-2xl mb-1">🎯</div>
                        <p class="text-xs text-blue-500 font-bold uppercase tracking-wider">Skor Lulus</p>
                        <p class="text-xl font-bold text-blue-700">{{ $quiz->passing_score }}%</p>
                    </div>

                    <!-- Attempts Used -->
                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 text-center">
                        <div class="text-2xl mb-1">🔄</div>
                        <p class="text-xs text-purple-500 font-bold uppercase tracking-wider">Percobaan</p>
                        <p class="text-xl font-bold text-purple-700">
                            {{ $attemptsCount }} / {{ $quiz->max_attempts ?? '∞' }}
                        </p>
                    </div>

                    <!-- Remaining Attempts -->
                    <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 text-center">
                        <div class="text-2xl mb-1">⏳</div>
                        <p class="text-xs text-orange-500 font-bold uppercase tracking-wider">Sisa Percobaan</p>
                        <p class="text-xl font-bold text-orange-700">
                            @if($quiz->max_attempts)
                                {{ max(0, $quiz->max_attempts - $attemptsCount) }}
                            @else
                                Tidak Terbatas
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="p-8 bg-gray-50 flex justify-center space-x-4">
                <a href="{{ route('dashboard') }}"
                    class="px-6 py-3 bg-white border border-gray-300 rounded-lg text-gray-700 font-bold hover:bg-gray-50 transition shadow-sm">
                    Ke Dashboard
                </a>

                @if($canRetry && $attempt->score < $attempt->quiz->passing_score)
                    <a href="{{ route('quizzes.take', $attempt->quiz->id) }}"
                        class="px-6 py-3 bg-green-600 text-white rounded-lg font-bold hover:bg-green-700 transition shadow text-center flex items-center space-x-2">
                        <span>🔁</span> <span>Coba Lagi</span>
                    </a>
                @elseif(!$canRetry && $attempt->score < $attempt->quiz->passing_score)
                    <button disabled class="px-6 py-3 bg-gray-300 text-gray-500 rounded-lg font-bold cursor-not-allowed">
                        ⛔ Batas Percobaan Habis
                    </button>
                @endif

                @if($attempt->score >= $attempt->quiz->passing_score)
                    <button disabled
                        class="px-6 py-3 bg-gray-200 text-gray-400 rounded-lg font-bold cursor-not-allowed flex items-center space-x-2">
                        <span>➡️</span> <span>Lanjut Bab Berikutnya</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Detail Mahasiswa - ' . $student->name)

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    <!-- Header & Student Profile -->
    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 flex flex-col md:flex-row items-center justify-between">
        <div class="flex items-center space-x-6">
            <div class="h-20 w-20 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 text-3xl font-bold">
                {{ substr($student->name, 0, 1) }}
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $student->name }}</h1>
                <p class="text-gray-500">{{ $student->nis ?? 'NIS Tidak Ada' }} | {{ $student->email }}</p>
                <div class="mt-2 flex items-center space-x-2">
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">
                        Mahasiswa Aktif
                    </span>
                    <span class="text-sm text-gray-400">• Joined {{ $student->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
        <div class="mt-6 md:mt-0 text-right">
             <a href="{{ route('dosen.classes.grades', $kelas->id) }}" class="text-indigo-600 hover:text-indigo-800 font-bold mb-2 inline-block">
                Kembali ke Rekap Nilai
            </a>
        </div>
    </div>

    <!-- Content Breakdown -->
    <div class="space-y-6">
        <h3 class="text-xl font-bold text-gray-800 border-b pb-2">Riwayat Pembelajaran Lengkap</h3>

        @foreach($chapters as $chapter)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h4 class="font-bold text-gray-800 text-lg">{{ $chapter->title }}</h4>
                    <span class="text-xs text-gray-500 uppercase tracking-wider">Bab {{ $loop->iteration }}</span>
                </div>
                
                <div class="divide-y divide-gray-100">
                    <!-- Materials -->
                    @foreach($chapter->materials as $material)
                        @php
                            $isCompleted = in_array($material->id, $completedMaterialIds);
                            $response = $responses->get($material->id);
                        @endphp
                        <div class="p-6 transition hover:bg-gray-50">
                            <div class="flex items-start justify-between">
                                <div class="flex items-start space-x-4">
                                    <div class="mt-0.5 text-xl">
                                        @if($material->type === 'video') 🎥 
                                        @elseif($material->type === 'quiz') 📝 
                                        @elseif($material->type === 'case_study') 💼
                                        @else 📄 @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-md">{{ $material->title }}</p>
                                        <p class="text-xs text-gray-500 mb-2 uppercase">{{ ucfirst($material->type) }}</p>
                                        
                                        <!-- Show Response Content if exists -->
                                        @if($response)
                                            <div class="mt-3 bg-blue-50 p-4 rounded-lg border border-blue-100">
                                                <p class="text-xs font-bold text-blue-800 mb-1">📢 Jawaban/Respon Mahasiswa:</p>
                                                <p class="text-gray-700 text-sm italic">"{{ $response->content }}"</p>
                                                @if($response->grade)
                                                    <div class="mt-2 pt-2 border-t border-blue-200">
                                                        <span class="text-xs font-bold text-green-700">Nilai Diberikan: {{ $response->grade }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        @elseif(in_array($material->type, ['case_study', 'reflection']))
                                            <p class="text-red-400 text-xs italic mt-2">Belum ada respon yang dikirim.</p>
                                        @endif
                                    </div>
                                </div>
                                
                                <div>
                                    @if($isCompleted)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            ✓ Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Belum Dibuka
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Quizzes -->
                    @foreach($chapter->quizzes as $quiz)
                        @php
                            $quizAttempts = $attempts->where('quiz_id', $quiz->id);
                            $bestScore = $quizAttempts->max('score') ?? 0;
                            $hasAttempt = $quizAttempts->count() > 0;
                        @endphp
                        <div class="p-6 bg-yellow-50/30 border-t border-gray-100">
                            <div class="flex flex-col md:flex-row md:items-center justify-between">
                                <div class="flex items-center space-x-4 mb-4 md:mb-0">
                                    <span class="text-2xl">📝</span>
                                    <div>
                                        <p class="font-bold text-gray-800">Kuis: {{ $quiz->title }}</p>
                                        <div class="flex space-x-4 text-sm text-gray-600 mt-1">
                                            <span>Min Score: {{ $quiz->passing_score }}</span>
                                            <span>Percobaan: {{ $quizAttempts->count() }}x</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-4">
                                     @if($hasAttempt)
                                        <div class="text-right">
                                            <span class="block text-xs text-gray-500">Nilai Terbaik</span>
                                            <span class="text-xl font-bold {{ $bestScore >= $quiz->passing_score ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $bestScore }}
                                            </span>
                                        </div>
                                     @else
                                        <span class="text-gray-400 text-sm italic">Belum Mengerjakan</span>
                                     @endif
                                </div>
                            </div>

                            <!-- Attempts History Dropout -->
                            @if($hasAttempt)
                                <div class="mt-4 pl-12 border-l-2 border-yellow-200">
                                    <h5 class="text-xs font-bold text-gray-500 uppercase mb-2">Riwayat Percobaan</h5>
                                    <ul class="space-y-2">
                                        @foreach($quizAttempts as $attempt)
                                            <li class="flex justify-between text-sm bg-white p-2 rounded shadow-sm">
                                                <span class="text-gray-600">{{ $attempt->created_at->format('d M H:i') }}</span>
                                                <span class="font-bold {{ $attempt->score >= $quiz->passing_score ? 'text-green-600' : 'text-red-600' }}">
                                                    {{ $attempt->score }}
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

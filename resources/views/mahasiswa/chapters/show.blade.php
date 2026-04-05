@extends('layouts.app')

@section('title', 'Detail Bab')

@section('content')
    <div class="max-w-5xl mx-auto">
        <!-- Chapter Header -->
        <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-xl p-8 text-white mb-8">
            <div class="flex items-start space-x-4">
                <span class="text-6xl">{{ $chapter->icon }}</span>
                <div>
                    <h2 class="text-3xl font-bold mb-2">{{ $chapter->title }}</h2>
                    <p class="text-green-100">{{ $chapter->description }}</p>
                </div>
            </div>
        </div>

        <!-- Table of Contents Mode -->
        <div class="bg-white rounded-xl shadow-md p-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">Daftar Materi</h3>
            <div class="space-y-4">
                @foreach($chapter->materials as $index => $material)
                    <a href="{{ isset($isPreview) && $isPreview ? route('dosen.classes.preview.material', [$kelas->id, $chapter->id, $material->id]) : route('materials.show', [$chapter->id, $material->id]) }}"
                        class="flex items-center p-4 border rounded-lg hover:bg-green-50 hover:border-green-300 transition group">
                        <div
                            class="flex-shrink-0 h-10 w-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 font-bold mr-4 group-hover:bg-green-100 group-hover:text-green-600">
                            {{ $index + 1 }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center space-x-2">
                                <h4 class="text-lg font-bold text-gray-800 group-hover:text-green-700">{{ $material->title }}
                                </h4>
                                @if($material->type === 'theory')
                                    <span class="text-xs font-bold text-blue-600 bg-blue-100 px-2 py-0.5 rounded">Teori</span>
                                @elseif($material->type === 'video')
                                    <span class="text-xs font-bold text-red-600 bg-red-100 px-2 py-0.5 rounded">Video</span>
                                @elseif($material->type === 'case_study')
                                    <span class="text-xs font-bold text-purple-600 bg-purple-100 px-2 py-0.5 rounded">Studi
                                        Kasus</span>
                                @endif
                            </div>
                            <!-- Future: Show completion status here -->
                        </div>
                        <span class="text-gray-400 group-hover:text-green-600">Mulai &rarr;</span>
                    </a>
                @endforeach
            </div>

            @if($chapter->materials->count() === 0)
                <div class="text-center py-8 text-gray-500">Belum ada materi di bab ini.</div>
            @endif
        </div>

        <!-- Quiz Section -->
        @if($chapter->quizzes->count() > 0)
            <div class="mt-8 bg-yellow-50 border-2 border-yellow-200 rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-yellow-900 mb-2">📝 Kuis {{ $chapter->title }}</h3>
                        <p class="text-yellow-700">Uji pemahamanmu tentang materi yang telah dipelajari</p>
                    </div>
                    <div class="flex space-x-3">
                        @foreach($chapter->quizzes as $quiz)
                            <a href="{{ route('quizzes.take', $quiz->id) }}"
                                class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600 transition font-bold block text-center">
                                Mulai {{ $quiz->title }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="mt-8">
            <a href="{{ route('dashboard') }}" class="text-green-600 hover:text-green-800 font-medium">
                ← Kembali ke Dashboard
            </a>
        </div>
    </div>
@endsection
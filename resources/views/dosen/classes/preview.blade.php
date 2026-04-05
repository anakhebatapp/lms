@extends('layouts.app')

@section('title', 'Preview - ' . $kelas->name)

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Preview Notice -->
        <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span class="text-2xl">👁️</span>
                    <div>
                        <p class="font-bold text-blue-900">Mode Preview</p>
                        <p class="text-sm text-blue-700">Ini adalah tampilan yang akan dilihat mahasiswa di kelas:
                            <strong>{{ $kelas->name }}</strong>
                        </p>
                    </div>
                </div>
                <button onclick="window.close()"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    Tutup Preview
                </button>
            </div>
        </div>

        <!-- Welcome Header -->
        <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-xl p-8 text-white mb-8">
            <h2 class="text-3xl font-bold mb-2">Dashboard Mahasiswa - {{ $kelas->name }}</h2>
            <p class="text-green-100">Preview materi pembelajaran</p>
        </div>

        <!-- Progress Card -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Progress Pembelajaran</h3>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-600">Materi Total</p>
                    <p class="text-3xl font-bold text-green-600">{{ $totalMaterials }}</p>
                </div>
                <div class="text-right">
                    <p class="text-gray-600">Progress</p>
                    <p class="text-3xl font-bold text-green-600">{{ $progressPercentage }}%</p>
                </div>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-4">
                <div class="bg-green-600 h-4 rounded-full transition-all" style="width: {{ $progressPercentage }}%"></div>
            </div>
        </div>

        <!-- Chapters -->
        <div class="grid gap-6 mb-8">
            <h3 class="text-2xl font-bold text-gray-800">Materi Pembelajaran</h3>
            @foreach($chapters as $chapter)
                @if($chapter->materials->count() > 0)
                    <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start space-x-4 flex-1">
                                <span class="text-5xl">{{ $chapter->icon }}</span>
                                <div class="flex-1">
                                    <h4 class="text-xl font-bold text-gray-800 mb-2">{{ $chapter->title }}</h4>
                                    <p class="text-gray-600 mb-4">{{ $chapter->description }}</p>
                                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                                        <span>📚 {{ $chapter->materials->count() }} Materi</span>
                                        @if($chapter->quizzes->count() > 0)
                                            <span>📝 {{ $chapter->quizzes->count() }} Kuis</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('dosen.classes.preview.chapter', ['id' => $kelas->id, 'chapterId' => $chapter->id]) }}"
                                class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition cursor-pointer flex items-center space-x-2">
                                <span>Buka Bab</span>
                                <span>→</span>
                            </a>
                        </div>

                        <!-- Materials Preview List -->
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-sm font-medium text-gray-700 mb-2">Materi dalam bab ini:</p>
                            <div class="space-y-1">
                                @foreach($chapter->materials as $material)
                                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                                        @if($material->type === 'theory')
                                            <span>📚</span>
                                        @elseif($material->type === 'video')
                                            <span>🎥</span>
                                        @elseif($material->type === 'case_study')
                                            <span>📖</span>
                                        @else
                                            <span>✅</span>
                                        @endif
                                        <span>{{ $material->title }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach

            @if($chapters->sum(fn($ch) => $ch->materials->count()) === 0)
                <div class="bg-yellow-50 border-2 border-yellow-200 rounded-xl p-8 text-center">
                    <span class="text-5xl mb-4 block">⚠️</span>
                    <h3 class="text-xl font-bold text-yellow-900 mb-2">Belum Ada Materi</h3>
                    <p class="text-yellow-700">Silakan tambahkan materi terlebih dahulu untuk ditampilkan kepada mahasiswa.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
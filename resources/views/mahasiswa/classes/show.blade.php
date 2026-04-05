@extends('layouts.app')

@section('title', $kelas->name)

@push('styles')
<style>
    .hero-gradient { background: linear-gradient(to right, rgba(5, 45, 33, 0.95) 20%, rgba(5, 148, 103, 0.4) 100%); }
    .glass-effect { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
</style>
@endpush

@section('content')
<div class="min-h-screen -mt-4 -mx-4 lg:-mx-8 lg:-mt-6">

    {{-- ═══════════ HERO BANNER ═══════════ --}}
    <div class="relative w-full overflow-hidden">
        @php
            $heroImages = [
                1 => 'https://images.unsplash.com/photo-1497436072909-60f360e1d4b1?w=1400&h=500&fit=crop&q=80',
                2 => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=1400&h=500&fit=crop&q=80',
                3 => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=1400&h=500&fit=crop&q=80',
                4 => 'https://images.unsplash.com/photo-1579532536935-619928decd08?w=1400&h=500&fit=crop&q=80',
                5 => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1400&h=500&fit=crop&q=80',
                6 => 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=1400&h=500&fit=crop&q=80',
            ];
            $heroUrl = $heroImages[$kelas->order] ?? $heroImages[1];
        @endphp
        <div class="absolute inset-0 z-0">
            <img alt="{{ $kelas->name }}" class="w-full h-full object-cover" src="{{ $heroUrl }}"/>
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        <div class="relative z-10 pt-8 pb-20 px-4 lg:px-20">
            <div class="max-w-7xl mx-auto">
                {{-- Breadcrumb --}}
                <nav class="flex items-center gap-2 text-sm text-white mb-6 font-medium">
                    <a class="hover:text-amber-300 transition-colors flex items-center gap-1" href="{{ route('dashboard') }}">
                        <span class="material-symbols-outlined text-sm">home</span> Dashboard
                    </a>
                    <span class="material-symbols-outlined text-xs">chevron_right</span>
                    <span class="text-white font-bold">{{ $kelas->name }}</span>
                </nav>

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="bg-emerald-500 text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider">Modul {{ $kelas->order }}</span>
                            @if((isset($isPreview) && $isPreview) || (isset($allPosttestsPassed) && $allPosttestsPassed))
                                <a href="{{ isset($isPreview) && $isPreview ? route('preview.dashboard') : route('dashboard') }}" 
                                   class="inline-flex items-center gap-1 bg-white/20 hover:bg-white/30 text-white px-3 py-1 rounded font-bold transition-all text-[11px] backdrop-blur-sm border border-white/30">
                                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                                    Kembali ke Dashboard Utama
                                </a>
                            @endif
                        </div>
                        <h1 class="text-3xl lg:text-4xl font-extrabold tracking-tight text-white mb-3 drop-shadow-sm">
                            {{ $kelas->name }}
                        </h1>
                        <p class="text-white font-medium text-base lg:text-lg max-w-2xl leading-relaxed drop-shadow-md">
                            {{ $kelas->description ?? 'Selamat belajar dan tingkatkan kompetensi Anda di modul ini.' }}
                        </p>
                    </div>

                    {{-- Progress Glass Card --}}
                    <div class="lg:w-72 w-full flex-shrink-0">
                        <div class="glass-effect rounded-2xl p-5 border border-white/20 shadow-2xl">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-white drop-shadow-sm">Capaian Kursus</span>
                                    <p class="text-white font-bold text-sm mt-0.5 drop-shadow-sm">
                                        {{ ($progressPercent ?? 0) >= 100 ? 'Lengkap & Selesai' : 'Sedang Berjalan' }}
                                    </p>
                                </div>
                                <div class="flex items-center justify-center w-14 h-14 rounded-full border-4 {{ ($progressPercent ?? 0) >= 100 ? 'border-emerald-400/30 border-t-emerald-400' : 'border-white/20 border-t-white/60' }}">
                                    <span class="text-white font-black text-sm">{{ $progressPercent ?? 0 }}%</span>
                                </div>
                            </div>
                            <div class="w-full bg-white/10 rounded-full h-2 overflow-hidden shadow-inner">
                                <div class="bg-gradient-to-r from-[#00ff87] to-[#60efff] h-full rounded-full shadow-[0_0_15px_rgba(0,255,135,0.8)]" style="width: {{ $progressPercent ?? 0 }}%"></div>
                            </div>
                            @php
                                $totalMats = $chapters->sum(fn($c) => $c->materials->count());
                                $allClassMaterialIds = $chapters->flatMap->materials->pluck('id')->toArray();
                                $completedClassMats = array_intersect($allClassMaterialIds, $completedMaterialIds);
                                $completedMatsCount = count($completedClassMats);
                                $isAllMaterialsCompleted = ($totalMats > 0 && $completedMatsCount >= $totalMats);
                            @endphp
                            <div class="flex items-center gap-2 text-white mt-3 drop-shadow-sm font-bold">
                                <span class="material-symbols-outlined text-white text-base">{{ ($progressPercent ?? 0) >= 100 ? 'verified' : 'trending_up' }}</span>
                                <span class="text-xs">{{ $completedMatsCount }} dari {{ $totalMats }} materi selesai</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════ MAIN CONTENT ═══════════ --}}
    <main class="max-w-7xl mx-auto px-4 lg:px-20 -mt-8 pb-20 relative z-20">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-sm mb-6" role="alert">
                <div class="flex items-center gap-2"><span class="material-symbols-outlined">check_circle</span><p class="font-bold text-sm">{{ session('success') }}</p></div>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-sm mb-6" role="alert">
                <div class="flex items-center gap-2"><span class="material-symbols-outlined">error</span><p class="font-bold text-sm">{{ session('error') }}</p></div>
            </div>
        @endif
        @if(session('info'))
            <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded-lg shadow-sm mb-6" role="alert">
                <div class="flex items-center gap-2"><span class="material-symbols-outlined">info</span><p class="font-bold text-sm">{{ session('info') }}</p></div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Left: Curriculum --}}
            <div class="lg:col-span-8 space-y-4">

                {{-- ═══════════ PRE-TEST SECTION (Above Materials) ═══════════ --}}
                @php
                    $pretests = isset($quizzes) ? $quizzes->where('is_pretest', true) : collect();
                    $posttests = isset($quizzes) ? $quizzes->where('is_posttest', true) : collect();
                    $generalQuizzes = isset($quizzes) ? $quizzes->where('chapter_id', null)->where('is_pretest', false)->where('is_posttest', false) : collect();
                @endphp

                @if($pretests->count() > 0)
                    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl border border-indigo-200 p-5 shadow-sm">
                        <h3 class="font-bold text-indigo-900 mb-3 flex items-center gap-2 text-sm">
                            <span class="material-symbols-outlined text-indigo-500">assignment</span>
                            Pre-Test — Evaluasi Awal
                        </h3>
                        <p class="text-xs text-indigo-600 mb-4">Kerjakan pre-test terlebih dahulu sebelum mempelajari materi modul ini.</p>
                        <div class="space-y-3">
                            @foreach($pretests as $quiz)
                                @php
                                    $attempt = $quizAttempts[$quiz->id] ?? null;
                                    $isPassed = $attempt && ($attempt->passed || $attempt->score >= $quiz->passing_score);
                                @endphp
                                <a href="{{ route('quizzes.take', $quiz->id) }}"
                                   class="flex items-center gap-4 p-4 rounded-xl bg-white border {{ $isPassed ? 'border-primary/30 bg-primary/5' : 'border-indigo-200 hover:border-indigo-400' }} transition-all group shadow-sm">
                                    <div class="w-10 h-10 rounded-full {{ $isPassed ? 'bg-primary/10' : 'bg-indigo-100' }} flex items-center justify-center flex-shrink-0">
                                        @if($isPassed)
                                            <span class="material-symbols-outlined text-primary">verified</span>
                                        @else
                                            <span class="material-symbols-outlined text-indigo-500">edit_note</span>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-bold text-slate-800 truncate">{{ $quiz->title }}</p>
                                            @if($isPassed)
                                                <span class="bg-primary/20 text-primary text-[10px] px-2 py-0.5 rounded-full font-bold uppercase flex-shrink-0">Selesai</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5">
                                            ⏱️ {{ $quiz->time_limit ? $quiz->time_limit . ' Menit' : 'Bebas' }} · 📊 Passing: {{ $quiz->passing_score }}%
                                            @if($attempt && $quiz->show_score) · Skor: {{ $attempt->score }}@endif
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        @if(!$attempt)
                                            <span class="px-4 py-2 bg-indigo-600 text-white text-xs rounded-lg font-bold group-hover:bg-indigo-700 transition">Mulai Pre-test</span>
                                        @elseif(!$isPassed)
                                            <span class="px-3 py-1 bg-red-100 text-red-700 text-xs rounded-full font-bold">Ulangi</span>
                                        @else
                                            <span class="material-symbols-outlined text-primary">check_circle</span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- ═══════════ CHAPTER MATERIALS ═══════════ --}}
                @php
                    $isPretestPassed = true;
                    if(isset($isPreview) && $isPreview) {
                        $isPretestPassed = true; // Dosen bypasses pretest locks
                    } elseif($pretests->count() > 0) {
                        foreach($pretests as $q) {
                            $attempt = $quizAttempts[$q->id] ?? null;
                            $passed = $attempt && ($attempt->passed || $attempt->score >= $q->passing_score);
                            if(!$passed) {
                                $isPretestPassed = false;
                                break;
                            }
                        }
                    }
                @endphp

                @if($chapters->count() > 0)
                    @foreach($chapters->sortBy('order') as $chapter)
                    <div class="bg-white rounded-xl border border-primary/10 overflow-hidden shadow-sm" x-data="{ open: true }">
                        {{-- Chapter Header --}}
                        <button @click="open = !open" class="w-full bg-slate-50 px-5 py-4 flex items-center justify-between border-b border-primary/5 text-left hover:bg-slate-100 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-sm">
                                    {{ $loop->iteration }}
                                </div>
                                <h3 class="font-bold text-slate-800 text-sm">{{ $chapter->title }}</h3>
                                <span class="text-[10px] text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full font-medium">{{ $chapter->materials->count() }} Materi</span>
                            </div>
                            <span class="material-symbols-outlined text-primary transition-transform" :class="open ? '' : '-rotate-180'" style="transition: transform 0.2s">expand_less</span>
                        </button>

                        {{-- Materials --}}
                        <div x-show="open" x-transition x-collapse class="p-2 space-y-1">
                            @php
                                $sortedMaterials = $chapter->materials->sortBy('order')->values();
                            @endphp
                            @foreach($sortedMaterials as $index => $material)
                                @php 
                                    $isCompleted = (isset($isPreview) && $isPreview) ? false : in_array($material->id, $completedMaterialIds); 
                                    $prevCompleted = true;
                                    if ($index > 0 && !(isset($isPreview) && $isPreview)) {
                                        $prevCompleted = in_array($sortedMaterials[$index - 1]->id, $completedMaterialIds);
                                    }
                                    $isLocked = (isset($isPreview) && $isPreview) ? false : (!$isPretestPassed || !$prevCompleted);
                                @endphp
                                
                                @if($isLocked)
                                <div class="flex items-center gap-4 p-3 rounded-lg group bg-slate-50/50 cursor-not-allowed border border-slate-50 opacity-70">
                                    <div class="text-slate-300 flex-shrink-0">
                                        <span class="material-symbols-outlined text-xl">lock</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-slate-400 truncate">
                                            @if($material->type === 'video') Video:
                                            @elseif(Str::endsWith(strtolower($material->file_path ?? ''), '.pdf')) PDF:
                                            @endif
                                            {{ $material->title }}
                                        </p>
                                        <p class="text-[10px] text-slate-400">Terkunci (Selesaikan materi sebelumnya)</p>
                                    </div>
                                </div>
                                @else
                                <a href="{{ route('materials.show', ['chapterId' => $chapter->id, 'materialId' => $material->id]) }}"
                                   class="flex items-center gap-4 p-3 rounded-lg group transition-all cursor-pointer {{ $isCompleted ? 'hover:bg-slate-50' : 'hover:bg-slate-50' }}">
                                    <div class="text-primary flex-shrink-0">
                                        @if($isCompleted)
                                            <span class="material-symbols-outlined">check_circle</span>
                                        @else
                                            <span class="material-symbols-outlined text-slate-300">radio_button_unchecked</span>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-slate-700 group-hover:text-primary transition-colors truncate">
                                            @if($material->type === 'video') Video:
                                            @elseif(Str::endsWith(strtolower($material->file_path ?? ''), '.pdf')) PDF:
                                            @endif
                                            {{ $material->title }}
                                        </p>
                                        <p class="text-xs text-slate-400 capitalize">{{ str_replace('_', ' ', $material->type) }}</p>
                                    </div>
                                    <span class="material-symbols-outlined text-slate-300 group-hover:text-primary transition-colors text-xl flex-shrink-0">
                                        @if($material->type === 'video') play_circle
                                        @elseif(Str::endsWith(strtolower($material->file_path ?? ''), '.pdf')) description
                                        @else article
                                        @endif
                                    </span>
                                </a>
                                @endif
                            @endforeach

                            {{-- Chapter Quizzes (non-pretest, non-posttest only) --}}
                            @foreach($chapter->quizzes->where('is_pretest', false)->where('is_posttest', false) as $quiz)
                                @php
                                    $attempt = $quizAttempts[$quiz->id] ?? null;
                                    $isPassed = $attempt && ($attempt->passed || $attempt->score >= $quiz->passing_score);
                                @endphp
                                <a href="{{ route('quizzes.take', $quiz->id) }}"
                                   class="flex items-center gap-4 p-3 rounded-lg group transition-all {{ $isPassed ? 'bg-primary/5 border border-primary/10' : 'hover:bg-amber-50' }}">
                                    <div class="flex-shrink-0">
                                        @if($isPassed)
                                            <span class="material-symbols-outlined text-primary">verified</span>
                                        @else
                                            <span class="material-symbols-outlined text-amber-500">quiz</span>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-bold text-slate-800 truncate">Kuis: {{ $quiz->title }}</p>
                                            @if($isPassed)
                                                <span class="bg-primary/20 text-primary text-[10px] px-2 py-0.5 rounded-full font-bold uppercase flex-shrink-0">Lulus</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500">
                                            @if($attempt && $quiz->show_score) Skor: {{ $attempt->score }}
                                            @elseif($attempt) Status: {{ $isPassed ? 'Lulus' : 'Selesai' }}
                                            @else Uji Pemahaman
                                            @endif
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        @if(!$attempt)
                                            <span class="px-3 py-1 bg-amber-100 text-amber-800 text-xs rounded-full font-bold">Mulai</span>
                                        @elseif(!$isPassed)
                                            <span class="px-3 py-1 bg-red-100 text-red-700 text-xs rounded-full font-bold">Ulangi</span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="bg-white p-12 rounded-xl text-center border border-dashed border-slate-300">
                        <span class="material-symbols-outlined text-5xl text-slate-300 mb-3 block">menu_book</span>
                        <h3 class="text-lg font-bold text-slate-700">Belum ada materi</h3>
                        <p class="text-slate-500 text-sm">Dosen belum mengunggah materi untuk modul ini.</p>
                    </div>
                @endif

                {{-- ═══════════ GENERAL QUIZZES (non pre/post) ═══════════ --}}
                @if($generalQuizzes->count() > 0)
                    <div class="bg-white rounded-xl shadow-sm border border-primary/10 p-5">
                        <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2 text-sm">
                            <span class="material-symbols-outlined text-amber-500">quiz</span>
                            Kuis & Evaluasi Umum
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($generalQuizzes as $quiz)
                                @php
                                    $attempt = $quizAttempts[$quiz->id] ?? null;
                                    $isPassed = $attempt && ($attempt->passed || $attempt->score >= $quiz->passing_score);
                                @endphp
                                <a href="{{ route('quizzes.take', $quiz->id) }}"
                                   class="border border-slate-200 rounded-xl p-4 hover:shadow-md transition flex flex-col justify-between group {{ $isPassed ? 'bg-primary/5 border-primary/20' : '' }}">
                                    <div>
                                        <div class="flex justify-between items-start mb-2">
                                            <h4 class="font-semibold text-sm text-slate-800 group-hover:text-primary truncate">{{ $quiz->title }}</h4>
                                            @if($isPassed)
                                                <span class="text-[10px] bg-primary/20 text-primary px-2 py-0.5 rounded-full font-bold flex-shrink-0 ml-2">Lulus</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-slate-500 space-y-1">
                                            <p>⏱️ {{ $quiz->time_limit ? $quiz->time_limit . ' Menit' : 'Bebas' }}</p>
                                            <p>📊 Passing: {{ $quiz->passing_score }}%</p>
                                        </div>
                                    </div>
                                    <div class="mt-3 pt-3 border-t border-slate-100 flex justify-between items-center">
                                        @if($attempt)
                                            <span class="text-xs font-bold {{ $isPassed ? 'text-primary' : 'text-slate-500' }}">
                                                {{ $quiz->show_score ? 'Skor: ' . $attempt->score : ($isPassed ? 'Terverifikasi' : 'Selesai') }}
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">Belum dikerjakan</span>
                                        @endif
                                        <span class="text-primary text-xs font-bold group-hover:translate-x-1 transition-transform inline-flex items-center gap-1">
                                            Buka <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- ═══════════ POST-TEST SECTION (Below Materials) ═══════════ --}}
                @if($posttests->count() > 0)
                    <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl border border-amber-200 p-5 shadow-sm">
                        <h3 class="font-bold text-amber-900 mb-3 flex items-center gap-2 text-sm">
                            <span class="material-symbols-outlined text-amber-600">fact_check</span>
                            Post-Test — Evaluasi Akhir
                        </h3>
                        <p class="text-xs text-amber-700 mb-4">Kerjakan post-test setelah mempelajari semua materi untuk membuka modul selanjutnya.</p>
                        <div class="space-y-3">
                            @foreach($posttests as $quiz)
                                @php
                                    $attempt = $quizAttempts[$quiz->id] ?? null;
                                    $isPassed = $attempt && ($attempt->passed || $attempt->score >= $quiz->passing_score);
                                    $isLocked = (isset($isPreview) && $isPreview) ? false : (!isset($isAllMaterialsCompleted) || !$isAllMaterialsCompleted);
                                @endphp
                                
                                @if($isLocked && !$isPassed)
                                <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200 cursor-not-allowed opacity-75 transition-all shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center flex-shrink-0">
                                        <span class="material-symbols-outlined text-slate-400">lock</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-bold text-slate-500 truncate">{{ $quiz->title }}</p>
                                        </div>
                                        <p class="text-xs text-slate-400 mt-0.5">
                                            Terkunci (Selesaikan semua materi modul ini terlebih dahulu)
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <span class="px-3 py-1 bg-slate-200 text-slate-500 text-xs rounded-full font-bold">Terkunci</span>
                                    </div>
                                </div>
                                @else
                                <a href="{{ route('quizzes.take', $quiz->id) }}"
                                   class="flex items-center gap-4 p-4 rounded-xl bg-white border {{ $isPassed ? 'border-primary/30 bg-primary/5' : 'border-amber-200 hover:border-amber-400' }} transition-all group shadow-sm">
                                    <div class="w-10 h-10 rounded-full {{ $isPassed ? 'bg-primary/10' : 'bg-amber-100' }} flex items-center justify-center flex-shrink-0">
                                        @if($isPassed)
                                            <span class="material-symbols-outlined text-primary">verified</span>
                                        @else
                                            <span class="material-symbols-outlined text-amber-600">grading</span>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-bold text-slate-800 truncate">{{ $quiz->title }}</p>
                                            @if($isPassed)
                                                <span class="bg-primary/20 text-primary text-[10px] px-2 py-0.5 rounded-full font-bold uppercase flex-shrink-0">Lulus</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5">
                                            ⏱️ {{ $quiz->time_limit ? $quiz->time_limit . ' Menit' : 'Bebas' }} · 📊 Passing: {{ $quiz->passing_score }}%
                                            @if($attempt && $quiz->show_score) · Skor: {{ $attempt->score }}@endif
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        @if(!$attempt)
                                            <span class="px-4 py-2 bg-amber-500 text-white text-xs rounded-lg font-bold group-hover:bg-amber-600 transition">Mulai Post-test</span>
                                        @elseif(!$isPassed)
                                            <span class="px-3 py-1 bg-red-100 text-red-700 text-xs rounded-full font-bold">Ulangi</span>
                                        @else
                                            <span class="material-symbols-outlined text-primary">check_circle</span>
                                        @endif
                                    </div>
                                </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right Sidebar --}}
            <div class="lg:col-span-4 space-y-6">

                {{-- Certificate Card --}}
                @if(isset($certificates) && $certificates->count() > 0)
                    <div class="bg-gradient-to-br from-emerald-500 via-emerald-600 to-green-700 rounded-2xl p-6 text-slate-800 shadow-xl relative overflow-hidden group">
                        <div class="absolute -right-8 -bottom-8 opacity-20 group-hover:scale-110 transition-transform duration-500">
                            <span class="material-symbols-outlined text-[120px] text-white">workspace_premium</span>
                        </div>
                        <div class="relative z-10">
                            <div class="flex items-start justify-between mb-6">
                                <div class="bg-white/90 p-2 rounded-xl backdrop-blur-md shadow-sm">
                                    <span class="material-symbols-outlined text-3xl text-amber-600">trophy</span>
                                </div>
                                <span class="text-[10px] font-bold uppercase tracking-widest bg-white/90 text-primary px-2 py-1 rounded shadow-sm">Sertifikat</span>
                            </div>
                            <h3 class="text-xl font-black mb-1 text-white drop-shadow-md">Klaim Sertifikat ✨</h3>
                            <p class="text-white font-medium text-sm mb-5 leading-relaxed drop-shadow">Selamat! Anda telah menguasai modul ini. Sertifikat resmi kini tersedia. 🎉</p>
                            @foreach($certificates as $cert)
                                <a href="{{ route('certificates.download', $cert->id) }}" target="_blank"
                                   class="w-full bg-white text-primary font-bold py-3 rounded-xl shadow-lg hover:bg-slate-50 transition-all flex items-center justify-center gap-2 text-sm border-b-4 border-slate-200 hover:border-slate-300">
                                    Unduh Sekarang <span class="material-symbols-outlined text-lg">download</span>
                                </a>
                                <p class="text-[10px] text-white font-medium mt-3 text-center drop-shadow-sm">Terbit: {{ $cert->issued_at->format('d M Y') }}</p>
                            @endforeach
                        </div>
                    </div>
                @elseif(isset($isEligibleForCertificate) && $isEligibleForCertificate)
                    <div class="bg-gradient-to-br from-emerald-500 via-emerald-600 to-green-700 rounded-2xl p-6 shadow-xl relative overflow-hidden">
                        <div class="relative z-10 text-center">
                            <span class="text-5xl mb-3 block drop-shadow-md">🎉</span>
                            <h3 class="text-lg font-black mb-1 text-white drop-shadow-md">Anda Memenuhi Syarat!</h3>
                            <p class="text-white font-medium text-sm mb-5 drop-shadow">Semua materi dan kuis telah diselesaikan.</p>
                            <form action="{{ route('certificates.claim', $kelas->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-white text-primary font-bold py-3 rounded-xl shadow-lg hover:bg-slate-50 transition-all flex items-center justify-center gap-2 text-sm border-b-4 border-slate-200 hover:border-slate-300">
                                    🙌 Klaim Sertifikat Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                {{-- Stats Card --}}
                <div class="bg-white rounded-2xl border border-primary/10 p-5 shadow-sm">
                    <h4 class="font-bold text-slate-800 mb-4 flex items-center gap-2 text-sm">
                        <span class="material-symbols-outlined text-primary">analytics</span>
                        Statistik Belajar
                    </h4>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-blue-500 text-xl">menu_book</span>
                                <span class="text-sm font-medium text-slate-600">Total Bab</span>
                            </div>
                            <span class="font-bold text-slate-800">{{ $chapters->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary text-xl">description</span>
                                <span class="text-sm font-medium text-slate-600">Materi Selesai</span>
                            </div>
                            <span class="font-bold text-slate-800">{{ $completedMatsCount }} / {{ $totalMats }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-amber-500 text-xl">star</span>
                                <span class="text-sm font-medium text-slate-600">Progress</span>
                            </div>
                            <span class="font-bold text-slate-800">{{ $progressPercent ?? 0 }}%</span>
                        </div>
                    </div>
                </div>

                {{-- Missing Requirements --}}
                @if(!isset($certificates) || $certificates->count() === 0)
                    @if(!isset($isEligibleForCertificate) || !$isEligibleForCertificate)
                        <div class="bg-white rounded-2xl border border-primary/10 p-5 shadow-sm">
                            <h4 class="font-bold text-slate-800 mb-3 flex items-center gap-2 text-sm">
                                <span class="material-symbols-outlined text-primary">workspace_premium</span>
                                Sertifikat
                            </h4>
                            <div class="space-y-3">
                                <div class="bg-slate-50 rounded-lg p-3">
                                    <div class="flex justify-between text-xs font-bold text-slate-500 mb-1">
                                        <span>Progres Anda</span>
                                        <span class="{{ ($progressPercent ?? 0) > 50 ? 'text-primary' : 'text-slate-700' }}">{{ $progressPercent ?? 0 }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden shadow-inner">
                                        <div class="bg-gradient-to-r from-[#00ff87] to-[#60efff] h-1.5 rounded-full shadow-[0_0_10px_rgba(0,255,135,0.6)]" style="width: {{ $progressPercent ?? 0 }}%"></div>
                                    </div>
                                </div>

                                @if(isset($missingRequirements) && count($missingRequirements) > 0)
                                    <div class="bg-red-50 p-3 rounded-lg border border-red-100">
                                        <p class="text-xs font-bold text-red-700 mb-2 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-sm">warning</span> Belum Selesai:
                                        </p>
                                        <ul class="space-y-1">
                                            @foreach(array_slice($missingRequirements, 0, 3) as $req)
                                                <li class="text-xs text-red-600 flex items-start gap-1">
                                                    <span>•</span>
                                                    <span class="line-clamp-1">{{ str_replace(['Materi belum selesai: ', 'Kuis belum lulus: '], '', $req) }}</span>
                                                </li>
                                            @endforeach
                                            @if(count($missingRequirements) > 3)
                                                <li class="text-[10px] text-red-400 italic pl-3">+ {{ count($missingRequirements) - 3 }} lainnya...</li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif

                                <button disabled class="w-full bg-slate-100 text-slate-400 text-xs font-bold py-3 rounded-lg cursor-not-allowed border border-slate-200 flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-sm">lock</span> Sertifikat Terkunci
                                </button>
                            </div>
                        </div>
                    @endif
                @endif

                {{-- Help Card --}}
                <div class="bg-primary/5 rounded-2xl p-5 border border-dashed border-primary/30">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-2xl flex-shrink-0">lightbulb</span>
                        <div>
                            <h5 class="font-bold text-slate-800 text-sm mb-1">Butuh Bantuan?</h5>
                            <p class="text-xs text-slate-500 leading-relaxed mb-2">Jika Anda mengalami kendala, hubungi dosen atau tim dukungan.</p>
                            <a class="text-primary text-xs font-bold hover:underline flex items-center gap-1" href="{{ route('dashboard') }}">
                                Kembali ke Dashboard <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

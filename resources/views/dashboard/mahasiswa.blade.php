@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@push('styles')
<style>
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24 }
    @keyframes carousel {
        0%, 28%   { transform: translateX(0); }
        33%, 61%  { transform: translateX(-33.333%); }
        66%, 94%  { transform: translateX(-66.666%); }
        100%      { transform: translateX(0); }
    }
    .carousel-track {
        display: flex;
        width: 300%;
        animation: carousel 18s infinite ease-in-out;
    }
    .carousel-track:hover { animation-play-state: paused; }
    .carousel-item {
        width: 33.333%;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
@php $isDosenPreview = $isDosenPreview ?? false; @endphp

{{-- Dosen Preview Banner --}}
@if($isDosenPreview)
<div class="bg-amber-500 text-white px-6 py-3 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">visibility</span>
        <span class="font-bold text-sm">Mode Preview Dosen — Anda melihat tampilan mahasiswa. Semua materi tidak terkunci.</span>
    </div>
    <a href="{{ route('dashboard') }}" class="bg-white text-amber-700 px-4 py-1.5 rounded-lg text-xs font-bold hover:bg-amber-50 transition">← Kembali ke Dashboard Dosen</a>
</div>
@endif

<main class="w-full flex-1">

    {{-- ═══════════ FULL-WIDTH BANNER CAROUSEL ═══════════ --}}
    <section class="relative group overflow-hidden h-[280px] lg:h-[320px] bg-slate-900">
        <style>
            @keyframes dynamicCarousel {
                @foreach($banners as $index => $banner)
                    {{ ($index / max(1, count($banners))) * 100 }}%, {{ (($index + 1) / max(1, count($banners))) * 100 - 5 }}% {
                        transform: translateX(-{{ $index * (100 / max(1, count($banners))) }}%);
                    }
                @endforeach
                100% {
                    transform: translateX(0%);
                }
            }
            .dynamic-carousel-track {
                display: flex;
                width: {{ max(100, count($banners)*100) }}%;
                animation: dynamicCarousel {{ max(1, count($banners))*6 }}s infinite ease-in-out;
            }
            .dynamic-carousel-item {
                width: {{ 100/max(1, count($banners)) }}%;
                flex-shrink: 0;
            }
        </style>

        <div class="dynamic-carousel-track h-full">
            @if($banners->count() > 0)
                @foreach($banners as $banner)
                <div class="dynamic-carousel-item relative h-full">
                    <img alt="{{ $banner->title ?: 'Banner' }}" class="absolute inset-0 w-full h-full object-cover opacity-60" src="{{ Storage::url($banner->image_path) }}"/>
                    @if($banner->title || $banner->description)
                    <div class="absolute inset-0 bg-gradient-to-r from-primary-dark/90 via-primary-dark/40 to-transparent p-8 lg:p-14 flex flex-col justify-center">
                        <span class="inline-block px-3 py-1 bg-primary/20 text-primary-light border border-primary/30 text-[10px] font-bold uppercase tracking-[0.2em] rounded-full w-fit mb-3">Informasi Terbaru</span>
                        @if($banner->title)
                            <h3 class="text-2xl lg:text-3xl font-extrabold text-white leading-tight max-w-lg">{{ $banner->title }}</h3>
                        @endif
                        @if($banner->description)
                            <p class="text-slate-200 mt-3 max-w-md text-sm leading-relaxed hidden sm:block">{{ $banner->description }}</p>
                        @endif
                        @if($banner->url)
                            <a href="{{ $banner->url }}" target="_blank" class="mt-6 px-6 py-2.5 bg-white text-primary-dark font-bold text-sm rounded-lg hover:bg-slate-100 transition-all w-fit flex items-center gap-2">
                                Lihat Selengkapnya <span class="material-symbols-outlined text-sm">open_in_new</span>
                            </a>
                        @endif
                    </div>
                    @endif
                </div>
                @endforeach
            @else
                <div class="dynamic-carousel-item relative h-full" style="width: 100%;">
                    <div class="absolute inset-0 bg-slate-800 flex items-center justify-center">
                        <p class="text-slate-400">Belum ada banner aktif.</p>
                    </div>
                </div>
            @endif
        </div>
        <div class="absolute bottom-5 left-8 lg:left-14 flex gap-2">
            <div class="h-1.5 w-8 rounded-full bg-white"></div>
            <div class="h-1.5 w-2 rounded-full bg-white/40"></div>
            <div class="h-1.5 w-2 rounded-full bg-white/40"></div>
        </div>
    </section>

    {{-- ═══════════ MAIN CONTENT AREA ═══════════ --}}
    <div class="mx-auto max-w-7xl px-4 lg:px-6 py-8 space-y-8">

        {{-- ── Welcome + Stats Row ── --}}
        <section class="grid grid-cols-1 lg:grid-cols-5 gap-5">
            {{-- Welcome Card --}}
            <div class="lg:col-span-1 bg-white rounded-2xl p-5 border border-slate-100 shadow-sm relative overflow-hidden flex flex-col justify-center">
                <div class="absolute right-0 top-0 w-24 h-24 bg-primary/10 rounded-full blur-3xl -mr-8 -mt-8"></div>
                <div class="relative z-10">
                    <h2 class="text-xl font-bold text-slate-900">Halo, {{ explode(' ', auth()->user()->name)[0] }} 👋</h2>
                    <p class="text-slate-500 text-xs mt-1">Portal Ekonomi Hijau & Literasi Keuangan</p>
                </div>
            </div>
            {{-- Stat Cards --}}
            <div class="lg:col-span-4 grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-xl">school</span>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900 leading-none">{{ $activeClassesCount }}</p>
                        <p class="text-[11px] text-slate-500 font-medium mt-1">Modul Aktif</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-xl">verified</span>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900 leading-none">{{ $completedMaterialsCount }}</p>
                        <p class="text-[11px] text-slate-500 font-medium mt-1">Materi Selesai</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-xl">star</span>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900 leading-none">{{ number_format($myPoints) }}</p>
                        <p class="text-[11px] text-slate-500 font-medium mt-1">Total Poin</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-xl">leaderboard</span>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-900 leading-none">#{{ $myRank ?? '-' }}</p>
                        <p class="text-[11px] text-slate-500 font-medium mt-1">Peringkat</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ── Module Cards + Sidebar ── --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            {{-- Module Grid (takes 8 cols) --}}
            <section class="lg:col-span-8">
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">menu_book</span>
                        Modul Pembelajaran
                    </h3>
                </div>

                @if($enrolledClasses->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                        @foreach($enrolledClasses as $class)
                        @php
                            $isLocked = in_array($class->id, $lockedModuleIds);
                        @endphp
                        <div class="group flex flex-col overflow-hidden rounded-2xl {{ $isLocked ? 'bg-gray-200 opacity-60 cursor-not-allowed' : 'bg-white hover:border-primary/50 hover:shadow-lg' }} border border-slate-100 transition-all shadow-sm relative">
                            {{-- Lock Overlay --}}
                            @if($isLocked)
                            <div class="absolute inset-0 bg-slate-900/40 z-30 flex items-center justify-center rounded-2xl backdrop-blur-[1px]">
                                <div class="flex flex-col items-center gap-2 text-white">
                                    <span class="material-symbols-outlined text-4xl">lock</span>
                                    <span class="text-xs font-bold uppercase tracking-wider">Selesaikan Post-test Sebelumnya</span>
                                </div>
                            </div>
                            @endif

                            @php
                                $banners = [
                                    1 => 'https://images.unsplash.com/photo-1497436072909-60f360e1d4b1?w=600&h=300&fit=crop&q=80',
                                    2 => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=600&h=300&fit=crop&q=80',
                                    3 => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=600&h=300&fit=crop&q=80',
                                    4 => 'https://images.unsplash.com/photo-1579532536935-619928decd08?w=600&h=300&fit=crop&q=80',
                                    5 => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=300&fit=crop&q=80',
                                    6 => 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=600&h=300&fit=crop&q=80',
                                ];
                                $bannerUrl = $class->cover_image ? Storage::url($class->cover_image) : ($banners[$class->order] ?? $banners[1]);
                            @endphp
                            <div class="h-32 w-full overflow-hidden relative {{ $isLocked ? '' : 'group-hover:brightness-110' }} transition-all duration-300">
                                <img src="{{ $bannerUrl }}" alt="Modul {{ $class->order }}" class="absolute inset-0 w-full h-full object-cover {{ $isLocked ? 'grayscale' : 'transform group-hover:scale-105' }} transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent z-10"></div>
                                <div class="absolute bottom-3 left-3 z-20">
                                    <span class="{{ $isLocked ? 'bg-gray-500/90' : 'bg-primary/90' }} backdrop-blur-md px-2 py-1 rounded text-[9px] font-extrabold uppercase tracking-widest text-white border border-white/20 shadow-sm">
                                        Modul {{ $class->order }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-4 flex flex-col flex-1 {{ $isLocked ? 'bg-gray-700' : 'bg-slate-900' }} border-t border-slate-800 rounded-b-xl">
                                <h4 class="text-sm font-bold {{ $isLocked ? 'text-gray-400' : 'text-white group-hover:text-amber-300' }} leading-tight mb-1.5 transition-colors line-clamp-2">{{ $class->name }}</h4>
                                <p class="text-xs {{ $isLocked ? 'text-gray-500' : 'text-slate-300' }} line-clamp-2 mb-3">{{ $class->description ?? 'Deskripsi modul tidak tersedia.' }}</p>

                                <div class="mt-auto flex flex-col gap-2">
                                    <div class="flex items-center justify-between text-[11px] {{ $isLocked ? 'text-gray-500' : 'text-white' }} font-bold">
                                        <span class="{{ $isLocked ? 'text-gray-500' : 'text-[#00ff87]' }}">{{ $class->progress_percentage ?? 0 }}%</span>
                                        <span class="flex items-center"><span class="material-symbols-outlined text-[0.85rem] mr-0.5">description</span>{{ $class->materials_count ?? 0 }} Materi</span>
                                    </div>
                                    <div class="w-full {{ $isLocked ? 'bg-gray-600' : 'bg-slate-800' }} rounded-full h-1.5 overflow-hidden shadow-inner">
                                        <div class="{{ $isLocked ? 'bg-gray-500' : 'bg-gradient-to-r from-[#00ff87] to-[#60efff] shadow-[0_0_10px_rgba(0,255,135,0.6)]' }} h-1.5 rounded-full transition-all duration-1000" style="width: {{ $class->progress_percentage ?? 0 }}%"></div>
                                    </div>
                                    @if($isLocked)
                                        <span class="mt-1 text-gray-500 text-xs font-bold flex items-center justify-end w-max ml-auto">
                                            <span class="material-symbols-outlined text-[0.85rem] mr-0.5">lock</span> Terkunci
                                        </span>
                                    @else
                                        @if($isDosenPreview)
                                            <a href="{{ route('dosen.classes.preview', $class->id) }}" class="mt-1 text-primary text-xs font-bold hover:text-emerald-400 flex items-center justify-end transition-colors w-max ml-auto group-hover:translate-x-1">
                                                Mulai Belajar <span class="material-symbols-outlined text-[0.85rem] ml-0.5">arrow_forward</span>
                                            </a>
                                        @else
                                            <a href="{{ route('mahasiswa.classes.show', $class->id) }}" class="mt-1 text-primary text-xs font-bold hover:text-emerald-400 flex items-center justify-end transition-colors w-max ml-auto group-hover:translate-x-1">
                                                Mulai Belajar <span class="material-symbols-outlined text-[0.85rem] ml-0.5">arrow_forward</span>
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white rounded-2xl p-10 text-center border border-dashed border-slate-300">
                        <span class="material-symbols-outlined text-6xl text-slate-300 mb-4">search_off</span>
                        <h4 class="text-lg font-bold text-slate-700">Belum ada modul</h4>
                        <p class="text-slate-500 mb-6 text-sm">Anda belum terdaftar di modul manapun.</p>
                        <a href="{{ route('public.classes.index') }}" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-2.5 rounded-lg font-bold hover:bg-primary-dark transition text-sm">
                            <span class="material-symbols-outlined text-sm">search</span> Jelajahi Modul
                        </a>
                    </div>
                @endif
            </section>

            {{-- Right Sidebar (takes 4 cols) --}}
            <aside class="lg:col-span-4 space-y-6">
                {{-- Certificate Status Card --}}
                <section class="rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 p-6 border border-amber-200 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-amber-200 rounded-full opacity-30 -mr-12 -mt-12 blur-2xl"></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-11 h-11 bg-white rounded-xl flex items-center justify-center shadow-sm flex-shrink-0">
                                <span class="material-symbols-outlined text-amber-600">workspace_premium</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-amber-900 text-base">Sertifikat</h3>
                                <p class="text-[10px] text-amber-700/70 font-medium">Literasi Keuangan Berkelanjutan</p>
                            </div>
                        </div>

                        @if($globalCertificate)
                            {{-- Already claimed --}}
                            <div class="bg-white rounded-xl p-4 border border-green-200 mb-3">
                                <div class="flex items-center gap-2 text-green-700 mb-2">
                                    <span class="material-symbols-outlined text-lg">verified</span>
                                    <span class="text-sm font-bold">Sertifikat Terbit!</span>
                                </div>
                                <p class="text-xs text-slate-500 mb-1">No: {{ $globalCertificate->certificate_number }}</p>
                                <p class="text-xs text-slate-400">Tanggal: {{ $globalCertificate->issued_at->format('d M Y') }}</p>
                            </div>
                            <a href="{{ route('certificates.global.download', $globalCertificate->id) }}" target="_blank"
                               class="inline-flex w-full justify-center bg-amber-600 text-white text-xs font-bold px-4 py-2.5 rounded-xl hover:bg-amber-700 transition shadow-lg shadow-amber-500/20 items-center gap-2">
                                <span class="material-symbols-outlined text-sm">download</span>
                                Lihat & Cetak Sertifikat
                            </a>
                        @elseif($allPosttestsPassed)
                            {{-- Eligible to claim --}}
                            <div class="bg-white/80 rounded-xl p-3 border border-green-200 mb-3">
                                <p class="text-xs text-green-700 font-bold flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">check_circle</span>
                                    Semua modul selesai! Anda berhak mendapatkan sertifikat.
                                </p>
                            </div>
                            <form action="{{ route('certificates.global.claim') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="inline-flex w-full justify-center bg-amber-600 text-white text-xs font-bold px-4 py-2.5 rounded-xl hover:bg-amber-700 transition shadow-lg shadow-amber-500/20 items-center gap-2">
                                    <span class="material-symbols-outlined text-sm">workspace_premium</span>
                                    Klaim Sertifikat Sekarang
                                </button>
                            </form>
                        @else
                            {{-- Not yet eligible - show missing modules --}}
                            <p class="text-[11px] text-amber-800/70 mb-3">Selesaikan semua modul untuk mendapat sertifikat:</p>
                            <div class="space-y-1.5 max-h-[180px] overflow-y-auto pr-1">
                                @foreach($missingModules as $missing)
                                <div class="flex items-center gap-2 bg-white/60 rounded-lg px-3 py-2 border border-amber-100">
                                    <span class="material-symbols-outlined text-red-400 text-sm">cancel</span>
                                    <span class="text-[11px] text-slate-600 truncate flex-1">Modul {{ $missing->order }}: {{ $missing->name }}</span>
                                </div>
                                @endforeach
                            </div>
                            <p class="text-[10px] text-amber-700/50 mt-3 italic">Lulus post-test di setiap modul untuk membuka sertifikat.</p>
                        @endif
                    </div>
                </section>

                {{-- Leaderboard --}}
                <section class="rounded-2xl bg-gradient-to-br from-slate-900 to-background-dark p-6 text-white relative overflow-hidden">
                    <div class="absolute bottom-0 right-0 w-32 h-32 bg-primary/20 rounded-full blur-3xl translate-x-8 translate-y-8"></div>
                    <div class="relative z-10">
                        <div class="mb-5">
                            <h3 class="text-[10px] font-bold uppercase tracking-[0.2em] text-primary">Peringkat Literasi</h3>
                            <p class="text-base font-bold mt-1">Top 5 Mahasiswa Teraktif</p>
                        </div>
                        <div class="space-y-3">
                            @forelse($topFive as $idx => $student)
                                <div class="flex items-center justify-between {{ $student->id === auth()->id() ? 'bg-white/10 p-2.5 rounded-xl ring-1 ring-primary/50' : 'opacity-80' }}">
                                    <div class="flex items-center gap-2.5">
                                        <span class="text-[11px] font-bold {{ $idx === 0 ? 'text-yellow-400' : ($idx === 1 ? 'text-slate-300' : ($idx === 2 ? 'text-amber-500' : 'text-slate-400')) }} w-5 text-center">
                                            {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div class="h-8 w-8 rounded-full {{ $idx === 0 ? 'bg-yellow-500/20 text-yellow-400 ring-2 ring-yellow-500/50' : 'bg-slate-700 text-slate-300' }} flex items-center justify-center font-bold text-xs">
                                            {{ substr($student->name, 0, 1) }}
                                        </div>
                                        <span class="text-xs font-medium truncate max-w-[110px]" title="{{ $student->name }}">{{ $student->name }}</span>
                                        @if($student->id === auth()->id())
                                            <span class="bg-primary text-[8px] px-1.5 py-0.5 rounded text-white font-bold">Anda</span>
                                        @endif
                                    </div>
                                    <span class="text-[11px] font-bold text-primary">{{ number_format($student->total_points) }} pt</span>
                                </div>
                            @empty
                                <p class="text-sm text-slate-400 text-center">Belum ada data.</p>
                            @endforelse

                            @if($myRank && $myRank > 5)
                                <div class="pt-2 border-t border-white/10"></div>
                                <div class="flex items-center justify-between bg-white/10 p-2.5 rounded-xl ring-1 ring-primary/50 backdrop-blur-sm">
                                    <div class="flex items-center gap-2.5">
                                        <span class="text-[11px] font-bold text-primary w-5 text-center">{{ str_pad($myRank, 2, '0', STR_PAD_LEFT) }}</span>
                                        <div class="h-8 w-8 rounded-full bg-primary/20 ring-2 ring-primary flex items-center justify-center font-bold text-primary-light text-xs">
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        </div>
                                        <span class="text-xs font-bold">{{ explode(' ', auth()->user()->name)[0] }}</span>
                                        <span class="bg-primary text-[8px] px-1.5 py-0.5 rounded text-white font-bold">Anda</span>
                                    </div>
                                    <span class="text-[11px] font-extrabold text-primary">{{ number_format($myPoints) }} pt</span>
                                </div>
                            @endif
                        </div>
                        <a href="{{ route('leaderboard') }}" class="mt-5 block text-center text-[11px] font-bold text-primary hover:underline">Lihat Semua Peringkat →</a>
                    </div>
                </section>

                {{-- Pending Notifications --}}
                @if($pendingClasses->count() > 0)
                <section class="rounded-2xl bg-amber-50 border border-amber-200 p-5 shadow-sm">
                    <h3 class="flex items-center gap-2 text-sm font-bold text-amber-900 mb-3">
                        <span class="material-symbols-outlined text-amber-600 text-xl">pending_actions</span>
                        Menunggu Persetujuan
                    </h3>
                    <div class="space-y-2">
                        @foreach($pendingClasses as $pClass)
                            <div class="bg-white rounded-xl p-3 border border-amber-100 flex items-center justify-between gap-2">
                                <p class="font-bold text-slate-800 text-xs leading-tight truncate">{{ $pClass->name }}</p>
                                <span class="bg-amber-100 text-amber-700 text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded flex-shrink-0">Pending</span>
                            </div>
                        @endforeach
                    </div>
                </section>
                @endif
            </aside>
        </div>

        {{-- ═══════════ SIMULASI KEUANGAN (Below Modules) ═══════════ --}}
        <section class="rounded-2xl bg-gradient-to-r from-blue-50 to-indigo-50 border-blue-200 border p-6 shadow-sm relative overflow-hidden group">
            <div class="relative z-10 flex items-center gap-6">
                <div class="w-14 h-14 bg-white text-blue-500 rounded-2xl flex items-center justify-center shadow-sm flex-shrink-0">
                    <span class="material-symbols-outlined text-2xl">sports_esports</span>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-blue-900 text-lg mb-1">Simulasi Keuangan</h3>
                    <p class="text-blue-700/80 text-xs leading-relaxed">Praktikkan teori investasi, perencanaan anggaran, dan hitung jejak karbon secara interaktif.</p>
                </div>
                <a href="{{ route('simulations.index') }}" class="px-6 py-3 bg-blue-600 text-white text-sm font-bold rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-500/30 flex-shrink-0 flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">play_arrow</span> Mulai Simulasi
                </a>
            </div>
        </section>

    </div>
</main>
@endsection
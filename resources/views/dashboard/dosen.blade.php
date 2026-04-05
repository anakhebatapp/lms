@extends('layouts.app')

@section('title', 'Dashboard Dosen')

@section('content')
    <div class="max-w-7xl mx-auto space-y-8">

        <!-- Welcome Section -->
        <section class="flex flex-col md:flex-row md:items-center justify-between gap-6 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm relative overflow-hidden">
            <div class="absolute right-0 top-0 w-32 h-32 bg-primary/10 rounded-full blur-3xl -mr-10 -mt-10"></div>
            <div class="space-y-1 relative z-10 flex-1">
                <h2 class="text-2xl font-bold text-slate-900">Selamat Datang, {{ auth()->user()->name }} 👋</h2>
                <div class="flex items-center gap-4 mt-1">
                    <p class="text-slate-500 text-sm">Berikut adalah ringkasan aktivitas modul yang Anda ampu hari ini.</p>
                    <a href="{{ route('dosen.preview.dashboard') }}" class="text-xs font-bold bg-amber-100 text-amber-700 px-3 py-1.5 rounded flex items-center gap-1 hover:bg-amber-200 transition">
                        <span class="material-symbols-outlined text-[1rem]">visibility</span>
                        Mode Preview Mahasiswa
                    </a>
                </div>
            </div>
            <div class="text-sm font-semibold text-primary bg-primary/10 px-4 py-2 rounded-lg shadow-sm border border-primary/20 relative z-10">
                {{ now()->isoFormat('dddd, D MMMM Y') }}
            </div>
        </section>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Total Classes -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center space-x-4">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-2xl">
                    📚
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Modul</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalClasses }}</p>
                </div>
            </div>

            <!-- Total Students -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center space-x-4">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center text-2xl">
                    👨‍🎓
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Mahasiswa</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalStudents }}</p>
                </div>
            </div>

            <!-- Avg Score -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center space-x-4">
                <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-2xl">
                    📊
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Rata-rata Nilai</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $averageScore }}</p>
                </div>
            </div>

            <!-- Need Attention -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center space-x-4">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-xl flex items-center justify-center text-2xl">
                    ⚠️
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Perlu Perhatian</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $needAttention }}</p>
                    <p class="text-xs text-red-500">Nilai dibawah 60</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Left Column: Classes -->
            <div class="lg:col-span-2 space-y-6">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800">Daftar Modul</h3>
                </div>

                @if($kelas->count() > 0)
                    <div class="grid grid-cols-1 gap-4">
                        @foreach($kelas as $class)
                            <div
                                class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-primary hover:shadow-md transition group border border-slate-100">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="text-lg font-bold text-slate-900 group-hover:text-primary transition">
                                            {{ $class->name }}</h4>
                                        <div class="flex items-center space-x-3 text-sm text-slate-500 mt-1">
                                            <span class="bg-slate-100 px-2 py-1 rounded text-xs font-bold">{{ $class->code }}</span>
                                            <span>•</span>
                                            <span>Modul {{ $class->order }}</span>
                                            <span>•</span>
                                            <span class="text-blue-600 font-bold">{{ $class->students->count() }} Mahasiswa</span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="{{ route('dosen.classes.materials', $class->id) }}"
                                            class="p-2 text-slate-400 hover:text-primary hover:bg-primary/10 rounded-lg transition"
                                            title="Kelola Materi">
                                            <span class="material-symbols-outlined text-xl">menu_book</span>
                                        </a>
                                        <a href="{{ route('dosen.classes.grades', $class->id) }}"
                                            class="p-2 text-slate-400 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition"
                                            title="Rekap Nilai">
                                            <span class="material-symbols-outlined text-xl">analytics</span>
                                        </a>
                                        <a href="{{ route('dosen.classes.students', $class->id) }}"
                                            class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition"
                                            title="Peserta Mahasiswa">
                                            <span class="material-symbols-outlined text-xl">group</span>
                                        </a>
                                    </div>
                                </div>

                                <div class="mt-4 pt-4 border-t border-slate-50 flex justify-between items-center">
                                    <div class="flex -space-x-2 overflow-hidden">
                                        <!-- Avatars placeholder -->
                                        @foreach($class->students->take(5) as $student)
                                            <div class="inline-block h-8 w-8 rounded-full ring-2 ring-white bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600"
                                                title="{{ $student->name }}">
                                                {{ substr($student->name, 0, 1) }}
                                            </div>
                                        @endforeach
                                        @if($class->students->count() > 5)
                                            <div
                                                class="inline-block h-8 w-8 rounded-full ring-2 ring-white bg-slate-50 flex items-center justify-center text-xs font-bold text-slate-500">
                                                +{{ $class->students->count() - 5 }}
                                            </div>
                                        @endif
                                    </div>
                                    <a href="{{ route('dosen.classes.grades', $class->id) }}"
                                        class="text-sm font-bold text-primary hover:text-primary-dark hover:underline flex items-center gap-1">Rekap Nilai <span class="material-symbols-outlined text-[1rem]">arrow_forward</span></a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 bg-white rounded-xl shadow-sm border border-dashed border-slate-300">
                        <span class="material-symbols-outlined text-6xl text-slate-300 mb-4">school</span>
                        <h3 class="text-lg font-bold text-slate-800">Belum ada modul yang terdaftar</h3>
                        <p class="text-slate-500 mb-6 text-sm">Modul global Anda akan muncul di sini.</p>
                    </div>
                @endif
            </div>

            <!-- Right Column: Settings & Recent Activity -->
            <div class="space-y-6">
                <!-- Rekap Data Mahasiswa Card -->
                <a href="{{ route('dosen.students.recap') }}" class="block rounded-2xl bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 p-6 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-green-200 rounded-full opacity-30 -mr-8 -mt-8 blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="relative z-10 flex items-start gap-4">
                        <div class="w-11 h-11 bg-white rounded-xl flex items-center justify-center text-green-600 shadow-sm flex-shrink-0">
                            <span class="material-symbols-outlined">table_view</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-green-900 text-base mb-1">Rekap Keseluruhan Mahasiswa</h3>
                            <p class="text-green-700/80 text-xs leading-relaxed">Lihat, monitor, dan export data progress serta nilai seluruh mahasiswa Anda ke format Excel.</p>
                            <span class="mt-3 inline-flex items-center gap-1 text-green-700 text-xs font-bold group-hover:translate-x-1 transition-transform">
                                Buka Dasbor Rekap <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </span>
                        </div>
                    </div>
                </a>

                <!-- Certificate Settings Card -->
                <a href="{{ route('dosen.certificate-settings.edit') }}" class="block rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-200 p-6 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-amber-200 rounded-full opacity-30 -mr-8 -mt-8 blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="relative z-10 flex items-start gap-4">
                        <div class="w-11 h-11 bg-white rounded-xl flex items-center justify-center text-amber-600 shadow-sm flex-shrink-0">
                            <span class="material-symbols-outlined">workspace_premium</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-amber-900 text-base mb-1">Pengaturan Sertifikat</h3>
                            <p class="text-amber-700/80 text-xs leading-relaxed">Atur nama, tanda tangan, nomor sertifikat, dan jam pembelajaran untuk sertifikat mahasiswa.</p>
                            <span class="mt-3 inline-flex items-center gap-1 text-amber-700 text-xs font-bold group-hover:translate-x-1 transition-transform">
                                Kelola Pengaturan <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </span>
                        </div>
                    </div>
                </a>
                
                <!-- Banner Settings Card -->
                <a href="{{ route('dosen.banners.index') }}" class="block rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 p-6 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-blue-200 rounded-full opacity-30 -mr-8 -mt-8 blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="relative z-10 flex items-start gap-4">
                        <div class="w-11 h-11 bg-white rounded-xl flex items-center justify-center text-blue-600 shadow-sm flex-shrink-0">
                            <span class="material-symbols-outlined">view_carousel</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-blue-900 text-base mb-1">Manajemen Banner</h3>
                            <p class="text-blue-700/80 text-xs leading-relaxed">Atur banner berjalan/carousel yang akan ditampilkan di Dashboard Mahasiswa.</p>
                            <span class="mt-3 inline-flex items-center gap-1 text-blue-700 text-xs font-bold group-hover:translate-x-1 transition-transform">
                                Kelola Banner <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </span>
                        </div>
                    </div>
                </a>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Aktivitas Terkini</h3>
                    @if($recentActivities->count() > 0)
                        <div class="flow-root">
                            <ul class="-my-4 divide-y divide-gray-100">
                                @foreach($recentActivities as $attempt)
                                    <li class="py-4">
                                        <div class="flex items-center space-x-4">
                                            <div class="flex-shrink-0">
                                                <div
                                                    class="h-8 w-8 rounded-full bg-{{ $attempt->score >= 60 ? 'green' : 'red' }}-100 flex items-center justify-center text-lg">
                                                    {{ $attempt->score >= 60 ? '✅' : '⚠️' }}
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 truncate">
                                                    {{ $attempt->user->name }}
                                                </p>
                                                <p class="text-xs text-gray-500 truncate">
                                                    Mengerjakan {{ $attempt->quiz->title }}
                                                </p>
                                            </div>
                                            <div
                                                class="inline-flex items-center text-sm font-bold {{ $attempt->score >= 60 ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $attempt->score }}
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="mt-6">
                            <a href="#"
                                class="w-full block text-center text-sm font-bold text-gray-500 hover:text-gray-700">Lihat Semua
                                History</a>
                        </div>
                    @else
                        <p class="text-sm text-gray-500 text-center py-4">Belum ada aktivitas.</p>
                    @endif
                </div>

                <!-- Quick Tips or Info -->
                <div class="bg-gradient-to-br from-primary to-primary-dark rounded-xl shadow-md p-6 text-white relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-white/10 rounded-full blur-2xl -mr-8 -mt-8"></div>
                    <div class="relative z-10">
                        <h3 class="font-bold text-lg mb-2 flex items-center gap-2"><span class="material-symbols-outlined">lightbulb</span> Tips Dosen</h3>
                        <p class="text-primary-light/90 text-sm mb-4">Gunakan fitur "Acak Soal" pada kuis untuk meminimalisir kecurangan saat ujian berlangsung.</p>
                        <button class="text-xs font-bold bg-white text-primary-dark px-4 py-2 rounded-lg uppercase tracking-wider transition hover:bg-slate-50">Pelajari Lebih Lanjut</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="max-w-7xl mx-auto space-y-8">
        
        <!-- Welcome Section -->
        <section class="flex flex-col md:flex-row md:items-center justify-between gap-6 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm relative overflow-hidden">
            <div class="absolute right-0 top-0 w-32 h-32 bg-primary/10 rounded-full blur-3xl -mr-10 -mt-10"></div>
            <div class="space-y-1 relative z-10">
                <h2 class="text-2xl font-bold text-slate-900">Dashboard Admin Utama 👋</h2>
                <p class="text-slate-500 text-sm">Berikut adalah ringkasan platform LMS Green Economic hari ini.</p>
            </div>
            <div class="text-sm font-semibold text-primary bg-primary/10 px-4 py-2 rounded-lg shadow-sm border border-primary/20 relative z-10">
                {{ now()->isoFormat('dddd, D MMMM Y') }}
            </div>
        </section>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col pt-8 relative overflow-hidden group hover:shadow-md transition cursor-default">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 group-hover:opacity-20 transition duration-500">
                    <span class="material-symbols-outlined text-6xl text-primary">school</span>
                </div>
                <p class="text-slate-500 font-medium text-sm mb-1 relative z-10 uppercase tracking-wider">Total Dosen</p>
                <p class="text-4xl font-black text-slate-800 relative z-10">{{ $stats['total_dosen'] }}</p>
                <div class="mt-4 w-12 h-1 bg-primary rounded-full relative z-10"></div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col pt-8 relative overflow-hidden group hover:shadow-md transition cursor-default">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 group-hover:opacity-20 transition duration-500">
                    <span class="material-symbols-outlined text-6xl text-blue-500">group</span>
                </div>
                <p class="text-slate-500 font-medium text-sm mb-1 relative z-10 uppercase tracking-wider">Total Mahasiswa</p>
                <p class="text-4xl font-black text-slate-800 relative z-10">{{ $stats['total_mahasiswa'] }}</p>
                <div class="mt-4 w-12 h-1 bg-blue-500 rounded-full relative z-10"></div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col pt-8 relative overflow-hidden group hover:shadow-md transition cursor-default">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 group-hover:opacity-20 transition duration-500">
                    <span class="material-symbols-outlined text-6xl text-purple-500">auto_stories</span>
                </div>
                <p class="text-slate-500 font-medium text-sm mb-1 relative z-10 uppercase tracking-wider">Total Modul</p>
                <p class="text-4xl font-black text-slate-800 relative z-10">{{ $stats['total_kelas'] }}</p>
                <div class="mt-4 w-12 h-1 bg-purple-500 rounded-full relative z-10"></div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col pt-8 relative overflow-hidden group hover:shadow-md transition cursor-default">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 group-hover:opacity-20 transition duration-500">
                    <span class="material-symbols-outlined text-6xl text-orange-500">menu_book</span>
                </div>
                <p class="text-slate-500 font-medium text-sm mb-1 relative z-10 uppercase tracking-wider">Total Bab</p>
                <p class="text-4xl font-black text-slate-800 relative z-10">{{ $stats['total_chapters'] }}</p>
                <div class="mt-4 w-12 h-1 bg-orange-500 rounded-full relative z-10"></div>
            </div>
        </div>

        <!-- Quick Actions -->
        <h3 class="text-xl font-bold text-slate-900 pt-4">Tindakan Cepat</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('admin.dosen.index') }}"
                class="bg-gradient-to-br from-primary to-primary-dark rounded-2xl p-8 text-white hover:shadow-lg transition relative overflow-hidden group">
                <div class="absolute right-0 top-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10 group-hover:scale-150 transition duration-500"></div>
                <span class="material-symbols-outlined text-5xl mb-4 block relative z-10">manage_accounts</span>
                <h3 class="text-2xl font-bold mb-2 relative z-10">Kelola Dosen</h3>
                <p class="text-primary-light/90 relative z-10 text-sm">Tambah, edit, atau hapus akun dosen pengajar</p>
            </a>
            
            <a href="{{ route('admin.classes.index') }}"
                class="bg-gradient-to-br from-blue-500 to-indigo-700 rounded-2xl p-8 text-white hover:shadow-lg transition relative overflow-hidden group">
                <div class="absolute right-0 top-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10 group-hover:scale-150 transition duration-500"></div>
                <span class="material-symbols-outlined text-5xl mb-4 block relative z-10">view_timeline</span>
                <h3 class="text-2xl font-bold mb-2 relative z-10">Lihat Modul</h3>
                <p class="text-blue-100 relative z-10 text-sm">Monitor semua modul yang aktif dan materi pembelajarannya</p>
            </a>
            
            <a href="{{ route('admin.students.index') }}"
                class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-8 text-white hover:shadow-lg transition relative overflow-hidden group">
                <div class="absolute right-0 top-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10 group-hover:scale-150 transition duration-500"></div>
                <span class="material-symbols-outlined text-5xl mb-4 block relative z-10">psychology</span>
                <h3 class="text-2xl font-bold mb-2 relative z-10">Lihat Mahasiswa</h3>
                <p class="text-purple-100 relative z-10 text-sm">Monitor peserta didik dan akun mahasiswa yang terdaftar</p>
            </a>
        </div>
    </div>
@endsection
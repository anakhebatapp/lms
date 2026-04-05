@extends('layouts.app')

@section('title', 'Rekap Data Mahasiswa')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Rekap Data Keseluruhan Mahasiswa</h2>
        
        <a href="{{ route('dosen.students.recap.export', request()->query()) }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition flex items-center gap-2 font-bold shadow-sm">
            <span class="material-symbols-outlined">download</span> Export Excel
        </a>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
        <form action="{{ route('dosen.students.recap') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="w-full md:w-1/3">
                <label class="block text-sm font-bold text-gray-700 mb-2">Cari Nama</label>
                <input type="text" name="name" value="{{ request('name') }}" placeholder="Ketik nama mahasiswa..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>
            
            <div class="w-full md:w-1/3">
                <label class="block text-sm font-bold text-gray-700 mb-2">Filter Berdasarkan Modul</label>
                <select name="kelas_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="">Semua Modul</option>
                    @foreach($kelases as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-bold">
                    Filter
                </button>
                @if(request()->has('name') || request()->has('kelas_id'))
                    <a href="{{ route('dosen.students.recap') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition font-bold">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Data Table Section -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50 border-b-2 border-gray-200">
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Nama Lengkap</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Modul Terdaftar</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-700">Sering Login</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-700">Total Poin</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-700">Rataan Kuis</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-700">Progress Materi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($students as $student)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800">{{ $student->name }}</p>
                                <p class="text-xs text-gray-500">{{ $student->email }} | NIS: {{ $student->nis ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="max-w-[200px] truncate text-sm text-gray-600" title="{{ $student->enrolledClasses->pluck('name')->implode(', ') }}">
                                    {{ $student->enrolledClasses->pluck('name')->implode(', ') ?: 'Belum Terdaftar' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-1 rounded">
                                    {{ $student->login_count ?? 0 }} Kali
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center font-bold text-orange-600">
                                {{ $student->total_points }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="{{ $student->avg_quiz >= 70 ? 'text-green-600' : 'text-red-600' }} font-bold">
                                    {{ round($student->avg_quiz, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-24 bg-gray-200 rounded-full h-2.5">
                                        <div class="bg-green-600 h-2.5 rounded-full" style="width: {{ $student->progress_pct }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold">{{ $student->progress_pct }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500 font-medium">
                                Tidak ada data mahasiswa yang cocok dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($students->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

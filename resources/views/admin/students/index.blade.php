@extends('layouts.app')

@section('title', 'Kelola Mahasiswa')

@section('content')
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Manajemen Mahasiswa</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 font-medium">
                {{ session('error') }}
            </div>
        @endif

        <!-- Import Data Excel Widget -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <span class="material-symbols-outlined text-green-600">publish</span> Import Data Excel
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">Tambahkan banyak mahasiswa sekaligus menggunakan template Excel/CSV yang disediakan.</p>
                </div>
                <div class="flex flex-col md:flex-row items-center gap-3 w-full md:w-auto">
                    <a href="{{ route('admin.students.template') }}" class="bg-blue-50 text-blue-700 border border-blue-200 font-bold px-4 py-2 rounded-lg hover:bg-blue-100 transition text-sm text-center flex items-center justify-center gap-2 whitespace-nowrap">
                        <span class="material-symbols-outlined text-[18px]">download</span> Download Template
                    </a>
                    <form action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data" class="flex w-full md:w-auto bg-gray-50 p-1.5 rounded-xl border border-gray-200">
                        @csrf
                        <input type="file" name="file" required accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" class="block w-full text-sm text-gray-500 file:mr-2 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-white file:text-gray-700 file:border-gray-300 file:border file:shadow-sm file:cursor-pointer cursor-pointer focus:outline-none">
                        <button type="submit" class="bg-green-600 text-white font-bold px-5 py-1.5 rounded-lg hover:bg-green-700 transition shadow-sm flex items-center gap-2">
                            Import
                        </button>
                    </form>
                </div>
            </div>
            @error('file')
                <span class="text-red-500 text-xs mt-2 block font-bold">{{ $message }}</span>
            @enderror
        </div>

        <div class="bg-white rounded-xl shadow-md p-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-800">Daftar Mahasiswa</h3>
                <a href="{{ route('admin.students.create') }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                    ➕ Tambah Mahasiswa
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b-2 border-gray-200">
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">NIS</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Nama</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Institusi</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Kelas Diikuti</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr class="border-b border-gray-200">
                                <td class="px-6 py-4">{{ $student->nis ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $student->name }}</td>
                                <td class="px-6 py-4">{{ $student->email }}</td>
                                <td class="px-6 py-4">{{ $student->institution ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $student->enrolled_classes_count }} kelas</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.students.detail', $student->id) }}" class="text-green-600 hover:text-green-800 mr-3">Detail</a>
                                    <a href="{{ route('admin.students.edit', $student->id) }}" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada mahasiswa terdaftar</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Kelola Kelas')

@section('content')
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Manajemen Kelas</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-md p-8">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b-2 border-gray-200">
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Nama Kelas</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Kode</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Dosen Pengampu</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Jumlah Mahasiswa</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classes as $class)
                            <tr class="border-b border-gray-200">
                                <td class="px-6 py-4">{{ $class->name }}</td>
                                <td class="px-6 py-4">{{ $class->enrollment_code ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $class->dosen->name ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $class->students->count() }} mahasiswa</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.classes.edit', $class->id) }}" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                                    <form action="{{ route('admin.classes.destroy', $class->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada kelas yang dibuat</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
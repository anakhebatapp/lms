@extends('layouts.app')

@section('title', 'Kelola Dosen')

@section('content')
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Kelola Akun Dosen</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-md p-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-800">Daftar Dosen</h3>
                <a href="{{ route('admin.dosen.create') }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                    ➕ Tambah Dosen Baru
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b-2 border-gray-200">
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Nama</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Institusi</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Jumlah Kelas</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dosens as $dosen)
                            <tr class="border-b border-gray-200">
                                <td class="px-6 py-4">{{ $dosen->name }}</td>
                                <td class="px-6 py-4">{{ $dosen->email }}</td>
                                <td class="px-6 py-4">{{ $dosen->institution ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $dosen->kelases->count() }} kelas</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.dosen.edit', $dosen->id) }}" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                                    <form action="{{ route('admin.dosen.destroy', $dosen->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus dosen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada data dosen</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

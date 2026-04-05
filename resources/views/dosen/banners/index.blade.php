@extends('layouts.app')

@section('title', 'Manajemen Banner')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Banner Berjalan</h2>
            <p class="text-gray-500 text-sm mt-1">Kelola banner slider yang tampil di Dashboard Mahasiswa.</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('dosen.banners.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-primary-dark transition font-bold flex items-center space-x-2">
                <span class="material-symbols-outlined text-sm">add</span>
                <span>Tambah Banner</span>
            </a>
            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-800 font-medium px-4 py-2 border border-gray-300 rounded-lg">Kembali</a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-gray-200">
                        <th class="p-4 font-bold text-gray-600 text-sm">Urutan</th>
                        <th class="p-4 font-bold text-gray-600 text-sm">Gambar</th>
                        <th class="p-4 font-bold text-gray-600 text-sm">Judul & Deskripsi</th>
                        <th class="p-4 font-bold text-gray-600 text-sm">Status</th>
                        <th class="p-4 font-bold text-gray-600 text-sm text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($banners as $banner)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 font-bold text-gray-800">{{ $banner->order }}</td>
                        <td class="p-4">
                            <img src="{{ Storage::url($banner->image_path) }}" alt="Banner {{ $banner->id }}" class="w-32 h-16 object-cover rounded shadow-sm border border-gray-200">
                        </td>
                        <td class="p-4">
                            <h4 class="font-bold text-gray-800 text-sm">{{ $banner->title ?: '-' }}</h4>
                            <p class="text-xs text-gray-500 mt-1 line-clamp-1">{{ $banner->description ?: '-' }}</p>
                            @if($banner->url)
                                <a href="{{ $banner->url }}" target="_blank" class="text-xs text-blue-500 hover:underline inline-flex items-center mt-1">
                                    <span class="material-symbols-outlined text-[10px] mr-1">link</span> Link
                                </a>
                            @endif
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-1 text-xs font-bold rounded {{ $banner->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $banner->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="p-4 text-center space-x-2">
                            <a href="{{ route('dosen.banners.edit', $banner->id) }}" class="text-blue-500 hover:text-blue-700 p-1 bg-blue-50 rounded hover:bg-blue-100 transition" title="Edit">
                                <span class="material-symbols-outlined text-sm">edit</span>
                            </a>
                            <form action="{{ route('dosen.banners.destroy', $banner->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus banner ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 p-1 bg-red-50 rounded hover:bg-red-100 transition" title="Hapus">
                                    <span class="material-symbols-outlined text-sm">delete</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">
                            Belum ada banner yang ditambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

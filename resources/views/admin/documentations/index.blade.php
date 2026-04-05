@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Galeri Dokumentasi</h2>
            <p class="text-sm text-gray-500 mt-1">Foto kegiatan yang tampil di halaman utama (Pinterest-style)</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-4">{{ session('success') }}</div>
    @endif

    {{-- Upload Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
        <h3 class="font-bold text-gray-800 mb-4">Unggah Dokumentasi Baru</h3>
        <form action="{{ route('admin.documentations.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Nama kegiatan..." required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi</label>
                <input type="text" name="description" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Keterangan singkat...">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Gambar <span class="text-red-500">*</span></label>
                <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700" required>
            </div>
            <div>
                <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-bold">
                    + Unggah
                </button>
            </div>
        </form>
        @if($errors->any())
            <div class="mt-3 text-red-500 text-sm">{{ $errors->first() }}</div>
        @endif
    </div>

    {{-- Gallery Grid --}}
    @if($docs->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($docs as $doc)
                <div class="relative group rounded-xl overflow-hidden shadow-sm border border-gray-200">
                    <img src="{{ Storage::url($doc->image_path) }}" class="w-full h-48 object-cover" alt="{{ $doc->title }}">
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center p-3 text-center">
                        <p class="text-white font-bold text-sm mb-1">{{ $doc->title }}</p>
                        @if($doc->description)
                            <p class="text-white/70 text-xs mb-3">{{ $doc->description }}</p>
                        @endif
                        <form action="{{ route('admin.documentations.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Hapus dokumentasi ini?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-500 text-white text-xs px-3 py-1.5 rounded-lg font-bold hover:bg-red-600">Hapus</button>
                        </form>
                    </div>
                    <div class="p-2">
                        <p class="text-xs font-bold text-gray-700 truncate">{{ $doc->title }}</p>
                        <p class="text-[10px] text-gray-400">{{ $doc->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white p-12 rounded-xl text-center border border-dashed border-gray-300">
            <span class="text-4xl block mb-3 opacity-50">📷</span>
            <h4 class="text-lg font-bold text-gray-700">Belum ada dokumentasi</h4>
            <p class="text-gray-500 text-sm">Unggah foto kegiatan pertama melalui form di atas.</p>
        </div>
    @endif
</div>
@endsection

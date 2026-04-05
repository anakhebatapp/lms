@extends('layouts.app')

@section('title', 'Tambah Banner')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Banner Baru</h2>
        <a href="{{ route('dosen.banners.index') }}" class="text-gray-500 hover:text-gray-800 font-medium px-4 py-2 border border-gray-300 rounded-lg">Kembali</a>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">
        <form action="{{ route('dosen.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Gambar Banner *</label>
                    <input type="file" name="image_path" accept="image/*" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 transition">
                    <p class="text-xs text-gray-500 mt-1">Disarankan: Lebar minimal 1200px dengan rasio 16:9 atau lebar panorama (Max 2MB).</p>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Judul (Opsional)</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 focus:border-primary focus:ring-primary transition" placeholder="Contoh: Energi Terbarukan Membangun Masa Depan">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Singkat (Opsional)</label>
                    <textarea name="description" rows="3" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 focus:border-primary focus:ring-primary transition" placeholder="Penjelasan singkat terkait banner...">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Link Tujuan / URL (Opsional)</label>
                    <input type="url" name="url" value="{{ old('url') }}" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 focus:border-primary focus:ring-primary transition" placeholder="https://...">
                    <p class="text-xs text-gray-500 mt-1">Siswa akan diarahkan ke URL ini bila mengklik tombol pada banner.</p>
                </div>

                <div class="flex space-x-6 pt-2">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Urutan Tampil</label>
                        <input type="number" name="order" value="{{ old('order', 0) }}" class="w-32 border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-primary focus:ring-primary transition">
                    </div>
                    
                    <div class="flex-[1] flex items-center pt-7">
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" name="is_active" checked class="w-5 h-5 text-primary rounded border-gray-300 focus:ring-primary">
                            <span class="text-sm font-bold text-gray-700">Banner Aktif (Ditampilkan)</span>
                        </label>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-200 mt-8 flex justify-end">
                    <button type="submit" class="bg-primary text-white px-8 py-3 rounded-xl font-bold hover:bg-primary-dark transition shadow-md flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">save</span> Simpan Banner
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

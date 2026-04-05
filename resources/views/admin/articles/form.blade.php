@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('admin.articles.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold flex items-center gap-1 mb-4">← Kembali ke Daftar</a>
        <h2 class="text-2xl font-bold text-gray-800">{{ isset($article) ? 'Edit Artikel' : 'Tambah Artikel Baru' }}</h2>
    </div>

    <form action="{{ isset($article) ? route('admin.articles.update', $article->id) : route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @if(isset($article)) @method('PUT') @endif

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
            <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
            <select name="category" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
                <option value="berita" {{ old('category', $article->category ?? '') == 'berita' ? 'selected' : '' }}>Berita</option>
                <option value="pengumuman" {{ old('category', $article->category ?? '') == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Konten <span class="text-red-500">*</span></label>
            <textarea name="content" rows="8" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('content', $article->content ?? '') }}</textarea>
            @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Gambar Cover</label>
            @if(isset($article) && $article->image)
                <div class="mb-2">
                    <img src="{{ Storage::url($article->image) }}" class="w-32 h-20 rounded-lg object-cover" alt="">
                </div>
            @endif
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-3">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" id="is_published" class="rounded border-gray-300 text-indigo-600" {{ old('is_published', $article->is_published ?? false) ? 'checked' : '' }}>
            <label for="is_published" class="text-sm font-medium text-gray-700">Langsung Publikasikan</label>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
            <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</a>
            <button type="submit" class="px-6 py-2 text-sm font-bold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                {{ isset($article) ? 'Simpan Perubahan' : 'Tambahkan' }}
            </button>
        </div>
    </form>
</div>
@endsection

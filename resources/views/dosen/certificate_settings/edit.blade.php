@extends('layouts.app')

@section('title', 'Pengaturan Sertifikat')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('dashboard') }}" class="text-sm text-primary font-bold hover:underline flex items-center gap-1 mb-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span> Kembali ke Dashboard
            </a>
            <h1 class="text-2xl font-bold text-slate-900 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">settings</span>
                Pengaturan Sertifikat
            </h1>
            <p class="text-sm text-slate-500 mt-1">Atur informasi yang akan muncul pada sertifikat mahasiswa.</p>
        </div>
        <a href="{{ route('dosen.certificate-settings.preview') }}" target="_blank"
           class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-500/20 flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">visibility</span> Preview Sertifikat
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg text-sm font-bold flex items-center gap-2">
        <span class="material-symbols-outlined">check_circle</span> {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('dosen.certificate-settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- Informasi Dosen --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2 text-base">
                <span class="material-symbols-outlined text-primary">person</span>
                Informasi Dosen
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Nama Dosen <span class="text-red-500">*</span></label>
                    <input type="text" name="dosen_name" value="{{ old('dosen_name', $setting->dosen_name) }}"
                           class="w-full rounded-xl border-slate-200 focus:border-primary focus:ring focus:ring-primary/20 text-sm p-3"
                           placeholder="Dr. Nama Dosen, M.Pd." required>
                    @error('dosen_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Prefix Nomor Sertifikat <span class="text-red-500">*</span></label>
                    <input type="text" name="cert_number_prefix" value="{{ old('cert_number_prefix', $setting->cert_number_prefix) }}"
                           class="w-full rounded-xl border-slate-200 focus:border-primary focus:ring focus:ring-primary/20 text-sm p-3"
                           placeholder="CERT/LKB/" required>
                    @error('cert_number_prefix') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    <p class="text-xs text-slate-400 mt-1">Contoh hasil: CERT/LKB/2026/0001</p>
                </div>
            </div>

            <div class="mt-5">
                <label class="block text-sm font-bold text-slate-700 mb-1">Tanda Tangan Dosen</label>
                <div class="flex items-center gap-4">
                    @if($setting->signature_path)
                    <div class="border border-slate-200 rounded-xl p-3 bg-slate-50">
                        <img src="{{ Storage::url($setting->signature_path) }}" alt="Tanda Tangan" class="h-16 object-contain">
                    </div>
                    @endif
                    <div class="flex-1">
                        <input type="file" name="signature" accept="image/png,image/jpg,image/jpeg"
                               class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer">
                        <p class="text-xs text-slate-400 mt-1">Format: PNG, JPG. Maks 2MB. Disarankan background transparan (PNG).</p>
                    </div>
                </div>
                @error('signature') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Jam Pembelajaran per Modul --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2 text-base">
                <span class="material-symbols-outlined text-primary">schedule</span>
                Jam Pembelajaran (JP) per Modul
            </h3>
            <p class="text-xs text-slate-500 mb-4">Masukkan jumlah jam pembelajaran yang dialokasikan untuk masing-masing modul. Informasi ini akan ditampilkan di halaman transkrip sertifikat.</p>

            <div class="space-y-3">
                @foreach($modules as $mod)
                <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-sm flex-shrink-0">
                        {{ $mod->order }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-700 truncate">{{ $mod->name }}</p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <input type="number" name="learning_hours[{{ $mod->id }}]" min="1" max="100"
                               value="{{ old('learning_hours.' . $mod->id, $mod->learning_hours ?? 4) }}"
                               class="w-20 rounded-lg border-slate-200 focus:border-primary focus:ring focus:ring-primary/20 text-sm text-center p-2 font-bold"
                               required>
                        <span class="text-xs text-slate-500 font-medium">JP</span>
                    </div>
                </div>
                @endforeach
            </div>
            @error('learning_hours') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Submit --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('dashboard') }}" class="px-6 py-3 border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition">Batal</a>
            <button type="submit" class="px-8 py-3 bg-primary text-white rounded-xl font-bold text-sm hover:bg-primary/90 transition shadow-lg shadow-primary/20 flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">save</span> Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection

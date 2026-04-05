@extends('layouts.app')

@section('title', 'Buat Kelas Baru')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-md p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Buat Kelas Baru</h2>

            <form action="{{ route('dosen.classes.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Kelas *</label>
                        <input type="text" id="name" name="name" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:border-green-500 focus:outline-none"
                            placeholder="contoh: Literasi Keuangan Berkelanjutan A">
                    </div>

                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Kode Kelas *</label>
                        <input type="text" id="code" name="code" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:border-green-500 focus:outline-none"
                            placeholder="contoh: LKB-A-2024">
                        <p class="text-sm text-gray-500 mt-1">Kode unik untuk kelas ini</p>
                    </div>

                    <div>
                        <label for="academic_year" class="block text-sm font-medium text-gray-700 mb-2">Tahun Akademik
                            *</label>
                        <input type="text" id="academic_year" name="academic_year" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:border-green-500 focus:outline-none"
                            placeholder="contoh: 2024/2025">
                    </div>

                    <div>
                        <label for="semester" class="block text-sm font-medium text-gray-700 mb-2">Semester *</label>
                        <select id="semester" name="semester" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:border-green-500 focus:outline-none">
                            <option value="">Pilih Semester</option>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>

                    <div>
                        <label for="max_students" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Mahasiswa Maksimal</label>
                        <input type="number" id="max_students" name="max_students" min="1"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:border-green-500 focus:outline-none"
                            placeholder="Kosongkan jika tidak ada batas">
                        <p class="text-sm text-gray-500 mt-1">Kosongkan jika ingin kelas tanpa batas peserta</p>
                    </div>

                    <div class="flex space-x-4 pt-4">
                        <button type="submit"
                            class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-bold">
                            💾 Simpan Kelas
                        </button>
                        <a href="{{ route('dashboard') }}"
                            class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-bold text-center">
                            Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
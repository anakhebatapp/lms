@extends('layouts.app')

@section('title', 'Sertifikat Saya')

@section('content')
    <div class="max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Sertifikat Saya</h2>

        <div class="bg-gradient-to-br from-green-50 to-emerald-100 border-2 border-green-200 rounded-xl p-12 text-center">
            <span class="text-6xl mb-4 block">🏆</span>
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Belum Ada Sertifikat</h3>
            <p class="text-gray-600 mb-6">Selesaikan semua bab dan lulus ujian akhir untuk mendapatkan sertifikat!</p>

            <div class="bg-white rounded-lg p-6 max-w-md mx-auto">
                <h4 class="font-bold text-gray-800 mb-3">Persyaratan Sertifikat:</h4>
                <ul class="text-left space-y-2 text-gray-700">
                    <li class="flex items-start">
                        <span class="text-green-600 mr-2">✓</span>
                        Menyelesaikan semua 6 bab
                    </li>
                    <li class="flex items-start">
                        <span class="text-gray-400 mr-2">○</span>
                        Lulus semua kuis bab (min. 70%)
                    </li>
                    <li class="flex items-start">
                        <span class="text-gray-400 mr-2">○</span>
                        Lulus ujian akhir (min. 75%)
                    </li>
                </ul>
            </div>

            <div class="mt-6">
                <a href="{{ route('dashboard') }}"
                    class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition font-bold">
                    Lanjutkan Belajar
                </a>
            </div>
        </div>
    </div>
@endsection
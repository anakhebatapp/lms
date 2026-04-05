@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Detail Mahasiswa</h2>
            <a href="{{ route('admin.students.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition">
                Kembali
            </a>
        </div>

        <!-- Student Info -->
        <div class="bg-white rounded-xl shadow-md p-8 mb-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Mahasiswa</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Nama Lengkap</p>
                    <p class="text-lg font-semibold">{{ $student->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="text-lg font-semibold">{{ $student->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">NIS/NIM</p>
                    <p class="text-lg font-semibold">{{ $student->nis ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Institusi</p>
                    <p class="text-lg font-semibold">{{ $student->institution ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Enrolled Classes -->
        <div class="bg-white rounded-xl shadow-md p-8 mb-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Kelas yang Diikuti ({{ $student->enrolledClasses->count() }})</h3>
            @if($student->enrolledClasses->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b-2 border-gray-200">
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Nama Kelas</th>
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Dosen</th>
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Tanggal Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($student->enrolledClasses as $class)
                                <tr class="border-b border-gray-200">
                                    <td class="px-6 py-4">{{ $class->name }}</td>
                                    <td class="px-6 py-4">{{ $class->dosen->name ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $class->pivot->enrolled_at ? \Carbon\Carbon::parse($class->pivot->enrolled_at)->format('d M Y') : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-gray-500 py-4">Belum mengikuti kelas apapun</p>
            @endif
        </div>

        <!-- Certificates -->
        <div class="bg-white rounded-xl shadow-md p-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Sertifikat ({{ $student->certificates->count() }})</h3>
            @if($student->certificates->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b-2 border-gray-200">
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Kelas</th>
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Nomor Sertifikat</th>
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Tanggal Terbit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($student->certificates as $cert)
                                <tr class="border-b border-gray-200">
                                    <td class="px-6 py-4">{{ $cert->kelas->name ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $cert->certificate_number }}</td>
                                    <td class="px-6 py-4">{{ $cert->created_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-gray-500 py-4">Belum memiliki sertifikat</p>
            @endif
        </div>
    </div>
@endsection

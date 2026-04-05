@extends('layouts.app')

@section('title', 'Permintaan Pendaftaran - ' . $kelas->name)

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Permintaan Pendaftaran</h2>
                <p class="text-gray-600">{{ $kelas->name }}</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-lg text-sm font-semibold">
                    Terdaftar: {{ $approvedCount }}{{ $kelas->max_students ? '/' . $kelas->max_students : '' }} mahasiswa
                </div>
                <a href="{{ route('dosen.classes.students', $kelas->id) }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
                    ← Kembali
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-md p-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Menunggu Persetujuan ({{ $pendingStudents->count() }})</h3>

            @if($pendingStudents->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b-2 border-gray-200">
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Nama</th>
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Email</th>
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">NIS/NIM</th>
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Institusi</th>
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Tanggal Request</th>
                                <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingStudents as $student)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium">{{ $student->name }}</td>
                                    <td class="px-6 py-4">{{ $student->email }}</td>
                                    <td class="px-6 py-4">{{ $student->nis ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $student->institution ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $student->pivot->enrolled_at ? \Carbon\Carbon::parse($student->pivot->enrolled_at)->format('d M Y H:i') : '-' }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <form action="{{ route('dosen.classes.students.approve', [$kelas->id, $student->id]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-green-600 text-white px-4 py-1.5 rounded-lg hover:bg-green-700 transition text-sm font-medium">
                                                    ✅ Setujui
                                                </button>
                                            </form>
                                            <form action="{{ route('dosen.classes.students.reject', [$kelas->id, $student->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak mahasiswa ini?')">
                                                @csrf
                                                <button type="submit" class="bg-red-600 text-white px-4 py-1.5 rounded-lg hover:bg-red-700 transition text-sm font-medium">
                                                    ❌ Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500 text-lg">🎉 Tidak ada permintaan pendaftaran yang menunggu persetujuan.</p>
                </div>
            @endif
        </div>
    </div>
@endsection

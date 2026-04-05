@extends('layouts.app')

@section('title', 'Kelola Mahasiswa')

@section('content')
    <div class="max-w-6xl mx-auto" x-data="studentManager()">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Kelola Mahasiswa</h2>
                <p class="text-gray-600">{{ $kelas->name }} ({{ $kelas->code }})</p>
            </div>
            <a href="{{ route('dashboard') }}" class="text-green-600 hover:text-green-800 font-medium">← Kembali ke
                Dashboard</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-md p-8">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Daftar Mahasiswa Terdaftar</h3>
                    <p class="text-sm text-gray-500">Total: {{ $kelas->approvedStudents()->count() }} Mahasiswa{{ $kelas->max_students ? ' / Maks: ' . $kelas->max_students : '' }}</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('dosen.classes.enrollment-requests', $kelas->id) }}"
                        class="relative bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600 transition font-bold flex items-center shadow">
                        <span>📋</span> <span class="ml-2">Permintaan Masuk</span>
                        @if($kelas->pendingStudents()->count() > 0)
                            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs w-6 h-6 flex items-center justify-center rounded-full font-bold animate-pulse">
                                {{ $kelas->pendingStudents()->count() }}
                            </span>
                        @endif
                    </a>
                    <button @click="openModal"
                        class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition font-bold flex items-center shadow">
                        <span>➕</span> <span class="ml-2">Tambah Mahasiswa</span>
                    </button>
                </div>
            </div>

            <!-- Students Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b-2 border-gray-200">
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">NIS</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Nama</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Tanggal Bergabung</th>
                            <th class="px-6 py-3 text-right text-sm font-bold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($kelas->students as $student)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-gray-600">{{ $student->nis ?? '-' }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900 flex items-center">
                                    <div
                                        class="h-8 w-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3 text-xs font-bold">
                                        {{ substr($student->name, 0, 1) }}
                                    </div>
                                    {{ $student->name }}
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $student->email }}</td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $student->pivot->enrolled_at ? \Carbon\Carbon::parse($student->pivot->enrolled_at)->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('dosen.classes.students.remove', [$kelas->id, $student->id]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus mahasiswa ini dari kelas?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-500 hover:text-red-700 font-bold text-sm bg-red-50 px-3 py-1 rounded hover:bg-red-100 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <span class="text-4xl mb-2">🎓</span>
                                        <p class="font-medium">Belum ada mahasiswa di kelas ini.</p>
                                        <p class="text-sm mt-1">Klik tombol "Tambah Mahasiswa" di atas untuk memulai.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Student Modal -->
        <div x-show="isModalOpen" x-cloak
            class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-2xl transform transition-all"
                @click.away="closeModal">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Tambah Mahasiswa</h3>
                    <button @click="closeModal" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Mahasiswa</label>
                    <div class="relative">
                        <input type="text" x-model="searchQuery" @input.debounce.300ms="search"
                            class="w-full border-2 border-gray-300 rounded-lg pl-10 pr-4 py-2 focus:border-green-500 focus:ring focus:ring-green-200 transition"
                            placeholder="Nama, Email, atau NIS...">
                        <div class="absolute left-3 top-2.5 text-gray-400">🔍</div>
                    </div>
                </div>

                <!-- Search Results -->
                <div class="border border-gray-200 rounded-lg max-h-60 overflow-y-auto mb-6 bg-gray-50 custom-scrollbar">
                    <template x-if="isLoading">
                        <div class="p-4 text-center text-gray-500">Sedang mencari...</div>
                    </template>

                    <template x-if="!isLoading && results.length === 0 && searchQuery.length > 2">
                        <div class="p-4 text-center text-gray-500">Tidak ditemukan mahasiswa dengan kata kunci tersebut.
                        </div>
                    </template>

                    <template x-if="results.length > 0">
                        <ul class="divide-y divide-gray-200">
                            <template x-for="student in results" :key="student.id">
                                <li class="p-3 hover:bg-green-50 cursor-pointer transition flex justify-between items-center group"
                                    @click="selectStudent(student)">
                                    <div>
                                        <p class="font-bold text-gray-800" x-text="student.name"></p>
                                        <p class="text-xs text-gray-500"
                                            x-text="student.email + (student.nis ? ' | ' + student.nis : '')"></p>
                                    </div>
                                    <button
                                        class="bg-white border border-green-600 text-green-600 px-3 py-1 rounded-full text-xs font-bold group-hover:bg-green-600 group-hover:text-white transition">
                                        Pilih
                                    </button>
                                </li>
                            </template>
                        </ul>
                    </template>

                    <template x-if="!isLoading && searchQuery.length === 0">
                        <div class="p-8 text-center text-gray-400 text-sm">
                            Ketik nama mahasiswa untuk mulai mencari
                        </div>
                    </template>
                </div>

                <!-- Selected Student Preview -->
                <template x-if="selectedStudent">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 flex justify-between items-center">
                        <div>
                            <p class="text-xs font-bold text-blue-600 uppercase tracking-wide">Dipilih:</p>
                            <p class="font-bold text-gray-800" x-text="selectedStudent.name"></p>
                            <p class="text-xs text-gray-600" x-text="selectedStudent.email"></p>
                        </div>
                        <button @click="selectedStudent = null"
                            class="text-red-500 hover:text-red-700 text-sm font-bold">Batal</button>
                    </div>
                </template>

                <div class="flex space-x-3">
                    <button @click="closeModal"
                        class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-bold hover:bg-gray-200 transition">
                        Batal
                    </button>

                    <form action="{{ route('dosen.classes.students.add', $kelas->id) }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="student_id" :value="selectedStudent ? selectedStudent.id : ''">
                        <button type="submit" :disabled="!selectedStudent"
                            class="w-full bg-green-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-green-700 transition disabled:opacity-50 disabled:cursor-not-allowed shadow-md">
                            Tambahkan Mahasiswa
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function studentManager() {
            return {
                isModalOpen: false,
                searchQuery: '',
                results: [],
                isLoading: false,
                selectedStudent: null,

                openModal() {
                    this.isModalOpen = true;
                    this.searchQuery = '';
                    this.results = [];
                    this.selectedStudent = null;
                },

                closeModal() {
                    this.isModalOpen = false;
                },

                async search() {
                    if (this.searchQuery.length < 2) {
                        this.results = [];
                        return;
                    }

                    this.isLoading = true;
                    try {
                        const response = await fetch(`{{ route('dosen.students.search') }}?query=${this.searchQuery}`);
                        const data = await response.json();
                        this.results = data;
                    } catch (error) {
                        console.error('Error searching students:', error);
                    } finally {
                        this.isLoading = false;
                    }
                },

                selectStudent(student) {
                    this.selectedStudent = student;
                    this.results = []; // Clear results to focus on selection
                    this.searchQuery = ''; // Clear search
                }
            }
        }
    </script>
@endsection
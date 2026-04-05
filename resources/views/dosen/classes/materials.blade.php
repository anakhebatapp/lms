@extends('layouts.app')

@section('title', 'Kelola Materi & Kuis')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Kelola Materi & Kuis - {{ $kelas->name }}</h2>
            <div class="flex space-x-3">
                <a href="{{ route('dosen.classes.preview', $kelas->id) }}" target="_blank"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center space-x-2">
                    <span>👁️</span>
                    <span>Preview Mahasiswa</span>
                </a>
                <a href="{{ route('dashboard') }}" class="text-green-600 hover:text-green-800 font-medium">← Kembali</a>
            </div>
        </div>

        <!-- Tabs -->
        <div class="bg-white rounded-xl shadow-md mb-6" x-data="{ tab: 'materials', expandedChapters: {} }">
            <div class="flex border-b border-gray-200">
                <button @click="tab = 'materials'"
                    :class="tab === 'materials' ? 'border-b-2 border-green-600 text-green-600' : 'text-gray-600'"
                    class="px-6 py-4 font-bold">
                    📚 Materi
                </button>
                <button @click="tab = 'quizzes'"
                    :class="tab === 'quizzes' ? 'border-b-2 border-green-600 text-green-600' : 'text-gray-600'"
                    class="px-6 py-4 font-bold">
                    📝 Kuis
                </button>
                <button @click="tab = 'settings'"
                    :class="tab === 'settings' ? 'border-b-2 border-green-600 text-green-600' : 'text-gray-600'"
                    class="px-6 py-4 font-bold">
                    ⚙️ Pengaturan
                </button>
            </div>

            <!-- Materials Tab -->
            <div x-show="tab === 'materials'" class="p-8">
                <div class="mb-6 flex justify-end space-x-3">
                    <button onclick="openAddChapterModal()"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-bold shadow-sm flex items-center space-x-2">
                        <span>➕</span><span>Tambah Bab</span>
                    </button>
                    <button onclick="openAddMaterialModal(null, 'Pilih Bab')"
                        class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-bold shadow-sm flex items-center space-x-2">
                        <span>➕</span><span>Tambah Materi</span>
                    </button>
                </div>

                <div class="space-y-4">
                    @foreach($chapters as $chapter)
                        <div
                            class="border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-200">
                            <!-- Chapter Header -->
                            <div class="p-5 bg-gray-50 flex justify-between items-center cursor-pointer hover:bg-gray-100 transition-colors duration-150"
                                @click="expandedChapters[{{ $chapter->id }}] = !expandedChapters[{{ $chapter->id }}]">
                                <div class="flex items-center space-x-4">
                                    <span class="text-2xl w-10 text-center">{{ $chapter->icon }}</span>
                                    <div>
                                        <h4 class="text-lg font-bold text-gray-800">{{ $chapter->title }}</h4>
                                        <p class="text-sm text-gray-500">{{ $chapter->materials->count() }} materi</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button
                                        onclick="event.stopPropagation(); openAddMaterialModal({{ $chapter->id }}, '{{ addslashes($chapter->title) }}')"
                                        class="bg-white border border-green-600 text-green-600 px-3 py-1.5 rounded-lg hover:bg-green-50 transition text-sm font-medium flex items-center space-x-1">
                                        <span>➕</span><span>Materi</span>
                                    </button>
                                    <div class="h-6 w-px bg-gray-300 mx-2"></div>
                                    <button
                                        onclick="event.stopPropagation(); editChapter({{ $chapter->id }}, '{{ addslashes($chapter->title) }}', '{{ addslashes($chapter->description) }}', '{{ $chapter->icon }}', {{ $chapter->order }})"
                                        class="text-gray-500 hover:text-blue-600 p-2 rounded-full hover:bg-blue-50 transition"
                                        title="Edit Bab">
                                        ✏️
                                    </button>
                                    <form action="{{ route('dosen.chapters.destroy', $chapter->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus bab ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="event.stopPropagation();"
                                            class="text-gray-500 hover:text-red-600 p-2 rounded-full hover:bg-red-50 transition"
                                            title="Hapus Bab">
                                            🗑️
                                        </button>
                                    </form>
                                    <span class="text-gray-400 ml-2 transform transition-transform duration-200"
                                        :class="expandedChapters[{{ $chapter->id }}] ? 'rotate-180' : ''">
                                        ▼
                                    </span>
                                </div>
                            </div>

                            <!-- Materials List (Collapsible) -->
                            <div x-show="expandedChapters[{{ $chapter->id }}]" class="p-4 bg-white border-t border-gray-100">
                                @if($chapter->materials->count() > 0)
                                    <div class="space-y-3">
                                        @foreach($chapter->materials as $material)
                                            <div
                                                class="bg-white border border-gray-200 p-4 rounded-xl flex justify-between items-center hover:shadow-md hover:border-green-200 transition-all duration-200 group">
                                                <div class="flex items-center space-x-4 flex-1">
                                                    <div
                                                        class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-xl shrink-0">
                                                        @if($material->type === 'theory')
                                                            📚
                                                        @elseif($material->type === 'video')
                                                            🎥
                                                        @elseif($material->type === 'case_study')
                                                            📖
                                                        @else
                                                            ✅
                                                        @endif
                                                    </div>
                                                    <div class="flex-1">
                                                        <h5
                                                            class="font-bold text-gray-800 group-hover:text-green-700 transition-colors">
                                                            {{ $material->title }}
                                                        </h5>
                                                        <div class="flex items-center space-x-2 text-xs text-gray-500 mt-1">
                                                            <span class="bg-gray-100 px-2 py-0.5 rounded text-gray-600 font-medium">
                                                                {{ ucfirst(str_replace('_', ' ', $material->type)) }}
                                                            </span>
                                                            <span>•</span>
                                                            <span>Urutan: {{ $material->order }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="flex items-center space-x-1 opacity-60 group-hover:opacity-100 transition-opacity">
                                                    <button
                                                        onclick="editMaterial({{ $material->id }}, '{{ addslashes($material->title) }}', '{{ $material->type }}', {{ $material->order }}, '', '{{ $material->image_path }}')"
                                                        class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-full transition"
                                                        title="Edit Materi">
                                                        ✏️
                                                    </button>
                                                    <form action="{{ route('dosen.materials.destroy', $material->id) }}" method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus materi ini?')" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="event.stopPropagation();"
                                                            class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-full transition"
                                                            title="Hapus Materi">
                                                            🗑️
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-center text-gray-500 py-4">Belum ada materi. Klik "➕ Tambah" untuk menambahkan.
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Quizzes Tab -->
            <div x-show="tab === 'quizzes'" class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Daftar Kuis</h3>
                    <button onclick="openCreateQuizModal()"
                        class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                        ➕ Buat Kuis Baru
                    </button>
                </div>

                @if($quizzes->count() > 0)
                    <div class="space-y-4">
                        @foreach($quizzes as $quiz)
                            <div class="border-2 border-gray-200 rounded-lg p-6">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="text-xl font-bold text-gray-800">{{ $quiz->title }}</h4>
                                        <p class="text-gray-600 mt-1">{{ $quiz->description }}</p>
                                        <div class="flex space-x-4 mt-3 text-sm text-gray-500">
                                            <span>📝 {{ $quiz->questions->count() }} Pertanyaan</span>
                                            <span>⏱️ {{ $quiz->time_limit ?? 'Tidak terbatas' }} menit</span>
                                            <span>✅ Passing: {{ $quiz->passing_score }}%</span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="{{ route('dosen.questions.manage', $quiz->id) }}"
                                            class="text-green-600 hover:text-green-800 text-sm font-medium">
                                            📝 Kelola Soal
                                        </a>
                                        <button onclick="alert('Fitur edit kuis sedang dalam pengembangan')" class="text-blue-600 hover:text-blue-800 text-sm">Edit</button>
                                        <form action="{{ route('dosen.quizzes.destroy', $quiz->id) }}" method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="if(confirm('Yakin ingin menghapus kuis ini beserta semua soal dan nilainya?')) { this.closest('form').submit(); }" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 text-gray-500">
                        <p class="text-xl mb-2">📝</p>
                        <p>Belum ada kuis. Klik "Buat Kuis Baru" untuk membuat kuis pertama.</p>
                    </div>
                @endif
            </div>
            <!-- Certificate Settings Tab -->
            <div x-show="tab === 'settings'" class="p-8">
                <form action="{{ route('dosen.classes.certificate.update', $kelas->id) }}" method="POST"
                    enctype="multipart/form-data" class="max-w-2xl mx-auto">
                    @csrf
                    @method('PUT')

                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-8">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <span class="text-blue-500 text-xl">ℹ️</span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    Pengaturan ini akan digunakan untuk sertifikat yang digenerate otomatis saat mahasiswa
                                    menyelesaikan kelas ini.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Prefix Nomor Sertifikat</label>
                            <input type="text" name="cert_no_prefix" value="{{ $kelas->cert_no_prefix }}"
                                class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200 transition"
                                placeholder="Contoh: LMS/2025/WEB/">
                            <p class="text-xs text-gray-500 mt-1">Nomor urut akan ditambahkan otomatis di belakang prefix.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Upload Tanda Tangan
                                (Digital)</label>
                            @if($kelas->cert_signature)
                                <div class="mb-3">
                                    <p class="text-xs text-gray-500 mb-1">Tanda tangan saat ini:</p>
                                    <img src="{{ Storage::url($kelas->cert_signature) }}" alt="Signature"
                                        class="h-20 border border-gray-200 rounded p-1">
                                </div>
                            @endif
                            <input type="file" name="cert_signature" accept="image/*"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 transition">
                            <p class="text-xs text-gray-500 mt-1">Format: PNG/JPG (Transparan direkomendasikan). Max 2MB.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Upload Cover Modul</label>
                            @if($kelas->cover_image)
                                <div class="mb-3">
                                    <p class="text-xs text-gray-500 mb-1">Cover saat ini:</p>
                                    <img src="{{ Storage::url($kelas->cover_image) }}" alt="Cover Modul"
                                        class="h-32 object-cover border border-gray-200 rounded p-1">
                                </div>
                            @endif
                            <input type="file" name="cover_image" accept="image/*"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 transition">
                            <p class="text-xs text-gray-500 mt-1">Gunakan gambar dengan rasio 16:9 agar terlihat optimal. Max 2MB.</p>
                        </div>
                        
                        <div class="pt-4 border-t border-gray-200 flex justify-end">
                            <button type="submit"
                                class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-bold shadow-md">
                                Simpan Pengaturan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Add Material Modal -->
    <div id="addMaterialModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-3xl w-full p-8 max-h-[90vh] overflow-y-auto">
            <h3 class="text-2xl font-bold mb-6">Tambah Materi ke <span id="chapterTitle"></span></h3>

            <form action="{{ route('dosen.materials.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="chapter_id" id="material_chapter_id">

                <div class="space-y-4">
                    <div id="chapterSelectField">
                        <label class="block text-sm font-medium mb-2">Pilih Bab *</label>
                        <select name="chapter_id_select" id="chapter_id_select" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                            <option value="">Pilih Bab</option>
                            @foreach($chapters as $chapter)
                                <option value="{{ $chapter->id }}">{{ $chapter->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Judul Materi *</label>
                        <input type="text" name="title" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2"
                            placeholder="contoh: Konsep Literasi Keuangan Berkelanjutan">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Tipe Materi *</label>
                        <select name="type" id="materialType" required onchange="toggleMaterialFields()"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                            <option value="">Pilih Tipe</option>
                            <option value="theory">📚 Teori</option>
                            <option value="video">🎥 Video</option>
                            <option value="case_study">📖 Studi Kasus</option>
                            <option value="reflection">✅ Refleksi</option>
                        </select>
                    </div>

                    <div id="contentField">
                        <label class="block text-sm font-medium mb-2">Konten Materi *</label>
                        <textarea name="content" rows="6" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2"
                            placeholder="Tulis konten materi di sini..."></textarea>
                    </div>

                    <div id="videoField" class="hidden">
                        <label class="block text-sm font-medium mb-2">URL Video (YouTube Embed)</label>
                        <input type="url" name="video_url" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2"
                            placeholder="https://www.youtube.com/embed/...">
                    </div>

                    <div id="fileField" class="hidden">
                        <label class="block text-sm font-medium mb-2">Upload File (PDF, DOC, PPT)</label>
                        <input type="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                        <p class="text-xs text-gray-500 mt-1">Maksimal 10MB</p>
                    </div>

                    <div id="imageField" class="hidden">
                        <label class="block text-sm font-medium mb-2">Upload Gambar (JPG, PNG, GIF, WebP)</label>
                        <input type="file" name="image" accept="image/*"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                        <p class="text-xs text-gray-500 mt-1">Maksimal 5MB. Gambar akan ditampilkan kepada mahasiswa.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Urutan</label>
                        <input type="number" name="order" value="1" min="1"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                    </div>

                    <div class="flex space-x-4 pt-4">
                        <button type="submit"
                            class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-bold">
                            💾 Simpan Materi
                        </button>
                        <button type="button" onclick="closeAddMaterialModal()"
                            class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-bold">
                            Batal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Material Modal -->
    <div id="editMaterialModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-2xl w-full p-8">
            <h3 class="text-2xl font-bold mb-6">Edit Materi</h3>

            <form id="editMaterialForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Judul Materi *</label>
                        <input type="text" name="title" id="edit_title" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                    </div>

                    <div id="edit_video_field" class="hidden">
                        <label class="block text-sm font-medium mb-2">URL Video</label>
                        <input type="text" name="video_url" id="edit_video_url"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2"
                            placeholder="https://www.youtube.com/watch?v=...">
                        <p class="text-xs text-gray-500 mt-1">Masukkan link YouTube baru untuk mengupdate video</p>
                    </div>

                    <div id="edit_image_field" class="hidden">
                        <label class="block text-sm font-medium mb-2">Upload Gambar Baru</label>
                        <div id="edit_current_image" class="mb-2 hidden">
                            <p class="text-xs text-gray-500 mb-1">Gambar saat ini:</p>
                            <img id="edit_current_image_preview" src="" alt="Current Image" class="h-24 rounded border border-gray-200">
                        </div>
                        <input type="file" name="image" accept="image/*"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar. Maks 5MB.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Urutan</label>
                        <input type="number" name="order" id="edit_order" min="1"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                    </div>

                    <div class="flex space-x-4 pt-4">
                        <button type="submit"
                            class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-bold">
                            💾 Update
                        </button>
                        <button type="button" onclick="closeEditMaterialModal()"
                            class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-bold">
                            Batal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Create Quiz Modal (unchanged) -->
    <!-- Create Quiz Modal (Modern Layout) -->
    <div id="createQuizModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] flex flex-col shadow-2xl overflow-hidden">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-green-600 to-green-500 px-8 py-6 flex justify-between items-center shrink-0">
                <div class="text-white">
                    <h3 class="text-2xl font-bold">Buat Kuis Baru</h3>
                    <p class="text-green-100 text-sm opacity-90">Atur parameter dan konfigurasi ujian untuk kelas ini</p>
                </div>
                <button onclick="closeCreateQuizModal()" class="text-white hover:bg-white/20 p-2 rounded-full transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 md:p-8 overflow-y-auto custom-scrollbar flex-1 bg-gray-50/50">
                <form action="{{ route('dosen.quizzes.store') }}" method="POST" id="createQuizForm">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">
                        <!-- Left Column: Basic Info -->
                        <div class="lg:col-span-2 space-y-6">
                            <div class="bg-white p-5 md:p-6 rounded-xl border border-gray-200 shadow-sm space-y-5">
                                <h4 class="font-bold text-gray-800 border-b border-gray-100 pb-2 mb-4 flex items-center">
                                    <span class="bg-green-100 text-green-700 p-1.5 rounded-lg mr-2 text-xl">📝</span>
                                    Informasi Utama
                                </h4>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Judul Kuis <span
                                            class="text-red-500">*</span></label>
                                    <input type="text" name="title" required
                                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 focus:border-green-500 focus:ring-green-500 transition"
                                        placeholder="Judul Kuis (misal: Ujian Tengah Semester)">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Bab</label>
                                    <div class="relative">
                                        <select name="chapter_id"
                                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 focus:border-green-500 focus:ring-green-500 appearance-none bg-white">
                                            <option value="">-- Kuis Umum (Tidak terikat bab) --</option>
                                            @foreach($chapters as $chapter)
                                                <option value="{{ $chapter->id }}">{{ $chapter->order }}. {{ $chapter->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div
                                            class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                            ▼</div>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Hubungkan kuis ini dengan bab materi tertentu agar
                                        muncul di alur belajar.</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi / Instruksi</label>
                                    <textarea name="description" rows="4"
                                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 focus:border-green-500 focus:ring-green-500"
                                        placeholder="Jelaskan instruksi pengerjaan..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Settings -->
                        <div class="space-y-6">
                            <!-- Scoring & Integrity -->
                            <div class="bg-white p-5 md:p-6 rounded-xl border border-gray-200 shadow-sm space-y-5">
                                <h4 class="font-bold text-gray-800 border-b border-gray-100 pb-2 flex items-center">
                                    <span class="bg-blue-100 text-blue-700 p-1.5 rounded-lg mr-2 text-xl">⚙️</span>
                                    Parameter
                                </h4>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Passing Score (%)</label>
                                    <div class="relative">
                                        <input type="number" name="passing_score" value="70" min="0" max="100"
                                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 focus:border-green-500 focus:ring-green-500 pr-12">
                                        <span class="absolute right-4 top-2.5 text-gray-500 font-bold">%</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Nilai minimum untuk lulus.</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Durasi (Menit)</label>
                                    <div class="relative">
                                        <input type="number" name="time_limit" placeholder="∞" min="1"
                                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 pr-16 focus:border-green-500 focus:ring-green-500">
                                        <span
                                            class="absolute right-4 top-2.5 text-gray-400 text-sm font-medium">Bebas</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada batas waktu.</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Max Percobaan</label>
                                    <input type="number" name="max_attempts" placeholder="∞ (Tak Terbatas)" min="1"
                                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 focus:border-green-500 focus:ring-green-500">
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Full Width: Advanced Config -->
                        <div class="lg:col-span-3">
                            <div
                                class="bg-gradient-to-br from-indigo-50 to-blue-50 border border-indigo-100 rounded-xl p-5 md:p-6 shadow-sm">
                                <h4 class="font-bold text-indigo-900 mb-4 flex items-center">
                                    <span class="bg-indigo-200 text-indigo-700 p-1 rounded mr-2 text-sm">🛠️</span>
                                    Konfigurasi Lanjutan
                                </h4>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-3">
                                        <label
                                            class="flex items-start space-x-3 p-3 bg-white/60 rounded-lg hover:bg-white transition cursor-pointer border border-transparent hover:border-indigo-200">
                                            <input type="checkbox" name="randomize_questions"
                                                class="mt-1 w-5 h-5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 shrink-0">
                                            <div>
                                                <span class="block font-bold text-gray-800 text-sm">Acak Urutan Soal</span>
                                                <span class="text-xs text-gray-500">Setiap siswa akan mendapat urutan soal
                                                    yang berbeda.</span>
                                            </div>
                                        </label>

                                        <label
                                            class="flex items-start space-x-3 p-3 bg-white/60 rounded-lg hover:bg-white transition cursor-pointer border border-transparent hover:border-indigo-200">
                                            <input type="checkbox" name="randomize_answers"
                                                class="mt-1 w-5 h-5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 shrink-0">
                                            <div>
                                                <span class="block font-bold text-gray-800 text-sm">Acak Pilihan
                                                    Jawaban</span>
                                                <span class="text-xs text-gray-500">Pilihan A, B, C, D akan diacak untuk
                                                    setiap soal.</span>
                                            </div>
                                        </label>

                                        <label
                                            class="flex items-start space-x-3 p-3 bg-orange-50/60 rounded-lg hover:bg-orange-50 transition cursor-pointer border border-transparent hover:border-orange-200">
                                            <input type="checkbox" name="is_pretest"
                                                class="mt-1 w-5 h-5 text-orange-600 rounded border-gray-300 focus:ring-orange-500 shrink-0">
                                            <div>
                                                <span class="block font-bold text-orange-800 text-sm">Jadikan Pre-test</span>
                                                <span class="text-xs text-orange-600">Siswa wajib mengerjakan sebelum melihat materi. Max 1x percobaan.</span>
                                            </div>
                                        </label>

                                        <label
                                            class="flex items-start space-x-3 p-3 bg-purple-50/60 rounded-lg hover:bg-purple-50 transition cursor-pointer border border-transparent hover:border-purple-200">
                                            <input type="checkbox" name="is_posttest"
                                                class="mt-1 w-5 h-5 text-purple-600 rounded border-gray-300 focus:ring-purple-500 shrink-0">
                                            <div>
                                                <span class="block font-bold text-purple-800 text-sm">Jadikan Post-test</span>
                                                <span class="text-xs text-purple-600">Siswa wajib menyelesaikan untuk membuka Modul selanjutnya.</span>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="space-y-3">
                                        <div
                                            class="p-3 bg-white/60 rounded-lg border border-transparent hover:border-indigo-200">
                                            <label
                                                class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Metode
                                                Penilaian</label>
                                            <select name="grading_method"
                                                class="w-full bg-transparent border-0 border-b-2 border-indigo-200 focus:border-indigo-600 focus:ring-0 px-0 py-1 font-bold text-indigo-900 cursor-pointer">
                                                <option value="highest">🏆 Nilai Tertinggi (Highest)</option>
                                                <option value="average">📊 Rata-rata (Average)</option>
                                                <option value="last">⏱️ Percobaan Terakhir (Last)</option>
                                            </select>
                                        </div>

                                        <label
                                            class="flex items-center space-x-3 p-3 bg-white/60 rounded-lg hover:bg-white transition cursor-pointer border border-transparent hover:border-indigo-200">
                                            <input type="checkbox" name="show_score" value="1" checked
                                                class="w-5 h-5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 shrink-0">
                                            <span class="font-bold text-gray-800 text-sm">Tampilkan Nilai ke Siswa</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="p-6 bg-white border-t border-gray-100 flex justify-end space-x-3 shrink-0">
                <button type="button" onclick="closeCreateQuizModal()"
                    class="px-6 py-2.5 rounded-lg font-bold text-gray-600 hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="submit" form="createQuizForm"
                    class="px-8 py-2.5 rounded-lg font-bold text-white bg-green-600 hover:bg-green-700 shadow-lg shadow-green-200 transition transform hover:-translate-y-0.5">
                    ✨ Buat Kuis Sekarang
                </button>
            </div>
        </div>
    </div>
    </div>

    <script>
        function openAddMaterialModal(chapterId, chapterTitle) {
            const modal = document.getElementById('addMaterialModal');
            const chapterField = document.getElementById('chapterSelectField');
            const selectField = document.getElementById('chapter_id_select');
            const hiddenIdField = document.getElementById('material_chapter_id');

            if (chapterId) {
                chapterField.classList.add('hidden');
                selectField.value = chapterId;
                selectField.required = false;
                hiddenIdField.value = chapterId; // Set hidden input
                document.getElementById('chapterTitle').textContent = chapterTitle;
            } else {
                chapterField.classList.remove('hidden');
                selectField.value = ""; // Reset select
                selectField.required = true;
                hiddenIdField.value = ""; // Clear hidden input
                document.getElementById('chapterTitle').textContent = '';
            }

            modal.classList.remove('hidden');
        }

        function closeAddMaterialModal() {
            document.getElementById('addMaterialModal').classList.add('hidden');
        }

        function toggleMaterialFields() {
            const type = document.getElementById('materialType').value;
            const videoField = document.getElementById('videoField');
            const fileField = document.getElementById('fileField');

            const imageField = document.getElementById('imageField');

            if (type === 'video') {
                videoField.classList.remove('hidden');
                fileField.classList.add('hidden');
                imageField.classList.add('hidden');
            } else if (type === 'theory') {
                videoField.classList.add('hidden');
                fileField.classList.remove('hidden');
                imageField.classList.add('hidden');
            } else if (type === 'case_study' || type === 'reflection') {
                videoField.classList.add('hidden');
                fileField.classList.remove('hidden');
                imageField.classList.remove('hidden');
            } else {
                videoField.classList.add('hidden');
                fileField.classList.add('hidden');
                imageField.classList.add('hidden');
            }
        }

        function editMaterial(id, title, type, order, videoUrl, imagePath) {
            document.getElementById('edit_title').value = title;
            document.getElementById('edit_order').value = order;

            // Handle video URL field
            const videoField = document.getElementById('edit_video_field');
            const videoInput = document.getElementById('edit_video_url');

            if (type === 'video') {
                videoField.classList.remove('hidden');
                videoInput.value = videoUrl || '';
            } else {
                videoField.classList.add('hidden');
                videoInput.value = '';
            }

            // Handle image field
            const editImageField = document.getElementById('edit_image_field');
            const currentImageDiv = document.getElementById('edit_current_image');
            const currentImagePreview = document.getElementById('edit_current_image_preview');

            if (type === 'case_study' || type === 'reflection') {
                editImageField.classList.remove('hidden');
                if (imagePath) {
                    currentImageDiv.classList.remove('hidden');
                    currentImagePreview.src = '/storage/' + imagePath;
                } else {
                    currentImageDiv.classList.add('hidden');
                }
            } else {
                editImageField.classList.add('hidden');
                currentImageDiv.classList.add('hidden');
            }

            document.getElementById('editMaterialForm').action = `/dosen/materials/${id}`;
            document.getElementById('editMaterialModal').classList.remove('hidden');
        }

        function closeEditMaterialModal() {
            document.getElementById('editMaterialModal').classList.add('hidden');
        }

        function openCreateQuizModal() {
            document.getElementById('createQuizModal').classList.remove('hidden');
        }

        function closeCreateQuizModal() {
            document.getElementById('createQuizModal').classList.add('hidden');
        }

        // Chapter management functions
        function openAddChapterModal() {
            document.getElementById('addChapterModal').classList.remove('hidden');
        }

        function closeAddChapterModal() {
            document.getElementById('addChapterModal').classList.add('hidden');
        }

        function editChapter(id, title, description, icon, order) {
            document.getElementById('edit_chapter_title').value = title;
            document.getElementById('edit_chapter_description').value = description;
            document.getElementById('edit_chapter_icon').value = icon;
            document.getElementById('edit_chapter_order').value = order;
            document.getElementById('editChapterForm').action = `/dosen/chapters/${id}`;
            document.getElementById('editChapterModal').classList.remove('hidden');
        }

        function closeEditChapterModal() {
            document.getElementById('editChapterModal').classList.add('hidden');
        }

        function quickSelectEmoji(emoji, inputId) {
            document.getElementById(inputId).value = emoji;
        }
    </script>

    <!-- Add Chapter Modal -->
    <div id="addChapterModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-2xl w-full p-8">
            <h3 class="text-2xl font-bold mb-6">Tambah Bab Baru</h3>

            <form action="{{ route('dosen.chapters.store') }}" method="POST">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

                <div class="space-y-4">
                    @if($errors->any())
                        <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-4">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium mb-2">Judul Bab *</label>
                        <input type="text" name="title" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2"
                            placeholder="contoh: Literasi Digital dan Keuangan">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Deskripsi *</label>
                        <textarea name="description" rows="3" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2"
                            placeholder="Jelaskan topik yang akan dibahas dalam bab ini..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Icon Emoji</label>
                        <input type="text" name="icon" id="add_chapter_icon" maxlength="10"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2" placeholder="📘 (opsional)">

                        <!-- Emoji Quick Select -->
                        <div class="mt-2">
                            <p class="text-xs text-gray-500 mb-2">Pilih Cepat:</p>
                            <div class="flex flex-wrap gap-2 mb-2">
                                <button type="button" onclick="quickSelectEmoji('📘', 'add_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">📘</button>
                                <button type="button" onclick="quickSelectEmoji('📚', 'add_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">📚</button>
                                <button type="button" onclick="quickSelectEmoji('📝', 'add_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">📝</button>
                                <button type="button" onclick="quickSelectEmoji('🎓', 'add_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">🎓</button>
                                <button type="button" onclick="quickSelectEmoji('💡', 'add_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">💡</button>
                                <button type="button" onclick="quickSelectEmoji('⚡', 'add_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">⚡</button>
                                <button type="button" onclick="quickSelectEmoji('🔬', 'add_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">🔬</button>
                                <button type="button" onclick="quickSelectEmoji('⚖️', 'add_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">⚖️</button>
                                <button type="button" onclick="quickSelectEmoji('📊', 'add_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">📊</button>
                                <button type="button" onclick="quickSelectEmoji('🚀', 'add_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">🚀</button>
                            </div>
                            <p class="text-xs text-gray-400">💡 Tips: Di Windows, tekan <span
                                    class="bg-gray-100 px-1 rounded font-mono border">Win + .</span> untuk membuka panel
                                emoji lengkap.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Urutan *</label>
                        <input type="number" name="order" value="{{ $chapters->count() + 1 }}" min="1" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                    </div>

                    <div class="flex space-x-4 pt-4">
                        <button type="submit"
                            class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-bold">
                            💾 Simpan Bab
                        </button>
                        <button type="button" onclick="closeAddChapterModal()"
                            class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-bold">
                            Batal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Chapter Modal -->
    <div id="editChapterModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-2xl w-full p-8">
            <h3 class="text-2xl font-bold mb-6">Edit Bab</h3>

            <form id="editChapterForm" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Judul Bab *</label>
                        <input type="text" name="title" id="edit_chapter_title" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Deskripsi *</label>
                        <textarea name="description" id="edit_chapter_description" rows="3" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Icon Emoji</label>
                        <input type="text" name="icon" id="edit_chapter_icon" maxlength="10"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">

                        <!-- Emoji Quick Select -->
                        <div class="mt-2">
                            <p class="text-xs text-gray-500 mb-2">Pilih Cepat:</p>
                            <div class="flex flex-wrap gap-2 mb-2">
                                <button type="button" onclick="quickSelectEmoji('📘', 'edit_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">📘</button>
                                <button type="button" onclick="quickSelectEmoji('📚', 'edit_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">📚</button>
                                <button type="button" onclick="quickSelectEmoji('📝', 'edit_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">📝</button>
                                <button type="button" onclick="quickSelectEmoji('🎓', 'edit_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">🎓</button>
                                <button type="button" onclick="quickSelectEmoji('💡', 'edit_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">💡</button>
                                <button type="button" onclick="quickSelectEmoji('⚡', 'edit_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">⚡</button>
                                <button type="button" onclick="quickSelectEmoji('🔬', 'edit_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">🔬</button>
                                <button type="button" onclick="quickSelectEmoji('⚖️', 'edit_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">⚖️</button>
                                <button type="button" onclick="quickSelectEmoji('📊', 'edit_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">📊</button>
                                <button type="button" onclick="quickSelectEmoji('🚀', 'edit_chapter_icon')"
                                    class="hover:bg-gray-100 p-1 rounded">🚀</button>
                            </div>
                            <p class="text-xs text-gray-400">💡 Tips: Di Windows, tekan <span
                                    class="bg-gray-100 px-1 rounded font-mono border">Win + .</span> untuk membuka panel
                                emoji lengkap.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Urutan *</label>
                        <input type="number" name="order" id="edit_chapter_order" min="1" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                    </div>

                    <div class="flex space-x-4 pt-4">
                        <button type="submit"
                            class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-bold">
                            💾 Update Bab
                        </button>
                        <button type="button" onclick="closeEditChapterModal()"
                            class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-bold">
                            Batal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
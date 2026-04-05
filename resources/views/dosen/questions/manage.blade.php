@extends('layouts.app')

@section('title', 'Kelola Soal Kuis')

@section('content')
    <div class="max-w-6xl mx-auto" x-data="questionManager({{ $quiz->id }})">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $quiz->title }}</h2>
                <p class="text-gray-600">{{ $quiz->description }}</p>
            </div>
            <a href="{{ route('dosen.classes.materials', $kelas->id) }}"
                class="text-green-600 hover:text-green-800 font-medium">← Kembali</a>
        </div>

        <!-- Quiz Info -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="grid md:grid-cols-3 gap-6">
                <div>
                    <p class="text-sm text-gray-600">Total Soal</p>
                    <p class="text-2xl font-bold text-green-600">{{ $quiz->questions->count() }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Passing Score</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $quiz->passing_score }}%</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Waktu</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $quiz->time_limit ?? '∞' }} menit</p>
                </div>
            </div>
        </div>

        <!-- Add Question Button -->
        <div class="mb-6">
            <div class="flex space-x-4">
                <button @click="openModal('create')"
                    class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-bold shadow-lg flex items-center space-x-2">
                    <span>➕</span>
                    <span>Tambah Soal Baru</span>
                </button>

                <a href="{{ route('dosen.quizzes.preview', $quiz->id) }}" target="_blank"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-bold shadow-lg flex items-center space-x-2">
                    <span>👁️</span>
                    <span>Preview / Simulasi Kuis</span>
                </a>
            </div>
        </div>

        <!-- Questions List -->
        <div class="space-y-4">
            @forelse($quiz->questions as $index => $question)
                <div
                    class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition border border-transparent hover:border-green-200">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="bg-gray-200 text-gray-800 px-3 py-1 rounded-full text-sm font-medium">
                                    Soal #{{ $question->order }}
                                </span>
                                @if($question->type === 'multiple_choice')
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Pilihan Ganda</span>
                                @elseif($question->type === 'true_false')
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Benar/Salah</span>
                                @else
                                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Essay</span>
                                @endif
                                <span class="text-sm text-gray-600">{{ $question->points }} poin</span>
                            </div>

                            <p class="text-gray-800 font-medium mb-3 text-lg">{{ $question->question_text }}</p>

                            @if($question->image_path)
                                <img src="{{ asset('storage/' . $question->image_path) }}"
                                    class="max-h-48 rounded-lg mb-3 shadow-sm" alt="Soal Image">
                            @endif

                            @if($question->type === 'multiple_choice' && $question->options)
                                <div class="space-y-2 ml-4">
                                    @foreach($question->options as $key => $option)
                                        <div class="flex items-center space-x-3">
                                            <span
                                                class="w-8 h-8 rounded-full border-2 {{ $question->correct_answer === (string) $key ? 'border-green-600 bg-green-100 text-green-800 font-bold' : 'border-gray-300 text-gray-500' }} flex items-center justify-center text-sm">
                                                {{ chr(65 + $key) }}
                                            </span>
                                            <span
                                                class="{{ $question->correct_answer === (string) $key ? 'font-bold text-green-800' : 'text-gray-700' }}">
                                                {{ $option }}
                                            </span>
                                            @if($question->correct_answer === (string) $key)
                                                <span class="text-green-600">✓ Kunci Jawaban</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @elseif($question->type === 'true_false')
                                <p class="text-green-600 font-medium ml-4">
                                    Jawaban Benar: {{ $question->correct_answer === '1' ? 'Benar' : 'Salah' }}
                                </p>
                            @else
                                <div class="bg-gray-50 p-3 rounded-lg ml-4">
                                    <p class="text-sm text-gray-600 italic">Jawaban essay akan dinilai manual oleh dosen</p>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col space-y-2 ml-4">
                            <button @click="openModal('edit', {{ json_encode($question) }})"
                                class="bg-blue-100 text-blue-600 hover:bg-blue-200 px-4 py-2 rounded-lg transition text-sm font-bold flex items-center justify-center space-x-1">
                                <span>✏️</span> <span>Edit</span>
                            </button>
                            <form action="{{ route('dosen.questions.destroy', $question->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus soal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full bg-red-100 text-red-600 hover:bg-red-200 px-4 py-2 rounded-lg transition text-sm font-bold flex items-center justify-center space-x-1">
                                    <span>🗑️</span> <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-yellow-50 border-2 border-yellow-200 rounded-xl p-10 text-center">
                    <span class="text-6xl mb-4 block">📝</span>
                    <h3 class="text-2xl font-bold text-yellow-900 mb-2">Belum Ada Soal</h3>
                    <p class="text-yellow-700 mb-6">Mulai buat soal kuis Anda dengan mengklik tombol di bawah ini.</p>
                    <button @click="openModal('create')"
                        class="bg-yellow-600 text-white px-6 py-3 rounded-lg hover:bg-yellow-700 transition font-bold">
                        Buat Soal Pertama
                    </button>
                </div>
            @endforelse
        </div>

        <!-- Question Form Modal (Add & Edit) -->
        <div x-show="showModal" style="display: none;"
            class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4 backdrop-blur-sm"
            x-transition>
            <div class="bg-white rounded-xl max-w-4xl w-full p-8 max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h3 class="text-2xl font-bold" x-text="mode === 'create' ? 'Tambah Soal Baru' : 'Edit Soal'"></h3>
                    <button @click="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>

                <form :action="formAction" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 space-y-4 md:space-y-0">
                        <!-- Left Column: Settings -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Tipe Soal *</label>
                                <select name="type" x-model="formData.type" required
                                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:border-green-500 focus:ring-green-500">
                                    <option value="multiple_choice">Pilihan Ganda</option>
                                    <option value="true_false">Benar/Salah</option>
                                    <option value="essay">Essay/Jawaban Singkat</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Poin Soal</label>
                                <input type="number" name="points" x-model="formData.points" min="1" required
                                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-3">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Urutan Soal</label>
                                <input type="number" name="order" x-model="formData.order" min="1" required
                                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-3">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Gambar Pendukung
                                    (Opsional)</label>
                                <div x-show="formData.image_path && mode === 'edit'" class="mb-2 relative w-32">
                                    <img :src="'/storage/' + formData.image_path" class="w-full rounded-lg border">
                                    <p class="text-xs text-gray-500 mt-1">Gambar saat ini</p>
                                </div>
                                <input type="file" name="image" accept="image/*"
                                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                            </div>
                        </div>

                        <!-- Right Column: Question & Answers -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Pertanyaan *</label>
                                <textarea name="question_text" x-model="formData.question_text" rows="4" required
                                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 text-lg"
                                    placeholder="Tulis pertanyaan di sini..."></textarea>
                            </div>

                            <!-- Multiple Choice Interface -->
                            <div x-show="formData.type === 'multiple_choice'" x-transition
                                class="space-y-4 bg-gray-50 p-6 rounded-xl border border-gray-200">
                                <label class="block text-sm font-bold text-gray-700">Pilihan Jawaban</label>
                                <p class="text-xs text-gray-500 mb-2">Klik tombol radio (bulat) di sebelah kiri untuk
                                    menentukan kunci jawaban.</p>

                                <template x-for="(option, index) in formData.options" :key="index">
                                    <div
                                        class="flex items-center space-x-3 group p-2 -mx-2 rounded-lg hover:bg-white hover:shadow-sm border border-transparent hover:border-gray-200 transition">
                                        <!-- Correct Answer Radio -->
                                        <div class="relative flex items-center justify-center"
                                            title="Tandai sebagai jawaban benar">
                                            <input type="radio" name="correct_answer_mc" :value="index"
                                                x-model="formData.correct_answer"
                                                class="w-5 h-5 text-green-600 focus:ring-green-500 border-gray-300 cursor-pointer"
                                                required>
                                        </div>

                                        <!-- Label A, B, C -->
                                        <span class="text-sm font-bold text-gray-500 w-6 text-center"
                                            x-text="String.fromCharCode(65 + index)"></span>

                                        <!-- Input Field -->
                                        <input type="text" name="options[]" x-model="formData.options[index]"
                                            class="flex-1 border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition"
                                            :placeholder="'Pilihan ' + String.fromCharCode(65 + index)"
                                            :required="formData.type === 'multiple_choice' && index < 2">

                                        <!-- Remove Button -->
                                        <button type="button" @click="removeOption(index)"
                                            x-show="formData.options.length > 2"
                                            class="text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-full p-2 transition"
                                            title="Hapus Opsi">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </div>
                                </template>

                                <button type="button" @click="addOption()"
                                    class="mt-2 flex items-center space-x-2 text-green-600 hover:text-green-800 font-bold px-3 py-2 rounded-lg hover:bg-green-50 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span>Tambah Pilihan Lain</span>
                                </button>
                            </div>

                            <!-- True/False Interface -->
                            <div x-show="formData.type === 'true_false'" x-transition
                                class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Kunci Jawaban</label>
                                <div class="flex space-x-4">
                                    <label
                                        class="flex items-center space-x-2 cursor-pointer p-3 border-2 rounded-lg hover:bg-green-50"
                                        :class="formData.correct_answer == '1' ? 'border-green-500 bg-green-50' : 'border-gray-200'">
                                        <input type="radio" name="correct_answer_tf" value="1"
                                            x-model="formData.correct_answer"
                                            class="text-green-600 focus:ring-green-500 h-5 w-5">
                                        <span class="font-bold">Benar</span>
                                    </label>
                                    <label
                                        class="flex items-center space-x-2 cursor-pointer p-3 border-2 rounded-lg hover:bg-red-50"
                                        :class="formData.correct_answer == '0' ? 'border-red-500 bg-red-50' : 'border-gray-200'">
                                        <input type="radio" name="correct_answer_tf" value="0"
                                            x-model="formData.correct_answer"
                                            class="text-red-600 focus:ring-red-500 h-5 w-5">
                                        <span class="font-bold">Salah</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Essay Interface -->
                            <div x-show="formData.type === 'essay'" x-transition
                                class="bg-blue-50 border-2 border-blue-100 p-4 rounded-xl">
                                <p class="text-sm text-blue-800 font-medium">
                                    ℹ️ Soal essay dinilai manual. Tidak ada kunci jawaban otomatis yang perlu diinputkan
                                    sistem.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex space-x-4 pt-8 border-t mt-6">
                        <button type="submit"
                            class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-bold shadow-md text-lg">
                            <span x-text="mode === 'create' ? '💾 Simpan Soal' : '💾 Update Soal'"></span>
                        </button>
                        <button type="button" @click="closeModal()"
                            class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-bold text-lg">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('questionManager', (quizId) => ({
                showModal: false,
                mode: 'create', // 'create' or 'edit'
                quizId: quizId,
                formAction: '',
                formData: {
                    id: null,
                    type: 'multiple_choice',
                    question_text: '',
                    points: 5,
                    order: 1,
                    options: ['', '', '', ''],
                    correct_answer: 0,
                    image_path: null
                },

                init() {
                    // Initial setup if needed
                },

                openModal(mode, question = null) {
                    this.mode = mode;
                    this.showModal = true;
                    this.formAction = mode === 'create'
                        ? '{{ route("dosen.questions.store") }}'
                        : '/dosen/questions/' + (question ? question.id : '');

                    if (mode === 'edit' && question) {
                        this.formData = {
                            id: question.id,
                            type: question.type,
                            question_text: question.question_text,
                            points: question.points,
                            order: question.order,
                            options: question.options ? question.options : ['', '', '', ''],
                            correct_answer: question.correct_answer,
                            image_path: question.image_path
                        };
                        // Ensure options is an array
                        if (!Array.isArray(this.formData.options) && typeof this.formData.options === 'object') {
                            this.formData.options = Object.values(this.formData.options);
                        }
                    } else {
                        // Reset for create
                        this.formData = {
                            id: null,
                            type: 'multiple_choice',
                            question_text: '',
                            points: 5,
                            order: {{ $quiz->questions->count() + 1 }},
                            options: ['', '', '', ''],
                            correct_answer: 0,
                            image_path: null
                        };
                    }
                },

                closeModal() {
                    this.showModal = false;
                },

                addOption() {
                    this.formData.options.push('');
                },

                removeOption(index) {
                    this.formData.options.splice(index, 1);
                    if (this.formData.correct_answer == index) {
                        this.formData.correct_answer = 0;
                    } else if (this.formData.correct_answer > index) {
                        this.formData.correct_answer--;
                    }
                }
            }));
        });
    </script>
@endsection
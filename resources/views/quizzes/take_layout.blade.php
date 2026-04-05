<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian: {{ $quiz->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#10b981',
                        secondary: '#059669',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        .no-select {
            user-select: none;
        }
    </style>
</head>

<body class="bg-gray-100 font-sans h-screen flex flex-col overflow-hidden"
    x-data="quizEngine({{ json_encode($quiz) }}, {{ json_encode($questions) }})">

    <!-- Header -->
    <header class="bg-white shadow-sm z-20 flex justify-between items-center px-6 py-4">
        <div class="flex items-center space-x-4">
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-xl">📝</div>
            <div>
                <h1 class="text-lg font-bold text-gray-800 leading-tight">{{ $quiz->title }}</h1>
                <p class="text-xs text-gray-500">Total Soal: <span x-text="questions.length"></span> | Passing Score:
                    {{ $quiz->passing_score }}%
                </p>
            </div>
        </div>

        <div class="flex items-center space-x-6">
            <!-- Timer -->
            <div class="flex items-center bg-red-50 text-red-700 px-4 py-2 rounded-lg border border-red-200 shadow-sm"
                x-show="timeLimit > 0">
                <span class="text-xl mr-2">⏰</span>
                <div class="text-center">
                    <p class="text-xs text-red-500 uppercase font-bold tracking-wider">Sisa Waktu</p>
                    <p class="text-xl font-mono font-bold" x-text="formattedTime"></p>
                </div>
            </div>

            <!-- User Info -->
            <div class="text-right hidden md:block">
                <p class="text-sm font-bold text-gray-800">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500">{{ auth()->user()->role === 'dosen' ? 'Mode Preview' : 'Mahasiswa' }}
                </p>
            </div>

            <!-- Mobile Nav Toggle -->
            <button @click="mobileNavOpen = !mobileNavOpen"
                class="lg:hidden p-2 rounded-lg hover:bg-gray-100 text-gray-600">
                <span class="text-2xl">☰</span>
            </button>
        </div>
    </header>

    <!-- Main Layout -->
    <main class="flex-1 flex overflow-hidden">

        <!-- Left: Question Area -->
        <div class="flex-1 overflow-y-auto p-6 md:p-8 custom-scrollbar">
            <div class="max-w-4xl mx-auto">
                <div
                    class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden min-h-[60vh] flex flex-col">

                    <!-- Question Header -->
                    <div class="bg-gray-50 px-8 py-4 border-b border-gray-200 flex justify-between items-center">
                        <span class="text-sm font-bold text-gray-500 uppercase tracking-wider">Soal No. <span
                                x-text="currentQuestionIndex + 1"></span></span>
                        <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full font-bold"
                            x-text="currentQuestion.points + ' Poin'"></span>
                    </div>

                    <!-- Flag / Ragu-ragu Checkbox -->
                    <div class="px-8 pt-4 pb-0 flex justify-end">
                        <label class="flex items-center space-x-2 cursor-pointer select-none">
                            <input type="checkbox" x-model="flags[currentQuestion.id]"
                                class="w-5 h-5 text-yellow-500 rounded focus:ring-yellow-500 border-gray-300">
                            <span class="text-sm font-bold text-yellow-600">Ragu-ragu 🚩</span>
                        </label>
                    </div>

                    <!-- Question Content -->
                    <div class="p-8 flex-1">
                        <p class="text-xl text-gray-800 leading-relaxed mb-6 font-medium"
                            x-text="currentQuestion.question_text"></p>

                        <template x-if="currentQuestion.image_path">
                            <img :src="'/storage/' + currentQuestion.image_path"
                                class="max-w-full max-h-80 rounded-lg mb-6 shadow-sm border border-gray-100 mx-auto">
                        </template>

                        <!-- Answer Options -->
                        <div class="space-y-3">
                            <!-- Multiple Choice -->
                            <template x-if="currentQuestion.type === 'multiple_choice'">
                                <template x-for="(option, idx) in currentQuestion.options" :key="idx">
                                    <label
                                        class="flex items-center p-4 border-2 rounded-xl cursor-pointer transition hover:bg-green-50 group no-select"
                                        :class="answers[currentQuestion.id] == idx ? 'border-green-500 bg-green-50 ring-1 ring-green-500' : 'border-gray-200'">
                                        <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center mr-4 text-sm font-bold transition"
                                            :class="answers[currentQuestion.id] == idx ? 'border-green-600 bg-green-600 text-white' : 'border-gray-300 text-gray-500 group-hover:border-green-400'">
                                            <span x-text="String.fromCharCode(65 + idx)"></span>
                                        </div>
                                        <input type="radio" :name="'q_' + currentQuestion.id" :value="idx"
                                            x-model="answers[currentQuestion.id]" class="hidden">
                                        <span class="text-gray-700 text-lg group-hover:text-gray-900"
                                            x-text="option"></span>
                                    </label>
                                </template>
                            </template>

                            <!-- True/False -->
                            <template x-if="currentQuestion.type === 'true_false'">
                                <div class="grid grid-cols-2 gap-4">
                                    <label
                                        class="flex flex-col items-center justify-center p-6 border-2 rounded-xl cursor-pointer transition hover:bg-green-50 text-center space-y-2 h-32"
                                        :class="answers[currentQuestion.id] == '1' ? 'border-green-500 bg-green-50 ring-1 ring-green-500' : 'border-gray-200'">
                                        <span class="text-3xl">✅</span>
                                        <span class="text-lg font-bold text-gray-700">Benar</span>
                                        <input type="radio" :name="'q_' + currentQuestion.id" value="1"
                                            x-model="answers[currentQuestion.id]" class="hidden">
                                    </label>
                                    <label
                                        class="flex flex-col items-center justify-center p-6 border-2 rounded-xl cursor-pointer transition hover:bg-red-50 text-center space-y-2 h-32"
                                        :class="answers[currentQuestion.id] == '0' ? 'border-red-500 bg-red-50 ring-1 ring-red-500' : 'border-gray-200'">
                                        <span class="text-3xl">❌</span>
                                        <span class="text-lg font-bold text-gray-700">Salah</span>
                                        <input type="radio" :name="'q_' + currentQuestion.id" value="0"
                                            x-model="answers[currentQuestion.id]" class="hidden">
                                    </label>
                                </div>
                            </template>

                            <!-- Essay -->
                            <template x-if="currentQuestion.type === 'essay'">
                                <div>
                                    <textarea x-model="answers[currentQuestion.id]" rows="6"
                                        class="w-full border-2 border-gray-300 rounded-xl p-4 focus:border-green-500 focus:ring-green-500 text-lg"
                                        placeholder="Ketik jawaban Anda di sini..."></textarea>
                                    <p class="text-sm text-gray-500 mt-2 text-right">Jawaban akan disimpan otomatis.</p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Navigation Footer -->
                    <div class="bg-gray-50 px-8 py-4 border-t border-gray-200 flex justify-between items-center">
                        <button @click="prevQuestion()" :disabled="currentQuestionIndex === 0"
                            class="px-6 py-2 rounded-lg font-bold transition flex items-center space-x-2"
                            :class="currentQuestionIndex === 0 ? 'text-gray-300 cursor-not-allowed' : 'text-gray-600 hover:bg-gray-200'">
                            <span>⬅️</span> <span>Sebelumnya</span>
                        </button>

                        <button @click="nextQuestion()" x-show="currentQuestionIndex < questions.length - 1"
                            class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition font-bold shadow-md flex items-center space-x-2">
                            <span>Selanjutnya</span> <span>➡️</span>
                        </button>

                        <button @click="submitQuiz()" x-show="currentQuestionIndex === questions.length - 1"
                            class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition font-bold shadow-md flex items-center space-x-2">
                            <span>🏁</span> <span>Selesaikan Ujian</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Backdrop -->
        <div x-show="mobileNavOpen" x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
            @click="mobileNavOpen = false" style="display: none;"></div>

        <!-- Right: Navigator & Info -->
        <aside
            class="w-80 bg-white shadow-xl border-l border-gray-200 fixed inset-y-0 right-0 z-50 transform transition-transform duration-300 lg:static lg:transform-none lg:flex flex-col"
            :class="mobileNavOpen ? 'translate-x-0' : 'translate-x-full lg:translate-x-0'">
            <div class="p-6 border-b border-gray-200 bg-gray-50">
                <h3 class="font-bold text-gray-700 mb-1">Navigasi Soal</h3>
                <p class="text-xs text-gray-500">Klik nomor untuk melompat ke soal.</p>
            </div>

            <div class="flex-1 overflow-y-auto p-6"
                style="background-image: radial-gradient(#e5e7eb 1px, transparent 1px); background-size: 20px 20px;">
                <div class="grid grid-cols-4 gap-3">
                    <template x-for="(q, idx) in questions" :key="q.id">
                        <button @click="currentQuestionIndex = idx"
                            class="aspect-square rounded-lg flex items-center justify-center text-sm font-bold border-2 transition relative overflow-hidden"
                            :class="{
                                'border-green-500 bg-green-100 text-green-800': idx === currentQuestionIndex,
                                'bg-yellow-100 border-yellow-400 text-yellow-800 ring-1 ring-yellow-400': flags[q.id] && idx !== currentQuestionIndex,
                                'bg-blue-50 border-blue-200 text-blue-700': idx !== currentQuestionIndex && answers[q.id] && !flags[q.id],
                                'border-gray-200 bg-white text-gray-600 hover:border-green-300': idx !== currentQuestionIndex && !answers[q.id]
                            }">
                            <span x-text="idx + 1"></span>

                            <!-- Indicators -->
                            <div x-show="flags[q.id]" class="absolute top-0 right-1 text-xs">🚩</div>
                            <div x-show="answers[q.id] && !flags[q.id]"
                                class="absolute bottom-1 right-1 w-2 h-2 bg-blue-500 rounded-full"></div>
                        </button>
                    </template>
                </div>

                <div class="mt-8 space-y-3">
                    <div class="flex items-center space-x-2 text-xs text-gray-600">
                        <div class="w-3 h-3 bg-green-100 border border-green-500 rounded"></div>
                        <span>Sedang dikerjakan</span>
                    </div>
                    <div class="flex items-center space-x-2 text-xs text-gray-600">
                        <div class="w-3 h-3 bg-blue-50 border border-blue-200 rounded"></div>
                        <span>Sudah dijawab</span>
                    </div>
                    <div class="flex items-center space-x-2 text-xs text-gray-600">
                        <div class="w-3 h-3 bg-white border border-gray-200 rounded"></div>
                        <div class="flex items-center space-x-2 text-xs text-gray-600">
                            <div class="w-3 h-3 bg-white border border-gray-200 rounded"></div>
                            <span>Belum dijawab</span>
                        </div>
                        <div class="flex items-center space-x-2 text-xs text-gray-600">
                            <div class="w-3 h-3 bg-yellow-100 border border-yellow-400 rounded"></div>
                            <span>Ragu-ragu</span>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t border-gray-200 bg-gray-50">
                    <button @click="submitQuiz()"
                        class="w-full bg-red-100 text-red-600 hover:bg-red-200 py-3 rounded-lg font-bold border border-red-200 transition">
                        Hentikan Ujian
                    </button>
                </div>
        </aside>

    </main>

    <!-- JS Logic -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('quizEngine', (quiz, initialQuestions) => ({
                questions: initialQuestions,
                currentQuestionIndex: 0,
                currentQuestionIndex: 0,
                answers: {}, // Stores answers by question ID
                flags: {}, // Stores flagged/doubtful status
                mobileNavOpen: false,
                timeLimit: quiz.time_limit ? quiz.time_limit * 60 : 0, // seconds
                timeLeft: 0,
                timerInterval: null,

                get currentQuestion() {
                    return this.questions[this.currentQuestionIndex];
                },

                get formattedTime() {
                    const hours = Math.floor(this.timeLeft / 3600);
                    const minutes = Math.floor((this.timeLeft % 3600) / 60);
                    const seconds = this.timeLeft % 60;

                    if (hours > 0) {
                        return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                    }
                    return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                },

                init() {
                    // Initialize answers object (load from local storage if student?)
                    // For preview, we start fresh.

                    if (this.timeLimit > 0) {
                        this.timeLeft = this.timeLimit;
                        this.startTimer();
                    }
                },

                startTimer() {
                    this.timerInterval = setInterval(() => {
                        if (this.timeLeft > 0) {
                            this.timeLeft--;
                        } else {
                            this.finishTime();
                        }
                    }, 1000);
                },

                nextQuestion() {
                    if (this.currentQuestionIndex < this.questions.length - 1) {
                        this.currentQuestionIndex++;
                    }
                },

                prevQuestion() {
                    if (this.currentQuestionIndex > 0) {
                        this.currentQuestionIndex--;
                    }
                },

                finishTime() {
                    clearInterval(this.timerInterval);
                    alert('Waktu Habis! Jawaban Anda akan dikirim otomatis.');
                    this.submitQuiz(true); // Force submit
                },

                submitQuiz(force = false) {
                    if (force || confirm('Apakah Anda yakin ingin menyelesaikan ujian ini?')) {

                        // If preview mode, just show alert
                        if ('{{ auth()->user()->role }}' === 'dosen') {
                            alert('Ini adalah Mode Preview. Dalam mode nyata, data ini akan dikirim ke server.\n\nContoh Data Jawaban:\n' + JSON.stringify(this.answers, null, 2));
                            window.close(); // Try to close tab
                            return;
                        }

                        // Create a hidden form and submit
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '{{ route("quizzes.submit", $quiz->id) }}';

                        // Add CSRF token
                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';
                        form.appendChild(csrfToken);

                        // Add answers
                        for (const [questionId, answerValue] of Object.entries(this.answers)) {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'q_' + questionId;
                            input.value = answerValue;
                            form.appendChild(input);
                        }

                        document.body.appendChild(form);
                        form.submit();
                    }
                }
            }));
        });
    </script>
</body>

</html>
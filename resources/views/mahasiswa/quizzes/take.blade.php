<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian: {{ $quiz->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        [x-cloak] {
            display: none !important;
        }

        .no-select {
            user-select: none;
        }
    </style>
</head>

<body class="bg-gray-100 font-sans h-screen flex flex-col overflow-hidden" x-data="quizEngine()">

    <!-- Header -->
    <header class="bg-white shadow-sm z-20 flex justify-between items-center px-6 py-4">
        <div class="flex items-center space-x-4">
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-xl">📝</div>
            <div>
                <h1 class="text-lg font-bold text-gray-800 leading-tight">{{ $quiz->title }}</h1>
                <p class="text-xs text-gray-500">Soal: {{ $quiz->questions->count() }} | Passing:
                    {{ $quiz->passing_score }}%</p>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <!-- Timer (if set) -->
            @if($quiz->time_limit)
                <div class="flex items-center bg-red-50 text-red-700 px-4 py-2 rounded-lg border border-red-200">
                    <span class="mr-2">⏰</span>
                    <span class="font-mono font-bold text-xl" x-text="formattedTime"></span>
                </div>
            @endif
            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-red-500 text-sm font-bold">Keluar</a>
        </div>
    </header>

    <!-- Main Layout -->
    <main class="flex-1 flex overflow-hidden">
        <!-- Question Area -->
        <div class="flex-1 overflow-y-auto p-6 md:p-8">
            <div
                class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden min-h-[60vh] flex flex-col">
                <form id="quizForm" action="{{ route('quizzes.submit', $quiz->id) }}" method="POST"
                    class="h-full flex flex-col">
                    @csrf

                    <!-- Questions Loop (Hidden/Shown via Alpine) -->
                    @foreach($quiz->questions as $index => $question)
                        <div x-show="currentQuestionIndex === {{ $index }}" class="flex-1 flex flex-col">
                            <!-- Header -->
                            <div class="bg-gray-50 px-8 py-4 border-b border-gray-200 flex justify-between items-center">
                                <span class="text-sm font-bold text-gray-500 uppercase">Soal No. {{ $index + 1 }}</span>
                                <span
                                    class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full font-bold">{{ $question->points }}
                                    Poin</span>
                            </div>

                            <!-- Content -->
                            <div class="p-8 flex-1">
                                <p class="text-xl text-gray-800 leading-relaxed mb-6 font-medium">
                                    {{ $question->question_text }}</p>
                                @if($question->image_path)
                                    <img src="{{ Storage::url($question->image_path) }}"
                                        class="max-w-full max-h-80 rounded-lg mb-6 shadow-sm mx-auto">
                                @endif

                                <!-- Options -->
                                <div class="space-y-3">
                                    @if($question->type === 'multiple_choice')
                                        @foreach($question->options as $optIndex => $option)
                                            <label
                                                class="flex items-center p-4 border-2 rounded-xl cursor-pointer transition hover:bg-green-50"
                                                :class="answers[{{ $question->id }}] == '{{ $optIndex }}' ? 'border-green-500 bg-green-50' : 'border-gray-200'">
                                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $optIndex }}"
                                                    x-model="answers[{{ $question->id }}]" class="hidden">
                                                <span class="text-gray-700 text-lg">{{ $option }}</span>
                                            </label>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Navigation Footer -->
                    <div
                        class="bg-gray-50 px-8 py-4 border-t border-gray-200 flex justify-between items-center mt-auto">
                        <button type="button" @click="prevQuestion()" :disabled="currentQuestionIndex === 0"
                            class="px-6 py-2 rounded-lg font-bold transition text-gray-600 hover:bg-gray-200 disabled:opacity-50">
                            ⬅️ Sebelumnya
                        </button>

                        <div x-show="currentQuestionIndex < totalQuestions - 1">
                            <button type="button" @click="nextQuestion()"
                                class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition font-bold shadow-md">
                                Selanjutnya ➡️
                            </button>
                        </div>

                        <div x-show="currentQuestionIndex === totalQuestions - 1">
                            <button type="submit" onclick="return confirm('Yakin ingin menyelesaikan ujian?')"
                                class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition font-bold shadow-md">
                                🏁 Selesaikan Ujian
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('quizEngine', () => ({
                currentQuestionIndex: 0,
                totalQuestions: {{ $quiz->questions->count() }},
                answers: {},
                timeLimit: {{ $quiz->time_limit ? $quiz->time_limit * 60 : 0 }},
                timeLeft: {{ $quiz->time_limit ? $quiz->time_limit * 60 : 0 }},
                timerInterval: null,

                init() {
                    if (this.timeLimit > 0) {
                        this.startTimer();
                    }
                },

                get formattedTime() {
                    const minutes = Math.floor(this.timeLeft / 60);
                    const seconds = this.timeLeft % 60;
                    return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                },

                startTimer() {
                    this.timerInterval = setInterval(() => {
                        if (this.timeLeft > 0) {
                            this.timeLeft--;
                        } else {
                            clearInterval(this.timerInterval);
                            alert('Waktu Habis!');
                            document.getElementById('quizForm').submit();
                        }
                    }, 1000);
                },

                nextQuestion() {
                    if (this.currentQuestionIndex < this.totalQuestions - 1) {
                        this.currentQuestionIndex++;
                    }
                },

                prevQuestion() {
                    if (this.currentQuestionIndex > 0) {
                        this.currentQuestionIndex--;
                    }
                }
            }));
        });
    </script>
</body>

</html>
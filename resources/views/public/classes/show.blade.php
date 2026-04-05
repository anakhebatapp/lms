<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kelas->name }} - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0066A1',
                        secondary: '#004B7A',
                        accent: '#00A3E0',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>

<body class="font-sans bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-200">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                    <span class="text-white text-xl font-bold">📚</span>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">LMS Literasi Keuangan</h1>
                    <p class="text-xs text-gray-500">Cerdas Finansial, Peduli Lingkungan</p>
                </div>
            </div>
            <nav class="flex space-x-4 items-center">
                <a href="{{ url('/') }}" class="text-gray-600 hover:text-primary transition font-medium text-sm">Beranda</a>
                <a href="{{ route('public.classes.index') }}" class="text-gray-600 hover:text-primary transition font-medium text-sm">Kelas</a>
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="bg-primary text-white px-5 py-2 rounded-lg hover:bg-secondary transition text-sm font-semibold">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-primary font-medium text-sm">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="bg-primary text-white px-5 py-2 rounded-lg hover:bg-secondary transition text-sm font-semibold">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="bg-gradient-to-br from-primary via-secondary to-primary text-white py-12">
        <div class="container mx-auto px-6">
            <div class="flex items-center text-sm text-blue-100 mb-3">
                <a href="{{ url('/') }}" class="hover:text-white transition">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('public.classes.index') }}" class="hover:text-white transition">Kelas</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ $kelas->name }}</span>
            </div>
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-3">
                        <span class="bg-white/20 backdrop-blur-sm text-white text-sm font-bold px-4 py-1.5 rounded-full border border-white/30">
                            {{ $kelas->code }}
                        </span>
                        <span class="bg-white/20 backdrop-blur-sm text-white text-sm px-4 py-1.5 rounded-full border border-white/30">
                            {{ $kelas->semester }} {{ $kelas->academic_year }}
                        </span>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold mb-3">{{ $kelas->name }}</h1>
                    <p class="text-blue-100 text-lg flex items-center">
                        <span class="mr-2">👨‍🏫</span> {{ $kelas->dosen->name ?? 'N/A' }}
                    </p>
                </div>
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/20 text-center">
                        <p class="text-2xl font-bold">{{ $totalChapters }}</p>
                        <p class="text-xs text-blue-100">Bab</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/20 text-center">
                        <p class="text-2xl font-bold">{{ $totalMaterials }}</p>
                        <p class="text-xs text-blue-100">Materi</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/20 text-center">
                        <p class="text-2xl font-bold">{{ $totalStudents }}</p>
                        <p class="text-xs text-blue-100">Mahasiswa</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Main Content -->
            <main class="lg:col-span-2 space-y-6">
                
                <!-- About Class -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <span class="w-8 h-8 bg-primary/10 text-primary rounded-lg flex items-center justify-center mr-2 text-sm">ℹ️</span>
                        Tentang Kelas Ini
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $kelas->description ?? 'Kelas ini dirancang untuk meningkatkan pemahaman Anda tentang literasi keuangan dengan pendekatan berkelanjutan yang peduli terhadap lingkungan.' }}
                    </p>
                </div>

                <!-- Course Content Preview -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <span class="w-8 h-8 bg-primary/10 text-primary rounded-lg flex items-center justify-center mr-2 text-sm">📖</span>
                        Konten Pembelajaran
                    </h2>
                    
                    @if($kelas->chapters->count() > 0)
                        <div class="space-y-4">
                            @foreach($kelas->chapters as $index => $chapter)
                                <div class="border border-gray-200 rounded-lg overflow-hidden">
                                    <div class="bg-gray-50 px-5 py-4 flex items-center justify-between">
                                        <h3 class="font-bold text-gray-800 flex items-center">
                                            <span class="w-8 h-8 bg-primary text-white rounded-lg flex items-center justify-center text-sm mr-3">
                                                {{ $index + 1 }}
                                            </span>
                                            {{ $chapter->title }}
                                        </h3>
                                        <span class="text-xs text-gray-500 bg-white px-3 py-1 rounded-full border border-gray-200">
                                            {{ $chapter->materials->count() }} Materi
                                        </span>
                                    </div>
                                    
                                    @if($chapter->materials->count() > 0)
                                        <div class="divide-y divide-gray-100">
                                            @foreach($chapter->materials as $material)
                                                <div class="px-5 py-3 flex items-center justify-between hover:bg-gray-50 transition">
                                                    <div class="flex items-center space-x-3">
                                                        <span class="text-xl">
                                                            @switch($material->type)
                                                                @case('video') 📺 @break
                                                                @case('pdf') 📄 @break
                                                                @case('article') 📰 @break
                                                                @default 📂
                                                            @endswitch
                                                        </span>
                                                        <div>
                                                            <p class="text-sm font-semibold text-gray-700">{{ $material->title }}</p>
                                                            <span class="text-xs text-gray-400 capitalize">{{ $material->type }}</span>
                                                        </div>
                                                    </div>
                                                    <span class="text-xs text-gray-400">🔒 Terkunci</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="px-5 py-4 text-center text-sm text-gray-500">
                                            Belum ada materi
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <span class="text-4xl opacity-30 block mb-2">📚</span>
                            <p class="text-gray-500">Belum ada konten pembelajaran</p>
                        </div>
                    @endif
                </div>

            </main>

            <!-- Sidebar -->
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24 space-y-6">
                    
                    <!-- Enrollment CTA -->
                    <div>
                        @if($isEnrolled)
                            <a href="{{ route('mahasiswa.classes.show', $kelas->id) }}" 
                               class="block w-full bg-green-500 hover:bg-green-600 text-white text-center font-bold py-4 rounded-lg transition shadow-lg">
                                <span class="text-xl mr-2">✅</span> Buka Kelas
                            </a>
                            <p class="text-xs text-green-600 text-center mt-2">Anda sudah terdaftar di kelas ini</p>
                        @elseif(isset($isPending) && $isPending)
                            <div class="w-full bg-yellow-100 border-2 border-yellow-400 text-yellow-800 text-center font-bold py-4 rounded-lg">
                                <span class="text-xl mr-2">⏳</span> Menunggu Persetujuan
                            </div>
                            <p class="text-xs text-yellow-600 text-center mt-2">Permintaan pendaftaran Anda sedang ditinjau oleh dosen</p>
                        @elseif(isset($isRejected) && $isRejected)
                            <form action="{{ route('public.classes.enroll', $kelas->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="block w-full bg-orange-500 hover:bg-orange-600 text-white text-center font-bold py-4 rounded-lg transition shadow-lg">
                                    <span class="text-xl mr-2">🔄</span> Daftar Ulang
                                </button>
                            </form>
                            <p class="text-xs text-red-500 text-center mt-2">Pendaftaran sebelumnya ditolak. Anda dapat mencoba lagi.</p>
                        @elseif($canEnroll)
                            <form action="{{ route('public.classes.enroll', $kelas->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="block w-full bg-primary hover:bg-secondary text-white text-center font-bold py-4 rounded-lg transition shadow-lg">
                                    <span class="text-xl mr-2">🚀</span> Daftar Kelas Ini
                                </button>
                            </form>
                            <p class="text-xs text-gray-500 text-center mt-2">Pendaftaran memerlukan persetujuan dosen</p>
                        @else
                            @auth
                                @if($kelas->max_students && !$kelas->hasSpaceForEnrollment())
                                    <div class="w-full bg-red-100 border-2 border-red-300 text-red-700 text-center font-bold py-4 rounded-lg">
                                        <span class="text-xl mr-2">🚫</span> Kelas Penuh
                                    </div>
                                    <p class="text-xs text-red-500 text-center mt-2">Kelas ini sudah mencapai batas maksimal peserta</p>
                                @endif
                            @else
                                <a href="{{ route('login', ['redirect' => route('public.classes.show', $kelas->id)]) }}" 
                                   class="block w-full bg-accent hover:bg-blue-500 text-white text-center font-bold py-4 rounded-lg transition shadow-lg">
                                    <span class="text-xl mr-2">🔐</span> Login untuk Daftar Kelas
                                </a>
                                <p class="text-xs text-gray-500 text-center mt-2">Silakan login atau daftar terlebih dahulu</p>
                            @endauth
                        @endif

                        @if($kelas->max_students)
                            <div class="mt-3 bg-gray-50 rounded-lg p-3">
                                <div class="flex justify-between text-sm text-gray-600 mb-1">
                                    <span>Kapasitas</span>
                                    <span class="font-semibold">{{ $totalStudents }}/{{ $kelas->max_students }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-primary rounded-full h-2" style="width: {{ min(100, ($totalStudents / $kelas->max_students) * 100) }}%"></div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="font-bold text-gray-800 mb-4">Informasi Kelas</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Kode Kelas</span>
                                <span class="font-semibold text-gray-800">{{ $kelas->code }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Semester</span>
                                <span class="font-semibold text-gray-800">{{ $kelas->semester }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Tahun Akademik</span>
                                <span class="font-semibold text-gray-800">{{ $kelas->academic_year }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Dosen</span>
                                <span class="font-semibold text-gray-800">{{ $kelas->dosen->name ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="font-bold text-gray-800 mb-4">Yang Akan Anda Pelajari</h3>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Konsep literasi keuangan berkelanjutan</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Pengelolaan keuangan yang bijak</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Investasi ramah lingkungan</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Tanggung jawab sosial finansial</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0 text-center md:text-left">
                    <p class="font-bold text-lg">LMS Literasi Keuangan Berkelanjutan</p>
                    <p class="text-gray-400 text-sm mt-1">Cerdas Finansial, Peduli Lingkungan</p>
                </div>
                <div class="text-center md:text-right">
                    <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} LMS Literasi Keuangan. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>

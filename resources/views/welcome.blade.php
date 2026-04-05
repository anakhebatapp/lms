<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ config('app.name') }} - Literasi Keuangan Berkelanjutan</title>
    <meta name="description" content="Platform edukasi literasi keuangan dan ekonomi hijau. Cerdas Finansial, Peduli Lingkungan.">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#059467",
                        "accent": "#d97706",
                        "background-light": "#f5f8f7",
                        "background-dark": "#0f231d",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, rgba(15, 35, 29, 0.8) 0%, rgba(5, 148, 103, 0.4) 50%, rgba(15, 35, 29, 0.7) 100%); }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        @keyframes heroSlide {
            0%, 30% { opacity: 1; }
            33%, 63% { opacity: 0; }
            66%, 96% { opacity: 0; }
            100% { opacity: 1; }
        }
        @keyframes heroSlide2 {
            0%, 30% { opacity: 0; }
            33%, 63% { opacity: 1; }
            66%, 96% { opacity: 0; }
            100% { opacity: 0; }
        }
        @keyframes heroSlide3 {
            0%, 30% { opacity: 0; }
            33%, 63% { opacity: 0; }
            66%, 96% { opacity: 1; }
            100% { opacity: 0; }
        }
        .hero-img-1 { animation: heroSlide 15s infinite; }
        .hero-img-2 { animation: heroSlide2 15s infinite; }
        .hero-img-3 { animation: heroSlide3 15s infinite; }
        .masonry-grid { columns: 2; column-gap: 1rem; }
        @media (min-width: 768px) { .masonry-grid { columns: 3; } }
        @media (min-width: 1024px) { .masonry-grid { columns: 4; } }
        .masonry-item { break-inside: avoid; margin-bottom: 1rem; }
    </style>
</head>
<body class="bg-background-light text-slate-900 font-display">

    <!-- ═══════════ HEADER ═══════════ -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-primary/10 px-4 md:px-10 lg:px-20 py-3">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="text-primary">
                        <span class="material-symbols-outlined text-4xl group-hover:rotate-12 transition-transform">eco</span>
                    </div>
                    <div>
                        <h1 class="text-primary font-extrabold text-xl leading-none">LMS</h1>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Literasi Keuangan Berkelanjutan</p>
                    </div>
                </a>
                <nav class="hidden lg:flex items-center gap-6">
                    <a class="text-primary font-semibold text-sm" href="{{ url('/') }}">Beranda</a>
                    <a class="text-slate-600 hover:text-primary font-medium text-sm transition-colors" href="{{ route('public.classes.index') }}">Kursus</a>
                    <a class="text-slate-600 hover:text-primary font-medium text-sm transition-colors" href="#berita">Berita</a>
                    <a class="text-slate-600 hover:text-primary font-medium text-sm transition-colors" href="#galeri">Galeri</a>
                    <a class="text-slate-600 hover:text-primary font-medium text-sm transition-colors" href="#tentang">Tentang</a>
                </nav>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-primary hover:bg-primary/90 text-white px-5 py-2 rounded-lg text-sm font-bold transition-all shadow-sm flex items-center gap-1">
                        <span class="material-symbols-outlined text-base">dashboard</span> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-primary font-semibold text-sm transition-colors hidden sm:block">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-primary hover:bg-primary/90 text-white px-5 py-2 rounded-lg text-sm font-bold transition-all shadow-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <!-- ═══════════ HERO SECTION ═══════════ -->
        <section class="relative w-full overflow-hidden">
            <div class="relative h-[500px] md:h-[600px] flex items-center">
                {{-- Background Images (carousel) --}}
                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1600&h=900&fit=crop&q=80" alt="Campus" class="absolute inset-0 w-full h-full object-cover hero-img-1">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1600&h=900&fit=crop&q=80" alt="Students" class="absolute inset-0 w-full h-full object-cover hero-img-2">
                <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=1600&h=900&fit=crop&q=80" alt="Learning" class="absolute inset-0 w-full h-full object-cover hero-img-3">
                <div class="absolute inset-0 hero-gradient"></div>

                <div class="relative max-w-7xl mx-auto px-6 md:px-10 lg:px-20 w-full">
                    <div class="max-w-2xl space-y-6">
                        <div class="inline-flex items-center gap-2 bg-primary/20 backdrop-blur-md border border-primary/30 px-3 py-1 rounded-full">
                            <span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                            <span class="text-white text-xs font-bold uppercase tracking-widest">Inisiatif Ekonomi Hijau OJK</span>
                        </div>
                        <h2 class="text-white text-4xl md:text-6xl font-black leading-tight">
                            Cerdas Finansial, <br/>
                            <span class="text-white">Peduli Lingkungan</span>
                        </h2>
                        <p class="text-slate-200 text-lg md:text-xl max-w-lg">
                            Wujudkan masa depan berkelanjutan melalui pemahaman literasi keuangan yang tepat dan dukungan pada ekonomi hijau.
                        </p>
                        <div class="flex flex-wrap gap-4 pt-4">
                            <a href="{{ route('public.classes.index') }}" class="bg-primary text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-primary/90 transition-all flex items-center gap-2 shadow-lg shadow-primary/30">
                                Mulai Belajar Sekarang
                                <span class="material-symbols-outlined">arrow_forward</span>
                            </a>
                            <a href="#tentang" class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/20 transition-all">
                                Pelajari Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Carousel Indicators --}}
                <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex gap-3">
                    <span class="w-12 h-1.5 bg-primary rounded-full"></span>
                    <span class="w-12 h-1.5 bg-white/30 rounded-full"></span>
                    <span class="w-12 h-1.5 bg-white/30 rounded-full"></span>
                </div>
            </div>
        </section>

        <!-- ═══════════ BERITA & PENGUMUMAN ═══════════ -->
        @php
            $berita = \App\Models\Article::where('is_published', true)
                ->where('category', 'berita')
                ->latest('published_at')
                ->take(3)->get();
            $pengumuman = \App\Models\Article::where('is_published', true)
                ->where('category', 'pengumuman')
                ->latest('published_at')
                ->take(3)->get();
            $allArticles = \App\Models\Article::where('is_published', true)
                ->latest('published_at')
                ->take(6)->get();
        @endphp

        <section id="berita" class="max-w-7xl mx-auto px-6 md:px-10 lg:px-20 py-16">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
                <div class="space-y-2">
                    <h3 class="text-2xl md:text-3xl font-bold text-slate-900">Berita & Pengumuman</h3>
                    <div class="h-1.5 w-20 bg-primary rounded-full"></div>
                </div>
                <div class="flex border-b border-slate-200" x-data="{ tab: 'semua' }">
                    <!-- Tabs handled by Alpine below -->
                </div>
            </div>

            <div x-data="{ tab: 'semua' }">
                <div class="flex gap-1 mb-8 bg-slate-100 p-1 rounded-lg w-fit">
                    <button @click="tab = 'semua'" :class="tab === 'semua' ? 'bg-white text-primary shadow-sm' : 'text-slate-500 hover:text-primary'" class="px-5 py-2 rounded-lg font-bold text-sm transition-all">Semua</button>
                    <button @click="tab = 'berita'" :class="tab === 'berita' ? 'bg-white text-primary shadow-sm' : 'text-slate-500 hover:text-primary'" class="px-5 py-2 rounded-lg font-bold text-sm transition-all">Berita</button>
                    <button @click="tab = 'pengumuman'" :class="tab === 'pengumuman' ? 'bg-white text-amber-600 shadow-sm' : 'text-slate-500 hover:text-amber-600'" class="px-5 py-2 rounded-lg font-bold text-sm transition-all">Pengumuman</button>
                </div>

                {{-- All Articles Tab --}}
                <div x-show="tab === 'semua'" x-transition>
                    @if($allArticles->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach($allArticles as $article)
                                @include('partials.article-card', ['article' => $article])
                            @endforeach
                        </div>
                    @else
                        <div class="bg-white p-16 rounded-2xl text-center border border-dashed border-slate-300">
                            <span class="material-symbols-outlined text-5xl text-slate-300 mb-3 block">newspaper</span>
                            <h4 class="text-lg font-bold text-slate-700">Belum Ada Berita</h4>
                            <p class="text-slate-500 text-sm">Konten berita dan pengumuman akan segera tersedia.</p>
                        </div>
                    @endif
                </div>

                {{-- Berita Tab --}}
                <div x-show="tab === 'berita'" x-transition>
                    @if($berita->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach($berita as $article)
                                @include('partials.article-card', ['article' => $article])
                            @endforeach
                        </div>
                    @else
                        <div class="bg-white p-12 rounded-2xl text-center border border-dashed border-slate-300">
                            <p class="text-slate-500">Belum ada berita yang dipublikasikan.</p>
                        </div>
                    @endif
                </div>

                {{-- Pengumuman Tab --}}
                <div x-show="tab === 'pengumuman'" x-transition>
                    @if($pengumuman->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach($pengumuman as $article)
                                @include('partials.article-card', ['article' => $article])
                            @endforeach
                        </div>
                    @else
                        <div class="bg-white p-12 rounded-2xl text-center border border-dashed border-slate-300">
                            <p class="text-slate-500">Belum ada pengumuman yang dipublikasikan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- ═══════════ PROGRAM PEMBELAJARAN ═══════════ -->
        @php
            $featuredClasses = \App\Models\Kelas::with(['dosen', 'chapters'])
                ->orderBy('order')
                ->take(4)->get();
        @endphp

        <section class="bg-primary/5 py-20">
            <div class="max-w-7xl mx-auto px-6 md:px-10 lg:px-20">
                <div class="text-center max-w-2xl mx-auto mb-16 space-y-4">
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900">Program Pembelajaran Pilihan</h2>
                    <p class="text-slate-600">Pilih modul belajar yang sesuai dengan minat dan kebutuhan finansial Anda.</p>
                </div>
                @if($featuredClasses->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @php
                            $icons = ['account_balance', 'trending_up', 'nature_people', 'shield_with_heart', 'school', 'savings'];
                            $levels = ['Dasar', 'Menengah', 'Spesial', 'Dasar', 'Lanjutan', 'Dasar'];
                        @endphp
                        @foreach($featuredClasses as $idx => $class)
                            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col hover:shadow-xl transition-shadow group">
                                <div class="bg-primary/10 w-12 h-12 rounded-xl flex items-center justify-center text-primary mb-6 group-hover:bg-primary group-hover:text-white transition-colors">
                                    <span class="material-symbols-outlined">{{ $icons[$idx % count($icons)] }}</span>
                                </div>
                                <div class="mb-4">
                                    <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-2 py-0.5 rounded uppercase">{{ $levels[$idx % count($levels)] }}</span>
                                </div>
                                <h5 class="text-lg font-bold mb-3 line-clamp-2">{{ $class->name }}</h5>
                                <p class="text-sm text-slate-500 mb-6 flex-grow line-clamp-3">{{ $class->description ?? 'Modul pembelajaran literasi keuangan berkelanjutan.' }}</p>
                                <a href="{{ route('public.classes.show', $class->id) }}" class="block text-center w-full py-3 rounded-lg border-2 border-primary text-primary font-bold text-sm hover:bg-primary hover:text-white transition-colors">Lihat Detail</a>
                            </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-10">
                        <a href="{{ route('public.classes.index') }}" class="inline-flex items-center gap-2 text-primary font-bold hover:text-primary/80 transition text-sm">
                            Lihat Semua Program <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>
                    </div>
                @else
                    <div class="bg-white p-12 rounded-2xl text-center border border-dashed border-slate-300 max-w-lg mx-auto">
                        <span class="material-symbols-outlined text-5xl text-slate-300 mb-3 block">school</span>
                        <h4 class="text-lg font-bold text-slate-700">Segera Hadir</h4>
                        <p class="text-slate-500 text-sm">Program pembelajaran sedang disiapkan.</p>
                    </div>
                @endif
            </div>
        </section>

        <!-- ═══════════ GALERI DOKUMENTASI (Pinterest-style) ═══════════ -->
        @php
            $docs = \App\Models\Documentation::where('is_published', true)
                ->latest()
                ->take(12)->get();
        @endphp

        <section id="galeri" class="max-w-7xl mx-auto px-6 md:px-10 lg:px-20 py-20">
            <div class="mb-12">
                <h2 class="text-3xl font-bold text-slate-900">Galeri Kegiatan</h2>
                <p class="text-slate-500 mt-2">Dokumentasi upaya dalam meningkatkan literasi keuangan nasional.</p>
            </div>

            @if($docs->count() > 0)
                <div class="masonry-grid">
                    @foreach($docs as $idx => $doc)
                        @php
                            // Vary heights for Pinterest effect
                            $heights = ['h-52', 'h-72', 'h-60', 'h-80', 'h-56', 'h-64', 'h-48', 'h-72', 'h-60', 'h-52', 'h-80', 'h-56'];
                            $h = $heights[$idx % count($heights)];
                        @endphp
                        <div class="masonry-item overflow-hidden rounded-2xl group relative">
                            <img src="{{ Storage::url($doc->image_path) }}" alt="{{ $doc->title }}" class="w-full {{ $h }} object-cover transition duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-5">
                                <div>
                                    <p class="text-white font-bold text-sm">{{ $doc->title }}</p>
                                    @if($doc->description)
                                        <p class="text-white/70 text-xs mt-1">{{ $doc->description }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    {{-- Placeholder images when no docs uploaded --}}
                    @php
                        $placeholders = [
                            ['h' => 'h-72', 'span' => 'col-span-2 row-span-2', 'img' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&h=600&fit=crop&q=80', 'label' => 'Seminar Nasional'],
                            ['h' => 'h-52', 'span' => 'col-span-2', 'img' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=400&fit=crop&q=80', 'label' => 'Workshop Strategi ESG'],
                            ['h' => 'h-52', 'span' => '', 'img' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=400&h=400&fit=crop&q=80', 'label' => 'Edukasi Kampus'],
                            ['h' => 'h-52', 'span' => '', 'img' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=400&h=400&fit=crop&q=80', 'label' => 'Mentoring UMKM'],
                        ];
                    @endphp
                    @foreach($placeholders as $ph)
                        <div class="{{ $ph['span'] }} overflow-hidden rounded-2xl group relative">
                            <img src="{{ $ph['img'] }}" alt="{{ $ph['label'] }}" class="w-full {{ $ph['h'] }} object-cover transition duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-5">
                                <p class="text-white font-bold text-sm">{{ $ph['label'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- ═══════════ CTA SECTION ═══════════ -->
        <section id="tentang" class="bg-gradient-to-br from-background-dark via-primary/90 to-background-dark py-20 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 right-0 w-96 h-96 bg-primary rounded-full translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-emerald-400 rounded-full -translate-x-1/3 translate-y-1/3 blur-3xl"></div>
            </div>
            <div class="max-w-4xl mx-auto px-6 md:px-10 lg:px-20 text-center relative z-10">
                <span class="material-symbols-outlined text-6xl text-primary/60 mb-6 block">rocket_launch</span>
                <h3 class="text-3xl md:text-4xl font-black text-white mb-4">Siap Membangun Masa Depan Finansial?</h3>
                <p class="text-lg text-slate-300 mb-8 max-w-2xl mx-auto leading-relaxed">
                    Bergabunglah dengan ribuan peserta yang telah meningkatkan literasi keuangan mereka melalui pendekatan berkelanjutan dan ramah lingkungan.
                </p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="{{ route('register') }}" class="bg-primary text-white px-10 py-4 rounded-xl text-lg font-bold hover:bg-primary/90 transition-all shadow-xl shadow-primary/30 flex items-center gap-2">
                        Daftar Gratis Sekarang
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                    <a href="{{ route('public.classes.index') }}" class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-10 py-4 rounded-xl text-lg font-bold hover:bg-white/20 transition-all">
                        Jelajahi Kursus
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- ═══════════ FOOTER ═══════════ -->
    <footer class="bg-background-dark text-slate-400 py-16 px-6 md:px-10 lg:px-20 border-t border-white/5">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-4xl text-primary">eco</span>
                        <div>
                            <h2 class="text-white font-extrabold text-xl leading-none">LMS</h2>
                            <span class="text-xs font-normal text-slate-500">LKB</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed">Platform edukasi untuk meningkatkan pemahaman masyarakat Indonesia terhadap literasi keuangan dan prinsip ekonomi berkelanjutan.</p>
                    <div class="flex gap-4">
                        <a class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center hover:bg-primary hover:text-white transition-all" href="#"><span class="material-symbols-outlined text-lg">public</span></a>
                        <a class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center hover:bg-primary hover:text-white transition-all" href="#"><span class="material-symbols-outlined text-lg">share</span></a>
                        <a class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center hover:bg-primary hover:text-white transition-all" href="#"><span class="material-symbols-outlined text-lg">mail</span></a>
                    </div>
                </div>
                <div class="space-y-6">
                    <h5 class="text-white font-bold uppercase tracking-widest text-xs">Tautan Cepat</h5>
                    <ul class="space-y-3 text-sm">
                        <li><a class="hover:text-primary transition-colors" href="{{ route('public.classes.index') }}">Program Kursus</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#berita">Portal Berita</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#galeri">Galeri Kegiatan</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('register') }}">Daftar Akun</a></li>
                    </ul>
                </div>
                <div class="space-y-6">
                    <h5 class="text-white font-bold uppercase tracking-widest text-xs">Informasi</h5>
                    <ul class="space-y-3 text-sm">
                        <li><a class="hover:text-primary transition-colors" href="#">Kebijakan Privasi</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Syarat & Ketentuan</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Tentang Kami</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Kontak</a></li>
                    </ul>
                </div>
                <div class="space-y-6">
                    <h5 class="text-white font-bold uppercase tracking-widest text-xs">Kontak</h5>
                    <ul class="space-y-4 text-sm">
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-primary flex-shrink-0">location_on</span>
                            <span>Gedung Soemitro Djojohadikusumo, Jakarta Pusat.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-primary flex-shrink-0">call</span>
                            <span>Kontak OJK 157</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-primary flex-shrink-0">mail</span>
                            <span>konsumen@ojk.go.id</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-white/5 text-center text-[10px] md:text-xs">
                <p>&copy; {{ date('Y') }} Otoritas Jasa Keuangan. Hak Cipta Dilindungi Undang-Undang.<br/>LMS Literasi Keuangan Berkelanjutan adalah inisiatif untuk Indonesia Cerdas Finansial.</p>
            </div>
        </div>
    </footer>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
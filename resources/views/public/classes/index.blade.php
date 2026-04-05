<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Katalog Kelas - {{ config('app.name') }}</title>
    <meta name="description" content="Jelajahi kelas literasi keuangan dan ekonomi hijau.">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#11d452",
                        "background-light": "#f6f8f6",
                        "background-dark": "#102216",
                        "emerald-deep": "#064e3b",
                        "mint-soft": "#ecfdf5",
                        "charcoal-dark": "#1a1c1a",
                    },
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Lexend', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="bg-background-light text-slate-900">
<div class="relative flex min-h-screen flex-col">

    <!-- ═══════════ HEADER ═══════════ -->
    <header class="sticky top-0 z-50 flex items-center justify-between border-b border-slate-200 bg-white px-6 md:px-20 py-4">
        <div class="flex items-center gap-10">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="flex items-center justify-center size-10 bg-primary/20 rounded-lg text-primary">
                    <span class="material-symbols-outlined text-3xl">eco</span>
                </div>
                <div class="flex flex-col">
                    <h2 class="text-slate-900 text-xl font-extrabold leading-none tracking-tight">Green LMS</h2>
                    <span class="text-[10px] uppercase tracking-widest font-bold text-primary">By OJK Indonesia</span>
                </div>
            </a>
            <nav class="hidden lg:flex items-center gap-8">
                <a class="text-slate-600 hover:text-primary transition-colors text-sm font-semibold" href="{{ url('/') }}">Beranda</a>
                <a class="text-primary text-sm font-bold border-b-2 border-primary pb-1" href="{{ route('public.classes.index') }}">Semua Kelas</a>
                <a class="text-slate-600 hover:text-primary transition-colors text-sm font-semibold" href="{{ url('/#berita') }}">Berita</a>
                <a class="text-slate-600 hover:text-primary transition-colors text-sm font-semibold" href="{{ url('/#galeri') }}">Galeri</a>
            </nav>
        </div>
        <div class="flex items-center gap-4">
            @auth
                <a href="{{ route('dashboard') }}" class="px-6 py-2.5 bg-primary text-emerald-deep text-sm font-bold rounded-xl shadow-lg shadow-primary/20 hover:scale-105 transition-all flex items-center gap-1">
                    <span class="material-symbols-outlined text-base">dashboard</span> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden sm:block px-6 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-100 rounded-xl transition-all">Masuk</a>
                <a href="{{ route('register') }}" class="px-6 py-2.5 bg-primary text-emerald-deep text-sm font-bold rounded-xl shadow-lg shadow-primary/20 hover:scale-105 transition-all">Daftar</a>
            @endauth
        </div>
    </header>

    <!-- ═══════════ HERO ═══════════ -->
    <section class="relative w-full overflow-hidden bg-gradient-to-br from-emerald-deep via-emerald-900 to-background-dark py-16 md:py-24 px-6 md:px-20">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_30%_30%,#11d452_0%,transparent_50%)]"></div>
        </div>
        <div class="max-w-4xl relative z-10">
            <span class="inline-block px-4 py-1.5 rounded-full bg-primary/20 text-primary text-xs font-bold uppercase tracking-widest mb-6">Literasi Keuangan & Ekonomi Hijau</span>
            <h1 class="text-4xl md:text-6xl font-extrabold text-white leading-tight mb-6">Jelajahi Kelas Kami</h1>
            <p class="text-slate-300 text-lg md:text-xl max-w-2xl leading-relaxed">
                Tingkatkan pemahaman Anda tentang ekonomi berkelanjutan melalui kurikulum yang dirancang oleh para ahli dari Otoritas Jasa Keuangan.
            </p>
        </div>
    </section>

    <!-- ═══════════ MAIN CONTENT ═══════════ -->
    <main class="flex-1 flex flex-col lg:flex-row gap-8 px-6 md:px-20 py-12 bg-background-light">

        <!-- ── LEFT SIDEBAR FILTER ── -->
        <aside class="w-full lg:w-72 flex flex-col gap-6 shrink-0">
            <form action="{{ route('public.classes.index') }}" method="GET" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center gap-2 mb-6">
                    <span class="material-symbols-outlined text-primary">filter_list</span>
                    <h3 class="text-lg font-bold">Filter Kelas</h3>
                </div>
                <div class="flex flex-col gap-5">
                    {{-- Search --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Cari Kata Kunci</label>
                        <input name="search" value="{{ request('search') }}" class="w-full pl-3 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:ring-primary text-sm" placeholder="Judul atau Kode..." type="text"/>
                    </div>

                    {{-- Semester --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Semester</label>
                        <div class="flex flex-col gap-2">
                            <label class="flex items-center gap-3 p-2 rounded-lg {{ !request('semester') ? 'bg-mint-soft border-primary/20' : 'hover:bg-slate-50 border-transparent' }} border cursor-pointer">
                                <input {{ !request('semester') ? 'checked' : '' }} class="text-primary focus:ring-primary border-slate-300" name="semester" value="" type="radio" onchange="this.form.submit()"/>
                                <span class="text-sm font-medium {{ !request('semester') ? 'text-emerald-deep' : 'text-slate-600' }}">Semua Semester</span>
                            </label>
                            @foreach($semesters->filter() as $sem)
                                <label class="flex items-center gap-3 p-2 rounded-lg {{ request('semester') == $sem ? 'bg-mint-soft border-primary/20' : 'hover:bg-slate-50 border-transparent' }} border cursor-pointer">
                                    <input {{ request('semester') == $sem ? 'checked' : '' }} class="text-primary focus:ring-primary border-slate-300" name="semester" value="{{ $sem }}" type="radio" onchange="this.form.submit()"/>
                                    <span class="text-sm font-medium {{ request('semester') == $sem ? 'text-emerald-deep' : 'text-slate-600' }}">{{ $sem }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Academic Year --}}
                    @if($academicYears->filter()->count() > 0)
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tahun Akademik</label>
                            <select name="academic_year" class="w-full bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-primary py-2.5" onchange="this.form.submit()">
                                <option value="">Semua Tahun</option>
                                @foreach($academicYears->filter() as $year)
                                    <option value="{{ $year }}" {{ request('academic_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <button type="submit" class="w-full py-3 bg-primary text-emerald-deep font-bold rounded-xl mt-2 shadow-lg shadow-primary/10 hover:brightness-105 transition-all">
                        Terapkan Filter
                    </button>

                    @if(request()->hasAny(['search', 'semester', 'academic_year']))
                        <a href="{{ route('public.classes.index') }}" class="text-center text-sm text-slate-500 hover:text-red-500 font-medium transition-colors">Reset Filter</a>
                    @endif
                </div>
            </form>

            <div class="bg-primary/10 p-6 rounded-2xl border border-primary/20 relative overflow-hidden group">
                <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-8xl text-primary/10 group-hover:scale-110 transition-transform">school</span>
                <h4 class="text-emerald-deep font-bold mb-2">Butuh Bantuan?</h4>
                <p class="text-emerald-800/70 text-xs leading-relaxed mb-4">Tim akademik kami siap membantu Anda memilih kurikulum yang tepat.</p>
                <a class="text-emerald-deep text-xs font-bold underline" href="#">Hubungi Support</a>
            </div>
        </aside>

        <!-- ── MAIN COURSE GRID ── -->
        <section class="flex-1">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Katalog Mata Kuliah</h2>
                    <p class="text-slate-500 text-sm">Menampilkan {{ $classes->count() }} kelas tersedia</p>
                </div>
            </div>

            @if($classes->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($classes as $class)
                        <a href="{{ route('public.classes.show', $class->id) }}" class="bg-white rounded-2xl border-t-4 border-primary shadow-sm hover:shadow-xl transition-all group overflow-hidden border-x border-b border-slate-200 block">
                            <div class="p-6">
                                {{-- Code Badge --}}
                                <div class="flex items-start justify-between mb-4">
                                    @if($class->code)
                                        <span class="px-3 py-1 bg-mint-soft text-primary text-[10px] font-bold rounded-full border border-primary/20">{{ $class->code }}</span>
                                    @else
                                        <span class="px-3 py-1 bg-mint-soft text-primary text-[10px] font-bold rounded-full border border-primary/20">MOD-{{ str_pad($class->id, 3, '0', STR_PAD_LEFT) }}</span>
                                    @endif
                                    <div class="text-slate-300 group-hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined">bookmark</span>
                                    </div>
                                </div>

                                {{-- Title --}}
                                <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-primary transition-colors line-clamp-2">{{ $class->name }}</h3>

                                {{-- Dosen --}}
                                <div class="flex items-center gap-2 mb-6">
                                    <div class="size-6 rounded-full bg-primary/20 flex items-center justify-center text-primary">
                                        <span class="material-symbols-outlined text-sm">person</span>
                                    </div>
                                    <span class="text-xs font-medium text-slate-500">{{ $class->dosen->name ?? 'Tim Pengajar' }}</span>
                                </div>

                                {{-- Stats --}}
                                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                                    <div class="flex items-center gap-3">
                                        <div class="flex items-center gap-1 text-slate-400 text-xs">
                                            <span class="material-symbols-outlined text-sm">group</span>
                                            <span>{{ $class->students->count() }}</span>
                                        </div>
                                        <div class="flex items-center gap-1 text-slate-400 text-xs">
                                            <span class="material-symbols-outlined text-sm">menu_book</span>
                                            <span>{{ $class->chapters->count() }} Bab</span>
                                        </div>
                                    </div>
                                    <div class="p-2 bg-primary/10 text-primary rounded-lg group-hover:bg-primary group-hover:text-white transition-colors">
                                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bg-white p-16 rounded-2xl text-center border border-dashed border-slate-300">
                    <span class="material-symbols-outlined text-6xl text-slate-300 mb-3 block">search_off</span>
                    <h4 class="text-xl font-bold text-slate-700 mb-2">Tidak Ada Kelas Ditemukan</h4>
                    <p class="text-slate-500 text-sm mb-4">Coba ubah filter pencarian Anda atau lihat semua kelas.</p>
                    <a href="{{ route('public.classes.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-emerald-deep font-bold rounded-xl shadow-lg shadow-primary/10">
                        <span class="material-symbols-outlined text-base">refresh</span> Lihat Semua
                    </a>
                </div>
            @endif
        </section>
    </main>

    <!-- ═══════════ FOOTER ═══════════ -->
    <footer class="bg-charcoal-dark text-slate-400 px-6 md:px-20 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 border-b border-slate-800 pb-12 mb-12">
            <div class="col-span-1">
                <div class="flex items-center gap-3 mb-6">
                    <div class="flex items-center justify-center size-8 bg-primary/20 rounded text-primary">
                        <span class="material-symbols-outlined text-xl">eco</span>
                    </div>
                    <h2 class="text-white text-lg font-bold leading-none tracking-tight">Green LMS</h2>
                </div>
                <p class="text-sm leading-relaxed mb-6">Inisiatif edukasi berkelanjutan untuk masa depan ekonomi hijau Indonesia yang lebih inklusif.</p>
                <div class="flex gap-4">
                    <a class="size-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-primary hover:text-emerald-deep transition-all" href="#">
                        <span class="material-symbols-outlined text-lg">public</span>
                    </a>
                    <a class="size-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-primary hover:text-emerald-deep transition-all" href="#">
                        <span class="material-symbols-outlined text-lg">mail</span>
                    </a>
                </div>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Navigasi</h4>
                <ul class="space-y-4 text-sm">
                    <li><a class="hover:text-primary transition-colors" href="{{ url('/') }}">Beranda</a></li>
                    <li><a class="hover:text-primary transition-colors" href="{{ route('public.classes.index') }}">Daftar Kursus</a></li>
                    <li><a class="hover:text-primary transition-colors" href="{{ url('/#berita') }}">Berita</a></li>
                    <li><a class="hover:text-primary transition-colors" href="{{ url('/#galeri') }}">Galeri</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Tentang</h4>
                <ul class="space-y-4 text-sm">
                    <li><a class="hover:text-primary transition-colors" href="#">Profil OJK</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#">Visi & Misi</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#">Kebijakan Privasi</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#">Syarat & Ketentuan</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Kontak</h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex gap-2">
                        <span class="material-symbols-outlined text-primary text-sm">location_on</span>
                        <span>Gedung Soemitro Djojohadikusumo, Jakarta Pusat</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="material-symbols-outlined text-primary text-sm">phone</span>
                        <span>Kontak OJK 157</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="material-symbols-outlined text-primary text-sm">mail</span>
                        <span>konsumen@ojk.go.id</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-xs font-medium">
            <p>&copy; {{ date('Y') }} Green LMS OJK. Seluruh Hak Cipta Dilindungi.</p>
            <p>Designed with <span class="text-primary">♥</span> for Sustainable Future</p>
        </div>
    </footer>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
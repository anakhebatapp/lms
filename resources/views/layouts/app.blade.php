<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ config('app.name') }}</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>

<body class="bg-gray-50 font-sans">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-slate-100 sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <!-- Brand / Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                    <span class="material-symbols-outlined text-3xl text-primary group-hover:rotate-12 transition">eco</span>
                    <h1 class="text-xl font-black text-slate-800 tracking-tight group-hover:text-primary transition">LMS Green Economic</h1>
                </a>
                
                <!-- Nav Links & Profile -->
                <div class="flex items-center space-x-6">
                    <!-- Global Links -->
                    <div class="hidden md:flex items-center space-x-4 mr-4">
                        <a href="{{ route('dashboard') }}" class="text-sm font-bold {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-slate-500 hover:text-primary' }} transition flex items-center gap-1">
                            <span class="material-symbols-outlined text-lg">dashboard</span> Dashboard
                        </a>
                        <a href="{{ route('leaderboard') }}" class="text-sm font-bold {{ request()->routeIs('leaderboard') ? 'text-yellow-600' : 'text-slate-500 hover:text-yellow-600' }} transition flex items-center gap-1">
                            <span class="material-symbols-outlined text-lg">trophy</span> Leaderboard
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.articles.index') }}" class="text-sm font-bold {{ request()->routeIs('admin.articles.*') ? 'text-primary' : 'text-slate-500 hover:text-primary' }} transition flex items-center gap-1">
                                <span class="material-symbols-outlined text-lg">newspaper</span> Berita
                            </a>
                            <a href="{{ route('admin.documentations.index') }}" class="text-sm font-bold {{ request()->routeIs('admin.documentations.*') ? 'text-primary' : 'text-slate-500 hover:text-primary' }} transition flex items-center gap-1">
                                <span class="material-symbols-outlined text-lg">photo_library</span> Dokumentasi
                            </a>
                        @endif
                    </div>

                    <div class="h-6 w-px bg-slate-200 hidden md:block"></div>

                    <!-- User Menu -->
                    <div class="flex items-center space-x-4">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-bold text-slate-800 leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] font-black uppercase tracking-widest text-primary">{{ auth()->user()->role }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition" title="Keluar">
                                <span class="material-symbols-outlined">logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-6 py-8">
        @include('partials.alerts')
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white mt-12 py-6 text-center text-gray-600">
        <p>&copy; 2026 LMS Literasi Keuangan Berkelanjutan</p>
    </footer>
</body>

</html>

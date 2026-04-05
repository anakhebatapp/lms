<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ config('app.name', 'LMS Literasi Keuangan - Green Economic') }} Register</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased min-h-screen">
    <div class="flex min-h-screen w-full">
        <!-- Left Side: Hero Image Section -->
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-primary-dark">
            <div class="absolute inset-0 z-10 bg-gradient-to-t from-primary-dark/80 via-transparent to-transparent"></div>
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuArZuDSn9QNIbyI5Geo2Obk1PZZXayoVULAWElKEbnV9PMrFQJI-kSk-sT6lJ9yhnxESVAmZ5XXsAtiaC-HPPv1IVgAmqfTbT2cNbjdf2pLlID2NRcOSSwElPL5ysXlD3BlNLB8poSAc5_EYyhqIQSLuloGpodTp83V7wRDhEfFQT90-TM_xzAH4o94-vl9cFT0luZLY8c2I8pgW38Owtuujr9V9WWw4TuknPQqU-EetjO-DeFVD8lF3IdDLdgBsuQn6fVb_ZJ6FKM')"></div>
            <div class="relative z-20 flex flex-col justify-end p-16 h-full text-white">
                <div class="flex items-center gap-3 mb-8">
                    <div class="bg-white p-2 rounded-lg">
                        <span class="material-symbols-outlined text-primary text-4xl">eco</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-primary-light/80">Powered by OJK</p>
                        <h2 class="text-2xl font-black">LMS Green Economic</h2>
                    </div>
                </div>
                <h1 class="text-5xl font-black leading-tight mb-4">
                    Investasi Masa Depan <br/> <span class="text-primary-light">Untuk Bumi Kita.</span>
                </h1>
                <p class="text-lg text-primary-light/90 max-w-md">
                    Bergabunglah dengan ribuan mahasiswa lainnya dalam mewujudkan ekosistem keuangan yang berkelanjutan.
                </p>
            </div>
        </div>
        
        <!-- Right Side: Register Form Section -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 md:p-16 bg-white dark:bg-background-dark">
            <div class="w-full max-w-md space-y-8">
                <!-- Mobile Logo Header -->
                <div class="lg:hidden flex justify-between items-center mb-12">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-3xl">eco</span>
                        <span class="font-bold text-xl text-primary">LMS Green</span>
                    </div>
                    <img alt="OJK Logo" class="h-8 grayscale opacity-70" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBLGw6Xh0ep5qmfNGbIFqAX634rCe0RlfGwImcT4F3m0RyqAr6U-OvDPTlBpHva1J5cLkr_ufWW0rbXgQFvcgpVr-z-NksHWZ-qEe-c_h8M9eUxF3DPmOBCxFz5mzJINf8tUThdjunaQgLyRYoMv3YhvhS_W_IBuu8kF7DhTIiwnb6DFs6FRV6u-e3xIuEOG79pEpm1dDJ0xp74MX34WrLCwcvcWHnYJ5mgd-eAry350Wxkw4DGdXRNJ1Bdt1rxNJB6qC7q-73T7Ws"/>
                </div>
                
                <!-- Welcome Text -->
                <div class="space-y-2">
                    <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Daftar Akun Baru</h2>
                    <p class="text-primary font-medium flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">energy_savings_leaf</span>
                        Bergabunglah bersama kami
                    </p>
                </div>
                
                <!-- Register Form -->
                <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-6">
                    @csrf
                    
                    <div class="space-y-4">
                        <!-- Name -->
                        <div class="flex flex-col gap-2">
                            <label for="name" class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Nama Lengkap</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">person</span>
                                <input id="name" name="name" value="{{ old('name') }}" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800/50 border {{ $errors->has('name') ? 'border-red-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all outline-none text-slate-900 dark:text-white" placeholder="Nama Lengkap" required autofocus autocomplete="name" type="text"/>
                            </div>
                            @if ($errors->has('name'))
                                <p class="text-sm text-red-600 mt-1 ml-1">{{ $errors->first('name') }}</p>
                            @endif
                        </div>

                        <!-- Email Address -->
                        <div class="flex flex-col gap-2">
                            <label for="email" class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Alamat Email</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">mail</span>
                                <input id="email" name="email" value="{{ old('email') }}" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800/50 border {{ $errors->has('email') ? 'border-red-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all outline-none text-slate-900 dark:text-white" placeholder="nama@kampus.ac.id" required autocomplete="username" type="email"/>
                            </div>
                            @if ($errors->has('email'))
                                <p class="text-sm text-red-600 mt-1 ml-1">{{ $errors->first('email') }}</p>
                            @endif
                        </div>
                        
                        <!-- Password -->
                        <div class="flex flex-col gap-2">
                            <label for="password" class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Kata Sandi</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">lock</span>
                                <input id="password" name="password" class="w-full pl-12 pr-12 py-3.5 bg-slate-50 dark:bg-slate-800/50 border {{ $errors->has('password') ? 'border-red-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all outline-none text-slate-900 dark:text-white" placeholder="••••••••" required autocomplete="new-password" type="password"/>
                                <button class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" type="button" onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';">
                                    <span class="material-symbols-outlined">visibility</span>
                                </button>
                            </div>
                            @if ($errors->has('password'))
                                <p class="text-sm text-red-600 mt-1 ml-1">{{ $errors->first('password') }}</p>
                            @endif
                        </div>

                        <!-- Confirm Password -->
                        <div class="flex flex-col gap-2">
                            <label for="password_confirmation" class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Konfirmasi Kata Sandi</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">lock</span>
                                <input id="password_confirmation" name="password_confirmation" class="w-full pl-12 pr-12 py-3.5 bg-slate-50 dark:bg-slate-800/50 border {{ $errors->has('password_confirmation') ? 'border-red-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all outline-none text-slate-900 dark:text-white" placeholder="••••••••" required autocomplete="new-password" type="password"/>
                                <button class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" type="button" onclick="const p = document.getElementById('password_confirmation'); p.type = p.type === 'password' ? 'text' : 'password';">
                                    <span class="material-symbols-outlined">visibility</span>
                                </button>
                            </div>
                            @if ($errors->has('password_confirmation'))
                                <p class="text-sm text-red-600 mt-1 ml-1">{{ $errors->first('password_confirmation') }}</p>
                            @endif
                        </div>
                    </div>
                    
                    <button class="w-full flex justify-center items-center gap-2 py-4 px-4 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all transform active:scale-[0.98]" type="submit">
                        Daftar
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </form>
                
                <p class="text-center text-sm text-slate-500 dark:text-slate-400 mt-6">
                    Sudah punya akun? 
                    <a class="font-bold text-primary hover:text-primary-dark underline underline-offset-4 decoration-primary/30 hover:decoration-primary" href="{{ route('login') }}">Masuk di sini</a>
                </p>
                
                <!-- Footer / Credits -->
                <div class="pt-8 flex flex-col items-center gap-4">
                    <div class="flex items-center gap-6 opacity-40 grayscale hover:grayscale-0 hover:opacity-100 transition-all cursor-default">
                        <img alt="OJK" class="h-6" src="https://lh3.googleusercontent.com/aida-public/AB6AXuByjj6feMZE9Mcu4akvpoZ7GanXyLukcKYYEyzHps2i3DeqvmqITCuJaHr1cm2kwijND3ex0ZM54o49FJyb-Bm01AVcEm56OWshAsVDsBEogC4SNbLsK9REuG3B2-BeuU2kQK61r-TIrRT9wODSv5dPqRn_CRq1JCBuoWjs2ih35fXarmsp0cgq1vbYpe_5KTPRoi_SZu3x2v9dtfxWijb_nAj2hfRwUo03S3lhKKb6dcL9iZJvg02JmPLPhwVZ2y6up1466BxCvlc"/>
                        <div class="h-4 w-px bg-slate-300"></div>
                        <span class="text-[10px] font-bold tracking-widest uppercase">Kementerian LHK</span>
                    </div>
                    <div class="flex gap-4">
                        <a class="text-[10px] text-slate-400 hover:text-primary font-medium" href="#">Pusat Bantuan</a>
                        <a class="text-[10px] text-slate-400 hover:text-primary font-medium" href="#">Kebijakan Privasi</a>
                        <a class="text-[10px] text-slate-400 hover:text-primary font-medium" href="#">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

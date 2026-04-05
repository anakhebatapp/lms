@extends('layouts.app')

@section('title', 'Global Leaderboard')

@section('content')
    <div class="max-w-4xl mx-auto space-y-12 pb-16">
        
        <!-- Header -->
        <div class="text-center space-y-4 pt-8 relative">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-primary/10 rounded-full blur-3xl -z-10"></div>
            <span class="material-symbols-outlined text-6xl text-yellow-500 mb-2 block">trophy</span>
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">Papan Peringkat Global</h1>
            <p class="text-slate-500 font-medium max-w-lg mx-auto">Tingkatkan prestasimu dengan menyelesaikan materi dan raih nilai tertinggi pada setiap kuis Modul Green Economic.</p>
        </div>

        @if($leaderboardData->count() > 0)
            <!-- Top 3 Podium -->
            <div class="flex flex-col md:flex-row items-end justify-center gap-4 md:gap-6 pt-12">
                <!-- Rank 2 -->
                @if(isset($leaderboardData[1]))
                    <div class="w-full md:w-1/3 flex flex-col items-center group relative mt-16 md:mt-0">
                        <div class="w-20 h-20 rounded-full bg-slate-200 border-4 border-slate-300 flex items-center justify-center font-bold text-2xl text-slate-600 shadow-lg relative z-10 mb-[-2rem]">
                            {{ substr($leaderboardData[1]->name, 0, 1) }}
                            <div class="absolute -bottom-2 -right-2 bg-slate-300 w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold border-2 border-white shadow-sm">2</div>
                        </div>
                        <div class="bg-gradient-to-t from-slate-100 to-white pt-12 pb-6 px-4 rounded-xl w-full border border-slate-200 text-center shadow-sm group-hover:-translate-y-2 transition duration-300">
                            <h3 class="font-bold text-slate-800 line-clamp-1 truncate" title="{{ $leaderboardData[1]->name }}">{{ $leaderboardData[1]->name }}</h3>
                            <p class="text-xs text-slate-500">{{ $leaderboardData[1]->institution ?? 'Mahasiswa' }}</p>
                            <div class="mt-4 font-black text-xl text-primary">{{ number_format($leaderboardData[1]->total_points) }} <span class="text-sm font-medium text-slate-400">Pts</span></div>
                        </div>
                    </div>
                @endif

                <!-- Rank 1 -->
                @if(isset($leaderboardData[0]))
                    <div class="w-full md:w-1/3 flex flex-col items-center group relative order-first md:order-none z-10 shadow-xl rounded-2xl">
                        <div class="w-28 h-28 rounded-full bg-yellow-100 border-4 border-yellow-400 flex items-center justify-center font-bold text-4xl text-yellow-600 shadow-xl relative z-10 mb-[-2.5rem]">
                            {{ substr($leaderboardData[0]->name, 0, 1) }}
                            <div class="absolute -top-4 left-1/2 -translate-x-1/2 text-3xl drop-shadow-md">👑</div>
                            <div class="absolute -bottom-2 -right-2 bg-yellow-400 text-white w-10 h-10 rounded-full flex items-center justify-center text-lg font-bold border-2 border-white shadow-sm">1</div>
                        </div>
                        <div class="bg-gradient-to-t from-yellow-50 to-white pt-14 pb-8 px-4 rounded-2xl w-full border-2 border-yellow-200 text-center shadow-md group-hover:-translate-y-2 transition duration-300">
                            <h3 class="font-black text-slate-900 text-lg line-clamp-1 truncate" title="{{ $leaderboardData[0]->name }}">{{ $leaderboardData[0]->name }}</h3>
                            <p class="text-sm text-slate-500 font-medium">{{ $leaderboardData[0]->institution ?? 'Mahasiswa' }}</p>
                            <div class="mt-4 font-black text-3xl text-yellow-600">{{ number_format($leaderboardData[0]->total_points) }} <span class="text-base font-bold text-yellow-600/60">Pts</span></div>
                        </div>
                    </div>
                @endif

                <!-- Rank 3 -->
                @if(isset($leaderboardData[2]))
                    <div class="w-full md:w-1/3 flex flex-col items-center group relative mt-16 md:mt-0">
                        <div class="w-20 h-20 rounded-full bg-amber-100 border-4 border-amber-600 flex items-center justify-center font-bold text-2xl text-amber-700 shadow-lg relative z-10 mb-[-2rem]">
                            {{ substr($leaderboardData[2]->name, 0, 1) }}
                            <div class="absolute -bottom-2 -right-2 bg-amber-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold border-2 border-white shadow-sm">3</div>
                        </div>
                        <div class="bg-gradient-to-t from-amber-50 to-white pt-12 pb-6 px-4 rounded-xl w-full border border-amber-200 text-center shadow-sm group-hover:-translate-y-2 transition duration-300">
                            <h3 class="font-bold text-slate-800 line-clamp-1 truncate" title="{{ $leaderboardData[2]->name }}">{{ $leaderboardData[2]->name }}</h3>
                            <p class="text-xs text-slate-500">{{ $leaderboardData[2]->institution ?? 'Mahasiswa' }}</p>
                            <div class="mt-4 font-black text-xl text-primary">{{ number_format($leaderboardData[2]->total_points) }} <span class="text-sm font-medium text-slate-400">Pts</span></div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- List Rank 4+ -->
            <div class="mt-12 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex font-bold text-slate-500 text-sm uppercase tracking-wider">
                    <div class="w-16 text-center">Peringkat</div>
                    <div class="flex-1 px-4">Mahasiswa</div>
                    <div class="w-32 text-right">Poin</div>
                </div>
                
                <div class="divide-y divide-slate-100">
                    @foreach($leaderboardData->skip(3) as $index => $student)
                        <div class="flex items-center px-6 py-4 hover:bg-slate-50 transition {{ auth()->id() === $student->id ? 'bg-primary/5 border-l-4 border-primary' : '' }}">
                            <div class="w-16 text-center font-black text-slate-400 text-lg">
                                #{{ $index + 4 }}
                            </div>
                            <div class="flex-1 flex items-center gap-4 px-4">
                                <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold">
                                    {{ substr($student->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 flex items-center gap-2">
                                        {{ $student->name }}
                                        @if(auth()->id() === $student->id)
                                            <span class="bg-primary text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider">Anda</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-slate-500">{{ $student->institution ?? 'Mahasiswa' }}</p>
                                </div>
                            </div>
                            <div class="w-32 text-right">
                                <span class="font-black text-slate-700">{{ number_format($student->total_points) }}</span>
                                <span class="text-slate-400 text-sm">pts</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="text-center py-24 bg-white rounded-2xl shadow-sm border border-slate-100 border-dashed">
                <span class="material-symbols-outlined text-6xl text-slate-300 mb-4">sentiment_dissatisfied</span>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Belum ada data pemimpin</h3>
                <p class="text-slate-500">Papan peringkat akan muncul setelah mahasiswa mulai menyelesaikan aktivitas.</p>
            </div>
        @endif

    </div>
@endsection

@extends('layouts.app')

@section('title', $material->title)

@push('styles')
<style>
    .curriculum-scrollbar::-webkit-scrollbar { width: 4px; }
    .curriculum-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .curriculum-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .curriculum-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    /* Flipbook styles */
    #flipbook-wrapper:hover #flipbook-controls { opacity: 1; }
    #flipbook .stf__parent { margin: 0 auto; }
    #flipbook canvas { display: block; }
    #flipbook-wrapper * { user-select: none !important; -webkit-user-drag: none !important; }
</style>
@endpush

@section('content')
<div class="flex flex-1 overflow-hidden -mt-4 -mx-4 lg:-mx-8 lg:-mt-6" style="height: calc(100vh - 64px);">

    {{-- ═══════════ MAIN CONTENT AREA ═══════════ --}}
    <section class="flex-1 flex flex-col overflow-y-auto curriculum-scrollbar bg-slate-50 relative w-full">

        {{-- Content Header --}}
        <div class="bg-white p-5 lg:p-6 shadow-sm border-b border-slate-100 sticky top-0 z-10 w-full">
            <div class="max-w-5xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ $kelas ? route('mahasiswa.classes.show', $kelas->id) : route('dashboard') }}" class="flex-shrink-0 w-10 h-10 flex items-center justify-center bg-slate-100 text-slate-500 hover:bg-primary hover:text-white rounded-full transition-colors" title="Kembali ke Modul">
                        <span class="material-symbols-outlined">arrow_back</span>
                    </a>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 mb-1 text-xs">
                            <span class="text-primary font-bold uppercase">Sedang Dipelajari</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-slate-500 font-medium truncate">{{ $chapter->title }}</span>
                        </div>
                        <h1 class="text-xl lg:text-2xl font-bold text-slate-900 truncate">{{ $material->title }}</h1>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    @if($prevMaterial)
                        <a href="{{ route('materials.show', [$prevMaterial->chapter_id, $prevMaterial->id]) }}" class="px-4 py-2 border border-slate-200 rounded-lg text-sm font-medium hover:bg-slate-50 transition-colors flex items-center gap-1">
                            <span class="material-symbols-outlined text-base">chevron_left</span> Sebelumnya
                        </a>
                    @endif
                    @if($nextMaterial)
                        <a href="{{ route('materials.show', [$nextMaterial->chapter_id, $nextMaterial->id]) }}" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20 flex items-center gap-1">
                            Selanjutnya <span class="material-symbols-outlined text-base">chevron_right</span>
                        </a>
                    @else
                        <a href="{{ route('chapters.show', $chapter->id) }}" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20 flex items-center gap-1">
                            Selesai 🎉
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Content Body --}}
        <div class="p-5 lg:p-8">
            <div class="max-w-4xl mx-auto">

                {{-- Video Player --}}
                @if($material->type === 'video' && $material->video_url)
                <div class="aspect-video bg-black rounded-xl overflow-hidden shadow-2xl mb-8">
                    <iframe class="w-full h-full" src="{{ $material->video_url }}" allowfullscreen></iframe>
                </div>
                @endif

                {{-- PDF Flipbook --}}
                @if($material->file_path && Str::endsWith(strtolower($material->file_path), '.pdf'))
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 mb-8 overflow-hidden">
                    <div class="bg-slate-50 border-b border-slate-100 p-4 lg:p-6 flex items-center space-x-3">
                        <span class="material-symbols-outlined text-3xl text-primary">menu_book</span>
                        <div>
                            <h3 class="font-bold text-slate-800 text-lg">Buku Materi Digital</h3>
                            <p class="text-xs text-slate-500">Gunakan panah, atau klik/geser ujung kertas untuk membalik halaman</p>
                        </div>
                    </div>

                    {{-- This wrapper holds the entire visual viewer footprint --}}
                    <div id="flipbook-wrapper" class="relative bg-slate-800 w-full flex flex-col items-center justify-center p-6 lg:p-10" style="min-height: 400px;" oncontextmenu="return false;" onselectstart="return false;" ondragstart="return false;">
                        
                        <div id="flipbook-loading" class="absolute inset-0 flex flex-col items-center justify-center z-30 bg-slate-800">
                            <div class="w-10 h-10 border-4 border-primary/30 border-t-primary rounded-full animate-spin mb-3"></div>
                            <p class="text-slate-300 text-sm font-medium">Memuat buku...</p>
                            <p id="flipbook-progress" class="text-slate-500 text-xs mt-1">0%</p>
                        </div>

                        {{-- A standard wrapper div strictly bound to the computed book size --}}
                        <div id="flipbook-container" style="position: relative; margin: 0 auto; display: block;">
                            <div id="flipbook"></div>
                        </div>

                        <div class="mt-8 flex items-center justify-center gap-4 w-full">
                            <button onclick="flipPrev()" class="w-10 h-10 rounded-full bg-slate-700 hover:bg-slate-600 text-white flex items-center justify-center transition shadow-lg border border-slate-600" title="Halaman Sebelumnya">
                                <span class="material-symbols-outlined text-xl">chevron_left</span>
                            </button>
                            <span id="page-indicator" class="text-slate-300 text-sm font-bold bg-slate-900/50 px-5 py-2 rounded-full border border-slate-700 shadow-inner">1 / 1</span>
                            <button onclick="flipNext()" class="w-10 h-10 rounded-full bg-slate-700 hover:bg-slate-600 text-white flex items-center justify-center transition shadow-lg border border-slate-600" title="Halaman Selanjutnya">
                                <span class="material-symbols-outlined text-xl">chevron_right</span>
                            </button>
                            <button onclick="toggleFullscreen()" class="ml-4 w-10 h-10 rounded-full bg-slate-700 hover:bg-slate-600 text-slate-400 hover:text-white flex items-center justify-center transition shadow border border-slate-600" title="Layar Penuh">
                                <span class="material-symbols-outlined text-xl">fullscreen</span>
                            </button>
                        </div>

                    </div>
                </div>

                <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
                <script src="https://unpkg.com/page-flip@2.0.7/dist/js/page-flip.browser.js"></script>
                <script>
                (function() {
                    const pdfUrl = "{{ asset('storage/' . $material->file_path) }}";
                    const flipContainer = document.getElementById('flipbook-container');
                    const container = document.getElementById('flipbook');
                    const loading = document.getElementById('flipbook-loading');
                    const progress = document.getElementById('flipbook-progress');
                    const indicator = document.getElementById('page-indicator');
                    let pageFlip = null;
                    let totalPages = 0;

                    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                    async function loadPDF() {
                        try {
                            const pdf = await pdfjsLib.getDocument(pdfUrl).promise;
                            totalPages = pdf.numPages;
                            const pages = [];
                            
                            const firstPage = await pdf.getPage(1);
                            const viewport = firstPage.getViewport({ scale: 1 });
                            const pageWidth = viewport.width;
                            const pageHeight = viewport.height;
                            const aspect = pageHeight / pageWidth;

                            // Calculate available width logic to set fixed book sizes
                            const wrapper = document.getElementById('flipbook-wrapper');
                            const maxW = wrapper.clientWidth - 40; // Allow 20px padding left/right
                            let flipW = Math.min(450, maxW / 2); // 450px max width per page
                            let flipH = flipW * aspect;

                            if (flipH > 650) { 
                                flipH = 650; 
                                flipW = flipH / aspect; 
                            }

                            // EXPAND THE WRAPPER EXPLICITLY to guarantee absolutely positioned flipbook has space.
                            // The entire flipbook block has (2 * flipW) width, (flipH) height.
                            flipContainer.style.width = (flipW * 2) + 'px';
                            flipContainer.style.height = flipH + 'px';

                            for (let i = 1; i <= totalPages; i++) {
                                const page = await pdf.getPage(i);
                                const vp = page.getViewport({ scale: 1.5 });
                                const canvas = document.createElement('canvas');
                                canvas.width = vp.width;
                                canvas.height = vp.height;
                                const ctx = canvas.getContext('2d');
                                await page.render({ canvasContext: ctx, viewport: vp }).promise;
                                const div = document.createElement('div');
                                div.className = 'page-content shadow-lg';
                                div.style.background = '#fff';
                                div.appendChild(canvas);
                                canvas.style.width = '100%';
                                canvas.style.height = '100%';
                                canvas.style.objectFit = 'contain';
                                pages.push(div);
                                progress.textContent = Math.round((i / totalPages) * 100) + '%';
                            }

                            pageFlip = new St.PageFlip(container, {
                                width: Math.round(flipW),
                                height: Math.round(flipH),
                                size: 'fixed', // 'fixed' forces exact rendering dimensions (prevents bug flow)
                                showCover: true,
                                maxShadowOpacity: 0.5,
                                useMouseEvents: true,
                                drawShadow: true,
                                flippingTime: 1000,
                            });
                            
                            pageFlip.loadFromHTML(pages);
                            pageFlip.on('flip', (e) => { indicator.textContent = (e.data + 1) + ' / ' + totalPages; });
                            indicator.textContent = '1 / ' + totalPages;
                            loading.style.display = 'none';
                        } catch (err) {
                            console.error('PDF load error:', err);
                            loading.innerHTML = '<div class="text-center"><span class="material-symbols-outlined text-4xl text-red-500 mb-2">error</span><p class="text-red-400 text-sm">Gagal memuat PDF.</p></div>';
                        }
                    }

                    window.flipNext = function() { if (pageFlip) pageFlip.flipNext(); };
                    window.flipPrev = function() { if (pageFlip) pageFlip.flipPrev(); };
                    window.toggleFullscreen = function() {
                        const area = document.getElementById('flipbook-wrapper');
                        if (!document.fullscreenElement) { area.requestFullscreen().catch(e => {}); }
                        else { document.exitFullscreen(); }
                    };
                    document.addEventListener('keydown', function(e) {
                        if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'p')) { e.preventDefault(); }
                    });
                    
                    loadPDF();
                })();
                </script>
                @elseif($material->file_path)
                {{-- Non-PDF Attachments --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 mb-8 flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="material-symbols-outlined text-2xl text-slate-400">attach_file</span>
                        <div>
                            <p class="font-bold text-slate-800 text-sm">Lampiran Materi</p>
                            <p class="text-xs text-slate-500">Dokumen pendukung pembelajaran</p>
                        </div>
                    </div>
                    <a href="{{ Storage::url($material->file_path) }}" target="_blank" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-primary/90 transition text-sm font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">download</span> Unduh
                    </a>
                </div>
                @endif

                {{-- Text Content --}}
                @if($material->content)
                <div class="bg-white p-6 lg:p-8 rounded-xl shadow-sm border border-slate-200 mb-8">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">Ringkasan Materi</h2>
                    <div class="prose max-w-none text-slate-600 space-y-4 leading-relaxed">
                        {!! $material->content !!}
                    </div>
                </div>
                @endif

                {{-- Material Image --}}
                @if($material->image_path)
                <div class="bg-white p-6 lg:p-8 rounded-xl shadow-sm border border-slate-200 mb-8">
                    <h2 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">image</span>
                        Gambar Materi
                    </h2>
                    <div class="rounded-lg overflow-hidden border border-slate-100">
                        <img src="{{ asset('storage/' . $material->image_path) }}" alt="{{ $material->title }}" class="w-full h-auto object-contain max-h-[600px]">
                    </div>
                </div>
                @endif

                {{-- Response / Discussion Section --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 lg:p-8">
                    <h3 class="text-lg font-bold text-slate-900 mb-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">forum</span>
                        {{ $material->type === 'case_study' ? 'Diskusi Studi Kasus' : 'Catatan / Tanggapan Anda' }}
                    </h3>

                    @if($material->type === 'case_study')
                        {{-- Discussion Forum --}}
                        <div class="space-y-5 mt-4">
                            <form action="{{ route('materials.respond', $material->id) }}" method="POST" class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                @csrf
                                <textarea name="content" rows="2" class="w-full rounded-lg border-slate-200 focus:border-primary focus:ring focus:ring-primary/20 transition text-sm" placeholder="Tulis komentar atau tanggapan Anda..."></textarea>
                                <div class="flex justify-end mt-2">
                                    <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-primary/90 transition font-bold text-sm">Kirim</button>
                                </div>
                            </form>

                            @forelse($discussionThreads as $thread)
                                <div class="flex gap-3">
                                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-xs">
                                        {{ substr($thread->user->name, 0, 1) }}
                                    </div>
                                    <div class="flex-1">
                                        <div class="bg-slate-50 p-3 rounded-tr-xl rounded-b-xl border border-slate-100">
                                            <p class="text-xs font-bold text-slate-700">{{ $thread->user->name }}</p>
                                            <p class="text-sm text-slate-600 mt-1 leading-relaxed">{!! nl2br(e($thread->content)) !!}</p>
                                        </div>
                                        <div class="flex items-center gap-4 mt-1">
                                            <span class="text-[10px] text-slate-400">{{ $thread->created_at->diffForHumans() }}</span>
                                            <button onclick="document.getElementById('reply-form-{{ $thread->id }}').classList.toggle('hidden')" class="text-[10px] text-primary font-bold hover:underline">Balas</button>
                                        </div>

                                        <form id="reply-form-{{ $thread->id }}" action="{{ route('materials.respond', $material->id) }}" method="POST" class="hidden mt-2 bg-slate-50 p-3 rounded-lg">
                                            @csrf
                                            <input type="hidden" name="parent_id" value="{{ $thread->id }}">
                                            <textarea name="content" rows="2" class="w-full rounded-lg border-slate-200 focus:border-primary transition text-sm" placeholder="Tulis balasan..."></textarea>
                                            <div class="flex justify-end mt-2">
                                                <button type="submit" class="bg-primary text-white px-3 py-1.5 rounded text-xs font-bold">Kirim Balasan</button>
                                            </div>
                                        </form>

                                        @if($thread->replies->count() > 0)
                                            <div class="ml-4 mt-3 space-y-3 border-l-2 border-slate-100 pl-3">
                                                @foreach($thread->replies as $reply)
                                                    <div class="flex gap-2">
                                                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 text-[10px] font-bold">
                                                            {{ substr($reply->user->name, 0, 1) }}
                                                        </div>
                                                        <div>
                                                            <p class="text-[11px]"><strong class="text-slate-700">{{ $reply->user->name }}</strong> <span class="text-slate-400">{{ $reply->created_at->diffForHumans() }}</span></p>
                                                            <p class="text-xs text-slate-600 mt-0.5">{!! nl2br(e($reply->content)) !!}</p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6 text-slate-400">
                                    <span class="material-symbols-outlined text-3xl mb-2 block">chat_bubble_outline</span>
                                    <p class="text-sm">Belum ada diskusi. Jadilah yang pertama berkomentar!</p>
                                </div>
                            @endforelse
                        </div>
                    @else
                        {{-- Single Response --}}
                        <p class="text-slate-500 text-sm mb-4">Tuliskan poin penting yang Anda pelajari atau pertanyaan yang muncul.</p>

                        @if(session('success'))
                            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-3 mb-4 rounded-r text-sm">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('materials.respond', $material->id) }}" method="POST">
                            @csrf
                            <textarea name="content" rows="3"
                                class="w-full rounded-xl border-slate-200 focus:border-primary focus:ring focus:ring-primary/20 transition p-4 text-sm"
                                placeholder="Tulis tanggapan Anda di sini..." {{ $existingResponse ? 'readonly' : '' }}>{{ $existingResponse ? $existingResponse->content : '' }}</textarea>
                            @if($existingResponse)
                                <p class="text-xs text-green-600 mt-2 italic">* Tanggapan sudah dikirim pada {{ $existingResponse->created_at->format('d M Y H:i') }}</p>
                            @endif

                            @if(!$existingResponse)
                                <div class="flex justify-end mt-3">
                                    <button type="submit" class="bg-primary text-white px-5 py-2 rounded-lg hover:bg-primary/90 transition font-bold text-sm">
                                        Kirim Tanggapan
                                    </button>
                                </div>
                            @else
                                <div class="flex items-center bg-green-50 p-3 rounded-lg border border-green-100 mt-3">
                                    <span class="text-green-700 font-bold text-sm flex items-center gap-1">
                                        <span class="material-symbols-outlined text-base">check_circle</span> Terkirim
                                    </span>
                                </div>
                            @endif
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════ RIGHT SIDEBAR: Progress ═══════════ --}}
    <aside class="w-72 bg-white border-l border-slate-200 flex-col hidden 2xl:flex flex-shrink-0">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-bold text-slate-800 mb-4 text-sm">Progress Anda</h3>
            @php
                $totalMaterials = $allChapters->sum(fn($c) => $c->materials->count());
                $completedCount = count($completedMaterialIds);
                $progressPct = $totalMaterials > 0 ? round(($completedCount / $totalMaterials) * 100) : 0;
            @endphp
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs text-slate-500">{{ $completedCount }} dari {{ $totalMaterials }} Materi</span>
                <span class="text-xs font-bold text-primary">{{ $progressPct }}%</span>
            </div>
            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-primary rounded-full transition-all" style="width: {{ $progressPct }}%"></div>
            </div>
        </div>

        {{-- Material Info --}}
        <div class="p-5 border-b border-slate-100 space-y-3">
            <div class="flex items-center gap-3 text-slate-600">
                <span class="material-symbols-outlined text-lg text-primary">
                    @if($material->type === 'theory') auto_stories
                    @elseif($material->type === 'video') play_circle
                    @elseif($material->type === 'case_study') groups
                    @elseif($material->type === 'reflection') psychology
                    @else description
                    @endif
                </span>
                <div>
                    <p class="text-xs font-bold text-slate-700">Tipe Materi</p>
                    <p class="text-xs text-slate-500 capitalize">{{ str_replace('_', ' ', $material->type) }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 text-slate-600">
                <span class="material-symbols-outlined text-lg text-primary">folder</span>
                <div>
                    <p class="text-xs font-bold text-slate-700">Bab</p>
                    <p class="text-xs text-slate-500 truncate">{{ $chapter->title }}</p>
                </div>
            </div>
        </div>

        {{-- Quick Navigation --}}
        <div class="p-5 flex-1">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Navigasi Cepat</h4>
            <div class="space-y-2">
                @if($prevMaterial)
                <a href="{{ route('materials.show', [$prevMaterial->chapter_id, $prevMaterial->id]) }}" class="flex items-center gap-2 p-2.5 rounded-lg hover:bg-slate-50 transition text-sm text-slate-600 hover:text-slate-900">
                    <span class="material-symbols-outlined text-base">arrow_back</span>
                    <span class="truncate">{{ $prevMaterial->title }}</span>
                </a>
                @endif
                @if($nextMaterial)
                <a href="{{ route('materials.show', [$nextMaterial->chapter_id, $nextMaterial->id]) }}" class="flex items-center gap-2 p-2.5 rounded-lg bg-primary/5 text-primary hover:bg-primary/10 transition text-sm font-medium">
                    <span class="material-symbols-outlined text-base">arrow_forward</span>
                    <span class="truncate">{{ $nextMaterial->title }}</span>
                </a>
                @endif
            </div>
        </div>
    </aside>
</div>

{{-- Mobile Bottom Nav --}}
<div class="lg:hidden fixed bottom-0 left-0 right-0 z-40 bg-white border-t border-slate-200 px-4 py-2 flex justify-around">
    <a href="{{ $kelas ? route('mahasiswa.classes.show', $kelas->id) : route('dashboard') }}" class="flex flex-col items-center gap-0.5 text-slate-400 hover:text-primary transition-colors">
        <span class="material-symbols-outlined text-xl">menu_book</span>
        <span class="text-[10px] font-bold">Modul</span>
    </a>
    @if($prevMaterial)
    <a href="{{ route('materials.show', [$prevMaterial->chapter_id, $prevMaterial->id]) }}" class="flex flex-col items-center gap-0.5 text-slate-400 hover:text-primary transition-colors">
        <span class="material-symbols-outlined text-xl">arrow_back</span>
        <span class="text-[10px] font-bold">Sebelumnya</span>
    </a>
    @endif
    @if($nextMaterial)
    <a href="{{ route('materials.show', [$nextMaterial->chapter_id, $nextMaterial->id]) }}" class="flex flex-col items-center gap-0.5 text-primary">
        <span class="material-symbols-outlined text-xl">arrow_forward</span>
        <span class="text-[10px] font-bold">Selanjutnya</span>
    </a>
    @else
    <a href="{{ route('chapters.show', $chapter->id) }}" class="flex flex-col items-center gap-0.5 text-primary">
        <span class="material-symbols-outlined text-xl">check_circle</span>
        <span class="text-[10px] font-bold">Selesai</span>
    </a>
    @endif
</div>
@endsection
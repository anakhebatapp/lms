<article class="group cursor-pointer bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-100 hover:shadow-xl transition-shadow">
    <div class="overflow-hidden aspect-video relative">
        @if($article->image)
            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}">
        @else
            <div class="w-full h-full bg-gradient-to-br from-primary/20 to-emerald-100 flex items-center justify-center">
                <span class="material-symbols-outlined text-5xl text-primary/30">{{ $article->category === 'berita' ? 'newspaper' : 'campaign' }}</span>
            </div>
        @endif
        <div class="absolute top-4 left-4">
            <span class="{{ $article->category === 'berita' ? 'bg-primary' : 'bg-accent' }} text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-tighter">{{ ucfirst($article->category) }}</span>
        </div>
    </div>
    <div class="p-5">
        <p class="text-slate-400 text-xs font-semibold mb-2">{{ $article->published_at ? $article->published_at->format('d F Y') : $article->created_at->format('d F Y') }}</p>
        <h4 class="text-lg font-bold leading-snug group-hover:text-primary transition-colors line-clamp-2">{{ $article->title }}</h4>
        <p class="text-slate-500 text-sm mt-2 line-clamp-2">{{ Str::limit(strip_tags($article->content), 120) }}</p>
    </div>
</article>

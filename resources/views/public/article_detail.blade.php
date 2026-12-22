@extends('layouts.public')

@section('title', $article->title . ' - Dayan Dive')
@section('meta_description', Str::limit(strip_tags($article->content), 150))
@section('meta_keywords', $article->seo_keywords)

@section('content')
@php
    $lang = session('locale', 'id');
@endphp
<div class="max-w-4xl mx-auto px-6 py-12 space-y-8 text-deep-sea">
    
    <!-- Breadcrumbs & Back link -->
    <div class="flex items-center justify-between text-[10px] font-bold text-slate-400 uppercase tracking-wider">
        <a href="{{ route('education') }}" class="hover:text-cyan-bright flex items-center gap-1.5 transition-colors font-semibold">
            <i class="fa-solid fa-arrow-left text-cyan-bright"></i> {{ $lang == 'en' ? 'Back to Blog' : 'Kembali ke Artikel' }}
        </a>
        <span>{{ $lang == 'en' ? 'Category' : 'Kategori' }}: <a href="{{ route('education', ['category' => $article->category]) }}" class="text-cyan-bright hover:underline">{{ $article->category }}</a></span>
    </div>

    <!-- Article Content Block -->
    <article class="glass-panel rounded-2xl overflow-hidden border border-slate-200 bg-white p-6 md:p-8 space-y-6">
        
        <!-- Header detail metadata -->
        <div class="space-y-2">
            <h1 class="font-editorial text-2xl md:text-4xl text-[#0A192F] uppercase tracking-wide font-medium leading-tight">
                {{ $article->title }}
            </h1>
            
            <div class="flex flex-wrap items-center gap-4 text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                <span class="flex items-center gap-1"><i class="fa-solid fa-circle-user text-cyan-bright"></i> {{ $article->author }}</span>
                <span class="flex items-center gap-1"><i class="fa-regular fa-clock"></i> {{ $article->read_time }}</span>
                <span class="flex items-center gap-1"><i class="fa-regular fa-calendar"></i> {{ $article->created_at->format('d M Y') }}</span>
            </div>
        </div>

        <!-- Large cover image -->
        <div class="h-56 md:h-80 rounded-xl bg-slate-100 relative overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $article->image ? (str_starts_with($article->image, 'http') ? $article->image : asset('storage/' . $article->image)) : 'https://images.unsplash.com/photo-' . ($article->category === 'Mangrove' ? '1682687220063-4742bd7fd53c' : ($article->category === 'Konservasi Laut' ? '1546026423-cc4642628d2b' : '1506929562872-bb421503ef21')) . '?auto=format&fit=crop&w=1200&q=80' }}');"></div>
        </div>

        <!-- Rich HTML Content Body (supports headings, lists, quotes, links, and unlimited embedded photos) -->
        <div class="rich-article-body text-sm md:text-base text-[#252B29]/90 leading-relaxed space-y-4 pt-2">
            @if(Str::contains($article->content, ['<p>', '<h1', '<h2', '<h3', '<img', '<ul', '<ol', '<blockquote', '<div', '<br']))
                {!! $article->content !!}
            @else
                @foreach(explode("\n", $article->content) as $para)
                    @if(trim($para) !== '')
                        <p>{{ $para }}</p>
                    @endif
                @endforeach
            @endif
        </div>

        <style>
            .rich-article-body h1 { font-size: 1.75rem; font-weight: 700; color: #153D46; margin-top: 1.5rem; margin-bottom: 0.5rem; }
            .rich-article-body h2 { font-size: 1.4rem; font-weight: 700; color: #153D46; margin-top: 1.25rem; margin-bottom: 0.5rem; }
            .rich-article-body h3 { font-size: 1.15rem; font-weight: 700; color: #153D46; margin-top: 1rem; margin-bottom: 0.4rem; }
            .rich-article-body p { margin-bottom: 0.85rem; }
            .rich-article-body ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 0.85rem; }
            .rich-article-body ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 0.85rem; }
            .rich-article-body blockquote { border-left: 3px solid #527B78; padding-left: 1rem; color: #475569; font-style: italic; margin: 1rem 0; background: #FAF8F5; padding: 0.75rem 1rem; }
            .rich-article-body img { max-width: 100%; height: auto; border-radius: 0.75rem; margin: 1.25rem auto; display: block; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
            .rich-article-body a { color: #0e7490; text-decoration: underline; }
        </style>

        <!-- Share Article Row -->
        <div class="border-t border-slate-100 pt-6 mt-6 space-y-3">
            <h5 class="text-[9px] font-bold text-slate-400 uppercase tracking-widest leading-none">
                {{ $lang == 'en' ? 'Share This Article' : 'Bagikan Artikel Ini' }}
            </h5>
            
            <div class="flex flex-wrap items-center gap-2">
                <!-- WhatsApp -->
                <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' - ' . url()->current()) }}" target="_blank" class="h-8 px-3.5 border border-slate-200 hover:border-emerald-500 text-slate-600 hover:text-emerald-600 bg-white hover:bg-emerald-50/20 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm">
                    <i class="fa-brands fa-whatsapp text-sm text-emerald-600"></i> WhatsApp
                </a>

                <!-- Facebook -->
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="h-8 px-3.5 border border-slate-200 hover:border-blue-600 text-slate-600 hover:text-blue-700 bg-white hover:bg-blue-50/20 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm">
                    <i class="fa-brands fa-facebook text-sm text-blue-600"></i> Facebook
                </a>

                <!-- Twitter / X -->
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}" target="_blank" class="h-8 px-3.5 border border-slate-200 hover:border-slate-800 text-slate-600 hover:text-slate-900 bg-white hover:bg-slate-50 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm">
                    <i class="fa-brands fa-x-twitter text-sm"></i> X (Twitter)
                </a>

                <!-- Copy Link -->
                <button onclick="copyArticleLink(this)" class="h-8 px-3.5 border border-slate-200 hover:border-slate-700 text-slate-600 hover:text-deep-sea bg-white hover:bg-slate-50 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm">
                    <i class="fa-regular fa-copy"></i> <span id="copy-btn-text">{{ $lang == 'en' ? 'Copy Link' : 'Salin Tautan' }}</span>
                </button>
            </div>
        </div>

    </article>

    <script>
        function copyArticleLink(button) {
            const currentUrl = window.location.href;
            navigator.clipboard.writeText(currentUrl).then(() => {
                const textSpan = button.querySelector('#copy-btn-text');
                const originalText = textSpan.innerText;
                
                textSpan.innerText = "{{ $lang == 'en' ? 'Link Copied!' : 'Tautan Tersalin!' }}";
                button.classList.add('border-emerald-500', 'text-emerald-700', 'bg-emerald-50/10');
                
                setTimeout(() => {
                    textSpan.innerText = originalText;
                    button.classList.remove('border-emerald-500', 'text-emerald-700', 'bg-emerald-50/10');
                }, 2000);
            });
        }
    </script>

    <!-- Related Articles Section -->
    @if($related->isNotEmpty())
    <div class="space-y-4 pt-4">
        <h4 class="text-xs font-extrabold text-deep-sea uppercase tracking-wider flex items-center gap-1.5 border-b border-slate-100 pb-1.5">
            <i class="fa-solid fa-compass text-cyan-bright"></i> {{ $lang == 'en' ? 'Related Articles' : 'Artikel Terkait Lainnya' }}
        </h4>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($related as $rel)
            <a href="{{ route('article.detail', ['slug' => $rel->slug]) }}" class="glass-panel p-4 rounded-xl border border-slate-200 hover:border-cyan-bright/35 transition-all block bg-white group">
                <span class="text-[8px] font-bold text-cyan-bright uppercase tracking-widest block">{{ $rel->category }}</span>
                <h5 class="text-xs font-bold text-deep-sea group-hover:text-cyan-bright transition-colors line-clamp-2 mt-1 leading-snug">
                    {{ $rel->title }}
                </h5>
                <div class="flex items-center gap-1 text-[8px] text-slate-400 font-bold uppercase mt-2.5">
                    <i class="fa-regular fa-clock"></i> {{ $rel->read_time }}
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection

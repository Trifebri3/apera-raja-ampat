@extends('layouts.public')

@section('title', session('locale', 'id') == 'en' ? 'Marine Knowledge & Conservation Articles - Dayan Dive Homestay' : 'Pusat Edukasi & Catatan Konservasi - Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'id') == 'en' ? 'Explore articles and insights on marine ecology, coral reef restoration, customary Sasi Laut practices, and sustainable diving from Dayan Dive Homestay and Apera Foundation.' : 'Catatan dan wawasan konservasi laut, restorasi terumbu karang, tradisi sasi laut adat Papua, dan etika menyelam dari Dayan Dive Homestay dan Apera Foundation.')

@section('content')
@php
    $lang = session('locale', 'id');
@endphp

<!-- 1. Header Banner with Rich Photographic Background -->
<section class="relative py-28 lg:py-36 bg-[#153D46] text-white overflow-hidden border-b border-[#0F2C33]">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 transition-transform duration-1000" style="background-image: url('https://images.unsplash.com/photo-1582967788606-a171c1080cb0?auto=format&fit=crop&w=1920&q=80');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-[#153D46]/40 to-black/60"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center space-y-5">
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase text-[#D7C7A5]">
            <span>PULAU DAYAN</span> &bull; 
            <span>SELAT DAMPIER</span> &bull; 
            <span class="text-emerald-400">APERA FOUNDATION</span>
        </div>
        
        <h1 class="font-editorial text-4xl sm:text-6xl font-normal tracking-wide uppercase leading-tight text-white drop-shadow-md">
            {{ $lang == 'en' ? 'CONSERVATION JOURNAL & INSIGHTS' : 'JURNAL EDUKASI & CATATAN BAHARI' }}
        </h1>
        
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'en'
                ? 'Insights on marine biodiversity, coral propagation, customary Papuan marine laws, and ethical diving in Raja Ampat.'
                : 'Wawasan tentang keanekaragaman hayati laut, pemulihan terumbu karang, hukum adat Sasi Laut, dan etika menyelam ramah lingkungan.' }}
        </p>
    </div>
</section>

<!-- 2. Search and Category Filters -->
<section class="py-12 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6 space-y-10">
        
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 border-b border-slate-200 pb-5">
            <!-- Category Filter Pills -->
            <div class="flex flex-wrap items-center gap-2">
                <a 
                    href="{{ route('education') }}" 
                    class="px-4 py-2 text-[11px] font-bold uppercase tracking-wider transition-colors {{ !request('category') ? 'bg-[#0A192F] text-white' : 'bg-[#FAF8F5] text-slate-700 border border-slate-200 hover:border-slate-400' }}"
                >
                    {{ $lang == 'en' ? 'All Articles' : 'Semua Topik' }}
                </a>
                @foreach($categories as $category)
                <a 
                    href="{{ route('education', ['category' => $category, 'search' => request('search')]) }}" 
                    class="px-4 py-2 text-[11px] font-bold uppercase tracking-wider transition-colors {{ request('category') == $category ? 'bg-[#0A192F] text-white' : 'bg-[#FAF8F5] text-slate-700 border border-slate-200 hover:border-slate-400' }}"
                >
                    {{ $category }}
                </a>
                @endforeach
            </div>

            <!-- Search Form -->
            <form action="{{ route('education') }}" method="GET" class="w-full md:w-80 flex">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="{{ $lang == 'en' ? 'Search articles...' : 'Cari artikel...' }}" 
                    class="flex-grow px-3.5 py-2 bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0A192F]"
                >
                <button type="submit" class="px-4 py-2 bg-[#0A192F] text-white text-xs cursor-pointer">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
        </div>

        <!-- Articles Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($articles as $article)
            <div class="bg-[#FAF8F5] border border-slate-200 overflow-hidden flex flex-col justify-between group">
                <div class="h-52 bg-slate-100 relative overflow-hidden">
                    <img 
                        src="{{ $article->image ? (str_starts_with($article->image, 'http') ? $article->image : asset('storage/' . $article->image)) : 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=600&q=80' }}" 
                        alt="{{ $article->title }}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute top-3 left-3 bg-[#0A192F] text-white px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider">
                        {{ $article->category }}
                    </div>
                </div>

                <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <h3 class="font-editorial text-base text-[#0A192F] uppercase tracking-wide font-medium leading-snug">
                            {{ $article->title }}
                        </h3>
                        <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $article->content }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-200 flex items-center justify-between text-[11px] text-slate-500 mt-auto">
                        <span><i class="fa-regular fa-clock mr-1 text-[#3B7A7A]"></i> {{ $article->read_time }}</span>
                        <a 
                            href="{{ route('article.detail', ['slug' => $article->slug]) }}" 
                            class="text-[#0A192F] font-bold uppercase tracking-wider text-[10px] hover:underline"
                        >
                            {{ $lang == 'en' ? 'Read More' : 'Baca Selengkapnya' }} &rarr;
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 bg-[#FAF8F5] border border-slate-200 space-y-2">
                <p class="text-xs text-slate-500">{{ $lang == 'en' ? 'No articles found matching your criteria.' : 'Tidak ada artikel yang sesuai kriteria pencarian.' }}</p>
                <a href="{{ route('education') }}" class="text-xs font-bold text-[#0A192F] underline">{{ $lang == 'en' ? 'Reset Filters' : 'Reset Filter' }}</a>
            </div>
            @endforelse
        </div>

    </div>
</section>

<!-- 3. Direct WhatsApp Contact Banner -->
<section class="py-16 bg-[#0A192F] text-white">
    <div class="max-w-4xl mx-auto px-6 text-center space-y-6">
        <h2 class="font-editorial text-2xl sm:text-4xl text-white uppercase tracking-wide font-medium">
            {{ $lang == 'en' ? 'Learn More About Our Conservation Work' : 'Ketahui Lebih Lanjut Program Konservasi Kami' }}
        </h2>
        <p class="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto leading-relaxed">
            {{ $lang == 'en'
                ? 'Have questions about coral restoration or visiting Dayan Island? Contact our team directly on WhatsApp.'
                : 'Ada pertanyaan seputar restorasi karang atau kunjungan ke Pulau Dayan? Hubungi tim kami langsung via WhatsApp.' }}
        </p>
        <div class="pt-2">
            <a 
                href="https://wa.me/6281240124494?text={{ urlencode('Hello Dayan Dive Homestay, I have a question about your marine conservation programs.') }}" 
                target="_blank"
                class="btn-editorial-white inline-flex items-center gap-2"
            >
                <i class="fa-brands fa-whatsapp text-emerald-600"></i>
                <span>{{ $lang == 'en' ? 'CONTACT ON WHATSAPP (+62 812-4012-4494)' : 'HUBUNGI WHATSAPP RESMI (+62 812-4012-4494)' }}</span>
            </a>
        </div>
    </div>
</section>

@endsection

@extends('layouts.public')

@section('title', session('locale', 'id') == 'en' ? 'Photo Gallery - Dayan Dive Homestay Raja Ampat' : 'Galeri Foto - Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'id') == 'en' ? 'Explore authentic photography of Dayan Dive Homestay: Overwater cottages, Dampier Strait marine life, coral nursery beds, and indigenous community moments in Raja Ampat.' : 'Dokumentasi foto Dayan Dive Homestay: Pondok atas air, keindahan bawah laut Selat Dampier, pembibitan terumbu karang, dan kehidupan masyarakat adat Pulau Dayan.')

@section('content')
@php
    $lang = session('locale', 'en');
    $galleryBg = !empty($settings['gallery_image']) ? $settings['gallery_image'] : 'https://images.unsplash.com/photo-1682687220063-4742bd7fd538?auto=format&fit=crop&w=1920&q=80';
    if ($galleryBg && !str_starts_with($galleryBg, 'http')) {
        $galleryBg = asset('storage/' . $galleryBg);
    }
@endphp

<!-- 1. Header Banner with Rich Photographic Background -->
<section class="relative py-28 lg:py-36 bg-[#153D46] text-white overflow-hidden border-b border-[#0F2C33]">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 transition-transform duration-1000" style="background-image: url('{{ $galleryBg }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-[#153D46]/40 to-black/60"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center space-y-5">
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase text-[#D7C7A5]">
            <span>PULAU DAYAN</span> &bull; 
            <span>SELAT DAMPIER</span> &bull; 
            <span class="text-emerald-400">RAJA AMPAT</span>
        </div>
        
        <h1 class="font-editorial text-4xl sm:text-6xl font-normal tracking-wide uppercase leading-tight text-white drop-shadow-md">
            {{ $lang == 'en' ? 'PHOTOGRAPHIC GALLERY' : 'GALERI DOKUMENTASI VISUAL' }}
        </h1>
        
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'en' 
                ? 'Glimpses of unhurried island life, breathtaking underwater biodiversity, and community conservation in the heart of Raja Ampat.' 
                : 'Dokumentasi otentik kehidupan pulau, keanekaragaman hayati bawah laut, dan suaka konservasi Selat Dampier bersama komunitas lokal.' }}
        </p>
    </div>
</section>

<!-- 2. Clean Editorial Gallery Grid -->
<section class="py-16 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($galleryItems as $item)
            <div class="bg-[#FAF8F5] border border-slate-200 overflow-hidden group">
                <div class="h-64 sm:h-72 overflow-hidden relative bg-slate-100">
                    @php
                        $imgUrl = $item->image;
                        if ($imgUrl && !str_starts_with($imgUrl, 'http')) {
                            $imgUrl = asset('storage/' . $imgUrl);
                        }
                    @endphp
                    <img 
                        src="{{ $imgUrl }}" 
                        alt="{{ $item->title_en ?: $item->title_id }}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                </div>
                <div class="p-5 text-left space-y-1">
                    <h3 class="font-editorial text-base text-[#0A192F] uppercase tracking-wide font-medium">
                        {{ $lang == 'en' ? ($item->title_en ?: $item->title_id) : $item->title_id }}
                    </h3>
                    @if($item->description_en || $item->description_id)
                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">
                        {{ $lang == 'en' ? ($item->description_en ?: $item->description_id) : $item->description_id }}
                    </p>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 text-slate-400 text-sm">
                {{ $lang == 'en' ? 'No photos in the gallery yet.' : 'Belum ada foto di galeri.' }}
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- 3. Direct WhatsApp Contact Banner -->
<section class="py-16 bg-[#0A192F] text-white">
    <div class="max-w-4xl mx-auto px-6 text-center space-y-6">
        <h2 class="font-editorial text-2xl sm:text-4xl text-white uppercase tracking-wide font-medium">
            {{ $lang == 'en' ? 'Experience Raja Ampat Firsthand' : 'Rasakan Sendiri Keindahan Raja Ampat' }}
        </h2>
        <p class="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto leading-relaxed">
            {{ $lang == 'en'
                ? 'Contact our team directly on WhatsApp for cottage availability and custom dive itineraries.'
                : 'Hubungi tim lokal kami di WhatsApp untuk reservasi penginapan dan jadwal menyelam khusus.' }}
        </p>
        <div class="pt-2">
            <a 
                href="https://wa.me/6281240124494?text={{ urlencode('Hello Dayan Dive Homestay, I saw your photo gallery and would like to inquire about booking availability.') }}" 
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

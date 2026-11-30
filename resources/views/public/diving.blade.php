@extends('layouts.public')

@section('title', session('locale', 'en') == 'id' ? 'Titik Selam & Panduan Penyelaman Selat Dampier — Dayan Dive Homestay Raja Ampat' : 'Diving Expeditions & Dive Sites — Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'en') == 'id' ? 'Eksplorasi titik selam kelas dunia di Selat Dampier Raja Ampat bersama pandu selam lokal Papua. Dilengkapi koordinat GPS, peta interaktif, SOP keselamatan, dan sertifikasi PADI.' : 'Explore world-class dive sites in the Dampier Strait, Raja Ampat with certified indigenous Papuan divemasters. Features GPS map coordinates, safety SOPs, dive profiles, and PADI courses.')

@section('content')
@php
    $lang = session('locale', 'en');
    $divingBg = 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1920&q=80';
@endphp

<!-- 1. Header Banner (Rich Photography, Centered Editorial Serif) -->
<section class="relative py-28 lg:py-36 bg-[#153D46] text-white overflow-hidden border-b border-[#0F2C33]">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 transition-transform duration-1000" style="background-image: url('{{ $divingBg }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-[#153D46]/40 to-black/60"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center space-y-5">
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase text-[#D7C7A5]">
            <span>PULAU DAYAN</span> &bull; 
            <span>SELAT DAMPIER</span> &bull; 
            <span class="text-emerald-400">PADI DIVE CENTER</span>
        </div>
        
        <h1 class="font-editorial text-4xl sm:text-6xl font-normal tracking-wide uppercase leading-tight text-white drop-shadow-md">
            {{ $lang == 'id' ? 'TITIK SELAM & EKSPEDISI MENYELAM' : 'DIVING EXPEDITIONS & DIVE SITES' }}
        </h1>
        
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'id'
                ? 'Selami episentrum keanekaragaman hayati terumbu karang terkaya di dunia. Dipandu oleh divemaster asli Papua yang memahami setiap pasang surut, arus bawah, dan suaka terumbu karang Selat Dampier dengan SOP keselamatan internasional.'
                : 'Immerse yourself in the global epicenter of marine biodiversity. Guided by indigenous Papuan divemasters with generational knowledge of tides, currents, and sacred reefs, upheld by international safety SOPs.' }}
        </p>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a 
                href="#dive-sites-grid" 
                class="btn-apera-white w-full sm:w-auto"
            >
                {{ $lang == 'id' ? 'DAFTAR TITIK SELAM (A-F)' : 'VIEW DIVE SITES (A–F)' }}
            </a>
            <a 
                href="#safety-sop" 
                class="btn-apera-outline w-full sm:w-auto"
            >
                {{ $lang == 'id' ? 'STANDAR KESELAMATAN & SOP' : 'SAFETY SOPS' }}
            </a>
        </div>
    </div>
</section>

<!-- 2. Diving Overview Statistics & Metrics -->
<section class="py-16 bg-[#FAF8F5] border-b border-[#D7C7A5]/40 text-[#252B29]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div class="p-6 bg-white border border-[#D7C7A5]/40 space-y-1">
                <div class="font-editorial text-3xl font-bold text-[#153D46]">28&deg;–29&deg;C</div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $lang == 'id' ? 'Suhu Air Rata-rata' : 'Water Temperature' }}</div>
            </div>
            <div class="p-6 bg-white border border-[#D7C7A5]/40 space-y-1">
                <div class="font-editorial text-3xl font-bold text-[#153D46]">20–35m</div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $lang == 'id' ? 'Jarak Pandang (Visibility)' : 'Average Visibility' }}</div>
            </div>
            <div class="p-6 bg-white border border-[#D7C7A5]/40 space-y-1">
                <div class="font-editorial text-3xl font-bold text-[#153D46]">1 : 4</div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $lang == 'id' ? 'Rasio Pandu : Penyelam Max' : 'Max Guide Ratio' }}</div>
            </div>
            <div class="p-6 bg-white border border-[#D7C7A5]/40 space-y-1">
                <div class="font-editorial text-3xl font-bold text-[#153D46]">100%</div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $lang == 'id' ? 'P3K & O2 Medis di Perahu' : 'Emergency O2 Onboard' }}</div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Interactive Dive Site Map -->
<section id="dive-map" class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-8">
        
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Pemetaan Navigasi Bawah Laut' : 'Interactive Nautical Topography' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                    {{ $lang == 'id' ? 'PETA TITIK SELAM SELAT DAMPIER' : 'DAMPIER STRAIT DIVE SITES MAP' }}
                </h2>
                <p class="text-xs sm:text-sm text-[#252B29]/75 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Klik penanda pada peta satelit untuk memeriksa kedalaman, kondisi arus, koordinat GPS resmi, dan spesies unggulan di setiap titik selam.'
                        : 'Click any marker to inspect bottom topography, current ratings, exact GPS coordinates, and key pelagic species for each site.' }}
                </p>
            </div>

            <div class="text-xs font-semibold text-slate-600 bg-[#FAF8F5] border border-[#D7C7A5]/50 px-4 py-2 rounded">
                <i class="fa-solid fa-compass text-[#153D46] mr-1"></i> Pulau Dayan & Selat Dampier, Raja Ampat
            </div>
        </div>

        <div class="bg-white border border-[#D7C7A5]/50 shadow-sm relative overflow-hidden h-[480px] w-full">
            <div id="diving-map-canvas" class="h-full w-full z-10"></div>
        </div>

    </div>
</section>

<!-- 4. The Dive Sites Collection (Diving A, B, C, D, E, F with Detailed Specs & SOPs) -->
<section id="dive-sites-grid" class="py-20 lg:py-24 bg-[#FAF8F5] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Direktori Bawah Air' : 'World-Class Dive Sites' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                {{ $lang == 'id' ? 'PILIHAN TITIK SELAM UNGGULAN' : 'FEATURED DIVE SITES' }}
            </h2>
            <p class="text-xs sm:text-sm text-[#252B29]/75 leading-relaxed">
                {{ $lang == 'id'
                    ? 'Dari penyelaman makro langka di karang beranda homestay hingga sensasi melayang bersama pari manta dan dinding karang vertikal tanpa batas.'
                    : 'From rare macro wonders right off the homestay house reef to thrilling drift dives alongside oceanic manta rays and plunging coral drop-offs.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Site A: Dayan House Reef (Cape Dayan) -->
            <div class="bg-white border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="h-60 overflow-hidden relative bg-slate-200">
                        <img 
                            src="https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=800&q=80" 
                            alt="Dayan House Reef" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute top-3 left-3 bg-[#153D46] text-white px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider">
                            SITE A &bull; HOUSE REEF
                        </div>
                        <div class="absolute bottom-3 right-3 bg-black/75 text-[#D7C7A5] px-2 py-0.5 text-[10px] font-mono rounded">
                            -0.6135, 130.5682
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#527B78] block">ALL LEVELS &bull; MACRO & CORAL</span>
                            <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase tracking-wide">
                                Dayan House Reef Sanctuary
                            </h3>
                        </div>

                        <p class="text-xs text-[#252B29]/75 leading-relaxed">
                            {{ $lang == 'id'
                                ? 'Terumbu karang tepat di depan tangga saung. Dihuni wobbegong shark, kuda laut kerdil (pygmy seahorse), penyu sisik, dan ribuan ikan karang anthias.'
                                : 'Directly accessible from your cottage stairs. Home to tasselled wobbegongs, pygmy seahorses, hawksbill turtles, and vibrant soft coral gardens.' }}
                        </p>

                        <div class="grid grid-cols-2 gap-2 text-[11px] py-2 border-y border-[#D7C7A5]/40 text-slate-600">
                            <div><strong>Depth:</strong> 3 – 25m</div>
                            <div><strong>Current:</strong> Mild</div>
                            <div><strong>Vis:</strong> 20–30m</div>
                            <div><strong>Entry:</strong> Shore / Jetty</div>
                        </div>

                        <div class="text-[11px] text-slate-500 bg-[#FAF8F5] p-2.5 border border-[#D7C7A5]/40 rounded">
                            <strong>SOP Briefing:</strong> Checkout dive wajib hari pertama. Dilarang menyentuh karang restorasi spider frame.
                        </div>
                    </div>
                </div>

                <div class="p-6 pt-0">
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to book a dive session at Dayan House Reef (-0.6135, 130.5682).') }}" 
                        target="_blank"
                        class="btn-apera-ocean w-full text-center text-xs block py-2.5"
                    >
                        Inquire Site A Dive
                    </a>
                </div>
            </div>

            <!-- Site B: Manta Sandy & Ridge Sanctuary -->
            <div class="bg-white border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="h-60 overflow-hidden relative bg-slate-200">
                        <img 
                            src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80" 
                            alt="Manta Sandy" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute top-3 left-3 bg-[#527B78] text-white px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider">
                            SITE B &bull; PELAGIC
                        </div>
                        <div class="absolute bottom-3 right-3 bg-black/75 text-[#D7C7A5] px-2 py-0.5 text-[10px] font-mono rounded">
                            -0.6080, 130.5750
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#527B78] block">INTERMEDIATE &bull; DRIFT DIVE</span>
                            <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase tracking-wide">
                                Manta Sandy & Ridge
                            </h3>
                        </div>

                        <p class="text-xs text-[#252B29]/75 leading-relaxed">
                            {{ $lang == 'id'
                                ? 'Stasiun pembersihan alami (cleaning station) di mana pari manta karang dan manta oseanik melayang anggun saat dibersihkan oleh ikan labroides.'
                                : 'World-famous cleaning station where majestic reef and oceanic manta rays hover in the current over bommies while cleaner wrasses attend to them.' }}
                        </p>

                        <div class="grid grid-cols-2 gap-2 text-[11px] py-2 border-y border-[#D7C7A5]/40 text-slate-600">
                            <div><strong>Depth:</strong> 12 – 24m</div>
                            <div><strong>Current:</strong> Moderate Drift</div>
                            <div><strong>Vis:</strong> 25–35m</div>
                            <div><strong>Entry:</strong> Boat Negative</div>
                        </div>

                        <div class="text-[11px] text-slate-500 bg-[#FAF8F5] p-2.5 border border-[#D7C7A5]/40 rounded">
                            <strong>SOP Briefing:</strong> Berlutut di garis batas pasir (dead coral rubble). Dilarang mengejar atau berenang di atas lintasan manta.
                        </div>
                    </div>
                </div>

                <div class="p-6 pt-0">
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to book a dive session at Manta Sandy & Ridge (-0.6080, 130.5750).') }}" 
                        target="_blank"
                        class="btn-apera-ocean w-full text-center text-xs block py-2.5"
                    >
                        Inquire Site B Dive
                    </a>
                </div>
            </div>

            <!-- Site C: Dayan South Wall & Drop-Off -->
            <div class="bg-white border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="h-60 overflow-hidden relative bg-slate-200">
                        <img 
                            src="https://images.unsplash.com/photo-1682687220063-4742bd7fd538?auto=format&fit=crop&w=800&q=80" 
                            alt="Dayan South Wall" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute top-3 left-3 bg-emerald-800 text-white px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider">
                            SITE C &bull; WALL & DROP-OFF
                        </div>
                        <div class="absolute bottom-3 right-3 bg-black/75 text-[#D7C7A5] px-2 py-0.5 text-[10px] font-mono rounded">
                            -0.6162, 130.5661
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#527B78] block">ADVANCED &bull; DEEP DRIFT</span>
                            <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase tracking-wide">
                                Dayan South Wall
                            </h3>
                        </div>

                        <p class="text-xs text-[#252B29]/75 leading-relaxed">
                            {{ $lang == 'id'
                                ? 'Dinding karang vertikal spektakuler yang diselimuti kipas laut raksasa (gorgonian fans), pohon karang hitam, kawanan barakuda, dan hiu sirip hitam.'
                                : 'A dramatic vertical limestone wall adorned with gargantuan sea fans, black coral bushes, swirling schools of barracudas, and cruising reef sharks.' }}
                        </p>

                        <div class="grid grid-cols-2 gap-2 text-[11px] py-2 border-y border-[#D7C7A5]/40 text-slate-600">
                            <div><strong>Depth:</strong> 5 – 40m</div>
                            <div><strong>Current:</strong> Moderate to Strong</div>
                            <div><strong>Vis:</strong> 25–35m</div>
                            <div><strong>Entry:</strong> Boat Drift</div>
                        </div>

                        <div class="text-[11px] text-slate-500 bg-[#FAF8F5] p-2.5 border border-[#D7C7A5]/40 rounded">
                            <strong>SOP Briefing:</strong> Pemantauan ketat kedalaman dan waktu tanpa dekompresi (NDL). Deployment SMB wajib saat safety stop 5m.
                        </div>
                    </div>
                </div>

                <div class="p-6 pt-0">
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to book a dive session at Dayan South Wall (-0.6162, 130.5661).') }}" 
                        target="_blank"
                        class="btn-apera-ocean w-full text-center text-xs block py-2.5"
                    >
                        Inquire Site C Dive
                    </a>
                </div>
            </div>

            <!-- Site D: Batu Lima Coral Pinnacle -->
            <div class="bg-white border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="h-60 overflow-hidden relative bg-slate-200">
                        <img 
                            src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80" 
                            alt="Batu Lima Pinnacle" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute top-3 left-3 bg-[#153D46] text-white px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider">
                            SITE D &bull; PINNACLE
                        </div>
                        <div class="absolute bottom-3 right-3 bg-black/75 text-[#D7C7A5] px-2 py-0.5 text-[10px] font-mono rounded">
                            -0.6050, 130.5820
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#527B78] block">INTERMEDIATE &bull; TOPOGRAPHY</span>
                            <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase tracking-wide">
                                Batu Lima Coral Pinnacle
                            </h3>
                        </div>

                        <p class="text-xs text-[#252B29]/75 leading-relaxed">
                            {{ $lang == 'id'
                                ? 'Gugusan 5 menara karang bawah laut yang menjadi tempat berkumpul ikan napoleon, penyu hijau, dan schooling fusiliers yang padat.'
                                : 'Cluster of 5 submerged coral pinnacles teeming with giant napoleon wrasses, green turtles, and dense clouds of feeding fusiliers.' }}
                        </p>

                        <div class="grid grid-cols-2 gap-2 text-[11px] py-2 border-y border-[#D7C7A5]/40 text-slate-600">
                            <div><strong>Depth:</strong> 8 – 30m</div>
                            <div><strong>Current:</strong> Moderate</div>
                            <div><strong>Vis:</strong> 20–30m</div>
                            <div><strong>Entry:</strong> Boat Entry</div>
                        </div>

                        <div class="text-[11px] text-slate-500 bg-[#FAF8F5] p-2.5 border border-[#D7C7A5]/40 rounded">
                            <strong>SOP Briefing:</strong> Jaga jarak dari celah karang saat arus berputar. Gunakan teknik navigasi multi-level.
                        </div>
                    </div>
                </div>

                <div class="p-6 pt-0">
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to book a dive session at Batu Lima Pinnacle (-0.6050, 130.5820).') }}" 
                        target="_blank"
                        class="btn-apera-ocean w-full text-center text-xs block py-2.5"
                    >
                        Inquire Site D Dive
                    </a>
                </div>
            </div>

            <!-- Site E: Melissa's Garden & Fam Pinnacles -->
            <div class="bg-white border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="h-60 overflow-hidden relative bg-slate-200">
                        <img 
                            src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=800&q=80" 
                            alt="Melissa's Garden" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute top-3 left-3 bg-[#527B78] text-white px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider">
                            SITE E &bull; EXPEDITION
                        </div>
                        <div class="absolute bottom-3 right-3 bg-black/75 text-[#D7C7A5] px-2 py-0.5 text-[10px] font-mono rounded">
                            -0.5680, 130.5100
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#527B78] block">ALL LEVELS &bull; HARD CORAL MECCA</span>
                            <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase tracking-wide">
                                Melissa's Garden
                            </h3>
                        </div>

                        <p class="text-xs text-[#252B29]/75 leading-relaxed">
                            {{ $lang == 'id'
                                ? 'Padang terumbu karang keras terindah di dunia dengan ribuan karang meja utuh, kima raksasa (giant clams), dan ikan badut (anemonefish).'
                                : 'Globally famed underwater plateau of untouched hard corals extending into the distance, inhabited by giant clams and clouds of damsels.' }}
                        </p>

                        <div class="grid grid-cols-2 gap-2 text-[11px] py-2 border-y border-[#D7C7A5]/40 text-slate-600">
                            <div><strong>Depth:</strong> 5 – 25m</div>
                            <div><strong>Current:</strong> Mild</div>
                            <div><strong>Vis:</strong> 25–35m</div>
                            <div><strong>Entry:</strong> Speedboat Day-Trip</div>
                        </div>

                        <div class="text-[11px] text-slate-500 bg-[#FAF8F5] p-2.5 border border-[#D7C7A5]/40 rounded">
                            <strong>SOP Briefing:</strong> Kontrol daya apung (buoyancy) sempurna wajib. Dilarang menggunakan fin kick berlebihan di area dangkal.
                        </div>
                    </div>
                </div>

                <div class="p-6 pt-0">
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to book an expedition to Melissa\'s Garden (-0.5680, 130.5100).') }}" 
                        target="_blank"
                        class="btn-apera-ocean w-full text-center text-xs block py-2.5"
                    >
                        Inquire Site E Dive
                    </a>
                </div>
            </div>

            <!-- Site F: Twilight Batanta Macro Wall -->
            <div class="bg-white border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="h-60 overflow-hidden relative bg-slate-200">
                        <img 
                            src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80" 
                            alt="Twilight Batanta Macro Wall" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute top-3 left-3 bg-emerald-800 text-white px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider">
                            SITE F &bull; DUSK & NIGHT
                        </div>
                        <div class="absolute bottom-3 right-3 bg-black/75 text-[#D7C7A5] px-2 py-0.5 text-[10px] font-mono rounded">
                            -0.6220, 130.5590
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#527B78] block">ALL LEVELS &bull; MACRO CRITTERS</span>
                            <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase tracking-wide">
                                Batanta Twilight Macro
                            </h3>
                        </div>

                        <p class="text-xs text-[#252B29]/75 leading-relaxed">
                            {{ $lang == 'id'
                                ? 'Surga fotografer makro saat senja. Menyaksikan tarian kawin ikan mandarin (mandarinfish), ghost pipefish, gurita cincin biru, dan nudibranch langka.'
                                : 'Macro photography haven at dusk. Witness the mating ritual of mandarinfish, ornate ghost pipefish, blue-ringed octopuses, and rare nudibranchs.' }}
                        </p>

                        <div class="grid grid-cols-2 gap-2 text-[11px] py-2 border-y border-[#D7C7A5]/40 text-slate-600">
                            <div><strong>Depth:</strong> 4 – 18m</div>
                            <div><strong>Current:</strong> Gentle</div>
                            <div><strong>Vis:</strong> 15–25m</div>
                            <div><strong>Entry:</strong> Dusk Boat</div>
                        </div>

                        <div class="text-[11px] text-slate-500 bg-[#FAF8F5] p-2.5 border border-[#D7C7A5]/40 rounded">
                            <strong>SOP Briefing:</strong> Penggunaan lampu senter merah untuk fotografer agar tidak mengganggu ritual kawin mandarinfish.
                        </div>
                    </div>
                </div>

                <div class="p-6 pt-0">
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to book a dusk dive at Batanta Twilight Macro (-0.6220, 130.5590).') }}" 
                        target="_blank"
                        class="btn-apera-ocean w-full text-center text-xs block py-2.5"
                    >
                        Inquire Site F Dive
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- 5. Standard Operating Procedure (SOP) & Safety Protocols -->
<section id="safety-sop" class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-5xl mx-auto px-6 space-y-12">
        
        <div class="text-center space-y-2 max-w-xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Protokol & Keselamatan Bahari' : 'Safety Protocols & Regulations' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                {{ $lang == 'id' ? 'STANDAR OPERASIONAL PROSEDUR (SOP)' : 'DIVING STANDARD OPERATING PROCEDURES' }}
            </h2>
        </div>

        <div class="space-y-6">
            <!-- SOP 1: Pre-Dive Briefing & Credentials -->
            <div class="p-6 bg-[#FAF8F5] border border-[#D7C7A5]/50 space-y-2">
                <div class="flex items-center gap-3">
                    <span class="h-6 w-6 rounded-full bg-[#153D46] text-white flex items-center justify-center text-xs font-bold font-mono">1</span>
                    <h4 class="font-editorial text-lg text-[#153D46] font-semibold uppercase tracking-wide">
                        {{ $lang == 'id' ? 'Verifikasi Sertifikasi & Checkout Dive' : 'Certification Verification & Checkout Dive' }}
                    </h4>
                </div>
                <p class="text-xs text-[#252B29]/75 leading-relaxed pl-9">
                    {{ $lang == 'id'
                        ? 'Semua penyelam wajib menunjukkan kartu sertifikasi (PADI/SSI/CMAS) dan logbook resmi. Hari pertama selalu diawali dengan checkout dive santai di Dayan House Reef untuk mengecek daya apung (buoyancy) dan kenyamanan peralatan.'
                        : 'All divers must present a valid certification card and logbook. The first day always begins with a gentle orientation checkout dive on Dayan House Reef to verify weighting and buoyancy control.' }}
                </p>
            </div>

            <!-- SOP 2: Guide Ratio & Emergency Equipment -->
            <div class="p-6 bg-[#FAF8F5] border border-[#D7C7A5]/50 space-y-2">
                <div class="flex items-center gap-3">
                    <span class="h-6 w-6 rounded-full bg-[#153D46] text-white flex items-center justify-center text-xs font-bold font-mono">2</span>
                    <h4 class="font-editorial text-lg text-[#153D46] font-semibold uppercase tracking-wide">
                        {{ $lang == 'id' ? 'Rasio Pandu Maksimal 1:4 & Oksigen Medis Terpadu' : 'Strict 1:4 Guide Ratio & Onboard Emergency Oxygen' }}
                    </h4>
                </div>
                <p class="text-xs text-[#252B29]/75 leading-relaxed pl-9">
                    {{ $lang == 'id'
                        ? 'Setiap kelompok penyelam dipandu oleh divemaster asli Papua dengan rasio maksimal 1 pandu untuk 4 penyelam. Setiap perahu penyelaman dilengkapi tabung oksigen medis murni 100%, P3K trauma laut, radio komunikasi VHF maritim, dan jaket pelampung.'
                        : 'Every dive group is led by an indigenous certified guide with a strict maximum ratio of 1 guide to 4 divers. Every dive boat carries a 100% emergency medical oxygen kit, marine first-aid trauma supplies, VHF communication, and life jackets.' }}
                </p>
            </div>

            <!-- SOP 3: Customary Sasi Laut Adat Compliance -->
            <div class="p-6 bg-[#FAF8F5] border border-[#D7C7A5]/50 space-y-2">
                <div class="flex items-center gap-3">
                    <span class="h-6 w-6 rounded-full bg-[#153D46] text-white flex items-center justify-center text-xs font-bold font-mono">3</span>
                    <h4 class="font-editorial text-lg text-[#153D46] font-semibold uppercase tracking-wide">
                        {{ $lang == 'id' ? 'Kepatuhan Hukum Adat Sasi Laut & Etika Terumbu' : 'Customary Sasi Laut Ecological Compliance' }}
                    </h4>
                </div>
                <p class="text-xs text-[#252B29]/75 leading-relaxed pl-9">
                    {{ $lang == 'id'
                        ? 'Dilarang keras menyentuh, berdiri di atas, atau mengambil karang dan biota laut apapun. Penggunaan sarung tangan selam dilarang untuk mencegah sentuhan karang. Penyelam diwajibkan menggunakan tabir surya ramah terumbu (reef-safe mineral sunscreen) bebas oxybenzone.'
                        : 'Strict no-touch, no-take policy across all customary marine zones. Dive gloves are prohibited to discourage resting on reefs. Only reef-safe mineral sunscreen (free from oxybenzone and octinoxate) is permitted.' }}
                </p>
            </div>

            <!-- SOP 4: Decompression Safety & Surface Marker Buoy (SMB) -->
            <div class="p-6 bg-[#FAF8F5] border border-[#D7C7A5]/50 space-y-2">
                <div class="flex items-center gap-3">
                    <span class="h-6 w-6 rounded-full bg-[#153D46] text-white flex items-center justify-center text-xs font-bold font-mono">4</span>
                    <h4 class="font-editorial text-lg text-[#153D46] font-semibold uppercase tracking-wide">
                        {{ $lang == 'id' ? 'Profil Selam Aman & Safety Stop Wajib' : 'No-Decompression Limits & Mandatory Safety Stop' }}
                    </h4>
                </div>
                <p class="text-xs text-[#252B29]/75 leading-relaxed pl-9">
                    {{ $lang == 'id'
                        ? 'Semua penyelaman dilakukan dalam batas tanpa dekompresi (non-decompression limits). Wajib melakukan safety stop selama 3 menit di kedalaman 5 meter sebelum naik ke permukaan. Setiap pasangan selam wajib membawa minimal 1 SMB (Surface Marker Buoy) dan peluit darurat.'
                        : 'All dives remain strictly within recreational non-decompression limits. A mandatory 3-minute safety stop at 5 meters is conducted on every dive. Each buddy team must deploy a Surface Marker Buoy (SMB) before ascending.' }}
                </p>
            </div>
        </div>

    </div>
</section>

<!-- 6. PADI Courses & Specialty Programs -->
<section class="py-20 lg:py-24 bg-[#FAF8F5] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-12">
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Pelatihan & Kursus Selam' : 'Training & Courses' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                {{ $lang == 'id' ? 'KURSUS SELAM BERSERTIFIKASI PADI' : 'PADI COURSES & SPECIALTIES' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 border border-[#D7C7A5]/40 space-y-3">
                <span class="text-[9px] font-bold uppercase tracking-wider text-[#527B78]">BEGINNER</span>
                <h4 class="font-editorial text-lg font-semibold text-[#153D46] uppercase">Discover Scuba (DSD)</h4>
                <p class="text-xs text-slate-600">Bagi pemula yang belum memiliki sertifikat namun ingin merasakan sensasi bernafas di bawah laut bersama instruktur.</p>
            </div>
            <div class="bg-white p-6 border border-[#D7C7A5]/40 space-y-3">
                <span class="text-[9px] font-bold uppercase tracking-wider text-[#527B78]">CERTIFICATION</span>
                <h4 class="font-editorial text-lg font-semibold text-[#153D46] uppercase">PADI Open Water</h4>
                <p class="text-xs text-slate-600">Kursus sertifikasi 3-4 hari meliputi teori, keterampilan kolam dangkal laguna, dan 4 penyelaman perairan terbuka.</p>
            </div>
            <div class="bg-white p-6 border border-[#D7C7A5]/40 space-y-3">
                <span class="text-[9px] font-bold uppercase tracking-wider text-[#527B78]">ADVANCED</span>
                <h4 class="font-editorial text-lg font-semibold text-[#153D46] uppercase">Advanced Open Water</h4>
                <p class="text-xs text-slate-600">5 penyelaman petualangan meliputi deep dive 30m, navigasi bawah laut, drift diving Selat Dampier, dan penyelaman malam.</p>
            </div>
            <div class="bg-white p-6 border border-[#D7C7A5]/40 space-y-3">
                <span class="text-[9px] font-bold uppercase tracking-wider text-[#527B78]">SPECIALTY</span>
                <h4 class="font-editorial text-lg font-semibold text-[#153D46] uppercase">Reef Restoration</h4>
                <p class="text-xs text-slate-600">Pelatihan khusus teknik perakitan spider frame heksagonal, pemantauan fragmen karang, dan konservasi berbasis masyarakat.</p>
            </div>
        </div>
    </div>
</section>

<!-- 7. Direct Booking Bar -->
<section class="py-20 bg-[#153D46] text-white text-center">
    <div class="max-w-4xl mx-auto px-6 space-y-6">
        <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-[#D7C7A5] block">
            RESERVASI JADWAL PENYELAMAN
        </span>
        <h2 class="font-editorial text-3xl sm:text-5xl uppercase tracking-wide font-normal">
            {{ $lang == 'id' ? 'Rencanakan Ekspedisi Bawah Laut Anda' : 'Plan Your Raja Ampat Dive Journey' }}
        </h2>
        <p class="text-xs sm:text-sm text-slate-100 max-w-xl mx-auto leading-relaxed">
            {{ $lang == 'id'
                ? 'Konsultasikan paket penyelaman, sewa alat, jadwal arus, dan slot pandu selam lokal via WhatsApp resmi kami.'
                : 'Connect with our divemaster team directly to discuss current tides, equipment rental, and custom dive itineraries.' }}
        </p>

        <div class="pt-2">
            <a 
                href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to inquire about diving packages and dive site conditions in Raja Ampat.') }}" 
                target="_blank"
                class="btn-apera-white"
            >
                <i class="fa-brands fa-whatsapp mr-1 text-emerald-600"></i>
                {{ $lang == 'id' ? 'Hubungi Divemaster via WhatsApp' : 'Chat with Divemaster on WhatsApp' }}
            </a>
        </div>
    </div>
</section>

<!-- Leaflet Map Script Initialization -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (!document.getElementById('diving-map-canvas')) return;

        const centerLat = -0.6120;
        const centerLng = 130.5690;
        
        const map = L.map('diving-map-canvas', {
            center: [centerLat, centerLng],
            zoom: 14,
            zoomControl: true,
            scrollWheelZoom: false
        });

        // High resolution Esri World Imagery Satellite Tiles
        const esriSatellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: '&copy; Esri &bull; Earthstar Geographics &bull; APERA Dive',
            maxZoom: 18
        }).addTo(map);

        const openStreetMap = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 18
        });

        L.control.layers({
            "Satellite Imagery (Default)": esriSatellite,
            "Street Map": openStreetMap
        }, null, { position: 'topright' }).addTo(map);

        // Custom Dive Pin
        function makeDivePin() {
            return L.divIcon({
                className: 'custom-dive-marker',
                html: `<div style="background-color: #153D46; color: #FFFFFF; border: 2px solid #527B78; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);"><i class="fa-solid fa-mask-snorkel"></i></div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 16],
                popupAnchor: [0, -18]
            });
        }

        const diveSitesData = [
            { name: 'Site A: Dayan House Reef', lat: -0.6135, lng: 130.5682, depth: '3–25m', vis: '20–30m', highlight: 'Pygmy seahorse, wobbegong, coral nursery.' },
            { name: 'Site B: Manta Sandy & Ridge', lat: -0.6080, lng: 130.5750, depth: '12–24m', vis: '25–35m', highlight: 'Resident cleaning station with Oceanic & Reef Mantas.' },
            { name: 'Site C: Dayan South Wall', lat: -0.6162, lng: 130.5661, depth: '5–40m', vis: '25–35m', highlight: 'Vertical wall, giant gorgonians, barracudas.' },
            { name: 'Site D: Batu Lima Pinnacle', lat: -0.6050, lng: 130.5820, depth: '8–30m', vis: '20–30m', highlight: '5 pinnacles, napoleon wrasse, green turtles.' },
            { name: 'Site E: Melissa\'s Garden', lat: -0.5680, lng: 130.5100, depth: '5–25m', vis: '25–35m', highlight: 'World-renowned hard coral garden mecca.' },
            { name: 'Site F: Batanta Twilight Macro', lat: -0.6220, lng: 130.5590, depth: '4–18m', vis: '15–25m', highlight: 'Mandarinfish mating dance, blue-ringed octopus.' }
        ];

        diveSitesData.forEach(s => {
            const marker = L.marker([s.lat, s.lng], { icon: makeDivePin() }).addTo(map);
            const popup = `
                <div style="font-family: inherit; font-size: 12px; line-height: 1.4; color: #153D46; max-width: 220px; padding: 4px;">
                    <div style="font-weight: 800; font-size: 13px; margin-bottom: 3px; text-transform: uppercase;">${s.name}</div>
                    <div style="font-size: 11px; color: #555; margin-bottom: 2px;"><strong>Kedalaman:</strong> ${s.depth} | <strong>Vis:</strong> ${s.vis}</div>
                    <div style="font-size: 11px; color: #153D46; margin-bottom: 8px;">${s.highlight}</div>
                    <a href="https://wa.me/6281240124494?text=${encodeURIComponent('Hello APERA & Dayan Dive, I want to dive at ' + s.name)}" target="_blank" style="display: inline-block; background-color: #153D46; color: #fff; padding: 4px 10px; font-size: 10px; font-weight: bold; text-decoration: none; border-radius: 2px;">INQUIRE DIVE</a>
                </div>
            `;
            marker.bindPopup(popup);
        });
    });
</script>
@endsection

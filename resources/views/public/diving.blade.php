@extends('layouts.public')

@section('title', session('locale', 'en') == 'id' ? 'Titik Selam & Panduan Penyelaman Selat Dampier — Dayan Dive Homestay Raja Ampat' : 'Diving Expeditions & Dive Sites — Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'en') == 'id' ? 'Eksplorasi titik selam kelas dunia di Selat Dampier Raja Ampat bersama pandu selam lokal Papua. Dilengkapi koordinat GPS, peta interaktif, SOP keselamatan, dan sertifikasi PADI.' : 'Explore world-class dive sites in the Dampier Strait, Raja Ampat with certified indigenous Papuan divemasters. Features GPS map coordinates, safety SOPs, dive profiles, and PADI courses.')

@section('content')
@php
    $lang = session('locale', 'en');
    $divingBg = str_starts_with($settings['diving_image'], 'http') ? $settings['diving_image'] : asset('storage/' . $settings['diving_image']);
@endphp

<!-- 1. Header Banner -->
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
            {{ $lang == 'id' ? $settings['diving_title_id'] : $settings['diving_title_en'] }}
        </h1>

        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'id' ? $settings['diving_desc_id'] : $settings['diving_desc_en'] }}
        </p>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="#dive-sites-grid" class="btn-apera-white w-full sm:w-auto">
                {{ $lang == 'id' ? 'DAFTAR TITIK SELAM' : 'VIEW DIVE SITES' }} ({{ $diveSites->count() }})
            </a>
            <a href="#safety-sop" class="btn-apera-outline w-full sm:w-auto">
                {{ $lang == 'id' ? 'STANDAR KESELAMATAN & SOP' : 'SAFETY SOPS' }}
            </a>
        </div>
    </div>
</section>

<!-- 2. Diving Overview Metrics -->
<section class="py-16 bg-[#FAF8F5] border-b border-[#D7C7A5]/40 text-[#252B29]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div class="p-6 bg-white border border-[#D7C7A5]/40 space-y-1">
                <div class="font-editorial text-3xl font-bold text-[#153D46]">{{ $diveSites->count() }}</div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $lang == 'id' ? 'Titik Selam Terpetakan' : 'Mapped Dive Sites' }}</div>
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

<!-- 4. Dynamic Dive Sites Directory -->
<section id="dive-sites-grid" class="py-20 lg:py-24 bg-[#FAF8F5] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Direktori Bawah Air Dinamis' : 'World-Class Dive Sites' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                {{ $lang == 'id' ? 'PILIHAN TITIK SELAM UNGGULAN' : 'FEATURED DIVE SITES' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($diveSites as $site)
                @php
                    $siteName = $lang == 'id' ? $site->name_id : $site->name_en;
                    $siteDesc = $lang == 'id' ? $site->description_id : $site->description_en;
                    $siteHighlights = $lang == 'id' ? $site->highlights_id : $site->highlights_en;
                    $siteSop = $lang == 'id' ? $site->sop_notes_id : $site->sop_notes_en;
                    $siteImg = $site->image
                        ? (str_starts_with($site->image, 'http') ? $site->image : asset('storage/' . $site->image))
                        : 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1000&q=80';
                    $waText = urlencode("Halo Dayan Dive Center, saya ingin booking penyelaman di {$site->code} - {$siteName}.");
                @endphp

                <div class="bg-white border border-[#D7C7A5]/50 flex flex-col justify-between overflow-hidden group hover:shadow-md transition-all">
                    <div>
                        <div class="h-56 overflow-hidden relative bg-slate-200">
                            <img src="{{ $siteImg }}" alt="{{ $siteName }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-3 left-3 bg-[#153D46] text-white text-[10px] font-bold tracking-[0.2em] uppercase px-3 py-1">
                                {{ $site->code }}
                            </div>
                            <div class="absolute top-3 right-3 bg-white/95 text-[#153D46] text-[10px] font-bold uppercase tracking-wider px-2.5 py-1">
                                {{ $site->difficulty }}
                            </div>
                        </div>

                        <div class="p-6 space-y-4">
                            <div>
                                <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase tracking-wide">
                                    {{ $siteName }}
                                </h3>
                                <p class="text-[11px] font-mono text-[#527B78] mt-1">
                                    <i class="fa-solid fa-location-crosshairs mr-1"></i>
                                    {{ number_format($site->latitude, 4) }}, {{ number_format($site->longitude, 4) }}
                                </p>
                            </div>

                            <div class="text-xs text-[#252B29]/80 leading-relaxed space-y-2 [&_img]:rounded-lg [&_img]:my-2 [&_img]:max-w-full [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5">
                                {!! $siteDesc !!}
                            </div>

                            <!-- Technical Specs -->
                            <div class="grid grid-cols-3 gap-2 py-3 border-y border-[#D7C7A5]/40 text-center bg-[#FAF8F5]">
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-slate-500 block font-bold">{{ $lang == 'id' ? 'Kedalaman' : 'Depth' }}</span>
                                    <span class="text-xs font-bold text-[#153D46]">{{ $site->depth_range }}</span>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-slate-500 block font-bold">{{ $lang == 'id' ? 'Arus' : 'Current' }}</span>
                                    <span class="text-xs font-bold text-[#153D46]">{{ $site->current_level }}</span>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-slate-500 block font-bold">{{ $lang == 'id' ? 'Visibilitas' : 'Visibility' }}</span>
                                    <span class="text-xs font-bold text-[#153D46]">{{ $site->visibility }}</span>
                                </div>
                            </div>

                            @if($siteHighlights)
                            <div class="text-[11px] text-[#252B29]/85">
                                <span class="font-bold text-[#153D46] uppercase tracking-wider text-[10px] block mb-0.5">
                                    <i class="fa-solid fa-fish-fins text-[#527B78] mr-1"></i> {{ $lang == 'id' ? 'Biota Unggulan:' : 'Marine Highlights:' }}
                                </span>
                                {{ $siteHighlights }}
                            </div>
                            @endif

                            @if($siteSop)
                            <div class="p-3 bg-[#F5F2EA] border-l-2 border-[#153D46] text-[11px] text-[#252B29]/85">
                                <span class="font-bold text-[#153D46] uppercase tracking-wider text-[10px] block mb-0.5">
                                    <i class="fa-solid fa-shield-halved mr-1"></i> SOP & Safety:
                                </span>
                                {{ $siteSop }}
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-2 flex gap-2">
                        <a href="https://wa.me/6281240124494?text={{ $waText }}" target="_blank" class="btn-apera-ocean text-center flex-1 text-[10px] py-2.5">
                            <i class="fa-brands fa-whatsapp mr-1"></i> {{ $lang == 'id' ? 'Jadwalkan Selam' : 'Book Dive' }}
                        </a>
                        <button type="button" onclick="focusDiveSiteOnMap({{ $site->latitude }}, {{ $site->longitude }})" class="px-3 py-2 border border-[#153D46] text-[#153D46] hover:bg-[#153D46] hover:text-white text-[10px] font-bold uppercase tracking-wider transition-colors">
                            <i class="fa-solid fa-map-pin"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-slate-500 text-sm">
                    {{ $lang == 'id' ? 'Belum ada titik selam terdaftar.' : 'No dive sites registered yet.' }}
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- 5. Safety SOPs & PADI Compliance -->
<section id="safety-sop" class="py-20 bg-[#153D46] text-white">
    <div class="max-w-7xl mx-auto px-6 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-[#D7C7A5]">
                {{ $lang == 'id' ? 'Protokol Keselamatan Resmi' : 'Official Safety Protocol' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-4xl uppercase tracking-wide">
                {{ $lang == 'id' ? 'SOP PENYELAMAN & KEPATUHAN SASI LAUT' : 'DIVING SOPS & MARINE CODE OF CONDUCT' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="p-6 bg-white/5 border border-white/15 space-y-2">
                <div class="text-2xl text-[#D7C7A5]"><i class="fa-solid fa-users-gear"></i></div>
                <h4 class="font-editorial text-sm uppercase tracking-wider font-semibold">{{ $lang == 'id' ? 'Rasio Maksimal 1:4' : 'Strict 1:4 Max Ratio' }}</h4>
                <p class="text-xs text-slate-300 leading-relaxed">{{ $lang == 'id' ? 'Setiap divemaster lokal mendampingi maksimal 4 penyelam untuk pengawasan penuh.' : 'Every local divemaster leads at most 4 certified divers for personalized safety.' }}</p>
            </div>
            <div class="p-6 bg-white/5 border border-white/15 space-y-2">
                <div class="text-2xl text-[#D7C7A5]"><i class="fa-solid fa-kit-medical"></i></div>
                <h4 class="font-editorial text-sm uppercase tracking-wider font-semibold">{{ $lang == 'id' ? 'Oksigen Medis & P3K' : 'Emergency O2 & First Aid' }}</h4>
                <p class="text-xs text-slate-300 leading-relaxed">{{ $lang == 'id' ? 'Setiap kapal selam membawa tabung oksigen medis 100%, kotak P3K, dan radio VHF.' : 'Every dive boat carries 100% emergency oxygen, first-aid kits, and marine VHF.' }}</p>
            </div>
            <div class="p-6 bg-white/5 border border-white/15 space-y-2">
                <div class="text-2xl text-[#D7C7A5]"><i class="fa-solid fa-hand-sparkles"></i></div>
                <h4 class="font-editorial text-sm uppercase tracking-wider font-semibold">{{ $lang == 'id' ? 'Zero Touch & No Gloves' : 'Zero Touch Policy' }}</h4>
                <p class="text-xs text-slate-300 leading-relaxed">{{ $lang == 'id' ? 'Dilarang menyentuh karang, mengejar satwa, atau mengenakan sarung tangan selama menyelam.' : 'No coral contact, no wildlife chasing, and no gloves allowed in sanctuary waters.' }}</p>
            </div>
            <div class="p-6 bg-white/5 border border-white/15 space-y-2">
                <div class="text-2xl text-[#D7C7A5]"><i class="fa-solid fa-life-ring"></i></div>
                <h4 class="font-editorial text-sm uppercase tracking-wider font-semibold">{{ $lang == 'id' ? 'Wajib SMB & Briefing' : 'Mandatory SMB & Briefing' }}</h4>
                <p class="text-xs text-slate-300 leading-relaxed">{{ $lang == 'id' ? 'Briefing arus pasang surut wajib sebelum turun, dilengkapi SMB di area arus Selat Dampier.' : 'Mandatory tide and current briefing before every dive, with SMBs for drift sites.' }}</p>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    let diveMap;
    document.addEventListener('DOMContentLoaded', function() {
        const diveSites = @json($diveSites);
        const lang = "{{ $lang }}";

        const centerLat = diveSites.length ? diveSites[0].latitude : -0.6135;
        const centerLng = diveSites.length ? diveSites[0].longitude : 130.5682;

        diveMap = L.map('diving-map-canvas', {
            center: [centerLat, centerLng],
            zoom: 13,
            scrollWheelZoom: false
        });

        const esriSatellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri',
            maxZoom: 18
        });
        const openStreetMap = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        });

        esriSatellite.addTo(diveMap);
        L.control.layers({ "Satellite": esriSatellite, "Map": openStreetMap }, null, { position: 'topleft' }).addTo(diveMap);

        diveSites.forEach(s => {
            const title = lang === 'id' ? s.name_id : s.name_en;
            const highlights = lang === 'id' ? (s.highlights_id || '') : (s.highlights_en || '');
            const marker = L.marker([s.latitude, s.longitude]).addTo(diveMap);
            marker.bindPopup(`
                <div style="min-width:210px;font-family:sans-serif;">
                    <div style="font-size:10px;font-weight:800;color:#527B78;letter-spacing:0.1em;">${s.code} &bull; ${s.difficulty}</div>
                    <div style="font-size:14px;font-weight:700;color:#153D46;margin:4px 0;">${title}</div>
                    <div style="font-size:11px;color:#334155;">Depth: <b>${s.depth_range}</b> | Current: <b>${s.current_level}</b></div>
                    <div style="font-size:11px;color:#0f766e;margin-top:4px;">${highlights}</div>
                </div>
            `);
        });
    });

    function focusDiveSiteOnMap(lat, lng) {
        document.getElementById('dive-map').scrollIntoView({ behavior: 'smooth' });
        if (diveMap) {
            setTimeout(() => {
                diveMap.flyTo([lat, lng], 15, { duration: 1.2 });
            }, 400);
        }
    }
</script>
@endsection

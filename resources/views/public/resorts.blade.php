@extends('layouts.public')

@section('title', session('locale', 'en') == 'id' ? 'Pilihan Penginapan & Pondok Atas Air — Dayan Dive Homestay Raja Ampat' : 'Resorts & Overwater Cottages — Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'en') == 'id' ? 'Pilihan pondok atas air dan saung tepi pantai di Pulau Dayan, Batanta, Raja Ampat. Dilengkapi fasilitas lengkap, tenaga surya 24 jam, akses langsung ke terumbu karang, dan hidangan lokal 3 kali sehari.' : 'Explore handcrafted overwater bungalows and beachfront island saungs on Dayan Island, Batanta, Raja Ampat. Solar-powered, direct reef access, fresh meals, and authentic Papuan hospitality.')

@section('content')
@php
    $lang = session('locale', 'en');
    $resortsBg = str_starts_with($settings['resorts_image'], 'http') ? $settings['resorts_image'] : asset('storage/' . $settings['resorts_image']);
@endphp

<!-- 1. Header Banner -->
<section class="relative py-28 lg:py-36 bg-[#153D46] text-white overflow-hidden border-b border-[#0F2C33]">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 transition-transform duration-1000" style="background-image: url('{{ $resortsBg }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-[#153D46]/40 to-black/60"></div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center space-y-5">
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase text-[#D7C7A5]">
            <span>PULAU DAYAN</span> &bull;
            <span>SELAT DAMPIER</span> &bull;
            <span class="text-emerald-400">APERA &times; DAYAN DIVE</span>
        </div>

        <h1 class="font-editorial text-4xl sm:text-6xl font-normal tracking-wide uppercase leading-tight text-white drop-shadow-md">
            {{ $lang == 'id' ? $settings['resorts_title_id'] : $settings['resorts_title_en'] }}
        </h1>

        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'id' ? $settings['resorts_desc_id'] : $settings['resorts_desc_en'] }}
        </p>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="#cottages-grid" class="btn-apera-white w-full sm:w-auto">
                {{ $lang == 'id' ? 'PILIH PONDOK PENGINAPAN' : 'EXPLORE COTTAGES' }} ({{ $resorts->count() }})
            </a>
            <a href="#resort-map" class="btn-apera-outline w-full sm:w-auto">
                {{ $lang == 'id' ? 'LIHAT TITIK LOKASI PETA' : 'VIEW ON MAP' }}
            </a>
        </div>
    </div>
</section>

<!-- 2. Island Hospitality Standards -->
<section class="py-16 bg-[#FAF8F5] border-b border-[#D7C7A5]/40 text-[#252B29]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div class="p-6 bg-white border border-[#D7C7A5]/40 space-y-2">
                <i class="fa-solid fa-water text-2xl text-[#153D46]"></i>
                <h4 class="font-editorial text-sm font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Akses Langsung ke Karang' : 'Direct House Reef Stairs' }}
                </h4>
                <p class="text-[11px] text-slate-600">
                    {{ $lang == 'id' ? 'Turun tangga langsung snorkeling bersama penyu dan kawanan ikan tropis.' : 'Step directly from your wooden deck into crystal shallows.' }}
                </p>
            </div>
            <div class="p-6 bg-white border border-[#D7C7A5]/40 space-y-2">
                <i class="fa-solid fa-solar-panel text-2xl text-[#153D46]"></i>
                <h4 class="font-editorial text-sm font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Listrik Surya 24 Jam' : '24/7 Solar Electricity' }}
                </h4>
                <p class="text-[11px] text-slate-600">
                    {{ $lang == 'id' ? 'Penerangan & pengisian daya tanpa suara genset yang mengganggu malam.' : 'Clean eco-friendly power keeping your island nights peaceful.' }}
                </p>
            </div>
            <div class="p-6 bg-white border border-[#D7C7A5]/40 space-y-2">
                <i class="fa-solid fa-utensils text-2xl text-[#153D46]"></i>
                <h4 class="font-editorial text-sm font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? '3x Makan Rumahan Segar' : 'Full-Board 3 Meals Daily' }}
                </h4>
                <p class="text-[11px] text-slate-600">
                    {{ $lang == 'id' ? 'Masakan segar Nusantara, ikan kuah kuning, buah tropis, kopi & teh.' : 'Authentic Indonesian & Papuan flavors, fresh catch, and tropical fruit.' }}
                </p>
            </div>
            <div class="p-6 bg-white border border-[#D7C7A5]/40 space-y-2">
                <i class="fa-solid fa-shield-halved text-2xl text-[#153D46]"></i>
                <h4 class="font-editorial text-sm font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Dukungan Konservasi 100%' : '100% Social Enterprise' }}
                </h4>
                <p class="text-[11px] text-slate-600">
                    {{ $lang == 'id' ? 'Pendapatan langsung mendanai patroli laut adat dan sekolah anak pesisir.' : 'Every stay directly funds community rangers and APERA schooling.' }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 3. Dynamic Resorts & Cottages Showcase -->
<section id="cottages-grid" class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-20">
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Pilihan Penginapan Dinamis' : 'Accommodation Collection' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                {{ $lang == 'id' ? 'PONDOK & SAUNG PULAU DAYAN' : 'DAYAN ISLAND RESORTS & COTTAGES' }}
            </h2>
            <p class="text-xs sm:text-sm text-[#252B29]/75 leading-relaxed">
                {{ $lang == 'id'
                    ? 'Setiap pondok dirancang selaras dengan alam menggunakan kayu besi ulin dan atap daun rumbia tradisional, menawarkan kenyamanan alami tanpa merusak ekosistem pesisir.'
                    : 'Each bungalow is built with natural Papuan timber and thatched roofs, providing unhurried island comfort harmoniously blended into the coastal environment.' }}
            </p>
        </div>

        @forelse($resorts as $index => $resort)
            @php
                $resortName = $lang == 'id' ? $resort->name_id : $resort->name_en;
                $resortBadge = $lang == 'id' ? $resort->badge_id : $resort->badge_en;
                $resortDesc = $lang == 'id' ? $resort->description_id : $resort->description_en;
                $resortImg = $resort->image
                    ? (str_starts_with($resort->image, 'http') ? $resort->image : asset('storage/' . $resort->image))
                    : 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80';
                $waText = urlencode("Halo Dayan Dive Homestay, saya tertarik memesan penginapan: {$resortName}. Mohon info ketersediaan tanggal.");
                $isReversed = $index % 2 === 1;
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-[#FAF8F5] border border-[#D7C7A5]/50 p-6 sm:p-10">
                <div class="lg:col-span-7 {{ $isReversed ? 'lg:order-2' : '' }} space-y-4">
                    <div class="h-80 sm:h-96 overflow-hidden relative bg-slate-200 group">
                        <img src="{{ $resortImg }}" alt="{{ $resortName }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        @if($resortBadge)
                        <div class="absolute top-4 left-4 bg-[#153D46]/90 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-[0.18em] px-3.5 py-1.5">
                            {{ $resortBadge }}
                        </div>
                        @endif
                        <div class="absolute bottom-4 right-4 bg-black/70 backdrop-blur-sm text-[#D7C7A5] text-[10px] font-mono px-3 py-1">
                            <i class="fa-solid fa-location-dot mr-1 text-emerald-400"></i>
                            {{ number_format($resort->latitude, 4) }}, {{ number_format($resort->longitude, 4) }}
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 {{ $isReversed ? 'lg:order-1' : '' }} space-y-5">
                    <div class="space-y-2">
                        <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78]">
                            0{{ $index + 1 }} &bull; {{ $resort->view_type }}
                        </span>
                        <h3 class="font-editorial text-2xl sm:text-3xl text-[#153D46] uppercase tracking-wide font-medium leading-snug">
                            {{ $resortName }}
                        </h3>
                        <div class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed space-y-2 [&_img]:rounded-lg [&_img]:my-2 [&_img]:max-w-full [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5">
                            {!! $resortDesc !!}
                        </div>
                    </div>

                    <!-- Specs Grid -->
                    <div class="grid grid-cols-3 gap-3 py-3 border-y border-[#D7C7A5]/40 text-center">
                        <div>
                            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">{{ $lang == 'id' ? 'Kapasitas' : 'Capacity' }}</div>
                            <div class="text-xs font-bold text-[#153D46] mt-0.5">{{ $resort->capacity }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">{{ $lang == 'id' ? 'Luas' : 'Size' }}</div>
                            <div class="text-xs font-bold text-[#153D46] mt-0.5">{{ $resort->size_sqm }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">{{ $lang == 'id' ? 'Tarif / Malam' : 'Rate / Night' }}</div>
                            <div class="text-xs font-bold text-emerald-700 mt-0.5">Rp {{ number_format($resort->price_per_night, 0, ',', '.') }}</div>
                        </div>
                    </div>

                    <!-- Amenities Badges -->
                    @if(count($resort->amenities_list) > 0)
                    <div class="flex flex-wrap gap-2">
                        @foreach($resort->amenities_list as $amenity)
                            <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]/60 text-[10px] font-semibold uppercase tracking-wider text-[#153D46]">
                                <i class="fa-solid fa-check text-[#527B78] mr-1"></i> {{ $amenity }}
                            </span>
                        @endforeach
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="pt-2 flex flex-col sm:flex-row gap-3">
                        <a href="https://wa.me/6281240124494?text={{ $waText }}" target="_blank" class="btn-apera-ocean text-center flex-1">
                            <i class="fa-brands fa-whatsapp mr-1.5"></i> {{ $lang == 'id' ? 'Reservasi Pondok' : 'Book This Stay' }}
                        </a>
                        <button type="button" onclick="focusResortOnMap({{ $resort->latitude }}, {{ $resort->longitude }})" class="px-4 py-2.5 border border-[#153D46] text-[#153D46] hover:bg-[#153D46] hover:text-white text-[10px] font-bold uppercase tracking-widest transition-colors">
                            <i class="fa-solid fa-map-pin mr-1"></i> {{ $lang == 'id' ? 'Lokasi Peta' : 'Pin Map' }}
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-[#FAF8F5] border border-[#D7C7A5]/40 text-slate-500 text-sm">
                {{ $lang == 'id' ? 'Belum ada data penginapan yang ditambahkan.' : 'No resorts configured yet.' }}
            </div>
        @endforelse
    </div>
</section>

<!-- 4. Interactive Satellite Map of Resorts -->
<section id="resort-map" class="py-20 lg:py-24 bg-[#FAF8F5] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-8">
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Koordinat Satelit Resmi' : 'Live Satellite Coordinates' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                    {{ $lang == 'id' ? 'PETA SEBARAN PONDOK PULAU DAYAN' : 'DAYAN ISLAND RESORT MAP' }}
                </h2>
            </div>
            <div class="text-xs font-semibold text-slate-600 bg-white border border-[#D7C7A5]/50 px-4 py-2">
                <i class="fa-solid fa-satellite text-[#153D46] mr-1"></i> {{ $resorts->count() }} {{ $lang == 'id' ? 'Titik Penginapan Aktif' : 'Active Accommodations' }}
            </div>
        </div>

        <div class="bg-white border border-[#D7C7A5]/50 shadow-sm relative overflow-hidden h-[460px] w-full">
            <div id="resort-map-canvas" class="h-full w-full z-10"></div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    let resortMap;
    document.addEventListener('DOMContentLoaded', function() {
        const resortsData = @json($resorts);
        const lang = "{{ $lang }}";

        const centerLat = resortsData.length ? resortsData[0].latitude : -0.6122;
        const centerLng = resortsData.length ? resortsData[0].longitude : 130.5651;

        resortMap = L.map('resort-map-canvas', {
            center: [centerLat, centerLng],
            zoom: 16,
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

        esriSatellite.addTo(resortMap);
        L.control.layers({ "Satellite": esriSatellite, "Map": openStreetMap }, null, { position: 'topleft' }).addTo(resortMap);

        resortsData.forEach(r => {
            const title = lang === 'id' ? r.name_id : r.name_en;
            const rate = new Intl.NumberFormat('id-ID').format(r.price_per_night);
            const marker = L.marker([r.latitude, r.longitude]).addTo(resortMap);
            marker.bindPopup(`
                <div style="min-width:200px;font-family:sans-serif;">
                    <div style="font-size:10px;text-transform:uppercase;color:#527B78;font-weight:700;">${r.view_type}</div>
                    <div style="font-size:14px;font-weight:700;color:#153D46;margin:4px 0;">${title}</div>
                    <div style="font-size:12px;color:#047857;font-weight:700;">Rp ${rate} / night</div>
                    <div style="font-size:11px;color:#475569;margin-top:4px;">${r.capacity} &bull; ${r.size_sqm}</div>
                </div>
            `);
        });
    });

    function focusResortOnMap(lat, lng) {
        document.getElementById('resort-map').scrollIntoView({ behavior: 'smooth' });
        if (resortMap) {
            setTimeout(() => {
                resortMap.flyTo([lat, lng], 17, { duration: 1.2 });
            }, 400);
        }
    }
</script>
@endsection

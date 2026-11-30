@extends('layouts.public')

@section('title', session('locale', 'id') == 'en' ? 'Marine Conservation Sanctuary - Dayan Dive Homestay Raja Ampat' : 'Suaka Konservasi Laut - Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'id') == 'en' ? 'Explore Dayan Island marine sanctuary: Hexagonal spider-frame coral reef restoration, coastal mangrove nursery, and 24-hour customary marine patrols (Sasi Laut) in partnership with Apera Foundation.' : 'Suaka konservasi terumbu karang Pulau Dayan Raja Ampat: Restorasi rangka laba-laba heksagonal, perlindungan hutan bakau pesisir, dan patroli sasi laut adat 24 jam bersama Apera Foundation.')

@section('content')
@php
    $lang = session('locale', 'en');
    $conservationBg = !empty($settings['conservation_image']) ? $settings['conservation_image'] : 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=1920&q=80';
    if ($conservationBg && !str_starts_with($conservationBg, 'http')) {
        $conservationBg = asset('storage/' . $conservationBg);
    }
@endphp

<!-- 1. Editorial Header Banner with Rich Photographic Background -->
<section class="relative py-28 lg:py-36 bg-[#153D46] text-white overflow-hidden border-b border-[#0F2C33]">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 transition-transform duration-1000" style="background-image: url('{{ $conservationBg }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-[#153D46]/40 to-black/60"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center space-y-5">
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase text-[#D7C7A5]">
            <span>PULAU DAYAN</span> &bull; 
            <span>SELAT DAMPIER</span> &bull; 
            <span class="text-emerald-400">APERA FOUNDATION</span>
        </div>
        
        <h1 class="font-editorial text-4xl sm:text-6xl font-normal tracking-wide uppercase leading-tight text-white drop-shadow-md">
            {{ $lang == 'en' ? 'MARINE CONSERVATION SANCTUARY' : 'SUAKA KONSERVASI TERUMBU KARANG' }}
        </h1>
        
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'en'
                ? 'Financed through island hospitality and community stewardship. Discover how the indigenous rangers of Dayan Island protect world-record marine biodiversity in the heart of Raja Ampat.'
                : 'Dibiayai secara mandiri melalui ekowisata pondok dan penjagaan adat. Temukan bagaimana para penjaga laut Pulau Dayan melindungi terumbu karang terkaya di dunia di Selat Dampier.' }}
        </p>

        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a 
                href="#sanctuary-map" 
                class="btn-apera-white w-full sm:w-auto"
            >
                {{ $lang == 'en' ? 'EXPLORE CONSERVATION ZONES' : 'PETA ZONA KONSERVASI' }}
            </a>
            <a 
                href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to learn more about your coral reef adoption and conservation programs.') }}" 
                target="_blank"
                class="btn-apera-outline w-full sm:w-auto"
            >
                {{ $lang == 'en' ? 'INQUIRE ABOUT CORAL ADOPTION' : 'ADOPSI TERUMBU KARANG' }}
            </a>
        </div>
    </div>
</section>

<!-- 2. Sanctuary Overview & Key Metrics -->
<section class="py-20 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        
        <!-- 4 Clean Conservation Metrics -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="p-6 bg-[#FAF8F5] border border-slate-200 space-y-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">
                    {{ $lang == 'en' ? 'Reef Health Index' : 'Indeks Kesehatan Karang' }}
                </span>
                <div class="font-editorial text-3xl font-medium text-[#0A192F]">{{ $healthIndex }}%</div>
                <p class="text-[11px] text-[#3B7A7A] font-semibold">
                    {{ $lang == 'en' ? 'Monitored across Dampier Strait' : 'Terpantau di perairan ulayat' }}
                </p>
            </div>

            <div class="p-6 bg-[#FAF8F5] border border-slate-200 space-y-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">
                    {{ $lang == 'en' ? 'Protected Coastal Buffer' : 'Suaka Bakau Pesisir' }}
                </span>
                <div class="font-editorial text-3xl font-medium text-[#0A192F]">{{ number_format($totalCarbon) }} t</div>
                <p class="text-[11px] text-slate-500">
                    {{ $lang == 'en' ? 'Blue carbon locked in sediment' : 'Cadangan karbon alami terlindungi' }}
                </p>
            </div>

            <div class="p-6 bg-[#FAF8F5] border border-slate-200 space-y-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">
                    {{ $lang == 'en' ? 'Biodiversity Scale' : 'Skala Keanekaragaman' }}
                </span>
                <div class="font-editorial text-3xl font-medium text-[#0A192F]">{{ $averageBiodiversity }} / 10</div>
                <p class="text-[11px] text-slate-500">
                    {{ $lang == 'en' ? 'Coral & fish species density' : 'Spesies karang dan ikan karang' }}
                </p>
            </div>

            <div class="p-6 bg-[#FAF8F5] border border-slate-200 space-y-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">
                    {{ $lang == 'en' ? 'Active Protected Zones' : 'Zona Bahari Terpantau' }}
                </span>
                <div class="font-editorial text-3xl font-medium text-[#0A192F]">{{ $areas->count() }} {{ $lang == 'en' ? 'Sites' : 'Titik' }}</div>
                <p class="text-[11px] text-slate-500">
                    {{ $lang == 'en' ? 'Dayan Island & Dampier Strait' : 'Pulau Dayan & Selat Dampier' }}
                </p>
            </div>
        </div>

        <!-- 3 Core Conservation Pillars -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-8 bg-[#FAF8F5] border border-slate-200 space-y-3">
                <span class="text-[10px] font-bold tracking-[0.15em] uppercase text-[#3B7A7A] block">01 / REEF RESTORATION</span>
                <h3 class="font-editorial text-lg text-[#0A192F] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Spider Frame Coral Nursery' : 'Rangka Spider Frame Karang' }}
                </h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ $lang == 'en'
                        ? 'We install steel hexagonal structures coated with resin and coral sand in sandy or rubble patches. These stable frames allow transplanted coral fragments to attach and grow rapidly, creating new habitats for juvenile reef fish.'
                        : 'Kami menempatkan rangka laba-laba baja berlapis pasir kalsium di atas patahan karang. Struktur kokoh ini memberi landasan bagi fragmen karang untuk tumbuh cepat dan menjadi rumah baru bagi kawanan ikan karang muda.' }}
                </p>
            </div>

            <div class="p-8 bg-[#FAF8F5] border border-slate-200 space-y-3">
                <span class="text-[10px] font-bold tracking-[0.15em] uppercase text-[#3B7A7A] block">02 / COASTAL NURSERY</span>
                <h3 class="font-editorial text-lg text-[#0A192F] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Blue Carbon Mangrove Forest' : 'Hutan Bakau & Benteng Pesisir' }}
                </h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ $lang == 'en'
                        ? 'Dayan Island’s lush mangrove lagoon serves as a vital nursery for blacktip reef sharks, barracudas, and crustaceans. The local community strictly protects these trees from cutting and actively propagates seedlings.'
                        : 'Laguna bakau Pulau Dayan adalah tempat pembibitan alami bagi anak hiu karang, barakuda, dan kepiting bakau. Warga adat melarang penebangan pohon dan secara rutin menyemai bibit bakau baru.' }}
                </p>
            </div>

            <div class="p-8 bg-[#FAF8F5] border border-slate-200 space-y-3">
                <span class="text-[10px] font-bold tracking-[0.15em] uppercase text-[#3B7A7A] block">03 / CUSTOMARY LAW</span>
                <h3 class="font-editorial text-lg text-[#0A192F] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Customary Protection (Sasi Laut)' : 'Hukum Adat Sasi Laut' }}
                </h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ $lang == 'en'
                        ? 'Sasi is an ancient customary practice where areas are declared strictly no-take zones. Indigenous sea rangers conduct round-the-clock boat patrols to safeguard the sanctuary against commercial and destructive fishing.'
                        : 'Sasi Laut adalah tradisi leluhur berupa penetapan zona larang-ambil agar populasi ikan dan karang pulih. Penjaga laut adat berpatroli 24 jam dengan perahu untuk menghalau kapal penangkap ikan destruktif.' }}
                </p>
            </div>
        </div>

    </div>
</section>

<!-- 3. Interactive Spatial Map of Conservation Zones -->
<section id="sanctuary-map" class="py-20 bg-[#FAF8F5] border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-6 space-y-8">
        
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-4">
            <div class="space-y-2">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-slate-400 block">
                    {{ $lang == 'en' ? 'Spatial Telemetry & Zoning' : 'Peta Spasial & Titik Konservasi' }}
                </span>
                <h2 class="font-editorial text-2xl sm:text-4xl text-[#0A192F] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Dayan Marine Sanctuary Map' : 'Peta Kawasan Konservasi Pulau Dayan' }}
                </h2>
                <p class="text-xs text-slate-500 max-w-xl">
                    {{ $lang == 'en' 
                        ? 'Click any marker pin or colored polygon zone to inspect location coordinates, biodiversity index, and active restoration initiatives.' 
                        : 'Klik salah satu pin marker atau zona berwarna di peta untuk memuat data keanekaragaman hayati, koordinat GPS, dan program rehabilitasi aktif.' }}
                </p>
            </div>

            <!-- Legend -->
            <div class="flex items-center gap-4 text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-4 py-2">
                <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-emerald-600 inline-block"></span> {{ $lang == 'en' ? 'Good Condition' : 'Kondisi Baik' }}</span>
                <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-amber-500 inline-block"></span> {{ $lang == 'en' ? 'Needs Care' : 'Perlu Perhatian' }}</span>
                <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-rose-600 inline-block"></span> {{ $lang == 'en' ? 'Restoration Active' : 'Rehabilitasi Aktif' }}</span>
            </div>
        </div>

        <!-- Main Map & Detail Panel Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            
            <!-- Map Container -->
            <div class="lg:col-span-8 bg-white border border-slate-200 relative overflow-hidden min-h-[500px]">
                <div id="conservation-map" class="h-full w-full min-h-[500px] z-10"></div>
            </div>

            <!-- Detail Panel -->
            <div class="lg:col-span-4 flex flex-col">
                <div class="p-6 bg-white border border-slate-200 flex-grow flex flex-col justify-between min-h-[500px] space-y-4">
                    
                    <!-- Placeholder State -->
                    <div id="area-detail-placeholder" class="my-auto text-center space-y-3 py-12">
                        <div class="h-12 w-12 bg-slate-100 text-[#0A192F] flex items-center justify-center text-lg mx-auto">
                            <i class="fa-solid fa-water"></i>
                        </div>
                        <h4 class="font-editorial text-base text-[#0A192F] uppercase tracking-wide font-medium">
                            {{ $lang == 'en' ? 'Select a Conservation Zone' : 'Pilih Titik di Peta' }}
                        </h4>
                        <p class="text-xs text-slate-500 max-w-xs mx-auto leading-relaxed">
                            {{ $lang == 'en'
                                ? 'Click on any marker pin or colored zone on the map to load specific coordinates, biodiversity health, and active scientific interventions.'
                                : 'Klik salah satu titik marker atau area berwarna di peta untuk menampilkan data ilmiah, koordinat GPS, dan program pemulihan aktif.' }}
                        </p>
                    </div>

                    <!-- Selected Detail State -->
                    <div id="area-detail-selected" class="hidden space-y-4">
                        <div class="h-40 w-full bg-slate-100 overflow-hidden relative border border-slate-200">
                            <img id="val-image" src="" alt="Conservation Zone" class="h-full w-full object-cover">
                            <div class="absolute bottom-2 left-2">
                                <span id="area-badge" class="px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white">STATUS</span>
                            </div>
                        </div>

                        <div class="border-b border-slate-100 pb-3 space-y-1">
                            <h4 id="val-location-name" class="font-editorial text-lg text-[#0A192F] uppercase tracking-wide font-medium">Nama Kawasan</h4>
                            <div class="text-[10px] text-slate-400 font-mono flex items-center gap-1.5">
                                <i class="fa-solid fa-location-dot text-[#3B7A7A]"></i>
                                <span id="val-coords-gps">0.000, 130.000</span>
                            </div>
                        </div>

                        <p id="val-description" class="text-xs text-slate-600 leading-relaxed italic">
                            Deskripsi kawasan...
                        </p>

                        <div class="space-y-3 pt-1">
                            <div>
                                <div class="flex justify-between text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                                    <span>{{ $lang == 'en' ? 'Biodiversity Index' : 'Indeks Keanekaragaman' }}</span>
                                    <span id="val-biodiversity" class="text-[#3B7A7A] font-bold">0.0 / 10</span>
                                </div>
                                <div class="w-full h-1.5 bg-slate-100">
                                    <div id="bar-biodiversity" class="h-full bg-[#3B7A7A] transition-all duration-500" style="width: 0%"></div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div class="p-3 bg-[#FAF8F5] border border-slate-200">
                                    <span class="text-slate-400 text-[9px] uppercase font-bold block">{{ $lang == 'en' ? 'Sediment Carbon' : 'Stok Karbon' }}</span>
                                    <div id="val-carbon" class="font-bold text-[#0A192F] mt-0.5">0 t CO2e</div>
                                </div>
                                <div class="p-3 bg-[#FAF8F5] border border-slate-200">
                                    <span class="text-slate-400 text-[9px] uppercase font-bold block">{{ $lang == 'en' ? 'Human Activity' : 'Aktivitas Manusia' }}</span>
                                    <div id="val-activity" class="font-bold text-[#0A192F] mt-0.5">Terkontrol</div>
                                </div>
                            </div>

                            <div class="p-3 bg-[#FAF8F5] border border-slate-200 text-xs space-y-1">
                                <span class="font-bold text-[#3B7A7A] text-[9px] uppercase tracking-wider block">
                                    {{ $lang == 'en' ? 'Active Protection & Nursery' : 'Program Restorasi Terkini' }}:
                                </span>
                                <p id="val-recent" class="text-slate-600 leading-relaxed text-[11px]"></p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 text-[10px] text-slate-400">
                        {{ $lang == 'en' ? '*Field data updated by Dayan indigenous sea rangers and Apera Foundation.' : '*Data lapangan diperbarui berkala oleh penjaga laut adat Dayan dan Apera Foundation.' }}
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- 4. How Guests Can Support & Participate -->
<section class="py-20 lg:py-24 bg-white border-b border-slate-100">
    <div class="max-w-5xl mx-auto px-6 space-y-12">
        
        <div class="text-center space-y-2 max-w-xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-slate-400 block">
                {{ $lang == 'en' ? 'Guest Participation' : 'Partisipasi Tamu' }}
            </span>
            <h2 class="font-editorial text-2xl sm:text-4xl text-[#0A192F] uppercase tracking-wide font-medium">
                {{ $lang == 'en' ? 'How You Can Support the Sanctuary' : 'Cara Mendukung Kelestarian Terumbu Karang' }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                {{ $lang == 'en'
                    ? 'Every stay at Dayan Dive Homestay directly funds marine rangers and coral restoration. Here is how you can take part during your visit.'
                    : 'Setiap kunjungan ke Dayan Dive Homestay mendanai para penjaga laut dan restorasi terumbu. Berikut cara Anda dapat terlibat langsung.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 bg-[#FAF8F5] border border-slate-200 space-y-3">
                <span class="text-[10px] font-bold tracking-wider uppercase text-[#3B7A7A] block">PROGRAM 1</span>
                <h4 class="font-editorial text-base text-[#0A192F] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Coral Fragment Adoption' : 'Adopsi Fragmen Karang' }}
                </h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ $lang == 'en'
                        ? 'Sponsor a hexagonal spider frame installed in Dayan nursery beds. You receive GPS coordinates and photographic updates of your coral’s growth over time.'
                        : 'Sponsori satu unit spider frame di suaka karang Dayan. Anda akan menerima titik koordinat GPS resmi dan dokumentasi foto pertumbuhan karang Anda secara berkala.' }}
                </p>
            </div>

            <div class="p-6 bg-[#FAF8F5] border border-slate-200 space-y-3">
                <span class="text-[10px] font-bold tracking-wider uppercase text-[#3B7A7A] block">PROGRAM 2</span>
                <h4 class="font-editorial text-base text-[#0A192F] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Guided Conservation Dives' : 'Penyelaman Berpandu Konservasi' }}
                </h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ $lang == 'en'
                        ? 'Join our certified local divemasters to inspect spider frames, observe giant clams in nursery beds, and learn reef ecology firsthand.'
                        : 'Menyelam bersama divemaster lokal untuk memeriksa rangka karang, mengamati kima raksasa di suaka terumbu, dan mempelajari ekologi laut secara langsung.' }}
                </p>
            </div>

            <div class="p-6 bg-[#FAF8F5] border border-slate-200 space-y-3">
                <span class="text-[10px] font-bold tracking-wider uppercase text-[#3B7A7A] block">PROGRAM 3</span>
                <h4 class="font-editorial text-base text-[#0A192F] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Mangrove Planting Walk' : 'Penanaman Bibit Bakau' }}
                </h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ $lang == 'en'
                        ? 'Plant mangrove seedlings along Dayan’s eastern lagoon alongside village children, helping reinforce natural coastal defenses against sea surges.'
                        : 'Menanam bibit bakau bersama anak-anak pulau di tepi laguna timur Dayan untuk memperkuat benteng alami pesisir dari abrasi ombak.' }}
                </p>
            </div>
        </div>

    </div>
</section>

<!-- 5. Direct WhatsApp Booking & Conservation Inquiry -->
<section class="py-16 bg-[#0A192F] text-white">
    <div class="max-w-4xl mx-auto px-6 text-center space-y-6">
        <h2 class="font-editorial text-2xl sm:text-4xl text-white uppercase tracking-wide font-medium">
            {{ $lang == 'en' ? 'Inquire About Coral Adoption & Stays' : 'Informasi Adopsi Karang & Kunjungan' }}
        </h2>
        <p class="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto leading-relaxed">
            {{ $lang == 'en'
                ? 'Contact our local management team directly on WhatsApp to adopt a coral frame or plan your eco-hospitality visit to Raja Ampat.'
                : 'Hubungi pengelola lokal kami langsung via WhatsApp untuk mengadopsi rangka karang atau merencanakan kunjungan ekowisata Anda.' }}
        </p>
        <div class="pt-2">
            <a 
                href="https://wa.me/6281240124494?text={{ urlencode('Hello Dayan Dive Homestay, I would like to adopt a coral frame and support your marine sanctuary.') }}" 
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

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const areas = @json($areas);
        const lang = "{{ $lang }}";
        
        // Initialize Map
        const map = L.map('conservation-map', {
            center: [-0.612200, 130.565100],
            zoom: 14,
            zoomControl: false,
            scrollWheelZoom: false
        });

        L.control.zoom({ position: 'topright' }).addTo(map);

        // Free reliable tiles without API key (OpenStreetMap & Esri Satellite)
        const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, USGS',
            maxZoom: 18
        });

        const streetLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        });

        // Default to Satellite for stunning marine sanctuary visual
        satelliteLayer.addTo(map);

        L.control.layers({
            "Satellite (Satelit)": satelliteLayer,
            "Map (Peta)": streetLayer
        }, null, { position: 'topleft' }).addTo(map);

        function getMarkerIcon(status) {
            let bg = '#059669';
            if (status === 'warning') bg = '#D97706';
            else if (status === 'critical') bg = '#E11D48';
            
            return L.divIcon({
                html: `<div style="background-color: ${bg}; width: 28px; height: 28px; border-radius: 50%; border: 2px solid #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.2); display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 11px;"><i class="fa-solid fa-water"></i></div>`,
                className: '',
                iconSize: [28, 28],
                iconAnchor: [14, 14]
            });
        }

        const layers = [];

        areas.forEach(area => {
            if (!area.latitude || !area.longitude) return;

            let color = '#059669';
            let fillColor = 'rgba(5, 150, 105, 0.2)';
            if (area.health_status === 'warning') {
                color = '#D97706';
                fillColor = 'rgba(217, 119, 6, 0.2)';
            } else if (area.health_status === 'critical') {
                color = '#E11D48';
                fillColor = 'rgba(225, 29, 72, 0.2)';
            }

            let polyCoords = [];
            try {
                if (area.polygon_coords) {
                    polyCoords = JSON.parse(area.polygon_coords);
                }
            } catch (e) {}

            let polygon = null;
            if (polyCoords && polyCoords.length > 0) {
                polygon = L.polygon(polyCoords, {
                    color: color,
                    fillColor: fillColor,
                    fillOpacity: 0.25,
                    weight: 2
                }).addTo(map);
            }

            const marker = L.marker([area.latitude, area.longitude], {
                icon: getMarkerIcon(area.health_status)
            }).addTo(map);

            const item = { area, polygon, marker, baseColor: color, baseFillColor: fillColor };
            layers.push(item);

            const clickHandler = () => {
                layers.forEach(l => {
                    if (l.polygon) {
                        l.polygon.setStyle({
                            color: l.baseColor,
                            fillColor: l.baseFillColor,
                            weight: 2,
                            fillOpacity: 0.25
                        });
                    }
                });

                if (polygon) {
                    polygon.setStyle({
                        color: '#0A192F',
                        weight: 3,
                        fillOpacity: 0.4
                    });
                }
                
                showAreaDetails(area);
                map.panTo([area.latitude, area.longitude]);
            };

            if (polygon) polygon.on('click', clickHandler);
            marker.on('click', clickHandler);
        });

        if (layers.length > 0) {
            const group = new L.featureGroup(layers.map(l => l.marker));
            map.fitBounds(group.getBounds().pad(0.1));
        }

        function showAreaDetails(area) {
            document.getElementById('area-detail-placeholder').classList.add('hidden');
            document.getElementById('area-detail-selected').classList.remove('hidden');

            const badge = document.getElementById('area-badge');
            
            let statusLabel = area.health_status.toUpperCase();
            if (area.health_status === 'good') {
                statusLabel = "{{ $lang == 'en' ? 'GOOD CONDITION' : 'KONDISI BAIK' }}";
                badge.className = 'px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white bg-emerald-600';
            } else if (area.health_status === 'warning') {
                statusLabel = "{{ $lang == 'en' ? 'NEEDS CARE' : 'PERLU PERHATIAN' }}";
                badge.className = 'px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white bg-amber-600';
            } else {
                statusLabel = "{{ $lang == 'en' ? 'RESTORATION ACTIVE' : 'REHABILITASI AKTIF' }}";
                badge.className = 'px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white bg-rose-600';
            }
            badge.innerText = statusLabel;

            let imageSrc = area.image || 'https://images.unsplash.com/photo-1546026423-cc4642628d2b';
            if (area.image && !area.image.startsWith('http')) {
                imageSrc = '/storage/' + area.image;
            }
            document.getElementById('val-image').src = imageSrc;
            document.getElementById('val-location-name').innerText = lang === 'en' ? (area.location_name_en || area.location_name_id) : area.location_name_id;
            document.getElementById('val-coords-gps').innerText = parseFloat(area.latitude).toFixed(6) + ', ' + parseFloat(area.longitude).toFixed(6);
            document.getElementById('val-description').innerText = lang === 'en' ? (area.description_en || area.description_id) : area.description_id;

            const bioVal = parseFloat(area.biodiversity_index).toFixed(1);
            document.getElementById('val-biodiversity').innerText = `${bioVal} / 10`;
            document.getElementById('bar-biodiversity').style.width = `${bioVal * 10}%`;

            document.getElementById('val-carbon').innerText = `${area.carbon_stock} t CO2e`;
            document.getElementById('val-activity').innerText = translateActivity(area.tourist_activity);
            document.getElementById('val-recent').innerText = area.recent_activity || 'Aman dari penangkapan destruktif.';
        }

        function translateActivity(act) {
            if (act === 'High') return "{{ $lang == 'en' ? 'High' : 'Tinggi' }}";
            if (act === 'Medium') return "{{ $lang == 'en' ? 'Medium' : 'Sedang' }}";
            if (act === 'Low') return "{{ $lang == 'en' ? 'Low' : 'Rendah' }}";
            return "{{ $lang == 'en' ? 'Controlled' : 'Terkontrol' }}";
        }
    });
</script>
@endsection

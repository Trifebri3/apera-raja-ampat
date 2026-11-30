@extends('layouts.public')

@section('title', session('locale', 'id') == 'en' ? 'Interactive Area Map - Dayan Dive Homestay Raja Ampat' : 'Peta Interaktif Lokasi - Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'id') == 'en' ? 'Explore the interactive map of Dayan Island and Dampier Strait: Verified coordinates for overwater cottages, dive spots, coral nurseries, and boat transfer points.' : 'Peta interaktif Pulau Dayan dan Selat Dampier: Koordinat resmi pondok atas air, titik selam terumbu karang, suaka pembibitan karang, dan dermaga perahu.')

@section('content')
@php
    $lang = session('locale', 'id');
@endphp

<!-- 1. Header Banner with Rich Photographic Background -->
<section class="relative py-28 lg:py-36 bg-[#153D46] text-white overflow-hidden border-b border-[#0F2C33]">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 transition-transform duration-1000" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=80');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-[#153D46]/40 to-black/60"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center space-y-5">
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase text-[#D7C7A5]">
            <span>PULAU DAYAN</span> &bull; 
            <span>SELAT DAMPIER</span> &bull; 
            <span class="text-emerald-400">RAJA AMPAT</span>
        </div>
        
        <h1 class="font-editorial text-4xl sm:text-6xl font-normal tracking-wide uppercase leading-tight text-white drop-shadow-md">
            {{ $lang == 'en' ? 'INTERACTIVE AREA MAP' : 'PETA INTERAKTIF KAWASAN' }}
        </h1>
        
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'en'
                ? 'Navigate verified geographic locations across Dayan Island: Homestay cottages, world-class dive spots, coral rehabilitation zones, and boat docking points.'
                : 'Navigasi titik lokasi resmi di Pulau Dayan dan Selat Dampier: Pondok penginapan, titik selam terumbu karang, suaka restorasi laut, dan dermaga perahu.' }}
        </p>
    </div>
</section>

<!-- 2. Interactive Map Section -->
<section class="py-12 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6 space-y-6">
        
        <!-- Controls & Category Filters -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border-b border-slate-200 pb-5">
            <div>
                <h2 class="font-editorial text-xl sm:text-2xl text-[#0A192F] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Dayan Island & Marine Sanctuary Directory' : 'Direktori Lokasi Pulau Dayan' }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $lang == 'en' ? 'Filter by category or click markers to inspect visitor details.' : 'Pilih kategori atau klik penanda di peta untuk melihat rincian lokasi.' }}
                </p>
            </div>

            <!-- Category Filter Buttons -->
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                <button type="button" onclick="filterMap('all')" id="btn-cat-all" class="px-4 py-2 bg-[#0A192F] text-white text-[11px] uppercase tracking-wider transition-colors cursor-pointer">
                    {{ $lang == 'en' ? 'All Locations' : 'Semua Titik' }}
                </button>
                <button type="button" onclick="filterMap('homestay')" id="btn-cat-homestay" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 text-[11px] uppercase tracking-wider hover:border-slate-500 transition-colors cursor-pointer">
                    {{ $lang == 'en' ? 'Cottages & Stay' : 'Pondok' }}
                </button>
                <button type="button" onclick="filterMap('dive_spot')" id="btn-cat-dive_spot" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 text-[11px] uppercase tracking-wider hover:border-slate-500 transition-colors cursor-pointer">
                    {{ $lang == 'en' ? 'Dive & Snorkel' : 'Titik Selam' }}
                </button>
                <button type="button" onclick="filterMap('conservation')" id="btn-cat-conservation" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 text-[11px] uppercase tracking-wider hover:border-slate-500 transition-colors cursor-pointer">
                    {{ $lang == 'en' ? 'Conservation Zones' : 'Zona Konservasi' }}
                </button>
                <button type="button" onclick="filterMap('facility')" id="btn-cat-facility" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 text-[11px] uppercase tracking-wider hover:border-slate-500 transition-colors cursor-pointer">
                    {{ $lang == 'en' ? 'Facilities & Dock' : 'Fasilitas & Dermaga' }}
                </button>
            </div>
        </div>

        <!-- Interactive Map and Selected Detail Card Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            
            <!-- Map Container -->
            <div class="lg:col-span-8 bg-slate-100 border border-slate-200 overflow-hidden relative min-h-[520px]">
                <div id="full-interactive-map" class="h-full w-full min-h-[520px] z-10"></div>
            </div>

            <!-- Right Detail Panel -->
            <div class="lg:col-span-4 flex flex-col">
                <div class="p-6 bg-[#FAF8F5] border border-slate-200 flex-grow flex flex-col justify-between min-h-[520px] space-y-4">
                    
                    <!-- Placeholder State -->
                    <div id="map-spot-placeholder" class="my-auto text-center space-y-3 py-12">
                        <div class="h-12 w-12 bg-white border border-slate-200 text-[#0A192F] flex items-center justify-center text-lg mx-auto">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <h4 class="font-editorial text-base text-[#0A192F] uppercase tracking-wide font-medium">
                            {{ $lang == 'en' ? 'Select a Marker Pin' : 'Pilih Titik di Peta' }}
                        </h4>
                        <p class="text-xs text-slate-500 max-w-xs mx-auto leading-relaxed">
                            {{ $lang == 'en'
                                ? 'Click any marker pin on the map to view verified geographic coordinates, photographs, description, and visitor advice.'
                                : 'Klik pin marker di peta untuk menampilkan koordinat GPS resmi, dokumentasi foto, deskripsi, dan petunjuk berkunjung.' }}
                        </p>
                    </div>

                    <!-- Selected Detail State -->
                    <div id="map-spot-selected" class="hidden space-y-4">
                        <div class="h-44 w-full bg-slate-200 overflow-hidden relative border border-slate-200">
                            <img id="val-spot-image" src="" alt="Spot photo" class="h-full w-full object-cover">
                            <div class="absolute bottom-2 left-2">
                                <span id="val-spot-badge" class="px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white bg-[#0A192F]">CATEGORY</span>
                            </div>
                        </div>

                        <div class="border-b border-slate-200 pb-3 space-y-1">
                            <h4 id="val-spot-name" class="font-editorial text-lg text-[#0A192F] uppercase tracking-wide font-medium">Spot Name</h4>
                            <div class="text-[10px] text-slate-400 font-mono flex items-center gap-1.5">
                                <i class="fa-solid fa-location-crosshairs text-[#3B7A7A]"></i>
                                <span id="val-spot-gps">0.000, 130.000</span>
                            </div>
                        </div>

                        <p id="val-spot-desc" class="text-xs text-slate-600 leading-relaxed">
                            Description text...
                        </p>

                        <div class="p-3 bg-white border border-slate-200 space-y-1.5 text-xs">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider block">PRACTICAL VISITOR INFO</span>
                            <p id="val-spot-tips" class="text-[11px] text-slate-600 leading-relaxed">
                                Accessible directly from homestay walkway or boat.
                            </p>
                        </div>

                        <div class="pt-2">
                            <a 
                                id="val-spot-wa" 
                                href="https://wa.me/6281240124494" 
                                target="_blank"
                                class="btn-editorial-dark w-full py-3 text-center inline-block"
                            >
                                <i class="fa-brands fa-whatsapp text-emerald-400 mr-2"></i> Inquire via WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 text-[10px] text-slate-400">
                        {{ $lang == 'en' ? '*All coordinates are verified GPS points on Dayan Island, Raja Ampat.' : '*Seluruh koordinat merupakan titik GPS resmi di Pulau Dayan, Raja Ampat.' }}
                    </div>
                </div>
            </div>

        </div>

        <!-- 3. Accessible Directory of All Locations (Master Prompt Requirement) -->
        <div class="p-8 bg-[#FAF8F5] border border-slate-200 space-y-6">
            <div class="space-y-1 border-b border-slate-200 pb-4">
                <h3 class="font-editorial text-lg text-[#0A192F] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Accessible Location Directory (Text Alternative)' : 'Daftar Lengkap Titik Lokasi Resmi' }}
                </h3>
                <p class="text-xs text-slate-500">
                    {{ $lang == 'en'
                        ? 'For screen readers and visitors preferring a structured textual list.'
                        : 'Daftar alternatif terstruktur bagi pengunjung yang membutuhkan informasi berbasis teks.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($spots as $s)
                <div class="bg-white p-5 border border-slate-200 space-y-3 flex flex-col justify-between">
                    <div class="space-y-1.5">
                        <span class="text-[9px] font-bold uppercase tracking-wider text-[#3B7A7A] block">
                            {{ strtoupper(str_replace('_', ' ', $s->category)) }}
                        </span>
                        <h4 class="font-editorial text-base text-[#0A192F] uppercase tracking-wide font-medium">{{ $s->name }}</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $s->description }}</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-400 font-mono text-[10px]">{{ number_format($s->latitude, 4) }}, {{ number_format($s->longitude, 4) }}</span>
                        <a 
                            href="https://wa.me/6281240124494?text={{ urlencode('Hello Dayan Dive Homestay, I would like to inquire about ' . $s->name) }}" 
                            target="_blank"
                            class="text-[#0A192F] font-bold hover:underline"
                        >
                            Inquire &rarr;
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

<!-- 4. Direct WhatsApp Booking & Contact Banner -->
<section class="py-16 bg-[#0A192F] text-white">
    <div class="max-w-4xl mx-auto px-6 text-center space-y-6">
        <h2 class="font-editorial text-2xl sm:text-4xl text-white uppercase tracking-wide font-medium">
            {{ $lang == 'en' ? 'Need Help Planning Your Route?' : 'Butuh Bantuan Merencanakan Rute?' }}
        </h2>
        <p class="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto leading-relaxed">
            {{ $lang == 'en'
                ? 'Contact our team directly on WhatsApp for island transfers from Waisai port, boat charters, and dive itineraries.'
                : 'Hubungi tim lokal kami di WhatsApp untuk penjemputan perahu dari pelabuhan Waisai, charter kapal, dan jadwal diving.' }}
        </p>
        <div class="pt-2">
            <a 
                href="https://wa.me/6281240124494?text={{ urlencode('Hello Dayan Dive Homestay, I would like to get information regarding transfers and island navigation.') }}" 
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
        const spots = @json($spots);
        
        // Initialize Map
        const map = L.map('full-interactive-map', {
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

        // Default to Satellite for stunning Raja Ampat coral reef visual
        satelliteLayer.addTo(map);

        L.control.layers({
            "Satellite (Satelit)": satelliteLayer,
            "Map (Peta)": streetLayer
        }, null, { position: 'topleft' }).addTo(map);

        let markers = [];

        function renderMarkers(categoryFilter = 'all') {
            markers.forEach(m => map.removeLayer(m));
            markers = [];

            spots.forEach(spot => {
                if (!spot.latitude || !spot.longitude) return;

                if (categoryFilter !== 'all') {
                    if (categoryFilter === 'dive_spot' && spot.category !== 'dive_spot' && spot.category !== 'snorkeling') {
                        return;
                    } else if (categoryFilter === 'conservation' && spot.category !== 'mangrove' && spot.category !== 'coral') {
                        return;
                    } else if (categoryFilter === 'facility' && spot.category !== 'facility' && spot.category !== 'dock') {
                        return;
                    } else if (categoryFilter === 'homestay' && spot.category !== 'homestay' && spot.category !== 'resort') {
                        return;
                    }
                }

                const markerIcon = L.divIcon({
                    html: `<div style="background-color: #0A192F; width: 30px; height: 30px; border-radius: 50%; border: 2px solid #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.25); display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 12px; cursor: pointer;"><i class="fa-solid fa-location-dot"></i></div>`,
                    className: '',
                    iconSize: [30, 30],
                    iconAnchor: [15, 15]
                });

                const m = L.marker([spot.latitude, spot.longitude], { icon: markerIcon }).addTo(map);

                m.on('click', function() {
                    showSpotDetails(spot);
                    map.panTo([spot.latitude, spot.longitude]);
                });

                markers.push(m);
            });
        }

        function showSpotDetails(spot) {
            document.getElementById('map-spot-placeholder').classList.add('hidden');
            document.getElementById('map-spot-selected').classList.remove('hidden');

            let imageSrc = spot.image || 'https://images.unsplash.com/photo-1544551763-46a013bb70d5';
            if (spot.image && !spot.image.startsWith('http')) {
                imageSrc = '/storage/' + spot.image;
            }

            document.getElementById('val-spot-image').src = imageSrc;
            document.getElementById('val-spot-name').innerText = spot.name;
            document.getElementById('val-spot-badge').innerText = spot.category.toUpperCase().replace('_', ' ');
            document.getElementById('val-spot-gps').innerText = parseFloat(spot.latitude).toFixed(6) + ', ' + parseFloat(spot.longitude).toFixed(6);
            document.getElementById('val-spot-desc').innerText = spot.description || '';
            
            let tip = 'Accessible directly from the homestay wooden boardwalk or by local boat transfer.';
            if (spot.category === 'dive_spot') {
                tip = 'Best dived during slack tide. Guided by local certified divemasters.';
            } else if (spot.category === 'mangrove' || spot.category === 'coral') {
                tip = 'Protected marine sanctuary. Strict no-anchor and no-take zone.';
            }
            document.getElementById('val-spot-tips').innerText = tip;

            const waMsg = encodeURIComponent(`Hello Dayan Dive Homestay, I would like to inquire about ${spot.name} (${spot.category}).`);
            document.getElementById('val-spot-wa').href = `https://wa.me/6281240124494?text=${waMsg}`;
        }

        renderMarkers('all');

        window.filterMap = function(cat) {
            ['all', 'homestay', 'dive_spot', 'conservation', 'facility'].forEach(id => {
                const btn = document.getElementById('btn-cat-' + id);
                if (btn) {
                    if (id === cat) {
                        btn.className = "px-4 py-2 bg-[#0A192F] text-white text-[11px] uppercase tracking-wider transition-colors cursor-pointer";
                    } else {
                        btn.className = "px-4 py-2 bg-white border border-slate-300 text-slate-700 text-[11px] uppercase tracking-wider hover:border-slate-500 transition-colors cursor-pointer";
                    }
                }
            });
            renderMarkers(cat);
        };
    });
</script>
@endsection

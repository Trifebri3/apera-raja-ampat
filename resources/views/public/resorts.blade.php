@extends('layouts.public')

@section('title', session('locale', 'en') == 'id' ? 'Pilihan Penginapan & Pondok Atas Air — Dayan Dive Homestay Raja Ampat' : 'Resorts & Overwater Cottages — Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'en') == 'id' ? 'Pilihan pondok atas air dan saung tepi pantai di Pulau Dayan, Batanta, Raja Ampat. Dilengkapi fasilitas lengkap, tenaga surya 24 jam, akses langsung ke terumbu karang, dan hidangan lokal 3 kali sehari.' : 'Explore handcrafted overwater bungalows and beachfront island saungs on Dayan Island, Batanta, Raja Ampat. Solar-powered, direct reef access, fresh meals, and authentic Papuan hospitality.')

@section('content')
@php
    $lang = session('locale', 'en');
    $resortsBg = 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1920&q=80';
@endphp

<!-- 1. Header Banner (Rich Photography, Centered Editorial Serif) -->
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
            {{ $lang == 'id' ? 'PENGINAPAN & PONDOK PULAU' : 'RESORTS & ISLAND COTTAGES' }}
        </h1>
        
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'id'
                ? 'Terbangun diiringi suara ombak tenang Selat Dampier. Pondok kayu tradisional atas air dan saung pantai pasir putih yang dibangun secara berkelanjutan dengan tenaga surya dan keramahan keluarga pulau.'
                : 'Wake up to the gentle rhythm of the Dampier Strait. Handcrafted traditional wooden overwater bungalows and beachfront saungs powered by clean solar energy, surrounded by world-record marine biodiversity.' }}
        </p>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a 
                href="#cottages-grid" 
                class="btn-apera-white w-full sm:w-auto"
            >
                {{ $lang == 'id' ? 'PILIH PONDOK PENGINAPAN' : 'EXPLORE COTTAGES' }}
            </a>
            <a 
                href="#resort-map" 
                class="btn-apera-outline w-full sm:w-auto"
            >
                {{ $lang == 'id' ? 'LIHAT TITIK LOKASI PETA' : 'VIEW ON MAP' }}
            </a>
        </div>
    </div>
</section>

<!-- 2. What Makes Our Stay Distinctive (Matching Papua Diving Standards) -->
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

<!-- 3. The 4 Distinct Cottages & Saungs (Detailed Showcase with Photos, Specs, Map Pins, Amenities) -->
<section id="cottages-grid" class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-20">
        
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Pilihan Penginapan' : 'Accommodation Collection' }}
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

        <!-- COTTAGE 1: Dayan Deluxe Overwater Bungalow -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-[#FAF8F5] border border-[#D7C7A5]/50 p-6 sm:p-10">
            <div class="lg:col-span-7 space-y-4">
                <div class="h-80 sm:h-96 overflow-hidden relative bg-slate-200">
                    <img 
                        src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80" 
                        alt="Dayan Deluxe Overwater Bungalow" 
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute top-4 left-4 bg-[#153D46] text-white px-3 py-1 text-[10px] font-bold uppercase tracking-wider">
                        {{ $lang == 'id' ? 'PONDOK ATAS AIR UTAMA' : 'SIGNATURE OVERWATER BUNGALOW' }}
                    </div>
                    <div class="absolute bottom-4 right-4 bg-black/75 text-[#D7C7A5] px-3 py-1 text-[11px] font-mono rounded">
                        GPS: -0.6122, 130.5651
                    </div>
                </div>
                
                <!-- Mini Gallery Thumbnails -->
                <div class="grid grid-cols-3 gap-3">
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=400&q=80" alt="Interior Canopy Bed" class="w-full h-full object-cover">
                    </div>
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=400&q=80" alt="Ocean Veranda" class="w-full h-full object-cover">
                    </div>
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=400&q=80" alt="House Reef View" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#527B78] block">DAYAN HOUSE REEF LAGUNA</span>
                    <h3 class="font-editorial text-2xl sm:text-3xl text-[#153D46] uppercase tracking-wide font-medium">
                        {{ $lang == 'id' ? 'PONDOK ATAS AIR DELUXE' : 'DAYAN DELUXE OVERWATER BUNGALOW' }}
                    </h3>
                </div>

                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Didirikan di atas tiang kayu ulin tepat di perairan jernih laguna terumbu karang Dayan. Menawarkan teras kayu privat dengan tangga kayu yang langsung terhubung ke suaka karang bawah laut, ventilasi alami angin laut yang sejuk, dan pemandangan luas Selat Dampier.'
                        : 'Perched on wooden stilts directly above the vibrant turquoise lagoon of Dayan. Features a private hardwood veranda with direct wooden stairs into the coral shallows, constant ocean breeze ventilation, and panoramic vistas across the Dampier Strait.' }}
                </p>

                <!-- Key Specifications -->
                <div class="grid grid-cols-2 gap-3 py-3 border-y border-[#D7C7A5]/40 text-xs">
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'KAPASITAS' : 'CAPACITY' }}</span> 2–3 Guests (King + Daybed)</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'KAMAR MANDI' : 'BATHROOM' }}</span> En-Suite Private (Fresh Water)</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'ENERGI' : 'POWER' }}</span> 24/7 Solar Electricity</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'AKSES LAUT' : 'OCEAN ACCESS' }}</span> Private Reef Ladder</div>
                </div>

                <!-- Facilities Badges -->
                <div class="space-y-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">{{ $lang == 'id' ? 'FASILITAS LENGKAP' : 'INCLUDED AMENITIES' }}:</span>
                    <div class="flex flex-wrap gap-2 text-[10px] font-semibold text-[#153D46]">
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-wind mr-1 text-[#527B78]"></i> Natural Cross-Breeze</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-bath mr-1 text-[#527B78]"></i> Private Shower</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-plug mr-1 text-[#527B78]"></i> Charging Sockets</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-utensils mr-1 text-[#527B78]"></i> 3 Meals Daily</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-mug-hot mr-1 text-[#527B78]"></i> Tea & Coffee</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-mask-snorkel mr-1 text-[#527B78]"></i> Snorkel Kit</span>
                    </div>
                </div>

                <!-- Rate & CTA -->
                <div class="pt-2 flex items-center justify-between">
                    <div>
                        <span class="text-[9px] uppercase font-bold text-slate-400 block">STARTING FROM</span>
                        <div class="font-editorial text-xl font-bold text-[#153D46]">Rp 1.100.000 <span class="text-xs font-normal text-slate-500">/ night</span></div>
                    </div>
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to inquire about booking the Dayan Deluxe Overwater Bungalow (-0.6122, 130.5651).') }}" 
                        target="_blank"
                        class="btn-apera-ocean text-xs"
                    >
                        <i class="fa-brands fa-whatsapp mr-1 text-emerald-400"></i>
                        {{ $lang == 'id' ? 'Reservasi Bungalow' : 'Book Overwater' }}
                    </a>
                </div>
            </div>
        </div>

        <!-- COTTAGE 2: Beachfront Sunset Saung -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-[#FAF8F5] border border-[#D7C7A5]/50 p-6 sm:p-10">
            <div class="lg:col-span-7 space-y-4">
                <div class="h-80 sm:h-96 overflow-hidden relative bg-slate-200">
                    <img 
                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80" 
                        alt="Beachfront Sunset Saung" 
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute top-4 left-4 bg-[#527B78] text-white px-3 py-1 text-[10px] font-bold uppercase tracking-wider">
                        {{ $lang == 'id' ? 'SAUNG PANTAI PASIR PUTIH' : 'BEACHFRONT ISLAND SAUNG' }}
                    </div>
                    <div class="absolute bottom-4 right-4 bg-black/75 text-[#D7C7A5] px-3 py-1 text-[11px] font-mono rounded">
                        GPS: -0.6128, 130.5646
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=400&q=80" alt="Hammock under palms" class="w-full h-full object-cover">
                    </div>
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=400&q=80" alt="White Sand Shore" class="w-full h-full object-cover">
                    </div>
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=400&q=80" alt="Tropical Sunset" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#527B78] block">DAYAN WHITE SAND SHORE</span>
                    <h3 class="font-editorial text-2xl sm:text-3xl text-[#153D46] uppercase tracking-wide font-medium">
                        {{ $lang == 'id' ? 'SAUNG PANTAI SUNSET' : 'BEACHFRONT SUNSET SAUNG' }}
                    </h3>
                </div>

                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Terletak di bawah naungan pohon kelapa melambai tepat di atas pasir putih Pulau Dayan. Menyajikan pemandangan spektakuler matahari terbenam emas di atas Selat Dampier dan kebebasan melangkah langsung ke pantai pasir yang lembut.'
                        : 'Nestled under swaying coconut palms right along Dayan’s pristine powder-white sand beach. Step outside barefoot straight onto the warm sand and enjoy front-row views of dramatic golden sunsets over the Dampier Strait.' }}
                </p>

                <div class="grid grid-cols-2 gap-3 py-3 border-y border-[#D7C7A5]/40 text-xs">
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'KAPASITAS' : 'CAPACITY' }}</span> 2–4 Guests</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'KAMAR MANDI' : 'BATHROOM' }}</span> Shared Eco-Clean (Fresh Water)</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'ENERGI' : 'POWER' }}</span> Solar Lighting & USB</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'AKSES PANTAI' : 'BEACH ACCESS' }}</span> Direct Beachfront Step</div>
                </div>

                <div class="space-y-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">{{ $lang == 'id' ? 'FASILITAS LENGKAP' : 'INCLUDED AMENITIES' }}:</span>
                    <div class="flex flex-wrap gap-2 text-[10px] font-semibold text-[#153D46]">
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-umbrella-beach mr-1 text-[#527B78]"></i> White Sand Yard</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-sun mr-1 text-[#527B78]"></i> Sunset Deck</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-bed mr-1 text-[#527B78]"></i> Mosquito Netting</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-utensils mr-1 text-[#527B78]"></i> 3 Meals Daily</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-water mr-1 text-[#527B78]"></i> Free Snorkel Gear</span>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <div>
                        <span class="text-[9px] uppercase font-bold text-slate-400 block">STARTING FROM</span>
                        <div class="font-editorial text-xl font-bold text-[#153D46]">Rp 850.000 <span class="text-xs font-normal text-slate-500">/ night</span></div>
                    </div>
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to inquire about booking the Beachfront Sunset Saung (-0.6128, 130.5646).') }}" 
                        target="_blank"
                        class="btn-apera-ocean text-xs"
                    >
                        <i class="fa-brands fa-whatsapp mr-1 text-emerald-400"></i>
                        {{ $lang == 'id' ? 'Reservasi Saung Pantai' : 'Book Beachfront' }}
                    </a>
                </div>
            </div>
        </div>

        <!-- COTTAGE 3: Lagoon Eco-Villa -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-[#FAF8F5] border border-[#D7C7A5]/50 p-6 sm:p-10">
            <div class="lg:col-span-7 space-y-4">
                <div class="h-80 sm:h-96 overflow-hidden relative bg-slate-200">
                    <img 
                        src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=80" 
                        alt="Lagoon Coral Eco-Villa" 
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute top-4 left-4 bg-emerald-800 text-white px-3 py-1 text-[10px] font-bold uppercase tracking-wider">
                        {{ $lang == 'id' ? 'PONDOK LAGUNA SUNSET' : 'LAGOON CORAL ECO-VILLA' }}
                    </div>
                    <div class="absolute bottom-4 right-4 bg-black/75 text-[#D7C7A5] px-3 py-1 text-[11px] font-mono rounded">
                        GPS: -0.6136, 130.5658
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1682687220063-4742bd7fd53c?auto=format&fit=crop&w=400&q=80" alt="Mangrove Lagoon" class="w-full h-full object-cover">
                    </div>
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=400&q=80" alt="Corals" class="w-full h-full object-cover">
                    </div>
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=400&q=80" alt="Stilt deck" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#527B78] block">EASTERN SECLUDED LAGOON</span>
                    <h3 class="font-editorial text-2xl sm:text-3xl text-[#153D46] uppercase tracking-wide font-medium">
                        {{ $lang == 'id' ? 'VILA LAGUNA KARANG' : 'LAGOON CORAL ECO-VILLA' }}
                    </h3>
                </div>

                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Pondok atas air terpencil yang menghadap perairan laguna timur yang tenang dan lorong bakau alami. Sangat cocok bagi pasangan atau fotografer yang mencari keheningan total, membaca di teras kayu, dan menikmati biota laut dangkal saat pasang surut.'
                        : 'A secluded overwater hideaway situated by the calm eastern mangrove-coral channel. Perfectly designed for couples, researchers, or photographers seeking tranquility, private reading verandas, and watching juvenile reef fish dart through the clear shallows.' }}
                </p>

                <div class="grid grid-cols-2 gap-3 py-3 border-y border-[#D7C7A5]/40 text-xs">
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'KAPASITAS' : 'CAPACITY' }}</span> 2 Guests (Queen Canopy Bed)</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'KAMAR MANDI' : 'BATHROOM' }}</span> En-Suite Ocean Bathroom</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'ENERGI' : 'POWER' }}</span> 24/7 Solar Electricity</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'AKSES AIR' : 'WATER ACCESS' }}</span> Private Lagoon Deck</div>
                </div>

                <div class="space-y-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">{{ $lang == 'id' ? 'FASILITAS LENGKAP' : 'INCLUDED AMENITIES' }}:</span>
                    <div class="flex flex-wrap gap-2 text-[10px] font-semibold text-[#153D46]">
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-moon mr-1 text-[#527B78]"></i> Stargazing Terrace</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-shower mr-1 text-[#527B78]"></i> Fresh Shower</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-utensils mr-1 text-[#527B78]"></i> 3 Full Meals</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-camera mr-1 text-[#527B78]"></i> Macro Spotting</span>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <div>
                        <span class="text-[9px] uppercase font-bold text-slate-400 block">STARTING FROM</span>
                        <div class="font-editorial text-xl font-bold text-[#153D46]">Rp 1.000.000 <span class="text-xs font-normal text-slate-500">/ night</span></div>
                    </div>
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to inquire about booking the Lagoon Coral Eco-Villa (-0.6136, 130.5658).') }}" 
                        target="_blank"
                        class="btn-apera-ocean text-xs"
                    >
                        <i class="fa-brands fa-whatsapp mr-1 text-emerald-400"></i>
                        {{ $lang == 'id' ? 'Reservasi Vila Laguna' : 'Book Lagoon Villa' }}
                    </a>
                </div>
            </div>
        </div>

        <!-- COTTAGE 4: Family Island Saung -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-[#FAF8F5] border border-[#D7C7A5]/50 p-6 sm:p-10">
            <div class="lg:col-span-7 space-y-4">
                <div class="h-80 sm:h-96 overflow-hidden relative bg-slate-200">
                    <img 
                        src="https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=1200&q=80" 
                        alt="Family Island Saung" 
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute top-4 left-4 bg-[#153D46] text-white px-3 py-1 text-[10px] font-bold uppercase tracking-wider">
                        {{ $lang == 'id' ? 'SAUNG KAYU KELUARGA' : 'FAMILY ISLAND SAUNG' }}
                    </div>
                    <div class="absolute bottom-4 right-4 bg-black/75 text-[#D7C7A5] px-3 py-1 text-[11px] font-mono rounded">
                        GPS: -0.6119, 130.5642
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=400&q=80" alt="Garden Palms" class="w-full h-full object-cover">
                    </div>
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=400&q=80" alt="Family Lounge" class="w-full h-full object-cover">
                    </div>
                    <div class="h-24 overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=400&q=80" alt="Veranda Table" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#527B78] block">SHADED COASTAL GROVE</span>
                    <h3 class="font-editorial text-2xl sm:text-3xl text-[#153D46] uppercase tracking-wide font-medium">
                        {{ $lang == 'id' ? 'SAUNG KAYU KELUARGA' : 'FAMILY ISLAND SAUNG' }}
                    </h3>
                </div>

                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Saung kayu ulin bertingkat yang luas dirancang khusus untuk keluarga atau rombongan penyelam. Menghadirkan teras bersantap outdoor beratap yang nyaman, tempat bersantai berkumpul bersama, dan hanya beberapa langkah dari pantai pasir putih.'
                        : 'A spacious traditional timber lodge designed specifically for families or dive buddies traveling together. Features an expansive covered veranda dining table, comfortable multi-bed arrangement with mosquito netting, and immediate beach access.' }}
                </p>

                <div class="grid grid-cols-2 gap-3 py-3 border-y border-[#D7C7A5]/40 text-xs">
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'KAPASITAS' : 'CAPACITY' }}</span> 4–6 Guests (Multiple Bedding)</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'KAMAR MANDI' : 'BATHROOM' }}</span> Private En-Suite + Fresh Shower</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'ENERGI' : 'POWER' }}</span> 24/7 Solar Electricity</div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">{{ $lang == 'id' ? 'TERAS' : 'TERRACE' }}</span> Private Large Dining Deck</div>
                </div>

                <div class="space-y-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">{{ $lang == 'id' ? 'FASILITAS LENGKAP' : 'INCLUDED AMENITIES' }}:</span>
                    <div class="flex flex-wrap gap-2 text-[10px] font-semibold text-[#153D46]">
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-users mr-1 text-[#527B78]"></i> Family Spacious</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-table mr-1 text-[#527B78]"></i> Dining Veranda</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-utensils mr-1 text-[#527B78]"></i> 3 Meals Included</span>
                        <span class="px-2.5 py-1 bg-white border border-[#D7C7A5]"><i class="fa-solid fa-mask-snorkel mr-1 text-[#527B78]"></i> Snorkel Sets</span>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <div>
                        <span class="text-[9px] uppercase font-bold text-slate-400 block">STARTING FROM</span>
                        <div class="font-editorial text-xl font-bold text-[#153D46]">Rp 1.600.000 <span class="text-xs font-normal text-slate-500">/ night</span></div>
                    </div>
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to inquire about booking the Family Island Saung (-0.6119, 130.5642).') }}" 
                        target="_blank"
                        class="btn-apera-ocean text-xs"
                    >
                        <i class="fa-brands fa-whatsapp mr-1 text-emerald-400"></i>
                        {{ $lang == 'id' ? 'Reservasi Saung Keluarga' : 'Book Family Saung' }}
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- 4. Interactive Geographic Map of Dayan Island Stays -->
<section id="resort-map" class="py-20 lg:py-24 bg-[#FAF8F5] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-8">
        
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Titik Lokasi Resmi' : 'Geographic Map & Coordinates' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-4xl text-[#153D46] uppercase tracking-wide font-medium">
                    {{ $lang == 'id' ? 'PETA LOKASI PONDOK DI PULAU DAYAN' : 'DAYAN ISLAND RESORT & COTTAGE DIRECTORY' }}
                </h2>
                <p class="text-xs sm:text-sm text-[#252B29]/75 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Temukan posisi tepat setiap pondok di sepanjang pantai pasir putih dan perairan karang Pulau Dayan. Dilengkapi citra satelit resolusi tinggi tanpa batas.'
                        : 'Explore the exact positions of each bungalow and saung along Dayan’s white sand shore and reef edge via seamless high-resolution satellite imagery.' }}
                </p>
            </div>

            <div class="text-xs font-semibold text-slate-600 bg-white border border-[#D7C7A5]/50 px-4 py-2 rounded">
                <i class="fa-solid fa-location-dot text-[#153D46] mr-1"></i> Pulau Dayan, Batanta Utara, Raja Ampat
            </div>
        </div>

        <div class="bg-white border border-[#D7C7A5]/50 shadow-sm relative overflow-hidden h-[460px] w-full">
            <div id="resorts-map-canvas" class="h-full w-full z-10"></div>
        </div>

    </div>
</section>

<!-- 5. All-Inclusive Island Dining & Hospitality Notice -->
<section class="py-20 bg-white text-[#252B29] border-b border-[#D7C7A5]/40">
    <div class="max-w-5xl mx-auto px-6 text-center space-y-6">
        <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-[#527B78] block">
            {{ $lang == 'id' ? 'KERAMAHAN TERPADU' : 'ALL-INCLUSIVE ISLAND HOSPITALITY' }}
        </span>
        <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
            {{ $lang == 'id' ? 'Segalanya Telah Disiapkan untuk Anda' : 'Everything You Need for Peace of Mind' }}
        </h2>
        <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed max-w-2xl mx-auto">
            {{ $lang == 'id'
                ? 'Semua masa inap di Dayan Dive Homestay sudah mencakup tiga kali makan rumahan harian yang segar, air minum murni tanpa batas, kopi dan teh hangat, penggunaan peralatan snorkeling, dan kontribusi langsung terhadap suaka perlindungan laut ulayat.'
                : 'All reservations include three freshly prepared family-style meals daily, unlimited pure drinking water, Papuan coffee and herbal teas, complimentary snorkeling equipment, and direct funding towards our customary marine sanctuary.' }}
        </p>

        <div class="pt-4">
            <a 
                href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to inquire about cottage availability and booking for my upcoming trip.') }}" 
                target="_blank"
                class="btn-apera-ocean"
            >
                <i class="fa-brands fa-whatsapp mr-1 text-emerald-400"></i>
                {{ $lang == 'id' ? 'Konsultasi Reservasi via WhatsApp' : 'Inquire Availability on WhatsApp' }}
            </a>
        </div>
    </div>
</section>

<!-- Leaflet Map Script Initialization -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (!document.getElementById('resorts-map-canvas')) return;

        // Dayan Center
        const centerLat = -0.6125;
        const centerLng = 130.5649;
        
        const map = L.map('resorts-map-canvas', {
            center: [centerLat, centerLng],
            zoom: 16,
            zoomControl: true,
            scrollWheelZoom: false
        });

        // High resolution Esri World Imagery Satellite Tiles
        const esriSatellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: '&copy; Esri &bull; Earthstar Geographics &bull; APERA',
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

        // Custom Customary Pin
        function makePin(label) {
            return L.divIcon({
                className: 'custom-resort-marker',
                html: `<div style="background-color: #153D46; color: #FFFFFF; border: 2px solid #D7C7A5; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);"><i class="fa-solid fa-house"></i></div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 16],
                popupAnchor: [0, -18]
            });
        }

        const resortLocations = [
            {
                name: 'Dayan Deluxe Overwater Bungalow',
                lat: -0.6122,
                lng: 130.5651,
                desc: 'Signature Overwater Bungalow with private reef stairs and solar power.',
                wa: 'Dayan Deluxe Overwater Bungalow'
            },
            {
                name: 'Beachfront Sunset Saung',
                lat: -0.6128,
                lng: 130.5646,
                desc: 'Under coconut palms directly along Dayan white sand shore.',
                wa: 'Beachfront Sunset Saung'
            },
            {
                name: 'Lagoon Coral Eco-Villa',
                lat: -0.6136,
                lng: 130.5658,
                desc: 'Secluded overwater retreat on eastern mangrove-coral channel.',
                wa: 'Lagoon Coral Eco-Villa'
            },
            {
                name: 'Family Island Saung',
                lat: -0.6119,
                lng: 130.5642,
                desc: 'Spacious multi-bed timber saung with covered veranda for families.',
                wa: 'Family Island Saung'
            }
        ];

        resortLocations.forEach(r => {
            const marker = L.marker([r.lat, r.lng], { icon: makePin(r.name) }).addTo(map);
            const popupContent = `
                <div style="font-family: inherit; font-size: 12px; line-height: 1.4; color: #153D46; max-width: 220px; padding: 4px;">
                    <div style="font-weight: 800; font-size: 13px; margin-bottom: 3px; text-transform: uppercase;">${r.name}</div>
                    <div style="font-size: 11px; color: #555; margin-bottom: 8px;">${r.desc}</div>
                    <a href="https://wa.me/6281240124494?text=${encodeURIComponent('Hello APERA & Dayan Dive Homestay, I want to book ' + r.name + ' (' + r.lat + ', ' + r.lng + ')')}" target="_blank" style="display: inline-block; background-color: #153D46; color: #fff; padding: 4px 10px; font-size: 10px; font-weight: bold; text-decoration: none; border-radius: 2px;">RESERVASI SEKARANG</a>
                </div>
            `;
            marker.bindPopup(popupContent);
        });
    });
</script>
@endsection

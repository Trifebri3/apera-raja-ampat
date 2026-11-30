@extends('layouts.public')

@section('title', session('locale', 'en') == 'id' ? 'APERA × Dayan Dive Homestay | Berakar di Kepulauan, Terhubung dengan Samudra' : 'APERA × Dayan Dive Homestay | Rooted in the Islands, Connected to the Ocean')

@section('meta_description', session('locale', 'en') == 'id' ? 'APERA & Dayan Dive Homestay: Pengalaman ekowisata berbasis masyarakat di Pulau Dayan, Batanta, Raja Ampat. Keramahan pulau autentik, penyelaman Selat Dampier, dan konservasi terumbu karang.' : 'APERA & Dayan Dive Homestay: Community-based marine tourism, island hospitality, and coral conservation on Dayan Island, Batanta, Raja Ampat. Where the ocean connects us.')

@section('content')
@php
    $lang = session('locale', 'en');
@endphp

<!-- 1. Hero Section (Cinematic, Editorial, Full-Bleed) -->
<section class="relative min-h-[85vh] lg:min-h-[90vh] flex items-center justify-center overflow-hidden py-24 text-white bg-[#153D46]">
    <!-- Video / Background Image with Subtle Editorial Dark Overlay -->
    <div class="video-background-container" style="background-image: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center;">
        <div class="video-background">
            <iframe 
                src="https://www.youtube.com/embed/{{ $settings['hero_youtube_id'] }}?autoplay=1&mute=1&controls=0&rel=0&showinfo=0&autohide=1&loop=1&start=1&end=45&playlist={{ $settings['hero_youtube_id'] }}&enablejsapi=1" 
                frameborder="0" 
                allow="autoplay; encrypted-media" 
                allowfullscreen>
            </iframe>
        </div>
        <div class="video-overlay-editorial"></div>
    </div>
    
    <div class="relative z-10 max-w-5xl mx-auto px-6 text-center space-y-6">
        <!-- Brand Concept Subtitle -->
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase text-[#D7C7A5] drop-shadow">
            <span>APERA &times; DAYAN DIVE HOMESTAY</span> &bull; 
            <span>WHERE THE OCEAN CONNECTS US</span>
        </div>
        
        <!-- Large Editorial Headline -->
        <h1 class="font-editorial text-4xl sm:text-6xl lg:text-7xl font-normal tracking-[0.04em] text-white uppercase leading-[1.1] drop-shadow-md max-w-4xl mx-auto">
            {{ $lang == 'id' ? 'Berakar di Kepulauan. Terhubung dengan Samudra.' : 'Rooted in the Islands. Connected to the Ocean.' }}
        </h1>
        
        <!-- Supporting Description -->
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'id'
                ? 'Jelajahi keindahan Raja Ampat melalui keramahan warga pulau, petualangan bawah laut, dan komunitas yang hidup selaras dengan samudra.'
                : 'Discover the beauty of Raja Ampat through local hospitality, marine exploration, and a community deeply connected to the sea.' }}
        </p>

        <!-- CTAs -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-6">
            <a 
                href="#dayan-homestay" 
                class="btn-apera-white w-full sm:w-auto"
            >
                {{ $lang == 'id' ? 'Kunjungi Homestay' : 'Discover Dayan' }}
            </a>
            <a 
                href="#conservation-work" 
                class="btn-apera-outline w-full sm:w-auto"
            >
                {{ $lang == 'id' ? 'Jelajahi Program Kami' : 'Explore Our Work' }}
            </a>
        </div>
    </div>
</section>

<!-- 2. Introduction: A Life Connected to the Sea -->
<section class="py-20 lg:py-24 bg-[#F5F2EA] text-[#252B29] border-b border-[#D7C7A5]/40">
    <div class="max-w-4xl mx-auto px-6 text-center space-y-6">
        <span class="text-[10px] font-bold tracking-[0.22em] uppercase text-[#527B78] block">
            {{ $lang == 'id' ? 'Mengenal APERA & Dayan' : 'About APERA & Dayan Dive Homestay' }}
        </span>
        
        <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide leading-tight font-medium">
            {{ $lang == 'id' ? 'Kehidupan yang Terhubung dengan Samudra' : 'A Life Connected to the Sea' }}
        </h2>
        
        <p class="text-xs sm:text-sm md:text-base text-[#252B29]/80 leading-relaxed max-w-3xl mx-auto">
            {{ $lang == 'id'
                ? 'Di Raja Ampat, laut lebih dari sekadar tujuan wisata. Laut adalah sumber kehidupan, rumah lintas generasi, dan jembatan yang menghubungkan manusia dengan alam. APERA (Anak Pesisir Raja Ampat) menyatukan cerita masyarakat lokal, kesadaran lingkungan, dan aksi nyata berbasis komunitas untuk menjaga bentang alam dan ekosistem laut yang menopang kehidupan pulau.'
                : 'In Raja Ampat, the ocean is more than a destination. It is a source of life, a home for generations, and a connection between people and nature. APERA brings together local stories, environmental awareness, and community-driven action to help protect the landscapes and marine ecosystems that sustain island life.' }}
        </p>

        <p class="text-xs sm:text-sm text-[#252B29]/70 leading-relaxed max-w-2xl mx-auto italic font-serif">
            {{ $lang == 'id'
                ? 'Melalui Dayan Dive Homestay, setiap pengunjung dapat merasakan keindahan Raja Ampat sambil mengenal lebih dekat masyarakat, tempat, dan kisah di baliknya.'
                : 'Through Dayan Dive Homestay, visitors can experience the beauty of Raja Ampat while discovering the people, places, and stories behind it.' }}
        </p>
    </div>
</section>

<!-- 3. Dayan Dive Homestay: Stay Close to the Ocean -->
<section id="dayan-homestay" class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-12">
        
        <div class="text-center space-y-3 max-w-3xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Penginapan Pulau Dayan' : 'Dayan Dive Homestay' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                {{ $lang == 'id' ? 'Menginap Lebih Dekat dengan Laut' : 'Stay Close to the Ocean' }}
            </h2>
            <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                {{ $lang == 'id'
                    ? 'Selamat datang di Dayan Dive Homestay, sebuah pengalaman menginap berakar kearifan lokal di Pulau Dayan, Batanta, Raja Ampat. Terbangun oleh irama debur ombak, jelajahi perairan sekitar, dan rasakan kehangatan keramahan masyarakat pesisir. Dari momen hening di tepi pantai hingga perjumpaan bawah laut yang tak terlupakan, setiap hari di sini menawarkan hubungan yang lebih dekat dengan alam.'
                    : 'Welcome to Dayan Dive Homestay, a locally rooted island experience in Raja Ampat. Wake up to the rhythm of the sea, explore the surrounding waters, and experience the warmth of local hospitality. From quiet moments by the shore to unforgettable underwater encounters, every stay offers a closer connection to the natural world.' }}
            </p>
        </div>

        <!-- Two Large Split Image Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Unit 1: Dayan Overwater Cottage -->
            <div class="bg-[#F5F2EA] border border-[#D7C7A5]/50 overflow-hidden group flex flex-col justify-between transition-all duration-300 hover:shadow-md">
                <div class="h-80 sm:h-96 relative overflow-hidden bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80" 
                        alt="Dayan Overwater Cottage" 
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                    
                    <div class="absolute inset-0 flex flex-col items-center justify-end pb-8 px-6 text-center text-white">
                        <h3 class="font-editorial text-2xl sm:text-3xl tracking-widest uppercase font-medium drop-shadow-md">
                            {{ $lang == 'id' ? 'PONDOK ATAS AIR DAYAN' : 'DAYAN OVERWATER COTTAGE' }}
                        </h3>
                        
                        <div class="flex flex-wrap items-center justify-center gap-2.5 mt-4">
                            <span class="btn-pill-reef">
                                {{ $lang == 'id' ? 'PONDOK ATAS AIR' : 'OVERWATER BUNGALOW' }}
                            </span>
                            <a 
                                href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to inquire about booking the Overwater Cottage.') }}" 
                                target="_blank"
                                class="btn-pill-sand hover:bg-slate-700 hover:text-white"
                            >
                                {{ $lang == 'id' ? 'CEK KETERSEDIAAN' : 'INQUIRE AVAILABILITY' }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Verified Details -->
                <div class="p-6 sm:p-8 space-y-4">
                    <p class="text-xs text-[#252B29]/80 leading-relaxed">
                        {{ $lang == 'id'
                            ? 'Didirikan tepat di atas perairan karang Pulau Dayan. Dilengkapi teras kayu pribadi dengan tangga langsung ke laut untuk snorkeling, ventilasi alami angin laut, pencahayaan tenaga surya, dan air bersih murni.'
                            : 'Built directly on stilts over the crystal turquoise waters of Dayan House Reef. Features a private wooden veranda, direct stairs into the coral lagoon for snorkeling, natural ocean cross-ventilation, solar electricity, and fresh water.' }}
                    </p>

                    <div class="grid grid-cols-3 gap-3 pt-3 border-t border-[#D7C7A5]/40 text-[11px] text-[#252B29]/70 font-medium text-center">
                        <div><i class="fa-solid fa-users text-[#527B78] block mb-1"></i> {{ $lang == 'id' ? '2–3 Tamu' : '2–3 Guests' }}</div>
                        <div><i class="fa-solid fa-solar-panel text-[#527B78] block mb-1"></i> {{ $lang == 'id' ? 'Tenaga Surya' : 'Solar Power' }}</div>
                        <div><i class="fa-solid fa-water text-[#527B78] block mb-1"></i> {{ $lang == 'id' ? 'Akses Terumbu' : 'Reef Access' }}</div>
                    </div>
                </div>
            </div>

            <!-- Unit 2: Beachfront Island Saung -->
            <div class="bg-[#F5F2EA] border border-[#D7C7A5]/50 overflow-hidden group flex flex-col justify-between transition-all duration-300 hover:shadow-md">
                <div class="h-80 sm:h-96 relative overflow-hidden bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80" 
                        alt="Beachfront Island Saung" 
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                    
                    <div class="absolute inset-0 flex flex-col items-center justify-end pb-8 px-6 text-center text-white">
                        <h3 class="font-editorial text-2xl sm:text-3xl tracking-widest uppercase font-medium drop-shadow-md">
                            {{ $lang == 'id' ? 'SAUNG PANTAI PESISIR' : 'BEACHFRONT ISLAND SAUNG' }}
                        </h3>
                        
                        <div class="flex flex-wrap items-center justify-center gap-2.5 mt-4">
                            <span class="btn-pill-reef">
                                {{ $lang == 'id' ? 'PONDOK PANTAI' : 'BEACHFRONT COTTAGE' }}
                            </span>
                            <a 
                                href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to inquire about booking the Beachfront Saung.') }}" 
                                target="_blank"
                                class="btn-pill-sand hover:bg-slate-700 hover:text-white"
                            >
                                {{ $lang == 'id' ? 'CEK KETERSEDIAAN' : 'INQUIRE AVAILABILITY' }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Verified Details -->
                <div class="p-6 sm:p-8 space-y-4">
                    <p class="text-xs text-[#252B29]/80 leading-relaxed">
                        {{ $lang == 'id'
                            ? 'Berada di bawah naungan pohon kelapa tepat di pesisir pasir putih Pulau Dayan. Nikmati panorama matahari terbenam Selat Dampier dan suasana pulau tropis yang damai dari teras santai berhammock pribadi.'
                            : 'Nestled in the shade of coconut palms right along Dayan’s pristine white sand shore. Wake up to panoramic views across the Dampier Strait and enjoy tranquil tropical sunsets from your private shaded hammock deck.' }}
                    </p>

                    <div class="grid grid-cols-3 gap-3 pt-3 border-t border-[#D7C7A5]/40 text-[11px] text-[#252B29]/70 font-medium text-center">
                        <div><i class="fa-solid fa-users text-[#527B78] block mb-1"></i> {{ $lang == 'id' ? '2–4 Tamu' : '2–4 Guests' }}</div>
                        <div><i class="fa-solid fa-umbrella-beach text-[#527B78] block mb-1"></i> {{ $lang == 'id' ? 'Pasir Putih' : 'White Sand' }}</div>
                        <div><i class="fa-solid fa-sun text-[#527B78] block mb-1"></i> {{ $lang == 'id' ? 'Dek Sunset' : 'Sunset Deck' }}</div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Explore the Homestay CTA -->
        <div class="text-center pt-4">
            <a 
                href="{{ route('experiences') }}" 
                class="btn-apera-ocean"
            >
                {{ $lang == 'id' ? 'Lihat Selengkapnya Tentang Homestay' : 'Explore the Homestay' }}
            </a>
        </div>
    </div>
</section>

<!-- 3.5 Taste & Nourish: Authentic Island Dining (Matching Papua Diving Editorial Style) -->
<section class="py-20 lg:py-24 bg-[#FAF8F5] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end border-b border-[#D7C7A5]/40 pb-8">
            <div class="lg:col-span-5 space-y-2">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Kuliner Pulau & Santap Bersama' : 'Dining in Paradise' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium leading-tight">
                    {{ $lang == 'id' ? 'Citarasa & Kesegaran Bahari' : 'Taste & Nourish' }}
                </h2>
            </div>
            <div class="lg:col-span-7">
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed font-normal">
                    {{ $lang == 'id'
                        ? 'Berkumpul bersama di meja kayu saung untuk sarapan, makan siang, dan santap malam bersama warga pulau. Menu kami memadukan masakan rumahan autentik Indonesia dan citarasa khas Papua, diolah segar dari hasil tangkapan nelayan lokal yang ramah lingkungan dan hasil kebun organik warga. Karena petualangan bawah laut yang luar biasa selalu dimulai dari hidangan yang sehat dan bergizi.'
                        : 'Gather around the communal table for family-style breakfast, lunch, and dinner, bringing guests together for a relaxed, authentic dining experience. Our menu blends Indonesian classics with authentic local flavors, crafted from fresh catch of the day and island produce. Because great dives start with a nourishing, balanced meal.' }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1: Indonesian Flavors -->
            <div class="bg-white border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-shadow">
                <div class="h-64 overflow-hidden relative bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80" 
                        alt="Indonesian Flavors" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                </div>
                <div class="p-6 space-y-2">
                    <h3 class="font-editorial text-lg text-[#153D46] font-semibold tracking-wide uppercase">
                        {{ $lang == 'id' ? 'Citarasa Nusantara & Papua' : 'Indonesian & Papuan Flavors' }}
                    </h3>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed">
                        {{ $lang == 'id'
                            ? 'Ikan kuah kuning rempah kunyit segar, sambal colo-colo khas Maluku-Papua, tumis kangkung bunga pepaya, dan sayur pakis liar.'
                            : 'Fresh yellow-soup reef fish (ikan kuah kuning), tangy sambal colo-colo, sautéed papaya flowers, and wild river greens.' }}
                    </p>
                </div>
            </div>

            <!-- Card 2: Tropically Fresh -->
            <div class="bg-white border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-shadow">
                <div class="h-64 overflow-hidden relative bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1619566636858-adf3ef46400b?auto=format&fit=crop&w=800&q=80" 
                        alt="Tropically Fresh" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                </div>
                <div class="p-6 space-y-2">
                    <h3 class="font-editorial text-lg text-[#153D46] font-semibold tracking-wide uppercase">
                        {{ $lang == 'id' ? 'Kesegaran Tropis Alami' : 'Tropically Fresh' }}
                    </h3>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed">
                        {{ $lang == 'id'
                            ? 'Kelapa muda petik segar dari pohon di sekitar homestay, pisang raja manis, pepaya matang pohon Batanta, dan buah tropis segar.'
                            : 'Young coconuts harvested directly from the island palms, sweet bananas, vine-ripened papayas, and chilled tropical fruit platters.' }}
                    </p>
                </div>
            </div>

            <!-- Card 3: Warm Brews & Sweet Treats -->
            <div class="bg-white border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-shadow">
                <div class="h-64 overflow-hidden relative bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1579954115545-a95591f28bfc?auto=format&fit=crop&w=800&q=80" 
                        alt="Something Sweet" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                </div>
                <div class="p-6 space-y-2">
                    <h3 class="font-editorial text-lg text-[#153D46] font-semibold tracking-wide uppercase">
                        {{ $lang == 'id' ? 'Seduhan Hangat & Camilan Senja' : 'Warm Brews & Sweet Treats' }}
                    </h3>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed">
                        {{ $lang == 'id'
                            ? 'Kopi Arabika seduh tubruk pegunungan Papua, seduhan teh serai jahe hangat, pisang goreng kelapa renyah, dan kue sagu bakar.'
                            : 'Locally roasted highland Papuan Arabica coffee, hot lemongrass ginger teas, crispy plantain fritters, and traditional baked sago treats.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. The Experience: Marine Exploration & Guided Activities -->
<section class="py-20 lg:py-24 bg-[#F5F2EA] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center border-b border-[#D7C7A5]/40 pb-10">
            <div class="lg:col-span-5 space-y-2">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Pengalaman Bahari' : 'The Experience' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium leading-tight">
                    {{ $lang == 'id' ? 'JELAJAHI RAJA AMPAT' : 'EXPLORE RAJA AMPAT' }}
                </h2>
            </div>

            <div class="lg:col-span-7 space-y-5">
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Raja Ampat luar biasa menakjubkan untuk dijelajahi, baik di bawah maupun di atas permukaan laut. Temukan pemandangan pulau karang yang menawan, berlayar di antara laguna tersembunyi, dan temui terumbu karang terkaya di dunia bersama pemandu lokal berpengalaman.'
                        : 'Raja Ampat is spectacular to explore both beneath and above water. Discover beautiful marine sceneries, navigate between hidden karst islands, and encounter the richest coral reefs on earth. Guided by experienced indigenous divemasters, we provide authentic, unhurried exploration in the heart of the Dampier Strait.' }}
                </p>
                <div>
                    <a 
                        href="{{ route('experiences') }}" 
                        class="btn-apera-reef"
                    >
                        {{ $lang == 'id' ? 'LIHAT SEMUA PENGALAMAN' : 'VIEW ALL EXPERIENCES' }}
                    </a>
                </div>
            </div>
        </div>

        <!-- 4 Activity Columns -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            
            <!-- Column 1: Diving -->
            <div class="space-y-3">
                <div class="h-48 overflow-hidden bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=600&q=80" 
                        alt="Diving Dampier Strait" 
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                    >
                </div>
                <h3 class="font-editorial text-lg text-[#153D46] uppercase tracking-wider font-medium">
                    {{ $lang == 'id' ? 'PENYELAMAN' : 'DIVING' }}
                </h3>
                <p class="text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Menyelam di situs-situs legendaris Selat Dampier seperti Dayan House Reef, Dinding Selatan, dan Manta Sandy bersama pemandu selam lokal bersertifikasi.'
                        : 'Dive famous Dampier Strait sites including Dayan House Reef, South Wall, and Manta Sandy with certified indigenous dive guides.' }}
                </p>
            </div>

            <!-- Column 2: Snorkeling -->
            <div class="space-y-3">
                <div class="h-48 overflow-hidden bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=600&q=80" 
                        alt="Snorkeling Dayan Reef" 
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                    >
                </div>
                <h3 class="font-editorial text-lg text-[#153D46] uppercase tracking-wider font-medium">
                    {{ $lang == 'id' ? 'SNORKELING' : 'SNORKELING' }}
                </h3>
                <p class="text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Langkah langsung dari pondok Anda menuju perairan jernih berterumbu karang dangkal, rumah bagi penyu sisik dan kawanan ikan tropis.'
                        : 'Step directly from your homestay into crystal-clear shallows inhabited by sea turtles, reef sharks, and vibrant coral gardens.' }}
                </p>
            </div>

            <!-- Column 3: Island Hopping -->
            <div class="space-y-3">
                <div class="h-48 overflow-hidden bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=600&q=80" 
                        alt="Island Hopping to Pianemo" 
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                    >
                </div>
                <h3 class="font-editorial text-lg text-[#153D46] uppercase tracking-wider font-medium">
                    {{ $lang == 'id' ? 'JELAJAH PULAU & PIANEMO' : 'ISLAND HOPPING & PIANEMO' }}
                </h3>
                <p class="text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Ekspedisi perahu menyusuri gugusan bukit karst Pianemo yang ikonik, Teluk Melissa, dan pantai tersembunyi berpasir putih.'
                        : 'Scenic boat journeys across the turquoise karst towers of Pianemo, Fam Islands, and secluded white sand coves.' }}
                </p>
            </div>

            <!-- Column 4: Mangrove & Nature -->
            <div class="space-y-3">
                <div class="h-48 overflow-hidden bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1682687220063-4742bd7fd53c?auto=format&fit=crop&w=600&q=80" 
                        alt="Dayan Mangrove Canal" 
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                    >
                </div>
                <h3 class="font-editorial text-lg text-[#153D46] uppercase tracking-wider font-medium">
                    {{ $lang == 'id' ? 'SUAKA BAKAU & ALAM' : 'MANGROVE & SANCTUARY' }}
                </h3>
                <p class="text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Menyusuri lorong tenang hutan bakau Pulau Dayan dengan perahu dayung dan belajar tentang peran penting benteng pesisir alami.'
                        : 'Gliding on wooden boats through peaceful mangrove canals and learning how coastal forests protect the marine ecosystem.' }}
                </p>
            </div>

        </div>

    </div>
</section>

<!-- 4.5 Why Choose Us: 8 Minimalist Core Pillars (Matching Papua Diving Icon Grid) -->
<section class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Standar Ekowisata Bahari' : 'Core Values & Standards' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                {{ $lang == 'id' ? 'MENGAPA MEMILIH KAMI' : 'WHY CHOOSE US' }}
            </h2>
            <p class="text-xs sm:text-sm text-[#252B29]/75 leading-relaxed">
                {{ $lang == 'id'
                    ? 'Kombinasi langka antara keramahan pulau autentik, keahlian bahari lokal, dan komitmen perlindungan terumbu karang nyata di Selat Dampier.'
                    : 'A distinctive synergy of authentic island hospitality, indigenous marine expertise, and direct coral reef stewardship in the heart of Raja Ampat.' }}
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 lg:gap-12">
            <!-- 1. Most Authentic -->
            <div class="flex flex-col items-center text-center space-y-3 group">
                <div class="h-16 w-16 rounded-full bg-[#F5F2EA] flex items-center justify-center text-[#153D46] text-2xl group-hover:bg-[#153D46] group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-compass"></i>
                </div>
                <h3 class="font-editorial text-sm sm:text-base font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Terotentik di Raja Ampat' : 'Most Authentic in Raja Ampat' }}
                </h3>
                <p class="text-[11px] sm:text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id' ? 'Berakar di Pulau Dayan, dikelola langsung oleh masyarakat lokal Batanta.' : 'Locally rooted on Dayan Island, owned and operated by indigenous islanders.' }}
                </p>
            </div>

            <!-- 2. Award-Winning Conservation -->
            <div class="flex flex-col items-center text-center space-y-3 group">
                <div class="h-16 w-16 rounded-full bg-[#F5F2EA] flex items-center justify-center text-[#153D46] text-2xl group-hover:bg-[#153D46] group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-hands-holding-circle"></i>
                </div>
                <h3 class="font-editorial text-sm sm:text-base font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Konservasi & Sasi Laut' : 'Community Conservation' }}
                </h3>
                <p class="text-[11px] sm:text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id' ? 'Restorasi karang spider frame aktif dan penjagaan adat Sasi Laut 24 jam.' : 'Active spider frame reef restoration and customary 24-hour marine patrols.' }}
                </p>
            </div>

            <!-- 3. Certified Divemaster Guides -->
            <div class="flex flex-col items-center text-center space-y-3 group">
                <div class="h-16 w-16 rounded-full bg-[#F5F2EA] flex items-center justify-center text-[#153D46] text-2xl group-hover:bg-[#153D46] group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-mask-snorkel"></i>
                </div>
                <h3 class="font-editorial text-sm sm:text-base font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Pandu Selam Bersertifikasi' : 'Certified Local Divemasters' }}
                </h3>
                <p class="text-[11px] sm:text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id' ? 'Pemandu selam berpengalaman yang memahami setiap arus dan sudut Selat Dampier.' : 'Indigenous dive guides possessing deep generational knowledge of tides and reefs.' }}
                </p>
            </div>

            <!-- 4. Clean Solar Energy -->
            <div class="flex flex-col items-center text-center space-y-3 group">
                <div class="h-16 w-16 rounded-full bg-[#F5F2EA] flex items-center justify-center text-[#153D46] text-2xl group-hover:bg-[#153D46] group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-solar-panel"></i>
                </div>
                <h3 class="font-editorial text-sm sm:text-base font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Listrik Surya & Air Bersih' : 'Solar Power & Fresh Water' }}
                </h3>
                <p class="text-[11px] sm:text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id' ? 'Energi bersih ramah lingkungan bebas kebisingan genset di malam hari.' : 'Eco-conscious solar energy ensuring quiet nights without loud generators.' }}
                </p>
            </div>

            <!-- 5. Richest House Reef in the World -->
            <div class="flex flex-col items-center text-center space-y-3 group">
                <div class="h-16 w-16 rounded-full bg-[#F5F2EA] flex items-center justify-center text-[#153D46] text-2xl group-hover:bg-[#153D46] group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-water"></i>
                </div>
                <h3 class="font-editorial text-sm sm:text-base font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'House Reef Terkaya di Dunia' : 'Richest House Reef on Earth' }}
                </h3>
                <p class="text-[11px] sm:text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id' ? 'Tangga langsung dari pondok menuju terumbu karang sehat beraneka ragam.' : 'Direct wooden steps from your cottage into pristine Coral Triangle shallows.' }}
                </p>
            </div>

            <!-- 6. Warm Papuan Hospitality -->
            <div class="flex flex-col items-center text-center space-y-3 group">
                <div class="h-16 w-16 rounded-full bg-[#F5F2EA] flex items-center justify-center text-[#153D46] text-2xl group-hover:bg-[#153D46] group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <h3 class="font-editorial text-sm sm:text-base font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Keramahan Keluarga Pulau' : 'Warm Island Hospitality' }}
                </h3>
                <p class="text-[11px] sm:text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id' ? 'Pengalaman kekeluargaan yang hangat, santap bersama, dan kebersamaan senja.' : 'Genuine family atmosphere, home-cooked communal meals, and acoustic sunset fires.' }}
                </p>
            </div>

            <!-- 7. Remote Waters Safety -->
            <div class="flex flex-col items-center text-center space-y-3 group">
                <div class="h-16 w-16 rounded-full bg-[#F5F2EA] flex items-center justify-center text-[#153D46] text-2xl group-hover:bg-[#153D46] group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-kit-medical"></i>
                </div>
                <h3 class="font-editorial text-sm sm:text-base font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Standar Keselamatan & P3K' : 'Remote Marine Safety Ready' }}
                </h3>
                <p class="text-[11px] sm:text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id' ? 'Perlengkapan oksigen darurat, radio komunikasi laut, dan protokol evakuasi.' : 'Emergency oxygen on dive boats, marine VHF radio, and evacuation protocols.' }}
                </p>
            </div>

            <!-- 8. Direct Support for Coastal Youth -->
            <div class="flex flex-col items-center text-center space-y-3 group">
                <div class="h-16 w-16 rounded-full bg-[#F5F2EA] flex items-center justify-center text-[#153D46] text-2xl group-hover:bg-[#153D46] group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-children"></i>
                </div>
                <h3 class="font-editorial text-sm sm:text-base font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Dukungan Anak Pesisir (APERA)' : 'Supports Papuan Youth (APERA)' }}
                </h3>
                <p class="text-[11px] sm:text-xs text-[#252B29]/70 leading-relaxed">
                    {{ $lang == 'id' ? 'Setiap kunjungan mendanai sekolah alam dan edukasi bahari anak-anak pulau.' : 'Every stay directly funds environmental education and books for island children.' }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 5. Conservation: Protecting What Sustains Us -->
<section id="conservation-work" class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left: Editorial Story -->
            <div class="lg:col-span-6 space-y-6">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Konservasi & Edukasi Lingkungan' : 'Conservation & Environmental Awareness' }}
                </span>
                
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide leading-tight font-medium">
                    {{ $lang == 'id' ? 'Menjaga Apa yang Menopang Kehidupan Kita' : 'Protecting What Sustains Us' }}
                </h2>
                
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Terumbu karang, hutan bakau, dan ekosistem pesisir Raja Ampat sangat penting bagi kelangsungan hidup masyarakat lokal. APERA mendorong kesadaran lingkungan dan upaya konservasi yang mengajak masyarakat merawat laut demi masa depan kepulauan mereka. Melalui partisipasi komunitas, edukasi, dan aksi lokal nyata, konservasi menjadi bagian tak terpisahkan dari kehidupan sehari-hari.'
                        : 'The reefs, mangroves, and coastal ecosystems of Raja Ampat are essential to the lives of local communities. APERA supports environmental awareness and conservation efforts that encourage people to care for the ocean and the future of their islands. Through community participation, education, and local action, conservation becomes part of everyday life.' }}
                </p>

                <div class="space-y-3 pt-2 text-xs text-[#252B29]/80">
                    <div class="flex items-start gap-3">
                        <span class="h-2 w-2 rounded-full bg-[#527B78] shrink-0 mt-1.5"></span>
                        <p><strong>{{ $lang == 'id' ? 'Perlindungan Sasi Laut Adat' : 'Customary Marine Protection (Sasi Laut)' }}</strong>: {{ $lang == 'id' ? 'Patroli 24 jam penjaga laut adat Pulau Dayan untuk menjaga suaka larang-ambil dari penangkapan destruktif.' : 'Indigenous sea rangers maintaining patrols across Dayan waters to safeguard customary no-take zones.' }}</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="h-2 w-2 rounded-full bg-[#527B78] shrink-0 mt-1.5"></span>
                        <p><strong>{{ $lang == 'id' ? 'Restorasi Terumbu Karang Spider Frame' : 'Reef Rehabilitation & Spider Frames' }}</strong>: {{ $lang == 'id' ? 'Penempatan rangka heksagonal baja berlapis pasir kalsium untuk mempercepat pertumbuhan fragmen karang.' : 'Deploying calcium-coated steel hexagonal spider frames to accelerate coral fragment attachment and growth.' }}</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="h-2 w-2 rounded-full bg-[#527B78] shrink-0 mt-1.5"></span>
                        <p><strong>{{ $lang == 'id' ? 'Edukasi Anak Pesisir (APERA)' : 'Youth Marine Education (APERA)' }}</strong>: {{ $lang == 'id' ? 'Pelatihan snorkeling, pengenalan biota karang, dan pemahaman ekologi bahari bagi generasi muda kepulauan.' : 'Snorkeling lessons, reef ecology awareness, and environmental stewardship for local coastal youth.' }}</p>
                    </div>
                </div>

                <div class="pt-2">
                    <a 
                        href="{{ route('conservation') }}" 
                        class="btn-apera-ocean"
                    >
                        {{ $lang == 'id' ? 'Pelajari Program Konservasi Kami' : 'Discover Our Conservation Work' }}
                    </a>
                </div>
            </div>

            <!-- Right: Authentic Photography -->
            <div class="lg:col-span-6 space-y-6">
                <div class="h-80 sm:h-96 overflow-hidden bg-slate-100 border border-[#D7C7A5]/50">
                    <img 
                        src="https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=1200&q=80" 
                        alt="Coral reef restoration in Dayan" 
                        class="w-full h-full object-cover"
                    >
                </div>

                <div class="bg-[#F5F2EA] p-6 border border-[#D7C7A5]/50 space-y-2">
                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#527B78] block">
                        ANAK PESISIR RAJA AMPAT (APERA)
                    </span>
                    <h3 class="font-editorial text-lg text-[#153D46] uppercase tracking-wider font-medium">
                        COMMUNITY & CONSERVATION ACTION
                    </h3>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed">
                        {{ $lang == 'id'
                            ? 'Menyatukan masyarakat adat, pemuda pulau, peneliti lingkungan, dan wisatawan dalam satu lingkaran kepedulian menjaga terumbu karang Raja Ampat.'
                            : 'Uniting indigenous islanders, coastal youth, marine researchers, and travelers into a shared commitment to protect Raja Ampat’s living reefs.' }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 6. People & Culture: Stories from the Islands -->
<section class="py-20 lg:py-24 bg-[#F5F2EA] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-14">
        
        <div class="max-w-3xl space-y-3">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Masyarakat & Budaya' : 'People & Culture' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium leading-tight">
                {{ $lang == 'id' ? 'Kisah dari Kepulauan' : 'Stories from the Islands' }}
            </h2>
            <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                {{ $lang == 'id'
                    ? 'Setiap pulau memiliki cerita. Setiap komunitas membawa pengetahuan berharga yang ditempa oleh kehidupan berabad-abad bersama laut. Temukan tradisi, kearifan lokal, dan keseharian masyarakat yang menjadikan Raja Ampat sebagai rumah mereka. Perjalanan kita dimulai dengan mendengarkan, belajar, dan menghormati komunitas yang membuat tempat ini begitu istimewa.'
                    : 'Every island has a story. Every community carries knowledge shaped by generations of living with the sea. Discover the traditions, local wisdom, and everyday life of the people who call Raja Ampat home. Our journey begins with listening, learning, and respecting the communities that make this place unique.' }}
            </p>
        </div>

        <!-- 4 Authentic Visual Navigation Tiles -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            
            <!-- Tile 1: About Us / Community -->
            <a href="{{ route('about') }}" class="group relative h-64 sm:h-80 overflow-hidden bg-[#153D46] block">
                <img 
                    src="https://images.unsplash.com/photo-1607344645866-009c320b63e0?auto=format&fit=crop&w=600&q=80" 
                    alt="Dayan Island Community" 
                    class="w-full h-full object-cover opacity-80 group-hover:scale-105 group-hover:opacity-90 transition-all duration-700"
                >
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/30 transition-colors"></div>
                <div class="absolute inset-0 flex items-center justify-center p-4 text-center">
                    <span class="font-editorial text-base sm:text-xl text-white tracking-[0.18em] uppercase font-medium drop-shadow">
                        {{ $lang == 'id' ? 'MASYARAKAT & BUDAYA' : 'PEOPLE & CULTURE' }}
                    </span>
                </div>
            </a>

            <!-- Tile 2: Conservation -->
            <a href="{{ route('conservation') }}" class="group relative h-64 sm:h-80 overflow-hidden bg-[#153D46] block">
                <img 
                    src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=600&q=80" 
                    alt="Marine Conservation" 
                    class="w-full h-full object-cover opacity-80 group-hover:scale-105 group-hover:opacity-90 transition-all duration-700"
                >
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/30 transition-colors"></div>
                <div class="absolute inset-0 flex items-center justify-center p-4 text-center">
                    <span class="font-editorial text-base sm:text-xl text-white tracking-[0.18em] uppercase font-medium drop-shadow">
                        {{ $lang == 'id' ? 'KONSERVASI' : 'CONSERVATION' }}
                    </span>
                </div>
            </a>

            <!-- Tile 3: The Experience -->
            <a href="{{ route('experiences') }}" class="group relative h-64 sm:h-80 overflow-hidden bg-[#153D46] block">
                <img 
                    src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=600&q=80" 
                    alt="Experiences & Diving" 
                    class="w-full h-full object-cover opacity-80 group-hover:scale-105 group-hover:opacity-90 transition-all duration-700"
                >
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/30 transition-colors"></div>
                <div class="absolute inset-0 flex items-center justify-center p-4 text-center">
                    <span class="font-editorial text-base sm:text-xl text-white tracking-[0.18em] uppercase font-medium drop-shadow">
                        {{ $lang == 'id' ? 'PENGALAMAN' : 'THE EXPERIENCE' }}
                    </span>
                </div>
            </a>

            <!-- Tile 4: Stories / Blog -->
            <a href="{{ route('education') }}" class="group relative h-64 sm:h-80 overflow-hidden bg-[#153D46] block">
                <img 
                    src="https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=600&q=80" 
                    alt="Stories & Journal" 
                    class="w-full h-full object-cover opacity-80 group-hover:scale-105 group-hover:opacity-90 transition-all duration-700"
                >
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/30 transition-colors"></div>
                <div class="absolute inset-0 flex items-center justify-center p-4 text-center">
                    <span class="font-editorial text-base sm:text-xl text-white tracking-[0.18em] uppercase font-medium drop-shadow">
                        {{ $lang == 'id' ? 'CERITA & JURNAL' : 'STORIES' }}
                    </span>
                </div>
            </a>

        </div>

        <div class="pt-2 text-center">
            <a 
                href="{{ route('about') }}" 
                class="btn-apera-ocean"
            >
                {{ $lang == 'id' ? 'Kenali Masyarakat Kami' : 'Meet the Community' }}
            </a>
        </div>

    </div>
</section>



<!-- 7. Explore Dayan: Find Your Place in Raja Ampat -->
<section id="explore-dayan" class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-8">
        
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Peta Interaktif Kawasan' : 'Explore Dayan' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                    {{ $lang == 'id' ? 'Temukan Titik Terbaik Anda di Raja Ampat' : 'Find Your Place in Raja Ampat' }}
                </h2>
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                    {{ $lang == 'id' 
                        ? 'Jelajahi tempat-tempat yang menjadikan Dayan begitu istimewa. Temukan akomodasi, fasilitas pulau, pengalaman bahari, dan lokasi-lokasi penting di sekitar pulau dengan panduan peta interaktif kami.' 
                        : 'Explore the places that make Dayan special. Discover accommodation, local facilities, marine experiences, and important locations around the island. Use our location guide to understand the area and plan your visit.' }}
                </p>
            </div>

            <!-- Category Filter Buttons -->
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                <button type="button" onclick="filterMapCategory('all')" id="filter-btn-all" class="px-3.5 py-1.5 bg-[#153D46] text-white rounded text-[11px] uppercase tracking-wider transition-colors cursor-pointer">
                    {{ $lang == 'id' ? 'Semua' : 'All' }}
                </button>
                <button type="button" onclick="filterMapCategory('homestay')" id="filter-btn-homestay" class="px-3.5 py-1.5 bg-white border border-[#D7C7A5] text-[#252B29] rounded text-[11px] uppercase tracking-wider hover:border-[#153D46] transition-colors cursor-pointer">
                    {{ $lang == 'id' ? 'Pondok' : 'Homestay' }}
                </button>
                <button type="button" onclick="filterMapCategory('dive_spot')" id="filter-btn-dive_spot" class="px-3.5 py-1.5 bg-white border border-[#D7C7A5] text-[#252B29] rounded text-[11px] uppercase tracking-wider hover:border-[#153D46] transition-colors cursor-pointer">
                    {{ $lang == 'id' ? 'Titik Selam' : 'Diving Spots' }}
                </button>
                <button type="button" onclick="filterMapCategory('conservation')" id="filter-btn-conservation" class="px-3.5 py-1.5 bg-white border border-[#D7C7A5] text-[#252B29] rounded text-[11px] uppercase tracking-wider hover:border-[#153D46] transition-colors cursor-pointer">
                    {{ $lang == 'id' ? 'Konservasi' : 'Conservation' }}
                </button>
            </div>
        </div>

        <!-- Leaflet Map Container -->
        <div class="bg-white border border-[#D7C7A5]/50 shadow-sm relative overflow-hidden h-[450px] w-full">
            <div id="home-interactive-map" class="h-full w-full z-10"></div>
        </div>

        <!-- Accessible Directory of Key Locations -->
        <div class="bg-[#F5F2EA] p-6 border border-[#D7C7A5]/50 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-editorial text-base text-[#153D46] uppercase tracking-wider font-semibold">
                    {{ $lang == 'id' ? 'Daftar Titik Lokasi Resmi (Alternatif Aksesibel)' : 'Directory of Key Locations (Accessible Guide)' }}
                </h3>
                <a href="{{ route('map') }}" class="text-xs font-bold text-[#153D46] hover:underline uppercase tracking-wider">
                    {{ $lang == 'id' ? 'Buka Peta Lengkap &rarr;' : 'Open Full Map &rarr;' }}
                </a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                @foreach($spots as $s)
                <div class="p-3 bg-white border border-[#D7C7A5]/40 rounded space-y-1">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-[#527B78] block">
                        {{ strtoupper(str_replace('_', ' ', $s->category)) }}
                    </span>
                    <h4 class="font-bold text-[#252B29]">{{ $s->name }}</h4>
                    <p class="text-[11px] text-[#252B29]/70 leading-snug line-clamp-2">{{ $s->description }}</p>
                    <div class="text-[10px] text-[#527B78] font-mono pt-1">
                        {{ number_format($s->latitude, 4) }}, {{ number_format($s->longitude, 4) }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</section>



<!-- 8. Photo Gallery: Moments of Island Life & Marine Wonder -->
<section id="gallery" class="py-20 lg:py-24 bg-[#F5F2EA] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-12">
        
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-4 border-b border-[#D7C7A5]/40 pb-6">
            <div class="space-y-2 max-w-2xl">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Galeri Dokumentasi Visual' : 'Photographic Gallery' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                    {{ $lang == 'id' ? 'Momen Kehidupan Pulau & Bawah Laut' : 'Moments of Island Life & Marine Wonder' }}
                </h2>
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Dokumentasi visual autentik: Kehidupan pondok kayu atas air, perjumpaan terumbu karang Selat Dampier, restorasi spider frame, dan kebersamaan masyarakat pesisir Pulau Dayan.'
                        : 'Authentic visual documentation: Handcrafted overwater living, Dampier Strait marine biodiversity, spider-frame coral nurseries, and coastal community life on Dayan Island.' }}
                </p>
            </div>

            <div>
                <a 
                    href="{{ route('gallery') }}" 
                    class="btn-apera-ocean whitespace-nowrap"
                >
                    {{ $lang == 'id' ? 'Lihat Galeri Lengkap' : 'View Full Gallery' }}
                </a>
            </div>
        </div>

        <!-- Gallery Photo Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            @forelse($galleryItems as $item)
            @php
                $imgUrl = $item->image;
                if ($imgUrl && !str_starts_with($imgUrl, 'http')) {
                    $imgUrl = asset('storage/' . $imgUrl);
                }
            @endphp
            <div class="group relative h-56 sm:h-72 overflow-hidden bg-[#153D46] border border-[#D7C7A5]/40">
                <img 
                    src="{{ $imgUrl }}" 
                    alt="{{ $item->title_en ?: $item->title_id }}" 
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90 group-hover:opacity-100"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-4 text-white">
                    <span class="font-editorial text-sm font-medium uppercase tracking-wider block">
                        {{ $lang == 'id' ? $item->title_id : ($item->title_en ?: $item->title_id) }}
                    </span>
                    @if($item->description_id || $item->description_en)
                    <p class="text-[10px] text-slate-300 line-clamp-1 mt-0.5">
                        {{ $lang == 'id' ? $item->description_id : ($item->description_en ?: $item->description_id) }}
                    </p>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-slate-400 text-xs">
                {{ $lang == 'id' ? 'Belum ada foto dokumentasi.' : 'No gallery photos available.' }}
            </div>
            @endforelse
        </div>

    </div>
</section>



<!-- 9. Central Articles & Stories: Conservation Insights from Raja Ampat -->
<section id="articles" class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-12">
        
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-4 border-b border-[#D7C7A5]/40 pb-6">
            <div class="space-y-2 max-w-2xl">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Pusat Artikel & Jurnal Cerita' : 'Central Stories & Journal' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                    {{ $lang == 'id' ? 'Wawasan Konservasi & Cerita Kepulauan' : 'Conservation Insights & Stories' }}
                </h2>
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Wawasan mendalam mengenai sains perbanyakan karang, hukum adat Sasi Laut Papua, pemantauan keanekaragaman hayati, dan etika menyelam ramah lingkungan dari meja riset APERA.'
                        : 'In-depth perspectives on coral propagation science, customary Papuan Sasi Laut traditions, marine biodiversity monitoring, and sustainable diving from the APERA research desk.' }}
                </p>
            </div>

            <div>
                <a 
                    href="{{ route('education') }}" 
                    class="btn-apera-reef whitespace-nowrap"
                >
                    {{ $lang == 'id' ? 'Buka Pusat Artikel' : 'View All Stories' }}
                </a>
            </div>
        </div>

        <!-- 3 Central Article Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($articles as $article)
            <div class="bg-[#F5F2EA] border border-[#D7C7A5]/50 overflow-hidden flex flex-col justify-between group">
                <div class="h-52 bg-slate-200 relative overflow-hidden">
                    <img 
                        src="{{ $article->image ? (str_starts_with($article->image, 'http') ? $article->image : asset('storage/' . $article->image)) : 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=600&q=80' }}" 
                        alt="{{ $article->title }}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute top-3 left-3 bg-[#153D46] text-white px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wider">
                        {{ $article->category }}
                    </div>
                </div>

                <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="text-[10px] font-semibold text-[#527B78] uppercase tracking-wider flex items-center gap-2">
                            <span><i class="fa-regular fa-clock mr-1"></i> {{ $article->read_time }}</span>
                            <span>&bull;</span>
                            <span>{{ $article->created_at->format('d M Y') }}</span>
                        </div>

                        <h3 class="font-editorial text-lg text-[#153D46] uppercase tracking-wide font-medium leading-snug group-hover:text-[#527B78] transition-colors">
                            {{ $article->title }}
                        </h3>

                        <p class="text-xs text-[#252B29]/75 line-clamp-3 leading-relaxed">
                            {{ $article->content }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-[#D7C7A5]/40 mt-auto flex items-center justify-between">
                        <span class="text-[10px] text-slate-500 font-medium">Oleh {{ $article->author ?: 'APERA Team' }}</span>
                        <a 
                            href="{{ route('article.detail', ['slug' => $article->slug]) }}" 
                            class="text-xs font-bold text-[#153D46] hover:underline uppercase tracking-wider flex items-center gap-1"
                        >
                            {{ $lang == 'id' ? 'Baca Artikel' : 'Read Story' }} &rarr;
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-slate-400 text-xs">
                {{ $lang == 'id' ? 'Belum ada artikel publikasi.' : 'No stories available.' }}
            </div>
            @endforelse
        </div>

    </div>
</section>



<!-- 10. Closing & Contact: Come for the Ocean. Leave with a Connection. -->
<section id="contact" class="py-20 lg:py-28 bg-[#153D46] text-white">
    <div class="max-w-4xl mx-auto px-6 text-center space-y-10">
        
        <div class="space-y-4">
            <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-[#D7C7A5] block">
                {{ $lang == 'id' ? 'MULAI PERJALANAN ANDA' : 'BEGIN YOUR JOURNEY' }}
            </span>
            <h2 class="font-editorial text-4xl sm:text-6xl text-white uppercase tracking-wide font-normal leading-tight">
                {{ $lang == 'id' ? 'Datang Demi Samudra. Pulang Membawa Ikatan.' : 'Come for the Ocean. Leave with a Connection.' }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-200 max-w-xl mx-auto leading-relaxed">
                {{ $lang == 'id'
                    ? 'Rasakan keindahan Raja Ampat melalui bentang alamnya, masyarakatnya, dan kehidupan di bawah airnya. Perjalanan Anda dapat menjadi bagian dari ikatan yang lebih mendalam dengan kepulauan ini.'
                    : 'Experience Raja Ampat through its landscapes, its people, and the life beneath its waters. Your journey can become part of a deeper connection with the islands.' }}
            </p>
        </div>

        <!-- 5W1H Practical Visiting Guide (Clean 3 Columns) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-left p-6 sm:p-8 bg-[#0F2C33] border border-[#D7C7A5]/30">
            <div class="space-y-1.5">
                <span class="text-[10px] font-bold tracking-wider uppercase text-[#D7C7A5] block">HOW TO GET HERE</span>
                <h4 class="font-bold text-white text-xs">Sorong &rarr; Waisai &rarr; Dayan</h4>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    Fly to Domine Eduard Osok Airport in Sorong (SOQ). Take the morning public ferry to Waisai port, where our homestay boat will meet you for the transfer through the scenic Dampier Strait.
                </p>
            </div>

            <div class="space-y-1.5">
                <span class="text-[10px] font-bold tracking-wider uppercase text-[#D7C7A5] block">WHEN TO VISIT</span>
                <h4 class="font-bold text-white text-xs">October to April</h4>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    Prime diving season offers glassy calm seas, maximum underwater visibility, and abundant manta ray encounters. Diving is available year-round.
                </p>
            </div>

            <div class="space-y-1.5">
                <span class="text-[10px] font-bold tracking-wider uppercase text-[#D7C7A5] block">OFFICIAL WHATSAPP</span>
                <h4 class="font-bold text-white text-xs">+62 812-4012-4494</h4>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    Direct communication with the local management team for room reservations, private dive boat charters, and island transfers.
                </p>
            </div>
        </div>

        <!-- Primary WhatsApp CTA -->
        <div class="pt-2">
            <a 
                href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to plan a visit to Raja Ampat.') }}" 
                target="_blank"
                class="btn-apera-white inline-flex items-center gap-3 text-xs sm:text-sm py-4 px-8"
            >
                <i class="fa-brands fa-whatsapp text-lg text-emerald-600"></i>
                <span>{{ $lang == 'id' ? 'RENCANAKAN KUNJUNGAN VIA WHATSAPP (+62 812-4012-4494)' : 'PLAN YOUR VISIT ON WHATSAPP (+62 812-4012-4494)' }}</span>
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
        
        // Initialize Map centered on Pulau Dayan
        const map = L.map('home-interactive-map', {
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
                    if (categoryFilter === 'conservation' && spot.category !== 'mangrove' && spot.category !== 'coral') {
                        return;
                    } else if (categoryFilter !== 'conservation' && spot.category !== categoryFilter) {
                        return;
                    }
                }

                // Minimalist Marker Pin
                const markerIcon = L.divIcon({
                    html: `<div style="background-color: #153D46; width: 28px; height: 28px; border-radius: 50%; border: 2px solid #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.25); display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 11px;"><i class="fa-solid fa-location-dot"></i></div>`,
                    className: '',
                    iconSize: [28, 28],
                    iconAnchor: [14, 14]
                });

                const m = L.marker([spot.latitude, spot.longitude], { icon: markerIcon }).addTo(map);
                
                const popupContent = `
                    <div style="font-family: 'Inter', sans-serif; min-width: 200px; padding: 4px;">
                        <span style="font-size: 8px; font-weight: 700; text-transform: uppercase; color: #527B78; letter-spacing: 0.1em; display: block;">${spot.category.toUpperCase().replace('_', ' ')}</span>
                        <h4 style="font-size: 13px; font-weight: 700; color: #153D46; margin: 3px 0;">${spot.name}</h4>
                        <p style="font-size: 11px; color: #4A5552; line-height: 1.4; margin: 0 0 6px 0;">${spot.description || ''}</p>
                        <a href="https://wa.me/6281240124494?text=Hello%20APERA%20%26%20Dayan%20Dive%2C%20I%20would%20like%20to%20know%20more%20about%20${encodeURIComponent(spot.name)}" target="_blank" style="font-size: 10px; font-weight: 700; color: #153D46; text-decoration: underline;">Inquire via WhatsApp &rarr;</a>
                    </div>
                `;
                m.bindPopup(popupContent);
                markers.push(m);
            });
        }

        renderMarkers('all');

        window.filterMapCategory = function(cat) {
            ['all', 'homestay', 'dive_spot', 'conservation'].forEach(id => {
                const btn = document.getElementById('filter-btn-' + id);
                if (btn) {
                    if (id === cat) {
                        btn.className = "px-3.5 py-1.5 bg-[#153D46] text-white rounded text-[11px] uppercase tracking-wider transition-colors";
                    } else {
                        btn.className = "px-3.5 py-1.5 bg-white border border-[#D7C7A5] text-[#252B29] rounded text-[11px] uppercase tracking-wider hover:border-[#153D46] transition-colors";
                    }
                }
            });
            renderMarkers(cat);
        };
    });
</script>
@endsection

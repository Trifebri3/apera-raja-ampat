@extends('layouts.public')

@section('title', session('locale', 'en') == 'id' ? 'Aktivitas Pulau, Konservasi & Budaya Tradisional — Dayan Dive Homestay Raja Ampat' : 'Island Activities, Conservation & Culture — Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'en') == 'id' ? 'Eksplorasi aktivitas lengkap di Pulau Dayan Raja Ampat: Restorasi terumbu karang spider frame, pengamatan burung Cendrawasih Merah, menganyam noken adat, snorkeling penyu, dan jelajah Pianemo.' : 'Comprehensive island experiences on Dayan Island Raja Ampat: Coral spider frame restoration, Red Bird of Paradise watching in Batanta rainforest, traditional Papuan noken weaving, and Pianemo boat expeditions.')

@section('content')
@php
    $lang = session('locale', 'en');
    $activitiesBg = 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1920&q=80';
@endphp

<!-- 1. Header Banner (Rich Photography, Centered Editorial Serif) -->
<section class="relative py-28 lg:py-36 bg-[#153D46] text-white overflow-hidden border-b border-[#0F2C33]">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 transition-transform duration-1000" style="background-image: url('{{ $activitiesBg }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-[#153D46]/40 to-black/60"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center space-y-5">
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase text-[#D7C7A5]">
            <span>PULAU DAYAN</span> &bull; 
            <span>SELAT DAMPIER</span> &bull; 
            <span class="text-emerald-400">PENGALAMAN OTENTIK</span>
        </div>
        
        <h1 class="font-editorial text-4xl sm:text-6xl font-normal tracking-wide uppercase leading-tight text-white drop-shadow-md">
            {{ $lang == 'id' ? 'AKTIVITAS, KONSERVASI & BUDAYA' : 'ACTIVITIES, CONSERVATION & CULTURE' }}
        </h1>
        
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'id'
                ? 'Lebih dari sekadar liburan biasa. Rasakan hubungan mendalam dengan alam dan masyarakat kepulauan melalui aksi restorasi terumbu karang, pengamatan burung surga Cendrawasih di rimba Batanta, dan kearifan tradisi adat pesisir.'
                : 'Far beyond a conventional holiday. Experience a transformative connection with nature and indigenous islanders through hands-on coral restoration, wild bird-of-paradise canopy treks, and customary Papuan traditions.' }}
        </p>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a 
                href="#conservation-activities" 
                class="btn-apera-white w-full sm:w-auto"
            >
                {{ $lang == 'id' ? 'AKSI KONSERVASI' : 'CONSERVATION WORK' }}
            </a>
            <a 
                href="#culture-activities" 
                class="btn-apera-outline w-full sm:w-auto"
            >
                {{ $lang == 'id' ? 'TRADISI & BUDAYA' : 'CULTURE & NATURE' }}
            </a>
        </div>
    </div>
</section>

<!-- 2. Four Activity Pillars Summary (Matching Papua Diving Icon Categories) -->
<section class="py-16 bg-[#FAF8F5] border-b border-[#D7C7A5]/40 text-[#252B29]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <a href="#conservation-activities" class="p-6 bg-white border border-[#D7C7A5]/40 space-y-2 hover:border-[#153D46] transition-colors block">
                <i class="fa-solid fa-hands-holding-circle text-2xl text-[#153D46]"></i>
                <h4 class="font-editorial text-sm font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Restorasi Terumbu' : 'Coral Restoration' }}
                </h4>
                <p class="text-[11px] text-slate-600">{{ $lang == 'id' ? 'Transplantasi rangka spider frame.' : 'Spider-frame coral nursery.' }}</p>
            </a>
            <a href="#birdwatching-activities" class="p-6 bg-white border border-[#D7C7A5]/40 space-y-2 hover:border-[#153D46] transition-colors block">
                <i class="fa-solid fa-dove text-2xl text-[#153D46]"></i>
                <h4 class="font-editorial text-sm font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Burung Cendrawasih' : 'Birdwatching Treks' }}
                </h4>
                <p class="text-[11px] text-slate-600">{{ $lang == 'id' ? 'Cendrawasih Merah di rimba Batanta.' : 'Red Bird of Paradise in wild canopy.' }}</p>
            </a>
            <a href="#culture-activities" class="p-6 bg-white border border-[#D7C7A5]/40 space-y-2 hover:border-[#153D46] transition-colors block">
                <i class="fa-solid fa-people-roof text-2xl text-[#153D46]"></i>
                <h4 class="font-editorial text-sm font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Tradisi & Anyam Noken' : 'Culture & Traditions' }}
                </h4>
                <p class="text-[11px] text-slate-600">{{ $lang == 'id' ? 'Kearifan Sasi Laut & mama perajin.' : 'Customary Sasi & handwoven crafts.' }}</p>
            </a>
            <a href="#safari-activities" class="p-6 bg-white border border-[#D7C7A5]/40 space-y-2 hover:border-[#153D46] transition-colors block">
                <i class="fa-solid fa-water text-2xl text-[#153D46]"></i>
                <h4 class="font-editorial text-sm font-semibold uppercase tracking-wider text-[#153D46]">
                    {{ $lang == 'id' ? 'Kayak & Safari Laut' : 'Kayaks & Marine Safaris' }}
                </h4>
                <p class="text-[11px] text-slate-600">{{ $lang == 'id' ? 'Snorkeling penyu & jelajah Pianemo.' : 'Turtle shallows & Pianemo towers.' }}</p>
            </a>
        </div>
    </div>
</section>

<!-- 3. Section 1: Marine Conservation & Hands-On Restoration -->
<section id="conservation-activities" class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end border-b border-[#D7C7A5]/40 pb-8">
            <div class="lg:col-span-6 space-y-2">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Pilar 01 &bull; Konservasi Bahari' : 'Pillar 01 &bull; Marine Conservation' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium leading-tight">
                    {{ $lang == 'id' ? 'AKSI NYATA RESTORASI TERUMBU KARANG' : 'CORAL RESTORATION & STEWARDSHIP' }}
                </h2>
            </div>
            <div class="lg:col-span-6">
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Pengalaman langsung di mana setiap tamu tidak hanya melihat keindahan, tetapi terlibat menanam fragmen karang dan mengamankan masa depan suaka laut Selat Dampier bersama para penjaga laut adat.'
                        : 'Engage in hands-on conservation. Don’t just admire the marine sanctuary—actively assemble reef spider frames, monitor coral frags, and patrol customary waters alongside indigenous sea rangers.' }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Activity 1: Spider Frame Workshop -->
            <div class="bg-[#FAF8F5] border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="h-60 overflow-hidden relative bg-slate-100">
                        <img 
                            src="https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=800&q=80" 
                            alt="Coral Adoption Spider Frame" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute top-3 left-3 bg-[#153D46] text-white px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wider">
                            HANDS-ON
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase tracking-wide">
                            {{ $lang == 'id' ? 'Adopsi & Perakitan Spider Frame' : 'Spider Frame Coral Adoption' }}
                        </h3>
                        <p class="text-xs text-[#252B29]/75 leading-relaxed">
                            {{ $lang == 'id'
                                ? 'Merakit struktur baja heksagonal berlapis pasir kalsium, mengikat fragmen karang bercabang bersama pemuda APERA, dan menurunkannya ke suaka terumbu karang Dayan.'
                                : 'Assemble calcium-coated hexagonal steel spider frames, attach living coral fragments with APERA youth, and deploy the structure to the Dayan reef nursery.' }}
                        </p>
                        <div class="text-[11px] text-[#527B78] font-semibold pt-1">
                            <i class="fa-solid fa-clock mr-1"></i> Durasi: 2–3 Jam &bull; Sertifikat Adopsi Karang
                        </div>
                    </div>
                </div>
                <div class="p-6 pt-0">
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to participate in the Coral Adoption & Spider Frame Workshop.') }}" 
                        target="_blank"
                        class="btn-apera-ocean w-full text-center text-xs block py-2.5"
                    >
                        {{ $lang == 'id' ? 'Daftar Aksi Konservasi' : 'Inquire Coral Adoption' }}
                    </a>
                </div>
            </div>

            <!-- Activity 2: Mangrove Canoe Tracking -->
            <div class="bg-[#FAF8F5] border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="h-60 overflow-hidden relative bg-slate-100">
                        <img 
                            src="https://images.unsplash.com/photo-1682687220063-4742bd7fd53c?auto=format&fit=crop&w=800&q=80" 
                            alt="Mangrove Nursery Canoe" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute top-3 left-3 bg-[#527B78] text-white px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wider">
                            ECO CANOE
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase tracking-wide">
                            {{ $lang == 'id' ? 'Jelajah & Pembibitan Hutan Bakau' : 'Mangrove Canal & Nursery Trek' }}
                        </h3>
                        <p class="text-xs text-[#252B29]/75 leading-relaxed">
                            {{ $lang == 'id'
                                ? 'Menyusuri labirin perairan tenang bakau purba Pulau Dayan dengan kano kayu, mengumpulkan bibit propagul Rhizophora, dan menanamnya di pesisir pelindung pulau.'
                                : 'Paddle wooden dugout canoes through tranquil mangrove nurseries, collect mature Rhizophora propagules, and plant seedlings in coastal nursery banks.' }}
                        </p>
                        <div class="text-[11px] text-[#527B78] font-semibold pt-1">
                            <i class="fa-solid fa-clock mr-1"></i> Durasi: 2 Jam &bull; Pemandu Ekologi Lokal
                        </div>
                    </div>
                </div>
                <div class="p-6 pt-0">
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to join the Mangrove Canal & Nursery Tour.') }}" 
                        target="_blank"
                        class="btn-apera-ocean w-full text-center text-xs block py-2.5"
                    >
                        {{ $lang == 'id' ? 'Daftar Jelajah Bakau' : 'Inquire Mangrove Tour' }}
                    </a>
                </div>
            </div>

            <!-- Activity 3: Sasi Laut Ranger Patrol -->
            <div class="bg-[#FAF8F5] border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="h-60 overflow-hidden relative bg-slate-100">
                        <img 
                            src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80" 
                            alt="Customary Sea Patrol" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute top-3 left-3 bg-emerald-800 text-white px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wider">
                            RANGERS
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase tracking-wide">
                            {{ $lang == 'id' ? 'Patroli Penjaga Laut Adat' : 'Customary Sasi Sea Patrol' }}
                        </h3>
                        <p class="text-xs text-[#252B29]/75 leading-relaxed">
                            {{ $lang == 'id'
                                ? 'Bergabung dalam ronda senja perahu patroli penjaga laut adat Pulau Dayan. Mempelajari batas zona larang-ambil ulayat dan teknik pengawasan terumbu karang.'
                                : 'Accompany indigenous rangers on an afternoon boat patrol across the customary no-take boundaries of Dayan, learning traditional monitoring techniques.' }}
                        </p>
                        <div class="text-[11px] text-[#527B78] font-semibold pt-1">
                            <i class="fa-solid fa-clock mr-1"></i> Durasi: 1.5 Jam &bull; Edukasi Adat Ulayat
                        </div>
                    </div>
                </div>
                <div class="p-6 pt-0">
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to join the Customary Sasi Sea Patrol experience.') }}" 
                        target="_blank"
                        class="btn-apera-ocean w-full text-center text-xs block py-2.5"
                    >
                        {{ $lang == 'id' ? 'Daftar Ikut Patroli' : 'Inquire Ranger Patrol' }}
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- 4. Section 2: Birdwatching & Batanta Rainforest (Burung Cendrawasih Merah) -->
<section id="birdwatching-activities" class="py-20 lg:py-24 bg-[#FAF8F5] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-4">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Pilar 02 &bull; Satwa Langka Batanta' : 'Pillar 02 &bull; Endemic Wildlife' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium leading-tight">
                    {{ $lang == 'id' ? 'PENGAMATAN BURUNG CENDRAWASIH MERAH' : 'RED BIRD OF PARADISE CANOPY TREK' }}
                </h2>
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Pulau Batanta adalah salah satu dari segelintir habitat asli di dunia bagi Cendrawasih Merah (Paradisaea rubra). Berangkat saat fajar (pukul 05.30 WIT), dipandu oleh penjejak rimba asli suku Maya yang memahami panggilan suara dan pohon-pohon panggung tarian burung surga ini.'
                        : 'Batanta Island is one of only two places on earth where the endemic Red Bird of Paradise (Paradisaea rubra) thrives in the wild. Setting out at first light (05:30 AM), guided by indigenous trackers who imitate bird calls and navigate to secret canopy lekking trees.' }}
                </p>

                <div class="space-y-2 pt-2 text-xs text-[#252B29]/80">
                    <div class="flex items-center gap-2"><i class="fa-solid fa-feather text-[#527B78]"></i> <strong>Spesies:</strong> Cendrawasih Merah & Wilson's Bird of Paradise</div>
                    <div class="flex items-center gap-2"><i class="fa-solid fa-clock text-[#527B78]"></i> <strong>Waktu Terbaik:</strong> Pukul 05.30 – 08.30 WIT (Tarian Pagi Kanopi)</div>
                    <div class="flex items-center gap-2"><i class="fa-solid fa-binoculars text-[#527B78]"></i> <strong>Fasilitas:</strong> Teropong binokular, pandu penjejak rimba lokal</div>
                </div>

                <div class="pt-4">
                    <a 
                        href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to book the Red Bird of Paradise Trek in Batanta.') }}" 
                        target="_blank"
                        class="btn-apera-ocean"
                    >
                        <i class="fa-brands fa-whatsapp mr-1 text-emerald-400"></i>
                        {{ $lang == 'id' ? 'Reservasi Trekking Cendrawasih' : 'Book Birdwatching Trek' }}
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="h-96 sm:h-[450px] overflow-hidden bg-slate-100 border border-[#D7C7A5]/50 relative">
                    <img 
                        src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=1200&q=80" 
                        alt="Red Bird of Paradise in Batanta Canopy" 
                        class="w-full h-full object-cover"
                    >
                    <div class="absolute bottom-4 left-4 right-4 bg-black/75 p-4 text-white text-xs">
                        <span class="font-editorial text-sm font-semibold uppercase text-[#D7C7A5] block">PARADISAEA RUBRA</span>
                        Pemandu penjejak rimba asli Batanta memastikan pengamatan dilakukan secara etis tanpa mengganggu ritual kawin burung di kanopi.
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- 5. Section 3: Culture, Ancestral Traditions & Island Living -->
<section id="culture-activities" class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Pilar 03 &bull; Tradisi Masyarakat Pesisir' : 'Pillar 03 &bull; Culture & Heritage' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                {{ $lang == 'id' ? 'KARYA TRADISI & KEHIDUPAN PULAU' : 'ANCESTRAL CRAFT & ISLAND TRADITIONS' }}
            </h2>
            <p class="text-xs sm:text-sm text-[#252B29]/75 leading-relaxed">
                {{ $lang == 'id'
                    ? 'Rasakan kearifan hidup masyarakat pesisir Papua. Belajar menganyam noken serat kayu bersama mama-mama perajin, memancing ikan tradisi senja, dan mendengarkan hikayat adat laut di sekitar perapian.'
                    : 'Experience the ancestral way of life. Weave natural wood-fiber noken bags with village elders, join sunset traditional handline fishing, and listen to ocean folk legends around the bonfire.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Traditional Noken Weaving -->
            <div class="bg-[#FAF8F5] border border-[#D7C7A5]/50 p-6 space-y-4">
                <div class="h-56 overflow-hidden relative bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1607344645866-009c320b63e0?auto=format&fit=crop&w=800&q=80" 
                        alt="Traditional Noken Weaving" 
                        class="w-full h-full object-cover"
                    >
                </div>
                <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase">
                    {{ $lang == 'id' ? 'Anyam Noken Bersama Mama Perajin' : 'Noken Weaving with Village Elders' }}
                </h3>
                <p class="text-xs text-[#252B29]/75 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Belajar mengolah kulit kayu pohon mahkota dewa menjadi serat alami dan merajut tas Noken khas Papua (Warisan Budaya UNESCO) bersama mama-mama pengrajin Pulau Dayan.'
                        : 'Learn how to extract botanical tree bark fibers and hand-knot traditional Papuan Noken bags (UNESCO Intangible Heritage) alongside Dayan artisan mothers.' }}
                </p>
            </div>

            <!-- Sunset Traditional Line Fishing -->
            <div class="bg-[#FAF8F5] border border-[#D7C7A5]/50 p-6 space-y-4">
                <div class="h-56 overflow-hidden relative bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80" 
                        alt="Traditional Handline Fishing" 
                        class="w-full h-full object-cover"
                    >
                </div>
                <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase">
                    {{ $lang == 'id' ? 'Mancing Tradisional Senja' : 'Sunset Traditional Handline Fishing' }}
                </h3>
                <p class="text-xs text-[#252B29]/75 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Menumpangi perahu semang kayu tradisional saat senja di luar zona larang-ambil. Menggunakan senar gulung tanpa jaring beracun, dan hasil tangkapan diolah untuk makan malam bersama.'
                        : 'Board a traditional wooden outrigger canoe at dusk outside the no-take reserve. Experience single-hook sustainable handline fishing, then enjoy your fresh catch grilled for dinner.' }}
                </p>
            </div>

            <!-- Sasi Storytelling & Acoustic Guitar Fireside -->
            <div class="bg-[#FAF8F5] border border-[#D7C7A5]/50 p-6 space-y-4">
                <div class="h-56 overflow-hidden relative bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=800&q=80" 
                        alt="Evening Acoustic Gathering" 
                        class="w-full h-full object-cover"
                    >
                </div>
                <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase">
                    {{ $lang == 'id' ? 'Lingkar Cerita Sasi & Gitar Senja' : 'Fireside Tales & Sunset Guitar' }}
                </h3>
                <p class="text-xs text-[#252B29]/75 leading-relaxed">
                    {{ $lang == 'id'
                        ? 'Malam hari yang hangat di tepi pantai pasir putih. Mendengarkan hikayat laut dari para tetua pulau ditemani petikan gitar akustik merdu khas pemuda Papua dan secangkir kopi hangat.'
                        : 'Unwind on the beach after sunset. Listen to generational sea legends from village elders accompanied by gentle acoustic guitar melodies and warm highland Papuan coffee.' }}
                </p>
            </div>

        </div>

    </div>
</section>

<!-- 6. Section 4: Ocean Exploration, Kayaks & Pianemo Karst Expedition -->
<section id="safari-activities" class="py-20 lg:py-24 bg-[#FAF8F5] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Pilar 04 &bull; Safari Laut & Kepulauan' : 'Pillar 04 &bull; Ocean Exploration' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                {{ $lang == 'id' ? 'KAYAKING, SNORKELING & JELAJAH PIANEMO' : 'KAYAKING, TURTLES & PIANEMO EXPEDITION' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 border border-[#D7C7A5]/40 space-y-3">
                <i class="fa-solid fa-water text-3xl text-[#153D46]"></i>
                <h4 class="font-editorial text-lg font-semibold text-[#153D46] uppercase">Snorkeling Penyu & Terumbu Rumah</h4>
                <p class="text-xs text-slate-600 leading-relaxed">Akses tanpa batas langsung dari pondok Anda. Air setinggi pinggang di laguna berpasir putih penuh karang meja, penyu sisik jinak, dan schooling baitfish.</p>
            </div>

            <div class="bg-white p-6 border border-[#D7C7A5]/40 space-y-3">
                <i class="fa-solid fa-sailboat text-3xl text-[#153D46]"></i>
                <h4 class="font-editorial text-lg font-semibold text-[#153D46] uppercase">Sea Kayak & Paddleboard Mandiri</h4>
                <p class="text-xs text-slate-600 leading-relaxed">Tersedia perahu kayak ramah lingkungan untuk menjelajahi teluk karst tersembunyi, tebing kapur berselimut anggrek liar, dan lorong laguna bakau.</p>
            </div>

            <div class="bg-white p-6 border border-[#D7C7A5]/40 space-y-3">
                <i class="fa-solid fa-mountain-sun text-3xl text-[#153D46]"></i>
                <h4 class="font-editorial text-lg font-semibold text-[#153D46] uppercase">Ekspedisi Bukit Karst Pianemo</h4>
                <p class="text-xs text-slate-600 leading-relaxed">Perjalanan perahu cepat mengunjungi panorama puncak bukit karst Pianemo yang ikonik, Laguna Bintang (Star Lagoon), dan snorkeling di Teluk Fam.</p>
            </div>
        </div>

    </div>
</section>

<!-- 7. Direct WhatsApp Booking Bar -->
<section class="py-20 bg-[#153D46] text-white text-center">
    <div class="max-w-4xl mx-auto px-6 space-y-6">
        <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-[#D7C7A5] block">
            KUSTOMISASI JADWAL AKTIVITAS
        </span>
        <h2 class="font-editorial text-3xl sm:text-5xl uppercase tracking-wide font-normal">
            {{ $lang == 'id' ? 'Susun Rencana Aktivitas Sesuai Minat Anda' : 'Tailor Your Authentic Island Journey' }}
        </h2>
        <p class="text-xs sm:text-sm text-slate-100 max-w-xl mx-auto leading-relaxed">
            {{ $lang == 'id'
                ? 'Baik Anda ingin fokus pada restorasi karang, pengamatan burung cendrawasih, atau liburan keluarga yang tenang, tim kami siap menyusun jadwal yang sempurna.'
                : 'Whether you wish to focus on coral adoption, rainforest birdwatching, or peaceful island life, our local hosts will personalize your experience.' }}
        </p>

        <div class="pt-2">
            <a 
                href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive, I would like to consult and plan an activities itinerary (conservation, birdwatching, culture).') }}" 
                target="_blank"
                class="btn-apera-white"
            >
                <i class="fa-brands fa-whatsapp mr-1 text-emerald-600"></i>
                {{ $lang == 'id' ? 'Konsultasi Jadwal via WhatsApp' : 'Plan Itinerary on WhatsApp' }}
            </a>
        </div>
    </div>
</section>
@endsection

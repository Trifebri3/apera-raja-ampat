@extends('layouts.public')

@section('title', session('locale', 'en') == 'id' ? 'Tentang Kami — Pelopor Ekowisata & Konservasi Berbasis Masyarakat | APERA × Dayan Dive' : 'The Pioneers of Community Conservation | About Us | APERA × Dayan Dive')

@section('meta_description', session('locale', 'en') == 'id' ? 'Kisah pelopor konservasi bahari dan ekowisata berbasis masyarakat di Pulau Dayan, Batanta, Raja Ampat. Berafiliasi dengan APERA, menjaga terumbu karang ulayat (Sasi Laut), dan memberdayakan generasi muda Papua.' : 'The pioneers of community-based marine conservation and authentic island hospitality on Dayan Island, Batanta, Raja Ampat. Affiliated with APERA, safeguarding ancestral Sasi Laut reserves and empowering indigenous coastal youth.')

@section('content')
@php
    $lang = session('locale', 'en');
    $aboutBg = !empty($settings['about_image']) ? $settings['about_image'] : 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1920&q=80';
    if ($aboutBg && !str_starts_with($aboutBg, 'http')) {
        $aboutBg = asset('storage/' . $aboutBg);
    }
@endphp

<!-- 1. Header Banner (Matching Papua Diving Hero: Visible Authentic Photo, Centered Editorial Serif) -->
<section class="relative py-32 lg:py-44 bg-[#153D46] text-white overflow-hidden border-b border-[#0F2C33]">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 transition-transform duration-1000" style="background-image: url('{{ $aboutBg }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-[#153D46]/40 to-black/60"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center space-y-6">
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.28em] uppercase text-[#D7C7A5] drop-shadow">
            <span>PULAU DAYAN</span> &bull; 
            <span>SELAT DAMPIER</span> &bull; 
            <span>ANAK PESISIR RAJA AMPAT (APERA)</span>
        </div>
        
        <h1 class="font-editorial text-4xl sm:text-6xl lg:text-7xl font-normal tracking-[0.06em] uppercase leading-tight text-white drop-shadow-md">
            {{ $lang == 'id' ? 'TENTANG KAMI' : 'ABOUT US' }}
        </h1>
        
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'id'
                ? 'Pada tahun 2016, di hadapan ancaman eksploitasi laut di Selat Dampier, masyarakat adat Pulau Dayan bersama gerakan APERA memilih jalan perubahan: mendirikan suaka konservasi mandiri dan homestay kayu ramah lingkungan. Sejak saat itu, kami berdedikasi memberdayakan generasi muda Papua, memulihkan terumbu karang, dan menghadirkan keramahan pulau yang berakar pada kearifan leluhur.'
                : 'In 2016, facing threats of destructive commercial exploitation across the Dampier Strait, the islanders of Dayan and the APERA movement chose a different path: establishing a community-run marine sanctuary and traditional eco-homestay. Since then, we have dedicated ourselves to supporting local indigenous families, restoring coral reefs, and sharing authentic island hospitality.' }}
        </p>

        <div class="pt-2">
            <a 
                href="#heart-of-what-we-do" 
                class="btn-apera-white"
            >
                {{ $lang == 'id' ? 'Jelajahi Misi Kami' : 'Explore What We Do' }}
            </a>
        </div>
    </div>
</section>

<!-- 2. The Pioneers Story: From Exploited Waters to an Ocean Sanctuary -->
<section class="py-20 lg:py-28 bg-[#F5F2EA] text-[#252B29] border-b border-[#D7C7A5]/40">
    <div class="max-w-5xl mx-auto px-6 space-y-16">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5 space-y-3">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Akar Sejarah Kami' : 'The Pioneers of Dayan' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide leading-tight font-medium">
                    {{ $lang == 'id' ? 'BERAKAR DARI KEPULAUAN, TERHUBUNG DENGAN SAMUDRA' : 'ROOTED IN THE ISLANDS, CONNECTED TO THE OCEAN' }}
                </h2>
            </div>
            <div class="lg:col-span-7 space-y-4">
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed font-normal">
                    {{ $lang == 'id'
                        ? 'Selat Dampier di Raja Ampat diakui para ilmuwan dunia sebagai episentrum keanekaragaman hayati laut paling kaya di muka bumi. Namun, bagi masyarakat Pulau Dayan, laut bukan sekadar angka atau laboratorium ilmiah—laut adalah rumah, sumber nafas hidup, dan warisan sakral leluhur mereka.'
                        : 'The Dampier Strait in Raja Ampat is recognized worldwide by marine scientists as the global epicenter of marine biodiversity. Yet for the community of Dayan Island, the ocean is far more than a statistic or research laboratory—it is their home, their livelihood, and an ancestral heritage passed down through generations.' }}
                </p>
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed font-normal">
                    {{ $lang == 'id'
                        ? 'Ketika penangkapan ikan komersial yang merusak mulai mengancam perairan sekitar, para tetua adat dan pemuda pulau berkumpul. Mereka menyadari bahwa kekayaan sejati Raja Ampat hanya akan bertahan jika dijaga bersama. Dari tekad itulah lahir Dayan Dive Homestay: sebuah model wirausaha sosial (sociopreneur) yang 100% mendanai patroli laut adat dan sekolah alam bagi anak-anak pulau.'
                        : 'When outside commercial fishing began threatening these fragile shallows, village elders and local youth united. They realized the true wealth of Raja Ampat could only endure if guarded by those who call it home. From this conviction, Dayan Dive Homestay was founded: an independent community-based social enterprise that directly funds 24-hour customary sea patrols and free marine schooling for coastal children.' }}
                </p>
            </div>
        </div>

        <!-- 3 Feature Highlight Boxes -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-4">
            <div class="bg-white p-8 border border-[#D7C7A5]/50 space-y-3 hover:shadow-md transition-shadow">
                <div class="h-12 w-12 rounded-full bg-[#FAF8F5] flex items-center justify-center text-[#153D46] text-xl">
                    <i class="fa-solid fa-anchor"></i>
                </div>
                <h3 class="font-editorial text-lg text-[#153D46] font-semibold uppercase tracking-wider">
                    {{ $lang == 'id' ? 'Kearifan Sasi Laut Adat' : 'Customary Sasi Laut' }}
                </h3>
                <p class="text-xs text-[#252B29]/75 leading-relaxed">
                    {{ $lang == 'id' 
                        ? 'Perlindungan suaka berbasis hukum adat ulayat Papua yang melarang penangkapan ikan secara destruktif di perairan terumbu karang pulau.' 
                        : 'Ancestral Papuan customary law declaring strict no-take marine reserves around Dayan to allow marine species to replenish naturally.' }}
                </p>
            </div>

            <div class="bg-white p-8 border border-[#D7C7A5]/50 space-y-3 hover:shadow-md transition-shadow">
                <div class="h-12 w-12 rounded-full bg-[#FAF8F5] flex items-center justify-center text-[#153D46] text-xl">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h3 class="font-editorial text-lg text-[#153D46] font-semibold uppercase tracking-wider">
                    {{ $lang == 'id' ? 'Gerakan APERA' : 'APERA Youth Movement' }}
                </h3>
                <p class="text-xs text-[#252B29]/75 leading-relaxed">
                    {{ $lang == 'id' 
                        ? 'Gerakan Anak Pesisir Raja Ampat yang memberikan pendidikan lingkungan hidup, pengenalan biota karang, dan pelatihan selam kepada anak-anak pulau.' 
                        : 'Anak Pesisir Raja Ampat trains the next generation of island youth in marine biology, ethical diving, and environmental guardianship.' }}
                </p>
            </div>

            <div class="bg-white p-8 border border-[#D7C7A5]/50 space-y-3 hover:shadow-md transition-shadow">
                <div class="h-12 w-12 rounded-full bg-[#FAF8F5] flex items-center justify-center text-[#153D46] text-xl">
                    <i class="fa-solid fa-house-chimney-window"></i>
                </div>
                <h3 class="font-editorial text-lg text-[#153D46] font-semibold uppercase tracking-wider">
                    {{ $lang == 'id' ? 'Keramahan Berkelanjutan' : 'Locally Owned Hospitality' }}
                </h3>
                <p class="text-xs text-[#252B29]/75 leading-relaxed">
                    {{ $lang == 'id' 
                        ? 'Pondok kayu tradisional di atas air dengan energi surya, makanan rumahan segar dari kebun dan nelayan lokal, serta sentuhan personal.' 
                        : 'Authentic handcrafted timber cottages powered by clean solar energy, serving fresh home-cooked meals with genuine Papuan warmth.' }}
                </p>
            </div>
        </div>

    </div>
</section>

<!-- 3. At The Heart Of What We Do (Exact Match to Papua Diving Screenshot media_1796026486515_c173940c.jpg) -->
<section id="heart-of-what-we-do" class="py-20 lg:py-28 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        
        <!-- Split Header with Narrative and Learn More CTA -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end border-b border-[#D7C7A5]/40 pb-10">
            <div class="lg:col-span-5 space-y-2">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Misi Nyata Kami' : 'Our Living Mission' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium leading-tight">
                    {{ $lang == 'id' ? 'DI JANTUNG APA YANG KAMI LAKUKAN' : 'AT THE HEART OF WHAT WE DO' }}
                </h2>
            </div>
            
            <div class="lg:col-span-7 space-y-5">
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed font-normal">
                    {{ $lang == 'id'
                        ? 'Dengan menginap di Dayan Dive Homestay, Anda menjadi bagian nyata dari upaya menjaga lingkungan yang luar biasa indah namun rapuh ini. Dari menyediakan pendidikan gratis dan alternatif penghasilan berkelanjutan bagi masyarakat adat, hingga memulihkan populasi hiu, penyu, dan terumbu karang, tujuan kami bersama APERA adalah meninggalkan bumi ini lebih baik daripada saat kami menemukannya.'
                        : 'By staying at Dayan Dive Homestay, you become part of the effort to protect this beautiful yet fragile environment. From offering schooling and sustainable employment for indigenous people to boosting shark and turtle populations and rehabilitating coral reefs, our aim together with APERA is to leave this world better than we found it.' }}
                </p>
                <div>
                    <a 
                        href="{{ route('conservation') }}" 
                        class="btn-apera-ocean"
                    >
                        {{ $lang == 'id' ? 'PELAJARI PROGRAM KONSERVASI' : 'LEARN MORE' }}
                    </a>
                </div>
            </div>
        </div>

        <!-- 3 Authentic Photography Cards (Matching Papua Diving: EDUCATION, RE-WILDING, PROTECTING RAJA AMPAT) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Card 1: Education -->
            <div class="space-y-4 group">
                <div class="h-64 sm:h-72 overflow-hidden bg-slate-100 border border-[#D7C7A5]/40 relative">
                    <img 
                        src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80" 
                        alt="Education of Coastal Children - APERA" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute top-3 left-3 bg-[#153D46] text-white px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider">
                        APERA SCHOOL
                    </div>
                </div>
                <div class="space-y-2">
                    <h3 class="font-editorial text-xl text-[#153D46] uppercase tracking-wider font-semibold">
                        {{ $lang == 'id' ? 'PENDIDIKAN ANAK PESISIR' : 'EDUCATION' }}
                    </h3>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed font-normal">
                        {{ $lang == 'id'
                            ? 'Mengubah masa depan berawal dari pendidikan. Program sekolah alam pesisir APERA menghadirkan pendidikan lingkungan hidup gratis, literasi bahari, dan bimbingan bahasa bagi anak-anak di pulau terpencil Batanta.'
                            : 'Changing the future starts with education. Our APERA coastal school initiative brings free environmental education, marine ecology lessons, and language learning to remote island children across Batanta.' }}
                    </p>
                </div>
            </div>

            <!-- Card 2: Re-Wilding & Reef Restoration -->
            <div class="space-y-4 group">
                <div class="h-64 sm:h-72 overflow-hidden bg-slate-100 border border-[#D7C7A5]/40 relative">
                    <img 
                        src="https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=800&q=80" 
                        alt="Re-Wilding Reefs and Marine Sanctuary" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute top-3 left-3 bg-[#527B78] text-white px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider">
                        REEF NURSERY
                    </div>
                </div>
                <div class="space-y-2">
                    <h3 class="font-editorial text-xl text-[#153D46] uppercase tracking-wider font-semibold">
                        {{ $lang == 'id' ? 'RESTORASI KARANG & SUAKA ALAMI' : 'RE-WILDING & REEF RESTORATION' }}
                    </h3>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed font-normal">
                        {{ $lang == 'id'
                            ? 'Kesempatan kedua bagi terumbu karang yang rusak. Melalui rangka laba-laba heksagonal dan pembibitan karang bercabang, kami mempercepat pemulihan habitat bagi penyu, hiu karang, dan ribuan biota laut.'
                            : 'A second chance for damaged coral beds and marine wildlife. Our hexagonal spider-frame reef nursery nurtures resilient coral fragments, preparing thriving habitats where reef sharks and turtles multiply.' }}
                    </p>
                </div>
            </div>

            <!-- Card 3: Protecting Raja Ampat -->
            <div class="space-y-4 group">
                <div class="h-64 sm:h-72 overflow-hidden bg-slate-100 border border-[#D7C7A5]/40 relative">
                    <img 
                        src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80" 
                        alt="Indigenous Rangers Protecting Raja Ampat" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute top-3 left-3 bg-emerald-800 text-white px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider">
                        SASI LAUT
                    </div>
                </div>
                <div class="space-y-2">
                    <h3 class="font-editorial text-xl text-[#153D46] uppercase tracking-wider font-semibold">
                        {{ $lang == 'id' ? 'PENJAGAAN LAUT RAJA AMPAT' : 'PROTECTING RAJA AMPAT' }}
                    </h3>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed font-normal">
                        {{ $lang == 'id'
                            ? 'Menjaga kebudayaan adat, pulau, dan terumbu karang. Kami melatih generasi muda lokal menjadi penjaga laut bersertifikasi yang mengawal keamanan dan kelestarian Selat Dampier melalui patroli adat 24 jam.'
                            : 'Preserve the culture, the islands, and its reefs. We train the next generation of local guardians who safeguard the beauty, biodiversity, and customary sovereignty of Raja Ampat through active sea patrols.' }}
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- 4. Meet Our Team (Exact Match to Papua Diving media_1796026522832_35ed25dd.png) -->
<section id="our-team" class="py-20 lg:py-28 bg-[#FAF8F5] border-b border-[#D7C7A5]/40">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        
        <!-- Split Header with Emotional Narrative -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end border-b border-[#D7C7A5]/40 pb-10">
            <div class="lg:col-span-5 space-y-2">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'id' ? 'Masyarakat Adat & Tim Kami' : 'Our Team & Guardians' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium leading-tight">
                    {{ $lang == 'id' ? 'KENALI TIM KAMI' : 'MEET OUR TEAM' }}
                </h2>
            </div>
            
            <div class="lg:col-span-7">
                <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed font-normal">
                    {{ $lang == 'id'
                        ? 'Kami bangga mempekerjakan mayoritas masyarakat lokal Papua di seluruh lini operasional homestay, perahu penyelaman, dan patroli suaka laut kami. Melalui cara ini, selama bertahun-tahun kami telah menyediakan alternatif penghasilan yang bermartabat bagi keluarga pulau menggantikan praktik destruktif seperti penangkapan ikan dengan bom atau sirip hiu. Selain keahlian bahari mereka yang luar biasa, sebagian besar tim kami sangat berbakat dalam bermusik dan tidak ada yang lebih mereka sukai selain bernyanyi dan bermain gitar di tepi pantai saat senja tiba.'
                        : 'We proudly employ predominantly local Papuan staff throughout our homestay, dive boats, and customary marine patrols. By doing so, over the years we have provided many families with dignified alternatives to destructive forms of income such as dynamite fishing and shark finning. Besides other incredible marine skills, many of our wonderful team are musically gifted and love nothing more than to sing and play guitar around the sunset fire.' }}
                </p>
            </div>
        </div>

        <!-- Team Profile Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($team as $member)
            <div class="bg-white border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-all">
                <div class="h-64 bg-slate-100 overflow-hidden relative">
                    @if($member->image)
                        <img 
                            src="{{ str_starts_with($member->image, 'http') ? $member->image : asset('storage/' . $member->image) }}" 
                            alt="{{ $member->name }}" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300 text-4xl bg-slate-100">
                            <i class="fa-solid fa-user"></i>
                        </div>
                    @endif
                    <div class="absolute bottom-3 left-3 bg-[#153D46]/90 text-white px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wider">
                        {{ $member->role }}
                    </div>
                </div>

                <div class="p-6 space-y-2">
                    <h3 class="font-editorial text-lg text-[#153D46] font-semibold tracking-wide uppercase">
                        {{ $member->name }}
                    </h3>
                    @if($member->bio)
                    <p class="text-xs text-[#252B29]/70 leading-relaxed line-clamp-3">
                        {{ $member->bio }}
                    </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

<!-- 5. Island Heritage Timeline: 2016 to Present -->
<section class="py-20 lg:py-24 bg-white border-b border-[#D7C7A5]/40">
    <div class="max-w-4xl mx-auto px-6 space-y-14">
        
        <div class="text-center space-y-2 max-w-xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                {{ $lang == 'id' ? 'Perjalanan Pelopor' : 'Our Timeline & Heritage' }}
            </span>
            <h2 class="font-editorial text-3xl sm:text-5xl text-[#153D46] uppercase tracking-wide font-medium">
                {{ $lang == 'id' ? 'JEJAK LANGKAH PERUBAHAN' : 'MILESTONES OF TRANSFORMATION' }}
            </h2>
        </div>

        <div class="relative border-l border-[#D7C7A5] ml-4 md:ml-32 space-y-12">
            
            <!-- 2016 -->
            <div class="relative pl-6 md:pl-10">
                <div class="hidden md:block absolute -left-28 top-0.5 w-20 text-right text-xs font-bold text-[#527B78] tracking-wider">2016</div>
                <div class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-[#153D46]"></div>
                <div class="bg-[#FAF8F5] p-6 border border-[#D7C7A5]/50 space-y-2">
                    <span class="inline-block md:hidden text-[10px] font-bold text-[#527B78]">2016</span>
                    <h4 class="font-editorial text-base font-semibold text-[#153D46] uppercase tracking-wide">
                        {{ $lang == 'id' ? 'Titik Balik Kesadaran: Dari Nelayan Menjadi Penjaga' : 'The Awakening: From Fisher to Guardian' }}
                    </h4>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed">
                        {{ $lang == 'id'
                            ? 'Masyarakat Pulau Dayan menyadari kerusakan terumbu karang akibat penangkapan komersial. Musyawarah adat sepakat untuk menghentikan eksploitasi dan beralih menjaga laut.'
                            : 'Faced with fish-bombing from outside vessels, Dayan islanders held a historic customary council, pledging to transform from marine exploiters to guardians of their waters.' }}
                    </p>
                </div>
            </div>

            <!-- 2017 -->
            <div class="relative pl-6 md:pl-10">
                <div class="hidden md:block absolute -left-28 top-0.5 w-20 text-right text-xs font-bold text-[#527B78] tracking-wider">2017</div>
                <div class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-[#153D46]"></div>
                <div class="bg-[#FAF8F5] p-6 border border-[#D7C7A5]/50 space-y-2">
                    <span class="inline-block md:hidden text-[10px] font-bold text-[#527B78]">2017</span>
                    <h4 class="font-editorial text-base font-semibold text-[#153D46] uppercase tracking-wide">
                        {{ $lang == 'id' ? 'Pembangunan Pondok Kayu Tradisional Perdana' : 'First Traditional Ironwood Homestay Built' }}
                    </h4>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed">
                        {{ $lang == 'id'
                            ? 'Masyarakat bergotong royong mendirikan saung kayu ulin dengan atap rumbia alami, membuka babak baru pariwisata ramah lingkungan berbasis masyarakat.'
                            : 'The islanders cooperatively built the first traditional timber saungs using indigenous ironwood and woven thatch, pioneering community ecotourism.' }}
                    </p>
                </div>
            </div>

            <!-- 2019 -->
            <div class="relative pl-6 md:pl-10">
                <div class="hidden md:block absolute -left-28 top-0.5 w-20 text-right text-xs font-bold text-[#527B78] tracking-wider">2019</div>
                <div class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-[#153D46]"></div>
                <div class="bg-[#FAF8F5] p-6 border border-[#D7C7A5]/50 space-y-2">
                    <span class="inline-block md:hidden text-[10px] font-bold text-[#527B78]">2019</span>
                    <h4 class="font-editorial text-base font-semibold text-[#153D46] uppercase tracking-wide">
                        {{ $lang == 'id' ? 'Deklarasi Sasi Laut & Lahirnya Gerakan APERA' : 'Sasi Laut Declaration & APERA Youth Foundation' }}
                    </h4>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed">
                        {{ $lang == 'id'
                            ? 'Ritual adat Sasi Laut resmi disahkan oleh para tetua adat Batanta. Gerakan Anak Pesisir Raja Ampat (APERA) mulai aktif memberikan edukasi bahari kepada anak pulau.'
                            : 'Customary Sasi Laut was formally consecrated, establishing permanent no-take zones. The APERA youth movement was launched to provide free marine conservation education.' }}
                    </p>
                </div>
            </div>

            <!-- 2022 -->
            <div class="relative pl-6 md:pl-10">
                <div class="hidden md:block absolute -left-28 top-0.5 w-20 text-right text-xs font-bold text-[#527B78] tracking-wider">2022</div>
                <div class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-[#153D46]"></div>
                <div class="bg-[#FAF8F5] p-6 border border-[#D7C7A5]/50 space-y-2">
                    <span class="inline-block md:hidden text-[10px] font-bold text-[#527B78]">2022</span>
                    <h4 class="font-editorial text-base font-semibold text-[#153D46] uppercase tracking-wide">
                        {{ $lang == 'id' ? 'Restorasi Rangka Spider Frame & Sertifikasi Selam' : 'Spider Frame Reef Restoration & Divemaster Credentials' }}
                    </h4>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed">
                        {{ $lang == 'id'
                            ? 'Pemasangan rangka laba-laba heksagonal baja berlapis kalsium untuk transplantasi karang. Pemuda pulau menyelesaikan sertifikasi divemaster internasional.'
                            : 'Deploying calcium-coated steel spider frames for coral propagation. Local island guides earned professional dive credentials to lead guests safely.' }}
                    </p>
                </div>
            </div>

            <!-- Present -->
            <div class="relative pl-6 md:pl-10">
                <div class="hidden md:block absolute -left-28 top-0.5 w-20 text-right text-xs font-bold text-[#153D46] tracking-wider">PRESENT</div>
                <div class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-emerald-600"></div>
                <div class="bg-[#FAF8F5] p-6 border-l-2 border-l-[#153D46] border-t border-r border-b border-[#D7C7A5]/50 space-y-2">
                    <span class="inline-block md:hidden text-[10px] font-bold text-[#153D46]">PRESENT</span>
                    <h4 class="font-editorial text-base font-semibold text-[#153D46] uppercase tracking-wide">
                        {{ $lang == 'id' ? 'APERA × Dayan Dive: Menghubungkan Wisata & Konservasi Nyata' : 'APERA × Dayan Dive: Where the Ocean Connects Us' }}
                    </h4>
                    <p class="text-xs text-[#252B29]/75 leading-relaxed">
                        {{ $lang == 'id'
                            ? 'Menyatukan keramahan homestay pulau yang hangat, penjagaan suaka karang ulayat, dan masa depan anak-anak pesisir Raja Ampat dalam satu rumah yang ramah.'
                            : 'An authentic boutique eco-hospitality model where travel, indigenous culture, and marine protection meet harmoniously to welcome global travelers.' }}
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- 6. Closing Call to Action: Connect with Our Guardians -->
<section class="py-20 lg:py-28 bg-[#153D46] text-white text-center">
    <div class="max-w-4xl mx-auto px-6 space-y-6">
        <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-[#D7C7A5] block">
            {{ $lang == 'id' ? 'KUNJUNGAN & KEMITRAAN' : 'VISIT & COLLABORATE' }}
        </span>
        
        <h2 class="font-editorial text-3xl sm:text-5xl uppercase tracking-wide font-normal leading-tight">
            {{ $lang == 'id' ? 'Jadilah Bagian dari Cerita Konservasi Kami' : 'Be Part of Our Living Conservation Story' }}
        </h2>
        
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal">
            {{ $lang == 'id'
                ? 'Kami menyambut pelancong yang peduli lingkungan, penyelam beretika, peneliti, dan mitra konservasi dari seluruh dunia. Hubungi tim kami langsung untuk mendiskusikan rencana kunjungan atau kemitraan.'
                : 'We welcome conscious travelers, ethical divers, researchers, and conservation partners from around the world. Connect with our island team directly on WhatsApp to plan your journey.' }}
        </p>

        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a 
                href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to inquire about visiting and supporting your conservation work.') }}" 
                target="_blank"
                class="btn-apera-white w-full sm:w-auto"
            >
                <i class="fa-brands fa-whatsapp mr-1 text-emerald-600"></i>
                {{ $lang == 'id' ? 'Hubungi Tim Penjaga via WhatsApp' : 'Inquire via WhatsApp' }}
            </a>
            <a 
                href="{{ route('resorts') }}" 
                class="btn-apera-outline w-full sm:w-auto"
            >
                {{ $lang == 'id' ? 'Lihat Pilihan Penginapan' : 'View Resorts & Cottages' }}
            </a>
        </div>
    </div>
</section>
@endsection

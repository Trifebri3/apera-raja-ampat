@extends('layouts.public')

@section('title', session('locale', 'id') == 'en' ? 'Stay & Experiences - Dayan Dive Homestay Raja Ampat' : 'Pondok & Paket Pengalaman - Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'id') == 'en' ? 'Explore authentic overwater cottages and guided diving packages in Raja Ampat Dampier Strait. Snorkeling, island hopping, and coral reef conservation with indigenous dive guides.' : 'Pondok atas air autentik dan paket menyelam berpandu di Selat Dampier Raja Ampat. Snorkeling, jelajah pulau karst, dan konservasi terumbu karang bersama pemandu lokal.')

@section('content')
@php
    $lang = session('locale', 'id');
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;
@endphp

<!-- 1. Header Banner with Rich Photographic Background -->
<section class="relative py-28 lg:py-36 bg-[#153D46] text-white overflow-hidden border-b border-[#0F2C33]">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 transition-transform duration-1000" style="background-image: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1920&q=80');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-[#153D46]/40 to-black/60"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center space-y-5">
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase text-[#D7C7A5]">
            <span>PULAU DAYAN</span> &bull; 
            <span>SELAT DAMPIER</span> &bull; 
            <span class="text-emerald-400">APERA &times; DAYAN DIVE</span>
        </div>
        
        <h1 class="font-editorial text-4xl sm:text-6xl font-normal tracking-wide uppercase leading-tight text-white drop-shadow-md">
            {{ $lang == 'en' ? 'ISLAND STAY & EXPERIENCES' : 'PONDOK PENGINAPAN & PENGALAMAN' }}
        </h1>
        
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'en'
                ? 'Unhurried island hospitality amidst the world-record marine biodiversity of Raja Ampat. Handcrafted wooden cottages, direct house reef access, and authentic marine expeditions.'
                : 'Keramahan pulau yang tenang di tengah episentrum keanekaragaman hayati laut terkaya di dunia. Pondok kayu tradisional, akses langsung ke terumbu karang, dan ekspedisi bahari autentik.' }}
        </p>

        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a 
                href="#accommodation" 
                class="btn-apera-white w-full sm:w-auto"
            >
                {{ $lang == 'en' ? 'VIEW COTTAGES' : 'PONDOK HOMESTAY' }}
            </a>
            <a 
                href="#booking-section" 
                class="btn-apera-outline w-full sm:w-auto"
            >
                {{ $lang == 'en' ? 'BOOK AN EXPERIENCE' : 'RESERVASI SEKARANG' }}
            </a>
        </div>
    </div>
</section>

<!-- 2. Main Content Container -->
<div class="max-w-7xl mx-auto px-6 py-16 space-y-20 text-slate-800">
    
    <!-- Success Notification Modal if Booking Completed -->
    @if(session('booking_success'))
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 animate-fade-in">
        <div class="max-w-md w-full p-8 bg-white border border-slate-200 shadow-2xl space-y-4 text-center">
            
            <div class="h-12 w-12 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center text-xl mx-auto">
                <i class="fa-solid fa-check"></i>
            </div>
            
            <div class="space-y-1">
                <h3 class="font-editorial text-xl text-[#0A192F] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Reservation Request Received' : 'Permintaan Reservasi Diterima' }}
                </h3>
                <p class="text-xs text-slate-500">
                    {{ $lang == 'en'
                        ? 'Your reservation inquiry has been recorded. Finalize details and confirm dates directly with our team on WhatsApp.'
                        : 'Detail pemesanan Anda telah tercatat. Silakan lanjutkan konfirmasi jadwal bersama tim pengelola kami di WhatsApp.' }}
                </p>
            </div>

            <div class="bg-[#FAF8F5] border border-slate-200 p-4 text-left space-y-1.5 text-xs">
                <div class="flex justify-between"><span class="text-slate-500">Booking Code:</span> <span class="font-mono font-bold text-[#0A192F]">{{ session('booking_code') }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Total Rate:</span> <span class="font-bold text-[#0A192F]">{{ session('total_price') }}</span></div>
            </div>

            <div class="pt-2 flex flex-col gap-2">
                <a 
                    href="{{ session('whatsapp_url') }}" 
                    target="_blank" 
                    class="btn-editorial-dark w-full py-3 text-center"
                >
                    <i class="fa-brands fa-whatsapp text-emerald-400 mr-2"></i> Confirm on WhatsApp
                </a>
                <a href="{{ route('experiences') }}" class="text-[10px] font-bold text-slate-400 hover:text-slate-600 uppercase tracking-widest pt-1">
                    Close Notice
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- 3. Island Accommodation Showcase (Split Panels) -->
    <div id="accommodation" class="space-y-10">
        <div class="text-center space-y-2 max-w-2xl mx-auto">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-slate-400 block">
                {{ $lang == 'en' ? 'Island Accommodation' : 'Pondok Penginapan' }}
            </span>
            <h2 class="font-editorial text-2xl sm:text-4xl text-[#0A192F] uppercase tracking-wide font-medium">
                {{ $lang == 'en' ? 'Stay in Touch with Nature' : 'Menginap Dekat dengan Alam' }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                {{ $lang == 'en'
                    ? 'Built with sustainably sourced Papuan timber and natural thatch roofing. Peaceful, breezy, and steps from the house reef.'
                    : 'Dibangun secara tradisional oleh warga lokal dengan kayu ulin Papua dan atap rumbia. Tenang, sejuk dengan semilir angin laut, dan tepat di tepi terumbu karang.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Overwater Cottage -->
            <div class="bg-white border border-slate-200 overflow-hidden flex flex-col justify-between">
                <div class="h-80 relative overflow-hidden bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1000&q=80" 
                        alt="Dayan Overwater Cottage" 
                        class="w-full h-full object-cover"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-end pb-6 px-6 text-center text-white">
                        <h3 class="font-editorial text-2xl tracking-widest uppercase font-medium drop-shadow">
                            DAYAN OVERWATER COTTAGE
                        </h3>
                        <div class="mt-3">
                            <span class="btn-pill-sage">OVERWATER BUNGALOW</span>
                        </div>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $lang == 'en'
                            ? 'Built directly on stilts over the crystal turquoise waters of Dayan House Reef. Features a private wooden veranda, direct stairs into the coral lagoon for snorkeling, natural ocean cross-ventilation, solar electricity, and fresh water.'
                            : 'Didirikan tepat di atas perairan karang jernih Pulau Dayan. Memiliki teras kayu pribadi dengan tangga langsung ke laut untuk snorkeling, sirkulasi angin laut alami, listrik tenaga surya, dan air bersih murni.' }}
                    </p>
                    <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-100 text-[11px] text-slate-500 font-medium text-center">
                        <div><i class="fa-solid fa-users text-[#3B7A7A] block mb-1"></i> 2–3 Guests</div>
                        <div><i class="fa-solid fa-solar-panel text-[#3B7A7A] block mb-1"></i> Solar Power</div>
                        <div><i class="fa-solid fa-water text-[#3B7A7A] block mb-1"></i> Reef Access</div>
                    </div>
                </div>
            </div>

            <!-- Beachfront Saung -->
            <div class="bg-white border border-slate-200 overflow-hidden flex flex-col justify-between">
                <div class="h-80 relative overflow-hidden bg-slate-100">
                    <img 
                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1000&q=80" 
                        alt="Beachfront Island Saung" 
                        class="w-full h-full object-cover"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-end pb-6 px-6 text-center text-white">
                        <h3 class="font-editorial text-2xl tracking-widest uppercase font-medium drop-shadow">
                            BEACHFRONT ISLAND SAUNG
                        </h3>
                        <div class="mt-3">
                            <span class="btn-pill-sage">BEACHFRONT COTTAGE</span>
                        </div>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $lang == 'en'
                            ? 'Nestled in the shade of coconut palms right along Dayan’s pristine white sand shore. Wake up to panoramic views across the Dampier Strait and enjoy tranquil tropical sunsets from your private shaded hammock deck.'
                            : 'Terletak di bawah naungan pohon kelapa tepat di pesisir pasir putih Pulau Dayan. Nikmati pemandangan matahari terbenam Selat Dampier dan suasana pulau tropis yang damai dari teras santai berhammock pribadi.' }}
                    </p>
                    <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-100 text-[11px] text-slate-500 font-medium text-center">
                        <div><i class="fa-solid fa-users text-[#3B7A7A] block mb-1"></i> 2–4 Guests</div>
                        <div><i class="fa-solid fa-umbrella-beach text-[#3B7A7A] block mb-1"></i> White Sand</div>
                        <div><i class="fa-solid fa-sun text-[#3B7A7A] block mb-1"></i> Sunset Deck</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3.5 Taste & Nourish: Authentic Island Dining (Matching Papua Diving Style) -->
    <div class="space-y-10 py-6 border-t border-slate-200">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end border-b border-slate-200 pb-6">
            <div class="lg:col-span-5 space-y-1">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                    {{ $lang == 'en' ? 'Dining in Paradise' : 'Kuliner & Citarasa Pulau' }}
                </span>
                <h2 class="font-editorial text-3xl sm:text-4xl text-[#153D46] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Taste & Nourish' : 'Citarasa & Kesegaran Bahari' }}
                </h2>
            </div>
            <div class="lg:col-span-7">
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ $lang == 'en'
                        ? 'Gather around the communal table for family-style breakfast, lunch, and dinner, bringing guests and island hosts together for a relaxed, authentic dining experience. Our menu blends authentic Indonesian classics with fresh local flavors, crafted from fresh catch of the day and locally harvested ingredients. Because great dives start with a nourishing, balanced meal.'
                        : 'Berkumpul bersama di meja kayu saung untuk sarapan, makan siang, dan santap malam bersama warga pulau. Menu kami memadukan masakan rumahan autentik Indonesia dan citarasa khas Papua, diolah segar dari hasil tangkapan nelayan lokal yang ramah lingkungan dan hasil kebun warga. Karena petualangan menyelam yang hebat dimulai dari hidangan yang sehat dan bergizi.' }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Indonesian Flavors -->
            <div class="bg-[#FAF8F5] border border-slate-200 overflow-hidden group">
                <div class="h-56 overflow-hidden relative">
                    <img 
                        src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80" 
                        alt="Indonesian Flavors" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    >
                </div>
                <div class="p-5 space-y-2">
                    <h3 class="font-editorial text-base text-[#153D46] font-semibold tracking-wide uppercase">
                        {{ $lang == 'en' ? 'Indonesian & Papuan Flavors' : 'Citarasa Nusantara & Papua' }}
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $lang == 'en'
                            ? 'Fresh yellow-soup reef fish (ikan kuah kuning), tangy sambal colo-colo, sautéed water spinach, and fragrant local island spices.'
                            : 'Ikan kuah kuning rempah kunyit segar, sambal colo-colo khas Maluku-Papua, tumis kangkung bunga pepaya, dan nasi hangat pulen.' }}
                    </p>
                </div>
            </div>

            <!-- Tropically Fresh -->
            <div class="bg-[#FAF8F5] border border-slate-200 overflow-hidden group">
                <div class="h-56 overflow-hidden relative">
                    <img 
                        src="https://images.unsplash.com/photo-1619566636858-adf3ef46400b?auto=format&fit=crop&w=800&q=80" 
                        alt="Tropically Fresh" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    >
                </div>
                <div class="p-5 space-y-2">
                    <h3 class="font-editorial text-base text-[#153D46] font-semibold tracking-wide uppercase">
                        {{ $lang == 'en' ? 'Tropically Fresh' : 'Kesegaran Tropis Alami' }}
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $lang == 'en'
                            ? 'Hand-plucked young coconuts, sweet island bananas, organic papayas, and freshly prepared seasonal fruit platters.'
                            : 'Kelapa muda segar petik langsung dari pohon, pisang raja manis, pepaya matang pohon Batanta, dan semangka segar pelepas dahaga.' }}
                    </p>
                </div>
            </div>

            <!-- Something Sweet -->
            <div class="bg-[#FAF8F5] border border-slate-200 overflow-hidden group">
                <div class="h-56 overflow-hidden relative">
                    <img 
                        src="https://images.unsplash.com/photo-1579954115545-a95591f28bfc?auto=format&fit=crop&w=800&q=80" 
                        alt="Something Sweet" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    >
                </div>
                <div class="p-5 space-y-2">
                    <h3 class="font-editorial text-base text-[#153D46] font-semibold tracking-wide uppercase">
                        {{ $lang == 'en' ? 'Warm Brews & Sweet Treats' : 'Seduhan Hangat & Camilan Senja' }}
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $lang == 'en'
                            ? 'Locally roasted Papuan Arabica coffee, lemongrass herbal infusions, traditional grilled sago cakes, and crispy island plantain fritters.'
                            : 'Kopi hitam seduh Arabika pegunungan Papua, seduhan teh serai jahe hangat, pisang goreng kelapa renyah, dan kue sagu bakar.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Available Experiences & Packages -->
    <div class="space-y-10">
        <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4 border-b border-slate-200 pb-5">
            <div class="space-y-1">
                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-slate-400 block">
                    {{ $lang == 'en' ? 'Guided Expeditions' : 'Paket Aktivitas' }}
                </span>
                <h2 class="font-editorial text-2xl sm:text-3xl text-[#0A192F] uppercase tracking-wide font-medium">
                    {{ $lang == 'en' ? 'Diving, Snorkeling & Island Exploration' : 'Penyelaman, Snorkeling & Jelajah Kepulauan' }}
                </h2>
            </div>
            <p class="text-xs text-slate-500 max-w-sm">
                {{ $lang == 'en' ? 'All activities are guided by certified indigenous divemasters.' : 'Seluruh kegiatan dipandu langsung oleh divemaster lokal bersertifikasi.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($experiences as $experience)
            <div class="bg-[#FAF8F5] border border-slate-200 overflow-hidden flex flex-col sm:flex-row group">
                <div class="w-full sm:w-56 shrink-0 relative bg-slate-200 min-h-[200px]">
                    <img 
                        src="{{ $experience->image ? (str_starts_with($experience->image, 'http') ? $experience->image : asset('storage/' . $experience->image)) : 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=600&q=80' }}" 
                        alt="{{ $experience->title }}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    >
                    <div class="absolute top-3 left-3 bg-[#0A192F] text-white px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wider">
                        {{ $experience->category }}
                    </div>
                </div>

                <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-regular fa-clock text-[#3B7A7A]"></i> {{ $experience->duration }}
                        </div>

                        <h3 class="font-editorial text-lg text-[#0A192F] uppercase tracking-wide font-medium leading-snug">
                            {{ $experience->title }}
                        </h3>

                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                            {{ $experience->description }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-200 mt-auto">
                        <div>
                            <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider block">RATE / PERSON</span>
                            <div class="font-editorial text-base text-[#0A192F] font-bold">Rp {{ number_format($experience->price, 0, ',', '.') }}</div>
                        </div>
                        
                        <button 
                            type="button" 
                            onclick="preSelectExperience({{ $experience->id }}, '{{ addslashes($experience->title) }}')" 
                            class="btn-editorial-dark text-[10px] py-2 px-4 cursor-pointer"
                        >
                            Select & Book
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- 5. Booking Inquiry Form (Clean & Direct) -->
    <div id="booking-section" class="max-w-2xl mx-auto p-8 sm:p-10 bg-[#FAF8F5] border border-slate-200 space-y-6">
        <div class="text-center space-y-2">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-slate-400 block">
                {{ $lang == 'en' ? 'Direct Booking Inquiry' : 'Formulir Reservasi' }}
            </span>
            <h3 class="font-editorial text-2xl sm:text-3xl text-[#0A192F] uppercase tracking-wide font-medium">
                {{ $lang == 'en' ? 'Reserve Your Experience' : 'Rencanakan Kunjungan Anda' }}
            </h3>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                {{ $lang == 'en'
                    ? 'Submit your inquiry below to verify cottage availability and coordinate with our management team on WhatsApp.'
                    : 'Kirimkan rincian kunjungan Anda untuk memeriksa ketersediaan pondok dan koordinasi langsung bersama tim pengelola kami via WhatsApp.' }}
            </p>
        </div>

        <form action="{{ route('booking.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="text-[10px] font-bold text-slate-700 uppercase tracking-wider block mb-1">
                    {{ $lang == 'en' ? 'Selected Package / Experience' : 'Pilih Paket Pengalaman / Akomodasi' }}
                </label>
                <select name="experience_id" id="booking_experience_id" required class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded text-xs text-slate-800 focus:outline-none focus:border-[#0A192F] font-medium">
                    <option value="">-- {{ $lang == 'en' ? 'Select an Experience' : 'Pilih Paket' }} --</option>
                    @foreach($experiences as $experience)
                        <option value="{{ $experience->id }}" {{ old('experience_id') == $experience->id ? 'selected' : '' }}>
                            {{ $experience->title }} — (Rp {{ number_format($experience->price, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
                @error('experience_id') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-bold text-slate-700 uppercase tracking-wider block mb-1">
                        {{ $lang == 'en' ? 'Full Name' : 'Nama Lengkap' }}
                    </label>
                    <input type="text" name="guest_name" value="{{ old('guest_name') }}" required placeholder="e.g. John Doe" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded text-xs text-slate-800 focus:outline-none focus:border-[#0A192F]">
                    @error('guest_name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="text-[10px] font-bold text-slate-700 uppercase tracking-wider block mb-1">
                        {{ $lang == 'en' ? 'Email Address' : 'Alamat Email' }}
                    </label>
                    <input type="email" name="guest_email" value="{{ old('guest_email') }}" required placeholder="john@example.com" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded text-xs text-slate-800 focus:outline-none focus:border-[#0A192F]">
                    @error('guest_email') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-bold text-slate-700 uppercase tracking-wider block mb-1">
                        {{ $lang == 'en' ? 'WhatsApp Number' : 'Nomor WhatsApp' }}
                    </label>
                    <input type="text" name="guest_phone" value="{{ old('guest_phone') }}" required placeholder="+62 812-xxxx-xxxx" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded text-xs text-slate-800 focus:outline-none focus:border-[#0A192F]">
                    @error('guest_phone') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-[10px] font-bold text-slate-700 uppercase tracking-wider block mb-1">
                        {{ $lang == 'en' ? 'Expected Arrival Date' : 'Rencana Tanggal Tiba' }}
                    </label>
                    <input type="date" name="booking_date" value="{{ old('booking_date') }}" required class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded text-xs text-slate-800 focus:outline-none focus:border-[#0A192F]">
                    @error('booking_date') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="text-[10px] font-bold text-slate-700 uppercase tracking-wider block mb-1">
                    {{ $lang == 'en' ? 'Number of Guests' : 'Jumlah Tamu' }}
                </label>
                <select name="participants" required class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded text-xs text-slate-800 focus:outline-none focus:border-[#0A192F]">
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ old('participants') == $i ? 'selected' : '' }}>{{ $i }} {{ $lang == 'en' ? 'Guest(s)' : 'Tamu' }}</option>
                    @endfor
                </select>
                @error('participants') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="pt-3">
                <button type="submit" class="btn-editorial-dark w-full py-4 text-xs font-bold uppercase tracking-wider cursor-pointer">
                    {{ $lang == 'en' ? 'Submit Inquiry & Connect via WhatsApp' : 'Kirim Reservasi & Konfirmasi via WhatsApp' }}
                </button>
            </div>
            
            <p class="text-[10px] text-center text-slate-400 pt-1">
                {{ $lang == 'en' ? 'Direct communication with Dayan local team. No hidden fees.' : 'Komunikasi langsung bersama tim lokal Dayan Dive Homestay. Tanpa biaya tersembunyi.' }}
            </p>
        </form>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function preSelectExperience(id, title) {
        const select = document.getElementById('booking_experience_id');
        if (select) {
            select.value = id;
        }

        const formSec = document.getElementById('booking-section');
        if (formSec) {
            formSec.scrollIntoView({ behavior: 'smooth' });
        }
    }
</script>
@endsection

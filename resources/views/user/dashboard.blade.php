@extends('layouts.user')

@section('title', session('locale', 'id') == 'en' ? 'Carbon Offset Dashboard - Dayan Dive' : 'Dashboard Carbon Offset & Gamifikasi - Dayan Dive Homestay')

@section('content')
@php
    $lang = session('locale', 'id');
@endphp
<div class="max-w-7xl mx-auto px-6 py-10 space-y-8 text-deep-sea">
    
    <!-- Top banner with Profile & Logout -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border-b border-slate-200 pb-6">
        <div>
            <span class="text-xs font-bold text-cyan-bright uppercase tracking-widest">
                {{ $lang == 'en' ? 'Dayan Dive Homestay Traveler Portal' : 'Portal Wisatawan Dayan Dive Homestay' }}
            </span>
            <h2 class="text-2xl md:text-3xl font-extrabold text-deep-sea mt-1 tracking-tight">
                {{ $lang == 'en' ? 'Welcome Back,' : 'Selamat Datang Kembali,' }} {{ $traveler['name'] }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                {{ $lang == 'en' ? 'Logged in as' : 'Masuk sebagai' }} <span class="font-bold text-slate-700">{{ $traveler['email'] }}</span>
                @if(isset($traveler['booking_code']))
                    | {{ $lang == 'en' ? 'Booking Code:' : 'Kode Booking:' }} <span class="font-bold text-slate-700">{{ $traveler['booking_code'] }}</span>
                @endif
            </p>
        </div>

        <a href="{{ route('traveler.logout') }}" class="px-3.5 py-1.5 border border-slate-250 hover:border-slate-400 text-slate-600 hover:text-deep-sea rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm bg-white">
            <i class="fa-solid fa-right-from-bracket"></i> {{ $lang == 'en' ? 'Logout' : 'Keluar Sesi' }}
        </a>
    </div>

    @if(session('auth_success'))
    <div class="bg-emerald-50 border border-emerald-250 text-emerald-800 p-4 rounded-xl text-xs flex items-center gap-2 max-w-xl mx-auto">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('auth_success') }}</span>
    </div>
    @endif

    <!-- Main Content layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Interactive Carbon Calculator -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Travel Carbon Calculator -->
            <div class="glass-panel p-6 md:p-8 rounded-2xl border border-slate-200 bg-white shadow-sm space-y-6">
                <h3 class="text-xs font-extrabold text-deep-sea uppercase tracking-wider flex items-center gap-1.5 border-b border-slate-100 pb-2">
                    <i class="fa-solid fa-calculator text-cyan-bright"></i> Travel Carbon Calculator
                </h3>

                <!-- Sliders -->
                <div class="space-y-4">
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-500 uppercase text-[10px]">{{ $lang == 'en' ? 'Flight Hours (Round Trip)' : 'Durasi Penerbangan Udara (PP)' }}</span>
                            <span id="label-flights" class="font-bold text-deep-sea bg-slate-50 border border-slate-250 px-2 py-0.5 rounded text-[10px]">0 hours</span>
                        </div>
                        <input type="range" id="input-flights" min="0" max="40" value="0" class="w-full h-1.5 bg-slate-100 rounded-lg appearance-none cursor-pointer">
                    </div>

                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-500 uppercase text-[10px]">{{ $lang == 'en' ? 'Boat Cruising Hours' : 'Durasi Pelayaran Laut' }}</span>
                            <span id="label-boats" class="font-bold text-deep-sea bg-slate-50 border border-slate-250 px-2 py-0.5 rounded text-[10px]">0 hours</span>
                        </div>
                        <input type="range" id="input-boats" min="0" max="24" value="0" class="w-full h-1.5 bg-slate-100 rounded-lg appearance-none cursor-pointer">
                    </div>
                </div>

                <!-- Visual Footprint Summary Widget -->
                <div class="bg-slate-50 rounded-xl p-5 border border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-4 text-center text-xs">
                    <div class="space-y-1">
                        <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider block">{{ $lang == 'en' ? 'Flight Emissions' : 'Emisi Penerbangan' }}</span>
                        <div id="out-flight-co2" class="text-base font-bold text-deep-sea">0 kg CO2</div>
                    </div>
                    <div class="space-y-1 border-y sm:border-y-0 sm:border-x border-slate-200 py-3 sm:py-0">
                        <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider block">{{ $lang == 'en' ? 'Boat Emissions' : 'Emisi Pelayaran' }}</span>
                        <div id="out-boat-co2" class="text-base font-bold text-deep-sea">0 kg CO2</div>
                    </div>
                    <div class="space-y-1">
                        <span class="text-[9px] text-cyan-bright font-bold uppercase tracking-wider block">{{ $lang == 'en' ? 'Total Footprint' : 'Total Jejak Karbon' }}</span>
                        <div id="out-total-co2" class="text-lg font-black text-slate-800">0 kg CO2e</div>
                    </div>
                </div>

                <!-- Mitigation Recommendation -->
                <div class="bg-emerald-50/50 border border-emerald-200 p-4 rounded-xl flex items-center gap-3">
                    <div class="h-10 w-10 rounded-lg bg-white border border-emerald-100 text-emerald-600 flex items-center justify-center text-lg shrink-0"><i class="fa-solid fa-tree"></i></div>
                    <div class="text-[11px]">
                        <h5 class="font-bold text-deep-sea leading-none uppercase tracking-wide">{{ $lang == 'en' ? 'Carbon Compensation Target' : 'Target Kompensasi Mangrove' }}</h5>
                        <p class="text-slate-500 leading-relaxed mt-1">
                            {{ $lang == 'en' ? 'Sponsor' : 'Anda direkomendasikan menanam' }} <span id="out-mangroves-needed" class="font-bold text-emerald-600 underline">0 trees</span> {{ $lang == 'en' ? 'mangrove saplings to balance emissions.' : 'bibit mangrove untuk menetralisir total emisi.' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Booking list section -->
            <div class="glass-panel p-6 rounded-2xl border border-slate-200 bg-white shadow-sm space-y-4">
                <h3 class="text-xs font-extrabold text-deep-sea uppercase tracking-wider flex items-center gap-1.5 border-b border-slate-100 pb-2">
                    <i class="fa-solid fa-clipboard-list text-cyan-bright"></i> {{ $lang == 'en' ? 'Your Eco-Tour Bookings' : 'Daftar Pemesanan Ekowisata Anda' }}
                </h3>

                @if($bookings->isEmpty())
                <div class="text-center py-6 text-slate-400 space-y-2">
                    <i class="fa-solid fa-calendar-xmark text-lg"></i>
                    <p class="text-[11px]">{{ $lang == 'en' ? 'No bookings found under this email.' : 'Belum ada riwayat booking terdaftar untuk email ini.' }}</p>
                    <a href="{{ route('experiences') }}" class="inline-block text-[10px] font-bold text-cyan-bright hover:underline uppercase tracking-wider">
                        {{ $lang == 'en' ? 'Book a tour package now' : 'Pesan paket ekowisata sekarang' }}
                    </a>
                </div>
                @else
                <div class="space-y-3">
                    @foreach($bookings as $booking)
                    <div class="border border-slate-100 rounded-xl p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 text-xs bg-slate-50/50 hover:bg-slate-50 transition-colors">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-extrabold text-deep-sea">{{ $booking->experience->title ?? 'Ecotourism Activity' }}</span>
                                <span class="px-2 py-0.5 rounded text-[8px] font-bold uppercase tracking-wider bg-white border border-slate-200 text-slate-550">{{ $booking->experience->category ?? 'Activity' }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-[10px] text-slate-400 font-medium mt-1">
                                <span>Code: <span class="font-bold text-slate-600">#DB-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span></span>
                                <span>Date: <span class="font-bold text-slate-600">{{ date('d M Y', strtotime($booking->booking_date)) }}</span></span>
                                <span>Guests: <span class="font-bold text-slate-600">{{ $booking->participants }}</span></span>
                            </div>
                            <div class="flex items-center gap-2 mt-2">
                                @if($booking->certificate_status === 'approved')
                                    <span class="px-2 py-0.5 rounded text-[8px] font-extrabold uppercase tracking-wider bg-emerald-50 border border-emerald-250 text-emerald-800 flex items-center gap-1">
                                        <i class="fa-solid fa-stamp text-[9px]"></i> {{ $lang == 'en' ? 'Certificate Approved' : 'Piagam Disetujui' }} (Code: {{ $booking->certificate_code }})
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[8px] font-extrabold uppercase tracking-wider bg-amber-50 border border-amber-250 text-amber-800 flex items-center gap-1">
                                        <i class="fa-solid fa-hourglass-half text-[9px]"></i> {{ $lang == 'en' ? 'Pending Admin Approval' : 'Menunggu Persetujuan Admin' }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="text-left sm:text-right shrink-0">
                            <span class="text-[8px] text-slate-400 font-bold uppercase block">{{ $lang == 'en' ? 'Carbon Contributed' : 'Kontribusi Offset' }}</span>
                            <span class="font-bold text-emerald-600"><i class="fa-solid fa-leaf text-[9px] mr-0.5"></i>{{ $booking->carbon_offset_amount }} kg CO2e</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>

        <!-- Right Column: Badge & Certificate system -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Gamification Ranking Badge widget -->
            <div class="glass-panel p-5 rounded-2xl border border-slate-200 bg-white shadow-md space-y-4">
                <h3 class="text-xs font-extrabold text-deep-sea uppercase tracking-wider flex items-center gap-1.5 border-b border-slate-100 pb-2">
                    <i class="fa-solid fa-award text-cyan-bright"></i> {{ $lang == 'en' ? 'Eco Traveler Rank' : 'Peringkat Eco Traveler Anda' }}
                </h3>
                
                <div class="flex items-center gap-3">
                    <div id="badge-icon-box" class="h-12 w-12 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-lg text-cyan-bright shrink-0">
                        <i class="fa-solid fa-seedling"></i>
                    </div>
                    <div>
                        <div id="badge-title" class="text-xs uppercase font-extrabold text-deep-sea leading-tight">{{ $badge }}</div>
                        <p id="badge-desc" class="text-[10px] text-slate-500 mt-1 leading-normal">{{ $badgeDesc }}</p>
                    </div>
                </div>

                <div class="space-y-1.5 pt-1 text-[10px]">
                    <div class="flex justify-between font-bold text-slate-400 uppercase tracking-wider">
                        <span>{{ $lang == 'en' ? 'Total Offset Points' : 'Total Poin Offset' }}</span>
                        <span id="points-display">{{ $offsetPoints }} Poin</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div id="points-progress" class="h-full bg-slate-700" style="width: {{ min(100, $offsetPoints) }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Conservation Challenges (Tantangan Kegiatan) -->
            <div class="glass-panel p-5 rounded-2xl border border-slate-200 bg-white shadow-md space-y-4">
                <h3 class="text-xs font-extrabold text-deep-sea uppercase tracking-wider flex items-center gap-1.5 border-b border-slate-100 pb-2">
                    <i class="fa-solid fa-trophy text-cyan-bright"></i> {{ $lang == 'en' ? 'Conservation Challenges' : 'Tantangan Eko-Konservasi' }}
                </h3>

                <div class="space-y-3.5">
                    
                    <!-- Challenge 1: Mangrove Planter -->
                    <div class="flex items-center justify-between border border-slate-100 p-3 rounded-xl {{ $hasMangroveChallenge ? 'bg-emerald-50/20 border-emerald-100' : 'bg-slate-50/50' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="h-8 w-8 rounded-lg flex items-center justify-center text-xs {{ $hasMangroveChallenge ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                                <i class="fa-solid fa-tree"></i>
                            </div>
                            <div>
                                <h5 class="text-xs font-bold text-deep-sea">{{ $lang == 'en' ? 'Mangrove Planter' : 'Penanam Mangrove' }}</h5>
                                <span class="text-[9px] text-slate-400 block mt-0.5">
                                    {{ $lang == 'en' ? 'Plant a coastal mangrove seedling' : 'Tanam bibit pohon mangrove pesisir' }}
                                </span>
                            </div>
                        </div>
                        @if($hasMangroveChallenge)
                            <span class="px-2 py-0.5 text-[8px] font-bold text-emerald-700 bg-emerald-100/50 border border-emerald-200 rounded uppercase tracking-wider"><i class="fa-solid fa-circle-check mr-0.5"></i> {{ $lang == 'en' ? 'Unlocked' : 'Selesai' }}</span>
                        @else
                            <span class="px-2 py-0.5 text-[8px] font-bold text-slate-400 bg-slate-100 border border-slate-200 rounded uppercase tracking-wider"><i class="fa-solid fa-lock mr-0.5"></i> {{ $lang == 'en' ? 'Locked' : 'Terkunci' }}</span>
                        @endif
                    </div>

                    <!-- Challenge 2: Reef Guardian -->
                    <div class="flex items-center justify-between border border-slate-100 p-3 rounded-xl {{ $hasCoralChallenge ? 'bg-teal-50/20 border-teal-100' : 'bg-slate-50/50' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="h-8 w-8 rounded-lg flex items-center justify-center text-xs {{ $hasCoralChallenge ? 'bg-teal-50 text-teal-600' : 'bg-slate-100 text-slate-400' }}">
                                <i class="fa-solid fa-hand-holding-hand"></i>
                            </div>
                            <div>
                                <h5 class="text-xs font-bold text-deep-sea">{{ $lang == 'en' ? 'Reef Guardian' : 'Pelindung Terumbu Karang' }}</h5>
                                <span class="text-[9px] text-slate-400 block mt-0.5">
                                    {{ $lang == 'en' ? 'Adopt a Coral Spider Frame structure' : 'Adopsi struktur rangka laba-laba karang' }}
                                </span>
                            </div>
                        </div>
                        @if($hasCoralChallenge)
                            <span class="px-2 py-0.5 text-[8px] font-bold text-teal-700 bg-teal-100/50 border border-teal-200 rounded uppercase tracking-wider"><i class="fa-solid fa-circle-check mr-0.5"></i> {{ $lang == 'en' ? 'Unlocked' : 'Selesai' }}</span>
                        @else
                            <span class="px-2 py-0.5 text-[8px] font-bold text-slate-400 bg-slate-100 border border-slate-200 rounded uppercase tracking-wider"><i class="fa-solid fa-lock mr-0.5"></i> {{ $lang == 'en' ? 'Locked' : 'Terkunci' }}</span>
                        @endif
                    </div>

                    <!-- Challenge 3: Ocean Explorer -->
                    <div class="flex items-center justify-between border border-slate-100 p-3 rounded-xl {{ $hasDivingChallenge ? 'bg-sky-50/20 border-sky-100' : 'bg-slate-50/50' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="h-8 w-8 rounded-lg flex items-center justify-center text-xs {{ $hasDivingChallenge ? 'bg-sky-50 text-sky-600' : 'bg-slate-100 text-slate-400' }}">
                                <i class="fa-solid fa-water"></i>
                            </div>
                            <div>
                                <h5 class="text-xs font-bold text-deep-sea">{{ $lang == 'en' ? 'Ocean Explorer' : 'Penjelajah Samudra' }}</h5>
                                <span class="text-[9px] text-slate-400 block mt-0.5">
                                    {{ $lang == 'en' ? 'Dive responsibly in Dayan marine waters' : 'Menyelam ramah lingkungan di perairan Dayan' }}
                                </span>
                            </div>
                        </div>
                        @if($hasDivingChallenge)
                            <span class="px-2 py-0.5 text-[8px] font-bold text-sky-700 bg-sky-100/50 border border-sky-200 rounded uppercase tracking-wider"><i class="fa-solid fa-circle-check mr-0.5"></i> {{ $lang == 'en' ? 'Unlocked' : 'Selesai' }}</span>
                        @else
                            <span class="px-2 py-0.5 text-[8px] font-bold text-slate-400 bg-slate-100 border border-slate-200 rounded uppercase tracking-wider"><i class="fa-solid fa-lock mr-0.5"></i> {{ $lang == 'en' ? 'Locked' : 'Terkunci' }}</span>
                        @endif
                    </div>

                </div>
            </div>

            <!-- Certificate request form (Locked/Unlocked) -->
            <div class="glass-panel p-5 rounded-2xl border border-slate-200 bg-white shadow-md space-y-4">
                <h3 class="text-xs font-extrabold text-deep-sea uppercase tracking-wider flex items-center gap-1.5 border-b border-slate-100 pb-2">
                    <i class="fa-solid fa-file-signature text-cyan-bright"></i> {{ $lang == 'en' ? 'Issue Eco-Traveler Certificate' : 'Terbitkan Sertifikat Eko-Traveler' }}
                </h3>

                @if($canClaimCertificate)
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        {{ $lang == 'en'
                            ? 'Congratulations! Sponsoring rehabilitation reefs or mangroves unlocks your digital landscape certificate verified by community rangers.'
                            : 'Selamat! Partisipasi Anda dalam menanam mangrove atau merehabilitasi karang membuka akses sertifikat penghargaan berlisensi resmi Desa Dayan.' }}
                    </p>

                     <form action="{{ route('certificate.generate') }}" method="POST" target="_blank" class="space-y-3 pt-1">
                        @csrf
                        <div>
                            <label class="text-[9px] font-bold text-slate-400 uppercase">{{ $lang == 'en' ? 'Traveler Full Name' : 'Nama Lengkap Penerima' }}</label>
                            <input type="text" name="traveler_name" value="{{ $traveler['name'] }}" readonly class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-deep-sea focus:outline-none cursor-not-allowed">
                        </div>

                        <div>
                            <label class="text-[9px] font-bold text-slate-400 uppercase">{{ $lang == 'en' ? 'Select Approved Activity' : 'Pilih Kegiatan yang Disetujui' }}</label>
                            <select name="booking_id" required class="w-full mt-1 px-3 py-2 bg-white border border-slate-250 rounded-lg text-xs text-deep-sea focus:outline-none focus:border-cyan-bright">
                                @foreach($approvedBookings as $b)
                                    <option value="{{ $b->id }}">
                                        {{ $b->experience->title }} (Code: {{ $b->certificate_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="w-full py-3 btn-cyan-solid text-white font-bold text-xs uppercase tracking-wider rounded-lg transition-all flex items-center justify-center gap-1.5 shadow">
                            <i class="fa-solid fa-stamp"></i> {{ $lang == 'en' ? 'Print Certificate' : 'Cetak Piagam Penghargaan' }}
                        </button>
                    </form>
                @else
                    <!-- Locked State -->
                    <div class="bg-slate-50/50 border border-slate-200 p-4 rounded-xl text-center space-y-3.5 py-6">
                        <div class="h-10 w-10 bg-slate-100 border border-slate-200 rounded-full flex items-center justify-center text-slate-400 mx-auto">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </div>
                        <div class="space-y-1">
                            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                                {{ $lang == 'en' ? 'Certificate Locked' : 'Sertifikat Terkunci' }}
                            </h4>
                            <p class="text-[10px] text-slate-500 max-w-xs mx-auto leading-relaxed">
                                {{ $lang == 'en'
                                    ? 'Sertifikat ini diberikan secara eksklusif bagi wisatawan yang berkontribusi nyata dalam kegiatan pelestarian alam Dayan. Ikuti salah satu tantangan ekowisata di atas (adopsi karang, tanam mangrove, atau menyelam) untuk membuka piagam penghargaan Anda.'
                                    : 'Piagam ini diberikan eksklusif bagi wisatawan yang berkontribusi nyata dalam perlindungan alam Pulau Dayan. Silakan ikuti tantangan konservasi di atas (adopsi karang, tanam mangrove, atau menyelam) untuk membuka piagam Anda.' }}
                            </p>
                        </div>
                        <a href="{{ route('experiences') }}" class="inline-flex py-2 px-4 bg-slate-700 hover:bg-slate-800 text-white font-bold text-[10px] uppercase tracking-wider rounded-lg transition-all shadow-sm">
                            <i class="fa-solid fa-calendar-check mr-1.5"></i> {{ $lang == 'en' ? 'Book Eco Experience' : 'Ikuti Paket Kegiatan' }}
                        </a>
                    </div>
                @endif
            </div>

        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const flightsInput = document.getElementById('input-flights');
        const boatsInput = document.getElementById('input-boats');

        const flightsLabel = document.getElementById('label-flights');
        const boatsLabel = document.getElementById('label-boats');

        const flightCo2Val = document.getElementById('out-flight-co2');
        const boatCo2Val = document.getElementById('out-boat-co2');
        const totalCo2Val = document.getElementById('out-total-co2');
        const mangrovesVal = document.getElementById('out-mangroves-needed');

        flightsInput.addEventListener('input', updateCalculator);
        boatsInput.addEventListener('input', updateCalculator);

        function updateCalculator() {
            const flightHr = parseInt(flightsInput.value);
            const boatHr = parseInt(boatsInput.value);

            flightsLabel.innerText = `${flightHr} {{ $lang == 'en' ? 'hours' : 'Jam (PP)' }}`;
            boatsLabel.innerText = `${boatHr} {{ $lang == 'en' ? 'hours' : 'Jam' }}`;

            const flightCo2 = flightHr * 90;
            const boatCo2 = boatHr * 30;
            const totalCo2 = flightCo2 + boatCo2;
            const mangroves = Math.ceil(totalCo2 / 100);

            flightCo2Val.innerText = `${flightCo2} kg CO2`;
            boatCo2Val.innerText = `${boatCo2} kg CO2`;
            totalCo2Val.innerText = `${totalCo2} kg CO2e`;
            mangrovesVal.innerText = `${mangroves} {{ $lang == 'en' ? 'trees' : 'pohon' }}`;
        }

        updateCalculator();
    });
</script>
@endsection


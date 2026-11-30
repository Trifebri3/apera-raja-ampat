<!DOCTYPE html>
@php
    $lang = session('locale', 'id');
@endphp
<html lang="{{ $lang }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lang == 'en' ? 'Eco-Traveler Certificate' : 'Sertifikat Eko-Traveler' }} - {{ $name }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Outfit:wght@400;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css'])

    <style>
        body {
            background-color: #F8FAFC;
            font-family: 'Montserrat', sans-serif;
        }
        .cert-title {
            font-family: 'Cinzel', serif;
        }
        .cert-decor {
            border: 6px double #0F172A;
            outline: 2px solid rgba(14, 116, 144, 0.15);
            outline-offset: -12px;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-6 text-slate-800 bg-slate-50 bg-deep-sea-pattern">

    <!-- Top floating print controller bar (hidden on print) -->
    <div class="no-print w-full max-w-3xl flex items-center justify-between mb-6 bg-white border border-slate-200 p-4 rounded-xl shadow-md">
        <a href="{{ route('dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-deep-sea flex items-center gap-1.5 transition-colors">
            <i class="fa-solid fa-arrow-left text-slate-600"></i> {{ $lang == 'en' ? 'Back to Dashboard' : 'Kembali ke Dashboard' }}
        </a>
        
        <button onclick="window.print()" class="px-5 py-2.5 btn-cyan-solid text-white font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow flex items-center gap-1.5">
            <i class="fa-solid fa-print"></i> {{ $lang == 'en' ? 'Print / Save PDF' : 'Cetak / Simpan PDF' }}
        </button>
    </div>

    <!-- Printable Certificate frame container -->
    <div id="printable-certificate" class="w-full max-w-3xl aspect-[1.414/1] bg-white p-8 md:p-10 rounded-2xl shadow-lg relative overflow-hidden cert-decor flex flex-col justify-between text-slate-700">
        
        <!-- Watermark -->
        <div class="absolute inset-0 opacity-[0.015] pointer-events-none bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=600&q=80'); background-size: cover;"></div>
        <div class="absolute -top-32 -left-32 w-64 h-64 bg-cyan-glow/5 rounded-full blur-3xl"></div>

        <!-- Upper Banner: Logo & Affiliation -->
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 relative z-10">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo.png') }}" alt="Dayan Dive Logo" class="h-8 w-8 object-contain">
                <div class="text-left">
                    <h5 class="text-xs font-bold tracking-widest text-[#07172E] leading-none">DAYAN DIVE RESORT</h5>
                    <span class="text-[7px] font-bold text-[#C5A880] uppercase tracking-wider">MARINE SANCTUARY & SOCIOPRENEUR</span>
                </div>
            </div>
            
            <div class="text-right">
                <span class="text-[7px] font-bold uppercase tracking-wider text-slate-400">{{ $lang == 'en' ? 'Certificate ID' : 'Nomor Sertifikat' }}</span>
                <div class="text-[9px] font-bold text-[#07172E] leading-none mt-0.5">{{ $certCode }}</div>
            </div>
        </div>

        <!-- Central Credential Panel -->
        <div class="text-center my-auto space-y-3 relative z-10 py-3">
            <span class="text-[10px] uppercase tracking-widest font-bold text-slate-500">
                {{ $lang == 'en' ? 'ECOSYSTEM MONITORING CERTIFICATE' : 'Piagam Penghargaan Lingkungan' }}
            </span>
            
            <h2 class="cert-title text-xl md:text-3xl font-extrabold text-deep-sea tracking-wide">ECO TRAVELER CERTIFICATE</h2>
            
            <div class="py-1">
                <span class="text-[9px] text-slate-400 italic">
                    {{ $lang == 'en' ? 'This certificate of appreciation is proudly awarded to:' : 'Diberikan dengan penuh kehormatan kepada:' }}
                </span>
                <div class="text-lg md:text-2xl font-extrabold text-deep-sea underline decoration-cyan-bright/35 underline-offset-6 mt-1.5">{{ $name }}</div>
            </div>

            <p class="text-[10px] md:text-xs text-slate-500 max-w-lg mx-auto leading-relaxed">
                {{ $lang == 'en'
                    ? 'For active participation in the preservation of Dayan Island coral reefs and coastal ecosystems through the program'
                    : 'Atas kontribusi aktif dalam upaya perlindungan lingkungan hidup dan ekosistem laut Pulau Dayan, Raja Ampat melalui program' }}
                <span class="font-bold text-deep-sea">{{ $contribution ?? ($lang == 'en' ? 'Mangrove Planting & Reef Conservation' : 'Penanaman Mangrove & Konservasi Terumbu Karang') }}</span>.
                {{ $lang == 'en' ? 'Sponsorship offsets travel emissions by absorbing:' : 'Upaya ini berkontribusi menyerap emisi karbon sebesar:' }}
            </p>

            <div class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-slate-50 border border-slate-200 rounded text-deep-sea font-bold text-xs md:text-sm">
                <i class="fa-solid fa-leaf text-emerald-500 text-[10px]"></i> {{ $offset }} kg CO2e Carbon Absorbed
            </div>
        </div>

        <!-- Lower Banner: Signatures & QR Code -->
        <div class="flex items-end justify-between pt-3 border-t border-slate-100 relative z-10 text-[9px] text-slate-400">
            
            <!-- Local Tribe Signatures -->
            <div class="space-y-6 text-left">
                <div>
                    <div class="font-bold text-slate-700 leading-none">Yohanis Dayan</div>
                    <div class="text-[8px] text-slate-400 mt-0.5">{{ $lang == 'en' ? 'Dayan Adat Elder' : 'Kepala Adat Pulau Dayan' }}</div>
                </div>
            </div>

            <!-- Verification QR Code -->
            <div class="flex items-center gap-2 bg-slate-50 p-1.5 rounded border border-slate-250">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=50x50&data={{ urlencode(url('/verify/' . $certCode)) }}" alt="Verification QR Code" class="h-9 w-9 border border-slate-200 bg-white">
                <div class="text-left leading-tight text-[8px]">
                    <span class="text-slate-400 block uppercase font-bold tracking-wider">{{ $lang == 'en' ? 'Status' : 'Status Dokumen' }}</span>
                    <span class="text-emerald-600 font-bold"><i class="fa-solid fa-circle-check text-[7px]"></i> {{ $lang == 'en' ? 'VERIFIED' : 'TERVERIFIKASI' }}</span>
                </div>
            </div>

            <!-- Dayan Dive Homestay Authority Signature -->
            <div class="space-y-6 text-right">
                <div>
                    <div class="font-bold text-slate-700 leading-none">Marcelo Rumbekwan</div>
                    <div class="text-[8px] text-slate-400 mt-0.5">{{ $lang == 'en' ? 'Dayan Dive Homestay Coordinator' : 'Koordinator Konservasi Dayan Dive Homestay' }}</div>
                </div>
            </div>

        </div>

    </div>

</body>
</html>


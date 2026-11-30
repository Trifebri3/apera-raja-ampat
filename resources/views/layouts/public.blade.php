@php
    $lang = session('locale', 'en'); // English primary as requested, with ID support
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <!-- Primary Page Title -->
    <title>@yield('title', 'APERA × Dayan Dive Homestay | Where the Ocean Connects Us • Raja Ampat')</title>
    
    <!-- Canonical & SEO Meta -->
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="description" content="@yield('meta_description', 'APERA × Dayan Dive Homestay: Rooted in the Islands, Connected to the Ocean. Experience authentic island hospitality, Dampier Strait diving, and community-led coral conservation in Raja Ampat.')">
    <meta name="keywords" content="@yield('meta_keywords', 'apera raja ampat, dayan dive homestay, raja ampat conservation, anak pesisir raja ampat, dampier strait diving, homestay batanta, coral reef restoration raja ampat, overwater homestay papua')">
    <meta name="author" content="APERA & Dayan Dive Homestay">
    <meta name="robots" content="index, follow">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'APERA × Dayan Dive Homestay | Where the Ocean Connects Us')">
    <meta property="og:description" content="@yield('meta_description', 'Rooted in the Islands. Connected to the Ocean. Community-based marine tourism and conservation in Raja Ampat.')">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">
    <meta property="og:site_name" content="APERA × Dayan Dive Homestay">
    <meta property="og:locale" content="{{ $lang == 'en' ? 'en_US' : 'id_ID' }}">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'APERA × Dayan Dive Homestay | Raja Ampat')">
    <meta name="twitter:description" content="@yield('meta_description', 'Community-based marine tourism, island hospitality, and coral conservation in Raja Ampat.')">
    <meta name="twitter:image" content="{{ asset('images/logo.png') }}">

    <!-- Geo Coordinates (Dayan Island, Dampier Strait, Raja Ampat) -->
    <meta name="geo.region" content="ID-PB">
    <meta name="geo.placename" content="Pulau Dayan, Batanta, Raja Ampat">
    <meta name="geo.position" content="-0.6135;130.5682">
    <meta name="ICBM" content="-0.6135, 130.5682">
    
    <!-- Google Fonts: Cormorant Garamond (Editorial Serif) + Inter & Plus Jakarta Sans (Clean Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Leaflet CSS for Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    
    <!-- Vite Compiles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Schema.org JSON-LD Structured Data -->
    @php
    $schemaJson = json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => ['Organization'],
          '@id' => url('/') . '#apera',
          'name' => 'APERA (Anak Pesisir Raja Ampat)',
          'description' => 'A community-led movement rooted in environmental education, coral reef conservation, and coastal stewardship across Raja Ampat.',
          'url' => url('/')
        ],
        [
          '@type' => ['LodgingBusiness', 'TouristAttraction'],
          '@id' => url('/') . '#dayandive',
          'name' => 'Dayan Dive Homestay',
          'alternateName' => 'Dayan Dive Raja Ampat',
          'description' => 'Authentic island hospitality, overwater cottages, world-class Dampier Strait diving, and community-led coral reef restoration on Dayan Island, Raja Ampat.',
          'url' => url('/'),
          'logo' => asset('images/logo.png'),
          'telephone' => '+6281240124494',
          'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Pulau Dayan, Batanta Utara',
            'addressLocality' => 'Kabupaten Raja Ampat',
            'addressRegion' => 'Papua Barat Daya',
            'postalCode' => '98482',
            'addressCountry' => 'ID'
          ],
          'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => -0.6135,
            'longitude' => 130.5682
          ]
        ]
      ]
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    @endphp
    <script type="application/ld+json">
    {!! $schemaJson !!}
    </script>
</head>
<body class="bg-[#FFFFFF] text-[#252B29] flex flex-col min-h-screen selection:bg-[#D7C7A5]/30">

    <!-- Slim & Refined Editorial Navigation Header (Spacious, Single-Line, Luxury) -->
    <header class="sticky top-0 z-50 w-full transition-all duration-300 bg-white/95 backdrop-blur-md border-b border-[#D7C7A5]/30">
        <nav class="max-w-7xl mx-auto px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo with Generous Breathing Room -->
            <a href="{{ route('home') }}" class="flex items-center shrink-0 mr-6 xl:mr-10 group">
                <img 
                    src="{{ asset('images/logo.png') }}" 
                    alt="Dayan Dive Logo"
                    class="h-11 sm:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105"
                >
            </a>
            
            <!-- Desktop Editorial Navigation (Matching Papua Diving: ABOUT US, RESORTS, DIVING, ACTIVITIES, LOCAL MARKET, CONSERVATION, MAP, STORIES) -->
            <div class="hidden lg:flex items-center gap-3 xl:gap-5 text-[10.5px] xl:text-[11.5px] font-semibold tracking-[0.12em] uppercase text-[#252B29]/80">
                <a href="{{ route('about') }}" class="whitespace-nowrap hover:text-[#153D46] transition-colors {{ Route::is('about') ? 'text-[#153D46] font-bold border-b border-[#153D46] pb-0.5' : '' }}">
                    {{ $lang == 'en' ? 'About Us' : 'Tentang Kami' }}
                </a>
                <a href="{{ route('resorts') }}" class="whitespace-nowrap hover:text-[#153D46] transition-colors {{ Route::is('resorts') ? 'text-[#153D46] font-bold border-b border-[#153D46] pb-0.5' : '' }}">
                    {{ $lang == 'en' ? 'Resorts' : 'Penginapan' }}
                </a>
                <a href="{{ route('diving') }}" class="whitespace-nowrap hover:text-[#153D46] transition-colors {{ Route::is('diving') ? 'text-[#153D46] font-bold border-b border-[#153D46] pb-0.5' : '' }}">
                    {{ $lang == 'en' ? 'Diving' : 'Penyelaman' }}
                </a>
                <a href="{{ route('activities') }}" class="whitespace-nowrap hover:text-[#153D46] transition-colors {{ Route::is('activities') ? 'text-[#153D46] font-bold border-b border-[#153D46] pb-0.5' : '' }}">
                    {{ $lang == 'en' ? 'Activities' : 'Aktivitas' }}
                </a>
                <a href="{{ route('commerce') }}" class="whitespace-nowrap hover:text-[#153D46] transition-colors {{ Route::is('commerce') ? 'text-[#153D46] font-bold border-b border-[#153D46] pb-0.5' : '' }}">
                    {{ $lang == 'en' ? 'Local Market' : 'Pasar Lokal' }}
                </a>
                <a href="{{ route('conservation') }}" class="whitespace-nowrap hover:text-[#153D46] transition-colors {{ Route::is('conservation') ? 'text-[#153D46] font-bold border-b border-[#153D46] pb-0.5' : '' }}">
                    {{ $lang == 'en' ? 'Conservation' : 'Konservasi' }}
                </a>
                <a href="{{ route('map') }}" class="whitespace-nowrap hover:text-[#153D46] transition-colors {{ Route::is('map') ? 'text-[#153D46] font-bold border-b border-[#153D46] pb-0.5' : '' }}">
                    {{ $lang == 'en' ? 'Map' : 'Peta' }}
                </a>
                <a href="{{ route('education') }}" class="whitespace-nowrap hover:text-[#153D46] transition-colors {{ Route::is('education') ? 'text-[#153D46] font-bold border-b border-[#153D46] pb-0.5' : '' }}">
                    {{ $lang == 'en' ? 'Stories' : 'Jurnal' }}
                </a>
            </div>

            <!-- Desktop Action & WhatsApp CTA (Matching Papua Diving [ VISIT US ]) -->
            <div class="hidden lg:flex items-center gap-3.5 xl:gap-5 shrink-0 ml-6 xl:ml-8">
                <!-- Subtle Language Switcher -->
                <div class="flex items-center text-[10px] font-bold tracking-wider text-slate-400 gap-1.5 border border-[#D7C7A5]/50 rounded px-2 py-1">
                    <a href="{{ route('lang.switch', ['locale' => 'en']) }}" class="{{ $lang == 'en' ? 'text-[#153D46] font-black' : 'hover:text-slate-700' }}">EN</a>
                    <span>|</span>
                    <a href="{{ route('lang.switch', ['locale' => 'id']) }}" class="{{ $lang == 'id' ? 'text-[#153D46] font-black' : 'hover:text-slate-700' }}">ID</a>
                </div>

                <!-- Minimalist Luxury CTA Button -->
                <a 
                    href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to inquire about visiting and booking.') }}" 
                    target="_blank"
                    class="px-4.5 py-2 text-[11px] font-bold uppercase tracking-[0.16em] text-[#153D46] border border-[#153D46] hover:bg-[#153D46] hover:text-white transition-all duration-300 whitespace-nowrap shadow-none"
                >
                    {{ $lang == 'en' ? 'Visit Us' : 'Reservasi' }}
                </a>
            </div>

            <!-- Mobile Hamburger Button -->
            <button 
                id="mobile-menu-toggle" 
                aria-label="Toggle Navigation"
                class="lg:hidden text-xs font-bold uppercase tracking-widest text-[#153D46] flex items-center gap-2 p-2 hover:bg-[#F5F2EA] rounded"
            >
                <span>MENU</span>
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
        </nav>

        <!-- Mobile Drawer Menu -->
        <div id="mobile-drawer" class="hidden lg:hidden w-full bg-white border-b border-[#D7C7A5]/40 px-6 py-6 transition-all">
            <div class="flex flex-col gap-3.5 text-xs font-semibold tracking-widest uppercase text-slate-700">
                <a href="{{ route('home') }}" class="py-1 hover:text-[#153D46]">
                    {{ $lang == 'en' ? '01 — Home' : '01 — Beranda' }}
                </a>
                <a href="{{ route('about') }}" class="py-1 hover:text-[#153D46]">
                    {{ $lang == 'en' ? '02 — About Us (Pioneers)' : '02 — Tentang Kami (Pelopor)' }}
                </a>
                <a href="{{ route('resorts') }}" class="py-1 hover:text-[#153D46]">
                    {{ $lang == 'en' ? '03 — Resorts & Cottages' : '03 — Penginapan & Saung' }}
                </a>
                <a href="{{ route('diving') }}" class="py-1 hover:text-[#153D46]">
                    {{ $lang == 'en' ? '04 — Diving Expeditions' : '04 — Penyelaman & Titik Selam' }}
                </a>
                <a href="{{ route('activities') }}" class="py-1 hover:text-[#153D46]">
                    {{ $lang == 'en' ? '05 — Activities & Culture' : '05 — Aktivitas & Budaya' }}
                </a>
                <a href="{{ route('commerce') }}" class="py-1 hover:text-[#153D46]">
                    {{ $lang == 'en' ? '06 — Local Market (UMKM)' : '06 — Pasar Lokal (UMKM)' }}
                </a>
                <a href="{{ route('conservation') }}" class="py-1 hover:text-[#153D46]">
                    {{ $lang == 'en' ? '07 — Marine Conservation' : '07 — Konservasi Terumbu Karang' }}
                </a>
                <a href="{{ route('map') }}" class="py-1 hover:text-[#153D46]">
                    {{ $lang == 'en' ? '08 — Interactive Map' : '08 — Peta Kawasan' }}
                </a>
                <a href="{{ route('education') }}" class="py-1 hover:text-[#153D46]">
                    {{ $lang == 'en' ? '09 — Stories & Journal' : '09 — Artikel & Jurnal' }}
                </a>

                <hr class="border-[#D7C7A5]/30 my-2">

                <div class="flex items-center justify-between pt-1">
                    <span class="text-[10px] text-slate-400">LANGUAGE</span>
                    <div class="flex items-center gap-2 text-[10px] font-bold">
                        <a href="{{ route('lang.switch', ['locale' => 'en']) }}" class="{{ $lang == 'en' ? 'text-[#153D46] underline' : 'text-slate-400' }}">English</a>
                        <span>|</span>
                        <a href="{{ route('lang.switch', ['locale' => 'id']) }}" class="{{ $lang == 'id' ? 'text-[#153D46] underline' : 'text-slate-400' }}">Bahasa Indonesia</a>
                    </div>
                </div>

                <a 
                    href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to inquire about visiting and booking.') }}" 
                    target="_blank"
                    class="btn-apera-ocean w-full text-center py-3 mt-3"
                >
                    {{ $lang == 'en' ? 'Plan Your Visit (WhatsApp)' : 'Hubungi WhatsApp Resmi' }}
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Slot -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Editorial Footer Unifying APERA & Dayan Dive Homestay -->
    <footer class="bg-[#0F2C33] text-slate-300 pt-16 pb-12 border-t border-[#153D46]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-[#153D46]">
                
                <!-- Brand Narrative -->
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" alt="APERA × Dayan Logo" class="h-11 w-auto object-contain">
                        <div>
                            <span class="font-editorial text-xl font-bold text-white tracking-wider block leading-none">APERA <span class="text-[#D7C7A5] font-light">&times;</span> DAYAN DIVE</span>
                            <span class="text-[9px] font-medium text-[#D7C7A5] tracking-[0.2em] uppercase block mt-1">WHERE THE OCEAN CONNECTS US</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-300 max-w-sm leading-relaxed">
                        {{ $lang == 'en'
                            ? 'Rooted in the Islands. Connected to the Ocean. APERA (Anak Pesisir Raja Ampat) brings together environmental awareness, marine conservation, and authentic island hospitality at Dayan Dive Homestay, Batanta, Raja Ampat.'
                            : 'Berakar dari kehidupan kepulauan, terhubung dengan samudra. APERA (Anak Pesisir Raja Ampat) menyatukan edukasi lingkungan, konservasi terumbu karang, dan keramahan pondok pulau di Dayan Dive Homestay, Batanta, Raja Ampat.' }}
                    </p>
                    <div class="text-xs text-slate-300 flex items-center gap-2 pt-1">
                        <i class="fa-brands fa-whatsapp text-emerald-400 text-sm"></i>
                        <a href="https://wa.me/6281240124494" target="_blank" class="text-white hover:text-emerald-400 transition-colors font-medium">
                            +62 812-4012-4494
                        </a>
                    </div>
                </div>

                <!-- Navigation (Matching Full Architecture) -->
                <div class="md:col-span-3 space-y-3">
                    <h5 class="text-xs font-bold tracking-[0.15em] uppercase text-white">
                        {{ $lang == 'en' ? 'Navigation' : 'Navigasi' }}
                    </h5>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ $lang == 'en' ? '01 — Home' : '01 — Beranda' }}</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">{{ $lang == 'en' ? '02 — About Us (Pioneers)' : '02 — Tentang Kami (Pelopor)' }}</a></li>
                        <li><a href="{{ route('resorts') }}" class="hover:text-white transition-colors">{{ $lang == 'en' ? '03 — Resorts & Cottages' : '03 — Penginapan & Saung' }}</a></li>
                        <li><a href="{{ route('diving') }}" class="hover:text-white transition-colors">{{ $lang == 'en' ? '04 — Diving Expeditions' : '04 — Penyelaman & Titik Selam' }}</a></li>
                        <li><a href="{{ route('activities') }}" class="hover:text-white transition-colors">{{ $lang == 'en' ? '05 — Activities & Culture' : '05 — Aktivitas & Budaya' }}</a></li>
                        <li><a href="{{ route('commerce') }}" class="hover:text-white transition-colors">{{ $lang == 'en' ? '06 — Local Market (UMKM)' : '06 — Pasar Lokal (UMKM)' }}</a></li>
                        <li><a href="{{ route('conservation') }}" class="hover:text-white transition-colors">{{ $lang == 'en' ? '07 — Conservation' : '07 — Konservasi Terumbu' }}</a></li>
                        <li><a href="{{ route('map') }}" class="hover:text-white transition-colors">{{ $lang == 'en' ? '08 — Interactive Map' : '08 — Peta Kawasan' }}</a></li>
                        <li><a href="{{ route('education') }}" class="hover:text-white transition-colors">{{ $lang == 'en' ? '09 — Stories & Journal' : '09 — Artikel & Jurnal' }}</a></li>
                    </ul>
                </div>

                <!-- Location & Direct Inquiry -->
                <div class="md:col-span-4 space-y-3">
                    <h5 class="text-xs font-bold tracking-[0.15em] uppercase text-white">
                        {{ $lang == 'en' ? 'Location & Collaboration' : 'Lokasi & Kolaborasi' }}
                    </h5>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Pulau Dayan, Batanta Utara, Kabupaten Raja Ampat, Papua Barat Daya, Indonesia.
                    </p>
                    <p class="text-[11px] text-[#D7C7A5] leading-relaxed">
                        {{ $lang == 'en'
                            ? 'Open for international travelers, divers, eco-conscious guests, research partnerships, and conservation collaboration.'
                            : 'Terbuka bagi wisatawan internasional, penyelam, mitra riset, dan kolaborator konservasi kelautan.' }}
                    </p>
                    <div class="pt-2">
                        <a 
                            href="https://wa.me/6281240124494?text={{ urlencode('Hello APERA & Dayan Dive Homestay, I would like to inquire about visiting or collaborating.') }}" 
                            target="_blank"
                            class="btn-apera-outline text-[11px] py-2.5 px-5 inline-block"
                        >
                            {{ $lang == 'en' ? 'Inquire on WhatsApp' : 'Hubungi via WhatsApp' }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom Subfooter -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} APERA & Dayan Dive Homestay. All Rights Reserved.</p>
                <div class="flex items-center gap-4 text-slate-300">
                    <a href="{{ route('home') }}#contact" class="hover:text-white transition-colors">{{ $lang == 'en' ? 'Contact' : 'Kontak' }}</a>
                    <span>&bull;</span>
                    <a href="{{ route('map') }}" class="hover:text-white transition-colors">{{ $lang == 'en' ? 'Explore Dayan' : 'Peta Lokasi' }}</a>
                    <span>&bull;</span>
                    <a href="https://wa.me/6281240124494" target="_blank" class="hover:text-white transition-colors">+62 812-4012-4494</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Mobile Menu Drawer -->
    <script>
        document.getElementById('mobile-menu-toggle')?.addEventListener('click', function() {
            const drawer = document.getElementById('mobile-drawer');
            drawer.classList.toggle('hidden');
        });
    </script>
    
    @yield('scripts')
</body>
</html>

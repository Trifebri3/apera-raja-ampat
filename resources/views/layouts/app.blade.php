@php
    $lang = session('locale', 'id');
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Dayan Dive Raja Ampat')</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="@yield('meta_description', 'Platform Ekotourism Digital (Dayan Dive Homestay) Dayan Dive Homestay Raja Ampat. Hubungkan wisata, pelestarian laut, carbon offset, dan UMKM lokal papua.')">
    <meta name="keywords" content="@yield('meta_keywords', 'dayan dive, homestay raja ampat, ecotourism raja ampat, diving papua, konservasi terumbu karang, carbon footprint tracker')">
    <meta name="author" content="Dayan Dive Homestay">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Instrument+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Leaflet CSS for Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    
    <!-- Vite compiles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: #FFFFFF;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>
<body class="bg-white text-deep-sea flex flex-col min-h-screen bg-deep-sea-pattern">

    <!-- Sticky Navigation Header (Compact & Light Glassmorphic) -->
    <header class="sticky top-0 z-50 w-full transition-all duration-300">
        <nav class="glass-panel mx-auto max-w-7xl my-2 px-5 py-3 rounded-xl flex items-center justify-between shadow-sm border border-slate-200/50">
            <!-- Brand Logo -->
<a href="{{ route('home') }}" class="flex items-center gap-3 group">
    <img 
        src="{{ asset('images/logo.png') }}" 
        alt="Dayan Dive Logo"
        class="h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105"
    >
</a>
            
            <!-- Desktop Links -->
            <div class="hidden lg:flex items-center gap-0.5">
                <a href="{{ route('home') }}" class="px-2.5 py-1.5 text-xs font-semibold rounded-md transition-colors {{ Route::is('home') ? 'text-deep-sea bg-slate-100' : 'text-slate-600 hover:text-deep-sea' }}">
                    {{ $lang == 'en' ? 'Home' : 'Beranda' }}
                </a>
                <a href="{{ route('about') }}" class="px-2.5 py-1.5 text-xs font-semibold rounded-md transition-colors {{ Route::is('about') ? 'text-deep-sea bg-slate-100' : 'text-slate-600 hover:text-deep-sea' }}">
                    {{ $lang == 'en' ? 'About Us' : 'Tentang Kami' }}
                </a>
                <a href="{{ route('experiences') }}" class="px-2.5 py-1.5 text-xs font-semibold rounded-md transition-colors {{ Route::is('experiences') ? 'text-deep-sea bg-slate-100' : 'text-slate-600 hover:text-deep-sea' }}">
                    {{ $lang == 'en' ? 'Tour & Dive' : 'Paket Tour & Dive' }}
                </a>
                <a href="{{ route('map') }}" class="px-2.5 py-1.5 text-xs font-semibold rounded-md transition-colors {{ Route::is('map') ? 'text-deep-sea bg-slate-100' : 'text-slate-600 hover:text-deep-sea' }}">
                    {{ $lang == 'en' ? 'Eco Map' : 'Peta Ekowisata' }}
                </a>
                <a href="{{ route('conservation') }}" class="px-2.5 py-1.5 text-xs font-semibold rounded-md transition-colors {{ Route::is('conservation') ? 'text-deep-sea bg-slate-100' : 'text-slate-600 hover:text-deep-sea' }}">
                    {{ $lang == 'en' ? 'Conservation' : 'Konservasi' }}
                </a>
                <a href="{{ route('commerce') }}" class="px-2.5 py-1.5 text-xs font-semibold rounded-md transition-colors {{ Route::is('commerce') ? 'text-deep-sea bg-slate-100' : 'text-slate-600 hover:text-deep-sea' }}">
                    {{ $lang == 'en' ? 'Local Crafts' : 'UMKM Lokal' }}
                </a>
                <a href="{{ route('gallery') }}" class="px-2.5 py-1.5 text-xs font-semibold rounded-md transition-colors {{ Route::is('gallery') ? 'text-deep-sea bg-slate-100' : 'text-slate-600 hover:text-deep-sea' }}">
                    {{ $lang == 'en' ? 'Gallery' : 'Galeri' }}
                </a>
                <a href="{{ route('education') }}" class="px-2.5 py-1.5 text-xs font-semibold rounded-md transition-colors {{ Route::is('education*') ? 'text-deep-sea bg-slate-100' : 'text-slate-600 hover:text-deep-sea' }}">
                    {{ $lang == 'en' ? 'Blog' : 'Edukasi' }}
                </a>
            </div>
 
            <!-- CTA Actions & Bilingual Switcher (Compact) -->
            <div class="hidden lg:flex items-center gap-3">
                <!-- Bilingual Toggle Button -->
                <div class="flex items-center gap-1 bg-slate-100 border border-slate-200 rounded-lg p-0.5 text-[10px]">
                    <a href="{{ route('lang.switch', ['locale' => 'id']) }}" class="px-2 py-0.5 rounded transition-all {{ $lang == 'id' ? 'bg-slate-700 text-white font-bold shadow-sm' : 'text-slate-500 hover:text-deep-sea' }}">ID</a>
                    <a href="{{ route('lang.switch', ['locale' => 'en']) }}" class="px-2 py-0.5 rounded transition-all {{ $lang == 'en' ? 'bg-slate-700 text-white font-bold shadow-sm' : 'text-slate-500 hover:text-deep-sea' }}">EN</a>
                </div>
 
                <a href="{{ route('dashboard') }}" class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-600 bg-slate-100 border border-slate-200 rounded-lg hover:bg-slate-200 transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-seedling text-emerald-600"></i> {{ $lang == 'en' ? 'Carbon Offset' : 'Offset Karbon' }}
                </a>
                
                <a href="{{ route('experiences') }}#booking-section" class="btn-cyan-solid px-4 py-2 text-[10px] font-bold uppercase tracking-wider rounded-lg shadow-sm">
                    {{ $lang == 'en' ? 'Book Tour' : 'Booking Sekarang' }}
                </a>
            </div>
 
            <!-- Mobile Toggle -->
            <button id="mobile-menu-toggle" class="lg:hidden h-8 w-8 text-slate-600 hover:text-deep-sea hover:bg-slate-100 rounded-lg flex items-center justify-center transition-colors">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
        </nav>
 
        <!-- Mobile Drawer -->
        <div id="mobile-drawer" class="hidden lg:hidden w-[calc(100%-2rem)] mx-auto glass-panel p-3 rounded-lg border border-slate-200 shadow-lg mt-1 flex flex-col gap-1.5 text-deep-sea">
            <a href="{{ route('home') }}" class="p-2 text-xs font-semibold rounded-md flex items-center gap-2.5 {{ Route::is('home') ? 'bg-slate-100' : '' }}"><i class="fa-solid fa-house w-4 text-center"></i> {{ $lang == 'en' ? 'Home' : 'Beranda' }}</a>
            <a href="{{ route('about') }}" class="p-2 text-xs font-semibold rounded-md flex items-center gap-2.5 {{ Route::is('about') ? 'bg-slate-100' : '' }}"><i class="fa-solid fa-circle-info w-4 text-center"></i> {{ $lang == 'en' ? 'About Us' : 'Tentang Kami' }}</a>
            <a href="{{ route('experiences') }}" class="p-2 text-xs font-semibold rounded-md flex items-center gap-2.5 {{ Route::is('experiences') ? 'bg-slate-100' : '' }}"><i class="fa-solid fa-person-swimming w-4 text-center"></i> {{ $lang == 'en' ? 'Tour & Dive' : 'Paket Tour & Dive' }}</a>
            <a href="{{ route('map') }}" class="p-2 text-xs font-semibold rounded-md flex items-center gap-2.5 {{ Route::is('map') ? 'bg-slate-100' : '' }}"><i class="fa-solid fa-map-location-dot w-4 text-center"></i> {{ $lang == 'en' ? 'Eco Map' : 'Peta Ekowisata' }}</a>
            <a href="{{ route('conservation') }}" class="p-2 text-xs font-semibold rounded-md flex items-center gap-2.5 {{ Route::is('conservation') ? 'bg-slate-100' : '' }}"><i class="fa-solid fa-heart-pulse w-4 text-center"></i> {{ $lang == 'en' ? 'Conservation' : 'Konservasi' }}</a>
            <a href="{{ route('commerce') }}" class="p-2 text-xs font-semibold rounded-md flex items-center gap-2.5 {{ Route::is('commerce') ? 'bg-slate-100' : '' }}"><i class="fa-solid fa-basket-shopping w-4 text-center"></i> {{ $lang == 'en' ? 'Local Crafts' : 'UMKM Lokal' }}</a>
            <a href="{{ route('gallery') }}" class="p-2 text-xs font-semibold rounded-md flex items-center gap-2.5 {{ Route::is('gallery') ? 'bg-slate-100' : '' }}"><i class="fa-solid fa-image w-4 text-center"></i> {{ $lang == 'en' ? 'Gallery' : 'Galeri' }}</a>
            <a href="{{ route('education') }}" class="p-2 text-xs font-semibold rounded-md flex items-center gap-2.5 {{ Route::is('education*') ? 'bg-slate-100' : '' }}"><i class="fa-solid fa-book-open w-4 text-center"></i> {{ $lang == 'en' ? 'Blog' : 'Edukasi' }}</a>
            
            <hr class="border-slate-100 my-1">
            <div class="flex items-center justify-between px-2 py-1">
                <span class="text-[10px] text-slate-500 font-bold uppercase">Language</span>
                <div class="flex items-center gap-1 bg-slate-100 border border-slate-200 rounded-lg p-0.5 text-[9px]">
                    <a href="{{ route('lang.switch', ['locale' => 'id']) }}" class="px-2 py-0.5 rounded {{ $lang == 'id' ? 'bg-slate-700 text-white font-bold shadow-sm' : 'text-slate-500' }}">ID</a>
                    <a href="{{ route('lang.switch', ['locale' => 'en']) }}" class="px-2 py-0.5 rounded {{ $lang == 'en' ? 'bg-slate-700 text-white font-bold shadow-sm' : 'text-slate-500' }}">EN</a>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="p-2 text-xs font-semibold text-deep-sea bg-slate-100 rounded-md flex items-center gap-2.5"><i class="fa-solid fa-seedling w-4 text-center"></i> {{ $lang == 'en' ? 'Dashboard & Carbon Offset' : 'Dashboard & Offset Karbon' }}</a>
            <a href="{{ route('experiences') }}#booking-section" class="p-2 text-xs font-bold text-center text-white bg-slate-700 hover:bg-slate-800 rounded-md flex items-center justify-center gap-2 shadow-sm"><i class="fa-regular fa-calendar-check"></i> {{ $lang == 'en' ? 'Book Tour' : 'Booking Sekarang' }}</a>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Global Footer (Compact & Light Theme) -->
    <footer class="bg-slate-50 text-slate-600 pt-10 pb-6 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-5 grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <!-- Branding/About -->
            <div class="space-y-3 md:col-span-2">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" alt="Dayan Dive Logo" class="h-8 w-8 object-contain">
                    <div>
                        <h4 class="text-deep-sea text-sm font-bold tracking-tight">DAYAN DIVE HOMESTAY</h4>
                        <span class="text-[9px] text-slate-500 font-semibold tracking-wider">ECOTOURISM OPERATING SYSTEM</span>
                    </div>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed max-w-sm">
                    {{ $lang == 'en'
                        ? '"Vacation that gives impact. Every journey helps preserve the marine ecosystem of Raja Ampat, empowers local villagers, and guards Dayan Reef."'
                        : '"Liburan yang memberi dampak. Setiap perjalanan membantu menjaga kelestarian laut Raja Ampat, mendukung kesejahteraan masyarakat, dan melestarikan terumbu karang Dayan."' }}
                </p>
                <div class="flex items-center gap-2 text-[10px] text-slate-600 font-semibold uppercase tracking-wider bg-slate-100 px-3 py-1 rounded border border-slate-200 w-fit">
                    <i class="fa-solid fa-shield-halved"></i> Member of Raja Ampat Marine Park Association
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="space-y-3">
                <h4 class="text-deep-sea text-xs font-bold uppercase tracking-wider">{{ $lang == 'en' ? 'Dayan Dive Homestay Navigation' : 'Navigasi Dayan Dive Homestay' }}</h4>
                <ul class="space-y-1.5 text-xs">
                    <li><a href="{{ route('about') }}" class="hover:text-cyan-bright transition-colors">{{ $lang == 'en' ? 'About Us' : 'Tentang Kami' }}</a></li>
                    <li><a href="{{ route('experiences') }}" class="hover:text-cyan-bright transition-colors">{{ $lang == 'en' ? 'Tour & Diving packages' : 'Paket Tour & Diving' }}</a></li>
                    <li><a href="{{ route('map') }}" class="hover:text-cyan-bright transition-colors">{{ $lang == 'en' ? 'Eco Map & Routes' : 'Peta GIS & Rute Ekowisata' }}</a></li>
                    <li><a href="{{ route('conservation') }}" class="hover:text-cyan-bright transition-colors">{{ $lang == 'en' ? 'Hexagon Conservation System' : 'Sistem Konservasi Hexagon' }}</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-cyan-bright transition-colors">{{ $lang == 'en' ? 'Photo Gallery' : 'Galeri Foto' }}</a></li>
                </ul>
            </div>

            <!-- Contact & Social -->
            <div class="space-y-3">
                <h4 class="text-deep-sea text-xs font-bold uppercase tracking-wider">{{ $lang == 'en' ? 'Contact Us' : 'Hubungi Kami' }}</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Pulau Dayan, Selat Dampier, Raja Ampat, Papua Barat Daya.
                </p>
                <div class="flex flex-col gap-1.5 text-xs">
                    <a href="https://wa.me/6281240124494" class="hover:text-cyan-bright transition-colors flex items-center gap-2">
                        <i class="fa-brands fa-whatsapp text-emerald-600 text-sm"></i> +62 812-4012-4494
                    </a>
                    <a href="#" class="hover:text-cyan-bright transition-colors flex items-center gap-2">
                        <i class="fa-brands fa-instagram text-pink-600 text-sm"></i> @dayandiverajaampat
                    </a>
                </div>
            </div>
        </div>

        <!-- Divider and Copyright -->
        <div class="max-w-7xl mx-auto px-5 pt-6 border-t border-slate-200 text-center flex flex-col md:flex-row items-center justify-between gap-3 text-[10px] text-slate-500">
            <p>&copy; {{ date('Y') }} Dayan Dive Homestay Raja Ampat. Powered by Dayan Dive Homestay.</p>
            <p class="flex items-center gap-1">
                Made with <i class="fa-solid fa-heart text-rose-500"></i> by the community of Dayan Island
            </p>
        </div>
    </footer>

    <!-- Mobile Drawer Javascript -->
    <script>
        document.getElementById('mobile-menu-toggle').addEventListener('click', function() {
            const drawer = document.getElementById('mobile-drawer');
            drawer.classList.toggle('hidden');
        });
    </script>
    
    @yield('scripts')
</body>
</html>


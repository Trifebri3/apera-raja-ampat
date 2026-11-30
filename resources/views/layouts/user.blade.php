@php
    $lang = session('locale', 'id');
    $traveler = session('traveler');
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Eco Passport - Dayan Dive Homestay')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #FDFBF7;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .passport-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(197, 168, 128, 0.25);
            box-shadow: 0 4px 20px rgba(7, 23, 46, 0.05);
        }
    </style>
</head>
<body class="text-[#07172E] flex flex-col min-h-screen">

    <!-- Traveler Global Header -->
    <header class="w-full py-3.5 px-6 border-b border-[#C5A880]/20 bg-white/90 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Dayan Dive Logo" class="h-9 w-auto">
                <div class="text-left">
                    <span class="text-[9px] font-black text-[#9E7D4E] uppercase tracking-widest block leading-none">ECO-PASSPORT & IMPACT</span>
                    <span class="text-[11px] font-bold text-[#07172E] uppercase tracking-wider font-serif">Dayan Dive Resort & Sanctuary</span>
                </div>
            </div>

            <!-- Header Action Links -->
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="px-3 py-1.5 border border-slate-200 hover:border-slate-350 hover:bg-slate-50 text-slate-600 rounded-lg text-[10px] font-extrabold uppercase tracking-wider transition-all">
                    <i class="fa-solid fa-home mr-1"></i> Public Web
                </a>
                
                @if($traveler)
                    <a href="{{ route('traveler.logout') }}" class="px-3 py-1.5 border border-rose-200 hover:bg-rose-50 text-rose-600 hover:text-rose-700 rounded-lg text-[10px] font-extrabold uppercase tracking-wider transition-all">
                        <i class="fa-solid fa-right-from-bracket mr-1"></i> Sign Out
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Content Workspace -->
    <main class="flex-grow py-8 px-6">
        @yield('content')
    </main>

    <!-- Simple, clean footer -->
    <footer class="w-full py-6 text-center text-[10px] text-slate-450 border-t border-cyan-100 bg-white/40">
        <p>&copy; {{ date('Y') }} Dayan Dive Homestay Raja Ampat. Managed under Traveler Dayan Dive Homestay Portal.</p>
    </footer>

    @yield('scripts')
</body>
</html>


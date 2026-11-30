@php
    $lang = session('locale', 'id');
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Console - Dayan Dive Homestay')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: #0B0F19; /* Dark Slate Background */
            font-size: 0.9375rem; /* text-sm/base hybrid for better legibility */
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }
        .admin-sidebar {
            background-color: #111827; /* Dark Gray */
            border-right: 1px solid #1F2937;
        }
        
        /* Enlarge form inputs and elements globally in workspace */
        input[type="text"], input[type="number"], input[type="email"], input[type="password"], textarea, select {
            font-size: 0.875rem !important; /* text-sm */
            padding: 0.625rem 1rem !important; /* larger padding */
            border-radius: 0.75rem !important; /* rounded-xl */
        }
        
        /* Enlarge modal layouts for maximum legibility */
        .fixed.inset-0.z-50 form {
            font-size: 0.875rem !important; /* text-sm */
        }
        .fixed.inset-0.z-50 input, .fixed.inset-0.z-50 textarea, .fixed.inset-0.z-50 select {
            font-size: 0.875rem !important; /* text-sm */
            padding: 0.625rem 1rem !important; /* larger padding */
            border-radius: 0.75rem !important; /* rounded-xl */
        }
        .fixed.inset-0.z-50 label {
            font-size: 0.8125rem !important; /* slightly larger label text */
            font-weight: 700 !important;
            letter-spacing: 0.03em !important;
        }
        .fixed.inset-0.z-50 .text-xs {
            font-size: 0.875rem !important; /* text-sm */
        }
        .fixed.inset-0.z-50 .text-[10px], .fixed.inset-0.z-50 .text-[11px] {
            font-size: 0.8125rem !important; /* text-xs/sm */
        }
        .fixed.inset-0.z-50 h3 {
            font-size: 1.25rem !important; /* text-xl */
        }
        .fixed.inset-0.z-50 button {
            font-size: 0.875rem !important; /* text-sm */
            padding: 0.625rem 1.25rem !important;
            border-radius: 0.75rem !important;
        }
    </style>
</head>
<body class="text-slate-100 flex min-h-screen bg-slate-950">

    <!-- Admin Wrapper Grid -->
    <div class="flex flex-row w-full min-h-screen">
        
        @if(session('admin_logged_in'))
        <!-- Sidebar Navigation -->
        <aside class="w-64 admin-sidebar flex flex-col justify-between shrink-0">
            <div class="p-6 space-y-8">
                <!-- Branding -->
                <div class="flex items-center gap-2.5 pb-4 border-b border-gray-800">
                    <img src="{{ asset('images/logo.png') }}" alt="Dayan Dive Logo" class="h-10 w-auto object-contain">
                    <div class="text-left">
                        <h4 class="text-xs font-black tracking-widest text-cyan-400 uppercase leading-none">DAYAN DIVE</h4>
                        <span class="text-[8px] font-bold text-gray-500 uppercase tracking-widest">ADMIN PORTAL</span>
                    </div>
                </div>

                <!-- Navigation List -->
                <nav class="space-y-1.5 text-sm">
                    <span class="text-[10px] font-extrabold text-gray-500 uppercase tracking-wider block px-2 mb-2">Operations</span>
                    
                    <button onclick="switchAdminTab('tab-team')" id="btn-tab-team" class="w-full text-left px-4 py-3 rounded-xl font-bold transition-all bg-cyan-400 text-slate-950 shadow flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-users w-4 text-center"></i> Manage Our Team
                    </button>
                    <button onclick="switchAdminTab('tab-conservation')" id="btn-tab-conservation" class="w-full text-left px-4 py-3 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-draw-polygon w-4 text-center"></i> Conservation Lands
                    </button>
                    <button onclick="switchAdminTab('tab-packages')" id="btn-tab-packages" class="w-full text-left px-4 py-3 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-compass w-4 text-center"></i> Tour Packages
                    </button>
                    <button onclick="switchAdminTab('tab-articles')" id="btn-tab-articles" class="w-full text-left px-4 py-3 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-book-open w-4 text-center"></i> Articles Hub
                    </button>
                    <button onclick="switchAdminTab('tab-spots')" id="btn-tab-spots" class="w-full text-left px-4 py-3 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-map-location-dot w-4 text-center"></i> Manage Map Spots
                    </button>
                    <button onclick="switchAdminTab('tab-gallery')" id="btn-tab-gallery" class="w-full text-left px-4 py-3 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-images w-4 text-center"></i> Photo Gallery
                    </button>
                    <button onclick="switchAdminTab('tab-products')" id="btn-tab-products" class="w-full text-left px-4 py-3 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-store w-4 text-center"></i> Eco-Commerce UMKM
                    </button>
                    
                    <hr class="border-gray-800/80 my-4">
                    <span class="text-[10px] font-extrabold text-gray-500 uppercase tracking-wider block px-2 mb-2">Settings & Approvals</span>
 
                    <button onclick="switchAdminTab('tab-homepage')" id="btn-tab-homepage" class="w-full text-left px-4 py-3 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-window-maximize w-4 text-center"></i> Custom Homepage & Pages
                    </button>
                    <button onclick="switchAdminTab('tab-bookings')" id="btn-tab-bookings" class="w-full text-left px-4 py-3 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-file-signature w-4 text-center"></i> Approve Certificates
                    </button>
                </nav>
            </div>
 
            <!-- Bottom Session Info -->
            <div class="p-5 bg-slate-900 border-t border-gray-800 flex items-center justify-between text-sm">
                <div>
                    <span class="text-[10px] text-slate-500 uppercase block font-bold">Authorized User</span>
                    <span class="font-extrabold text-cyan-400">{{ session('admin_user', 'Administrator') }}</span>
                </div>
                <a href="{{ route('admin.logout') }}" class="h-9 w-9 text-rose-500 hover:bg-rose-950/20 hover:text-rose-400 rounded-xl flex items-center justify-center transition-all shadow-inner" title="Sign Out">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </aside>
        @endif

        <!-- Main Body Workspace -->
        <main class="flex-grow overflow-y-auto px-8 py-10 {{ !session('admin_logged_in') ? 'flex items-center justify-center min-h-screen' : '' }}">
            @yield('content')
        </main>
        
    </div>

    @yield('scripts')
</body>
</html>


@php
    $lang = session('locale', 'id');
    $currentSection = $activeSection ?? 'analytics';

    $sectionTitles = [
        'analytics'    => ['Dashboard Analisis', 'Ringkasan kunjungan, grafik, & performa website'],
        'bookings'     => ['Booking & Sertifikat', 'Kelola pesanan tamu & persetujuan sertifikat'],
        'resorts'      => ['Katalog Resorts & Pondok', 'Atur kamar, pondok atas air, harga & titik peta'],
        'divesites'    => ['Titik Selam (Diving)', 'Kelola lokasi selam A–F, kedalaman & SOP'],
        'activities'   => ['Aktivitas & Budaya', 'Program konservasi, Cendrawasih, Noken & safari'],
        'packages'     => ['Paket Wisata', 'Paket pengalaman & perhitungan offset karbon'],
        'products'     => ['Katalog Pasar Lokal (UMKM)', 'Produk kerajinan mama Papua & koperasi lokal'],
        'conservation' => ['Zona Konservasi', 'Peta area terumbu karang, kesehatan & karbon'],
        'spots'        => ['Titik Peta GIS', 'Pin lokasi interaktif Pulau Dayan'],
        'gallery'      => ['Galeri Foto', 'Dokumentasi foto laut, pulau & kegiatan'],
        'team'         => ['Tim & Pengelola', 'Profil tim lokal di halaman Tentang Kami'],
        'articles'     => ['Artikel & Berita', 'Tulis berita & jurnal edukasi (multi-foto)'],
        'homepage'     => ['Konfigurasi Web', 'Judul, deskripsi, banner foto & kontak resmi'],
        'guide'        => ['Panduan Pengelola', 'Buku petunjuk cara mengelola seluruh fitur'],
    ];

    $pageMeta = $sectionTitles[$currentSection] ?? ['Admin Panel', 'Dayan Dive Homestay & APERA'];
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $pageMeta[0] . ' — Admin Dayan Dive')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js for Live Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <!-- Quill.js v2 Rich Text Editor (Multi-Photo & Unlimited Content Support) -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
            font-size: 0.9375rem;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }

        /* Clean Light-Mode Form Controls */
        input[type="text"], input[type="number"], input[type="email"], input[type="password"], textarea, select {
            font-size: 0.875rem !important;
            padding: 0.65rem 0.95rem !important;
            border-radius: 0.75rem !important;
        }

        /* Global Modal Scroll & Anti-Cutoff Fix (Never clips top or bottom on any screen height) */
        .admin-light-workspace .fixed.inset-0.z-50 {
            align-items: flex-start !important;
            overflow-y: auto !important;
            padding: 1.5rem 1rem !important;
        }
        .admin-light-workspace .fixed.inset-0.z-50 > div {
            margin: auto !important;
            max-height: calc(100vh - 3rem) !important;
            overflow-y: auto !important;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25) !important;
        }
        .admin-light-workspace .fixed.inset-0.z-50 form > div:last-child button {
            padding: 0.65rem 1.25rem !important;
            border-radius: 0.75rem !important;
            font-size: 0.8125rem !important;
            font-weight: 700 !important;
        }

        /* Harmonize any legacy dark-slate classes inside admin workspace into crisp White/Light theme */
        .admin-light-workspace .bg-slate-900 {
            background-color: #FFFFFF !important;
        }
        .admin-light-workspace .bg-slate-950 {
            background-color: #F8FAFC !important;
        }
        .admin-light-workspace .border-slate-800,
        .admin-light-workspace .border-slate-850,
        .admin-light-workspace .border-slate-700 {
            border-color: #E2E8F0 !important;
        }
        .admin-light-workspace .divide-slate-800 > :not([hidden]) ~ :not([hidden]) {
            border-color: #F1F5F9 !important;
        }
        .admin-light-workspace .text-white {
            color: #0F172A !important;
        }
        .admin-light-workspace .text-slate-200,
        .admin-light-workspace .text-slate-300 {
            color: #334155 !important;
        }
        .admin-light-workspace .text-slate-400 {
            color: #64748B !important;
        }
        .admin-light-workspace .text-cyan-400,
        .admin-light-workspace .text-cyan-300 {
            color: #153D46 !important;
        }
        .admin-light-workspace .bg-cyan-400 {
            background-color: #153D46 !important;
            color: #FFFFFF !important;
        }
        .admin-light-workspace .bg-cyan-400:hover,
        .admin-light-workspace .hover\:bg-cyan-500:hover {
            background-color: #0F2C33 !important;
            color: #FFFFFF !important;
        }
        .admin-light-workspace .bg-slate-800 {
            background-color: #F1F5F9 !important;
            color: #334155 !important;
        }
        .admin-light-workspace .bg-slate-800:hover {
            background-color: #E2E8F0 !important;
        }
        .admin-light-workspace .hover\:bg-slate-800\/30:hover {
            background-color: #F8FAFC !important;
        }
        .admin-light-workspace .text-emerald-400,
        .admin-light-workspace .text-emerald-450 {
            color: #059669 !important;
        }
        .admin-light-workspace .text-amber-400 {
            color: #D97706 !important;
        }
        .admin-light-workspace .text-rose-500,
        .admin-light-workspace .text-rose-400 {
            color: #E11D48 !important;
        }
        .admin-light-workspace .bg-emerald-950\/40 {
            background-color: #ECFDF5 !important;
            border-color: #A7F3D0 !important;
            color: #065F46 !important;
        }
        .admin-light-workspace .bg-rose-950\/40 {
            background-color: #FFF1F2 !important;
            border-color: #FECDD3 !important;
            color: #9F1239 !important;
        }
        /* Keep explicit dark buttons white text */
        .admin-light-workspace .btn-ocean-solid,
        .admin-light-workspace .btn-ocean-solid * {
            color: #FFFFFF !important;
        }

        /* Clear, Clickable Action Buttons in Tables & Modal Headers */
        .admin-light-workspace table td:last-child button,
        .admin-light-workspace table td:last-child a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 8px !important;
            border-radius: 0.6rem !important;
            border: 1px solid #E2E8F0;
            background-color: #F8FAFC;
            transition: all 0.15s ease;
            cursor: pointer;
        }
        .admin-light-workspace table td:last-child button:hover,
        .admin-light-workspace table td:last-child a:hover {
            background-color: #E2E8F0;
            transform: translateY(-1px);
        }
        .admin-light-workspace .fixed.inset-0.z-50 > div > button.absolute {
            width: 34px !important;
            height: 34px !important;
            border-radius: 9999px !important;
            background-color: #F1F5F9 !important;
            color: #475569 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer;
        }
        .admin-light-workspace .fixed.inset-0.z-50 > div > button.absolute:hover {
            background-color: #FFE4E6 !important;
            color: #E11D48 !important;
        }

        /* Pretty Visual File Upload Dropzone */
        .upload-dropzone {
            border: 2px dashed #CBD5E1;
            background-color: #F8FAFC;
            border-radius: 0.9rem;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 0.35rem;
        }
        .upload-dropzone:hover,
        .upload-dropzone.drag-over {
            border-color: #153D46;
            background-color: #F0F9FF;
        }
        .upload-dropzone-icon {
            width: 44px;
            height: 44px;
            border-radius: 0.75rem;
            background-color: #153D46;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }
        .upload-dropzone-preview {
            width: 56px;
            height: 44px;
            object-fit: cover;
            border-radius: 0.5rem;
            border: 1px solid #CBD5E1;
            flex-shrink: 0;
        }

        /* Quill.js Crisp Light Mode (Large, Clear, Beginner-Friendly Toolbar) */
        .ql-toolbar.ql-snow {
            background-color: #F8FAFC !important;
            border: 1px solid #CBD5E1 !important;
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
            padding: 10px 12px !important;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
        }
        .ql-toolbar.ql-snow .ql-formats {
            display: inline-flex !important;
            align-items: center;
            gap: 2px;
            margin-right: 10px !important;
            padding-right: 10px;
            border-right: 1px solid #E2E8F0;
        }
        .ql-toolbar.ql-snow .ql-formats:last-child {
            border-right: none;
            margin-right: 0 !important;
        }
        .ql-toolbar.ql-snow button {
            width: 34px !important;
            height: 32px !important;
            padding: 6px !important;
            border-radius: 0.5rem !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: background-color 0.15s ease;
        }
        .ql-toolbar.ql-snow button:hover {
            background-color: #E2E8F0 !important;
        }
        .ql-toolbar.ql-snow button.ql-active {
            background-color: #153D46 !important;
        }
        .ql-toolbar.ql-snow button.ql-active .ql-stroke {
            stroke: #FFFFFF !important;
        }
        .ql-toolbar.ql-snow button.ql-active .ql-fill {
            fill: #FFFFFF !important;
        }
        .ql-toolbar.ql-snow button svg {
            width: 18px !important;
            height: 18px !important;
            float: none !important;
        }
        .ql-toolbar.ql-snow .ql-picker {
            height: 32px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
        }
        .ql-toolbar.ql-snow .ql-picker-label {
            display: inline-flex !important;
            align-items: center !important;
            padding: 0 8px !important;
            border-radius: 0.5rem;
            border: 1px solid #E2E8F0 !important;
            background: #FFFFFF;
        }
        .ql-container.ql-snow {
            background-color: #FFFFFF !important;
            border: 1px solid #CBD5E1 !important;
            border-top: none !important;
            border-bottom-left-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
            color: #1E293B !important;
            font-family: 'Instrument Sans', sans-serif;
            font-size: 0.95rem !important;
        }
        .ql-editor {
            min-height: 240px;
            max-height: 460px;
            overflow-y: auto;
            line-height: 1.75;
            padding: 16px 18px !important;
        }
        .rich-editor-compact .ql-editor {
            min-height: 130px;
            max-height: 280px;
        }
        .ql-editor.ql-blank::before {
            color: #94A3B8 !important;
            font-style: normal !important;
            left: 18px !important;
        }
        .ql-editor img {
            max-width: 100%;
            border-radius: 0.75rem;
            margin: 0.85rem 0;
            border: 1px solid #E2E8F0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex">

    @if(session('admin_logged_in'))
    <!-- Mobile Sidebar Overlay -->
    <div id="mobile-sidebar-backdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 hidden lg:hidden"></div>

    <!-- Clean White Sidebar Navigation -->
    <aside id="admin-sidebar" class="fixed lg:sticky top-0 left-0 z-50 h-screen w-72 bg-white border-r border-slate-200 flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out shadow-xl lg:shadow-none">
        <div class="flex flex-col h-full overflow-hidden">
            <!-- Brand Header -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                <a href="{{ route('admin.section', 'analytics') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}" alt="Dayan Dive Logo" class="h-10 w-auto object-contain">
                    <div>
                        <div class="text-xs font-extrabold tracking-widest text-[#153D46] uppercase leading-tight">DAYAN DIVE</div>
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Panel Pengelola</div>
                    </div>
                </a>
                <button type="button" onclick="toggleMobileSidebar()" class="lg:hidden text-slate-400 hover:text-slate-700 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Scrollable Friendly Navigation Links (Each opens its own page view!) -->
            <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-5 text-sm">

                <!-- 1. ANALISIS -->
                <div class="space-y-1">
                    <div class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.15em] mb-1.5">1. Analisis &amp; Tamu</div>
                    <a href="{{ route('admin.section', 'analytics') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'analytics' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-chart-line w-4 text-center"></i>
                        <span>Dashboard Analisis</span>
                    </a>
                    <a href="{{ route('admin.section', 'bookings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'bookings' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-file-signature w-4 text-center"></i>
                        <span>Booking &amp; Sertifikat</span>
                    </a>
                </div>

                <!-- 2. KONTEN & KATALOG -->
                <div class="space-y-1">
                    <div class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.15em] mb-1.5">2. Konten &amp; Katalog</div>
                    <a href="{{ route('admin.section', 'resorts') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'resorts' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-bed w-4 text-center"></i>
                        <span>Katalog Resorts</span>
                    </a>
                    <a href="{{ route('admin.section', 'divesites') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'divesites' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-water w-4 text-center"></i>
                        <span>Titik Selam (Diving)</span>
                    </a>
                    <a href="{{ route('admin.section', 'activities') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'activities' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-person-hiking w-4 text-center"></i>
                        <span>Aktivitas &amp; Budaya</span>
                    </a>
                    <a href="{{ route('admin.section', 'packages') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'packages' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-compass w-4 text-center"></i>
                        <span>Paket Wisata</span>
                    </a>
                    <a href="{{ route('admin.section', 'products') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'products' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-store w-4 text-center"></i>
                        <span>Pasar Lokal (UMKM)</span>
                    </a>
                    <a href="{{ route('admin.section', 'conservation') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'conservation' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-draw-polygon w-4 text-center"></i>
                        <span>Zona Konservasi</span>
                    </a>
                    <a href="{{ route('admin.section', 'spots') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'spots' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-map-location-dot w-4 text-center"></i>
                        <span>Titik Peta GIS</span>
                    </a>
                    <a href="{{ route('admin.section', 'gallery') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'gallery' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-images w-4 text-center"></i>
                        <span>Galeri Foto</span>
                    </a>
                    <a href="{{ route('admin.section', 'team') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'team' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-users w-4 text-center"></i>
                        <span>Tim &amp; Pengelola</span>
                    </a>
                </div>

                <!-- 3. ARTIKEL / BERITA -->
                <div class="space-y-1">
                    <div class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.15em] mb-1.5">3. Artikel / Berita</div>
                    <a href="{{ route('admin.section', 'articles') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'articles' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-newspaper w-4 text-center"></i>
                        <span>Artikel &amp; Berita</span>
                    </a>
                </div>

                <!-- 4. KONFIGURASI WEB & PANDUAN -->
                <div class="space-y-1">
                    <div class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.15em] mb-1.5">4. Konfigurasi &amp; Bantuan</div>
                    <a href="{{ route('admin.section', 'homepage') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'homepage' ? 'bg-[#153D46] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#153D46]' }}">
                        <i class="fa-solid fa-sliders w-4 text-center"></i>
                        <span>Konfigurasi Web</span>
                    </a>
                    <a href="{{ route('admin.section', 'guide') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-all {{ $currentSection === 'guide' ? 'bg-[#153D46] text-white shadow-sm' : 'text-emerald-700 bg-emerald-50/70 hover:bg-emerald-100' }}">
                        <i class="fa-solid fa-circle-question w-4 text-center"></i>
                        <span>Panduan Pengelola</span>
                    </a>
                </div>
            </nav>

            <!-- Bottom User Card -->
            <div class="p-4 border-t border-slate-100 bg-slate-50/70 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="h-9 w-9 rounded-full bg-[#153D46] text-white flex items-center justify-center font-bold text-xs shrink-0">
                        {{ strtoupper(substr(session('admin_user', 'A'), 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] font-bold text-slate-400 uppercase leading-none">Admin Aktif</div>
                        <div class="text-xs font-bold text-slate-800 truncate mt-0.5">{{ session('admin_user', 'Administrator') }}</div>
                    </div>
                </div>
                <a href="{{ route('admin.logout') }}" class="h-9 w-9 rounded-xl bg-white border border-slate-200 text-rose-500 hover:bg-rose-50 hover:border-rose-200 flex items-center justify-center transition-colors shrink-0" title="Keluar (Logout)">
                    <i class="fa-solid fa-right-from-bracket text-sm"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Right Column -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        <!-- Friendly White Top Header Bar -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200 px-5 sm:px-8 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleMobileSidebar()" class="lg:hidden h-9 w-9 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400">
                        <a href="{{ route('admin.section', 'analytics') }}" class="hover:text-[#153D46]">Admin Panel</a>
                        <i class="fa-solid fa-chevron-right text-[9px]"></i>
                        <span class="text-[#153D46] font-bold truncate">{{ $pageMeta[0] }}</span>
                    </div>
                    <p class="text-xs text-slate-500 truncate hidden sm:block">{{ $pageMeta[1] }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.section', 'guide') }}" class="px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold flex items-center gap-1.5 transition-colors">
                    <i class="fa-solid fa-book-open"></i> <span class="hidden sm:inline">Panduan</span>
                </a>
                <a href="{{ route('home') }}" target="_blank" class="px-3 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold flex items-center gap-1.5 transition-colors">
                    <i class="fa-solid fa-globe text-[#153D46]"></i> <span class="hidden sm:inline">Lihat Website</span>
                </a>
            </div>
        </header>

        <!-- Main Workspace Content -->
        <main class="flex-1 px-5 sm:px-8 py-7 max-w-7xl w-full mx-auto admin-light-workspace">
            @yield('content')
        </main>
    </div>
    @else
    <!-- Unauthenticated Login Wrapper -->
    <main class="flex-1 flex items-center justify-center min-h-screen px-4 py-10 bg-slate-100">
        @yield('content')
    </main>
    @endif

    <script>
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('mobile-sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        // Client-Side Auto-Compression Helper (Scales & Compresses to lightweight WebP before upload!)
        window.compressImageFile = function(file, maxDim = 1400, quality = 0.80) {
            return new Promise((resolve) => {
                if (!file || !file.type || !file.type.startsWith('image/') || file.type === 'image/gif') {
                    return resolve(file);
                }
                const img = new Image();
                const reader = new FileReader();
                reader.onload = (e) => {
                    img.onload = () => {
                        let w = img.width;
                        let h = img.height;
                        if (w > maxDim || h > maxDim) {
                            if (w >= h) {
                                h = Math.round(h * (maxDim / w));
                                w = maxDim;
                            } else {
                                w = Math.round(w * (maxDim / h));
                                h = maxDim;
                            }
                        }
                        const canvas = document.createElement('canvas');
                        canvas.width = w;
                        canvas.height = h;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, w, h);
                        canvas.toBlob((blob) => {
                            if (!blob || blob.size >= file.size) {
                                return resolve(file);
                            }
                            const baseName = file.name.replace(/\.[^.]+$/, '');
                            const compressed = new File([blob], baseName + '.webp', { type: 'image/webp' });
                            resolve(compressed);
                        }, 'image/webp', quality);
                    };
                    img.onerror = () => resolve(file);
                    img.src = e.target.result;
                };
                reader.onerror = () => resolve(file);
                reader.readAsDataURL(file);
            });
        };

        // Auto-upgrade & auto-compress EVERY <input type="file"> into a clear Visual Upload Dropzone with Icon + Preview!
        window.initAutoImageCompression = function() {
            document.querySelectorAll('.admin-light-workspace input[type="file"]').forEach((input) => {
                if (input.dataset.compressBound === '1') return;
                input.dataset.compressBound = '1';

                // Create clear clickable visual upload card
                const dropzone = document.createElement('div');
                dropzone.className = 'upload-dropzone';
                dropzone.innerHTML = `
                    <div class="upload-dropzone-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                    <img class="upload-dropzone-preview hidden" alt="Preview" />
                    <div class="min-w-0 flex-1">
                        <div class="upload-dropzone-title text-xs font-extrabold text-[#153D46] truncate">
                            Klik di sini untuk Pilih Foto (atau Seret &amp; Lepas)
                        </div>
                        <div class="upload-dropzone-sub text-[11px] text-slate-500 mt-0.5">
                            Format JPG, PNG, WEBP &bull; Otomatis dikompres ringan (WebP)
                        </div>
                    </div>
                    <span class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-[11px] font-bold text-[#153D46] shrink-0 shadow-2xs">
                        <i class="fa-solid fa-folder-open mr-1"></i> Pilih File
                    </span>
                `;

                input.classList.add('hidden');
                input.parentNode.insertBefore(dropzone, input);

                dropzone.addEventListener('click', () => input.click());
                dropzone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    dropzone.classList.add('drag-over');
                });
                dropzone.addEventListener('dragleave', () => dropzone.classList.remove('drag-over'));
                dropzone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('drag-over');
                    if (e.dataTransfer.files && e.dataTransfer.files.length) {
                        input.files = e.dataTransfer.files;
                        input.dispatchEvent(new Event('change'));
                    }
                });

                input.addEventListener('change', async function() {
                    const files = Array.from(input.files || []);
                    if (!files.length) return;
                    const first = files[0];
                    if (!first.type.startsWith('image/')) return;

                    const titleEl = dropzone.querySelector('.upload-dropzone-title');
                    const subEl = dropzone.querySelector('.upload-dropzone-sub');
                    const previewEl = dropzone.querySelector('.upload-dropzone-preview');
                    const iconEl = dropzone.querySelector('.upload-dropzone-icon');

                    titleEl.innerHTML = `<i class="fa-solid fa-spinner fa-spin mr-1"></i> Mengompres ${first.name}...`;

                    const origKB = (first.size / 1024).toFixed(0);
                    const dt = new DataTransfer();
                    let newTotalBytes = 0;

                    for (const f of files) {
                        const c = await window.compressImageFile(f, 1400, 0.80);
                        dt.items.add(c);
                        newTotalBytes += c.size;
                    }
                    input.files = dt.files;

                    const finalFile = dt.files[0];
                    const newKB = (newTotalBytes / 1024).toFixed(0);
                    titleEl.innerHTML = `<i class="fa-solid fa-circle-check text-emerald-600 mr-1"></i> ${finalFile.name}`;
                    subEl.innerHTML = `<span class="text-emerald-700 font-bold"><i class="fa-solid fa-bolt mr-0.5"></i> Otomatis dikompres WebP: ${origKB} KB &rarr; ${newKB} KB</span>`;

                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        previewEl.src = ev.target.result;
                        previewEl.classList.remove('hidden');
                        iconEl.classList.add('hidden');
                    };
                    reader.readAsDataURL(finalFile);
                });
            });
        };

        // Universal Quill.js Rich Text Editor Manager with Multi-Photo WebP Upload & Friendly Top Action Bar
        window._richEditors = {};

        window.initRichEditors = function() {
            if (typeof Quill === 'undefined') return;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            document.querySelectorAll('textarea.rich-editor').forEach((textarea, idx) => {
                if (textarea.dataset.quillInitialized === '1') return;
                textarea.dataset.quillInitialized = '1';

                const isCompact = textarea.classList.contains('rich-editor-sm');
                const wrapper = document.createElement('div');
                wrapper.className = (isCompact ? 'rich-editor-compact ' : '') + 'mt-1.5 rounded-xl shadow-xs';

                // Friendly top helper bar with prominent "+ Sisipkan Foto" button
                const actionBar = document.createElement('div');
                actionBar.className = 'flex flex-wrap items-center justify-between gap-2 mb-1.5';
                actionBar.innerHTML = `
                    <span class="text-[11px] text-slate-500">
                        <i class="fa-solid fa-wand-magic-sparkles text-[#153D46] mr-1"></i> Editor Teks Kaya &bull; Foto otomatis dikompres ringan
                    </span>
                    <button type="button" class="btn-insert-photos inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold transition-colors cursor-pointer">
                        <i class="fa-solid fa-images"></i> + Sisipkan Foto (Bisa Banyak)
                    </button>
                `;

                const editorDiv = document.createElement('div');
                wrapper.appendChild(actionBar);
                wrapper.appendChild(editorDiv);

                textarea.parentNode.insertBefore(wrapper, textarea);
                textarea.classList.add('hidden');
                textarea.removeAttribute('required');

                const toolbarOptions = isCompact
                    ? [
                        ['bold', 'italic', 'underline'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        ['link', 'image', 'clean']
                    ]
                    : [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        [{ 'align': [] }],
                        ['blockquote', 'link', 'image', 'video'],
                        ['clean']
                    ];

                const triggerMultiPhotoUpload = (quillInstance) => {
                    const input = document.createElement('input');
                    input.setAttribute('type', 'file');
                    input.setAttribute('accept', 'image/*');
                    input.setAttribute('multiple', 'multiple');
                    input.click();

                    input.onchange = async () => {
                        const files = Array.from(input.files || []);
                        if (!files.length) return;

                        const photoBtn = actionBar.querySelector('.btn-insert-photos');
                        const origLabel = photoBtn.innerHTML;
                        photoBtn.disabled = true;
                        photoBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Mengompres &amp; mengunggah ${files.length} foto...`;

                        for (const rawFile of files) {
                            const compressedFile = await window.compressImageFile(rawFile, 1280, 0.80);
                            const formData = new FormData();
                            formData.append('image', compressedFile);
                            try {
                                const res = await fetch("{{ route('admin.editor.upload') }}", {
                                    method: 'POST',
                                    headers: { 'X-CSRF-TOKEN': csrfToken },
                                    body: formData
                                });
                                const data = await res.json();
                                if (data.url) {
                                    const range = quillInstance.getSelection(true) || { index: quillInstance.getLength() };
                                    quillInstance.insertEmbed(range.index, 'image', data.url);
                                    quillInstance.setSelection(range.index + 1);
                                } else {
                                    alert('Gagal mengunggah gambar: ' + (data.message || 'Unknown error'));
                                }
                            } catch (err) {
                                console.error('Upload error:', err);
                                alert('Terjadi kesalahan saat mengunggah foto.');
                            }
                        }

                        photoBtn.disabled = false;
                        photoBtn.innerHTML = origLabel;
                    };
                };

                const quill = new Quill(editorDiv, {
                    theme: 'snow',
                    placeholder: textarea.getAttribute('placeholder') || 'Tulis isi artikel lengkap di sini, tambahkan judul, daftar, kutipan, dan banyak foto...',
                    modules: {
                        toolbar: {
                            container: toolbarOptions,
                            handlers: {
                                image: function() {
                                    triggerMultiPhotoUpload(quill);
                                }
                            }
                        }
                    }
                });

                actionBar.querySelector('.btn-insert-photos').addEventListener('click', () => {
                    triggerMultiPhotoUpload(quill);
                });

                if (textarea.value && textarea.value.trim() !== '') {
                    quill.clipboard.dangerouslyPasteHTML(textarea.value);
                }

                quill.on('text-change', () => {
                    textarea.value = quill.root.innerHTML;
                });

                const form = textarea.closest('form');
                if (form) {
                    form.addEventListener('submit', () => {
                        textarea.value = quill.root.innerHTML;
                    });
                }

                const key = textarea.id || ('rich-editor-' + idx);
                window._richEditors[key] = { quill, textarea };
            });
        };

        window.setRichEditorContent = function(textareaId, htmlContent) {
            const entry = window._richEditors[textareaId];
            if (entry) {
                entry.quill.root.innerHTML = htmlContent || '';
                entry.textarea.value = htmlContent || '';
            } else {
                const el = document.getElementById(textareaId);
                if (el) el.value = htmlContent || '';
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            window.initRichEditors();
            window.initAutoImageCompression();
        });
    </script>

    @yield('scripts')
</body>
</html>

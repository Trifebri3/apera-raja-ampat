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

        /* Quill.js Crisp Light Mode (Like Google Docs / WordPress) */
        .ql-toolbar.ql-snow {
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1 !important;
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
            padding: 8px 10px !important;
        }
        .ql-container.ql-snow {
            background-color: #FFFFFF;
            border: 1px solid #CBD5E1 !important;
            border-top: none !important;
            border-bottom-left-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
            color: #1E293B;
            font-family: 'Instrument Sans', sans-serif;
            font-size: 0.9375rem;
        }
        .ql-editor {
            min-height: 220px;
            max-height: 440px;
            overflow-y: auto;
            line-height: 1.7;
        }
        .rich-editor-compact .ql-editor {
            min-height: 120px;
            max-height: 260px;
        }
        .ql-editor img {
            max-width: 100%;
            border-radius: 0.5rem;
            margin: 0.75rem 0;
            border: 1px solid #E2E8F0;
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

        // Universal Quill.js Rich Text Editor Manager with Multi-Photo WebP Upload
        window._richEditors = {};

        window.initRichEditors = function() {
            if (typeof Quill === 'undefined') return;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            document.querySelectorAll('textarea.rich-editor').forEach((textarea, idx) => {
                if (textarea.dataset.quillInitialized === '1') return;
                textarea.dataset.quillInitialized = '1';

                const isCompact = textarea.classList.contains('rich-editor-sm');
                const wrapper = document.createElement('div');
                wrapper.className = isCompact ? 'rich-editor-compact mt-1' : 'mt-1';

                const editorDiv = document.createElement('div');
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

                const quill = new Quill(editorDiv, {
                    theme: 'snow',
                    placeholder: textarea.getAttribute('placeholder') || 'Tulis konten lengkap, sisipkan banyak foto, heading, list...',
                    modules: {
                        toolbar: {
                            container: toolbarOptions,
                            handlers: {
                                image: function() {
                                    const input = document.createElement('input');
                                    input.setAttribute('type', 'file');
                                    input.setAttribute('accept', 'image/*');
                                    input.setAttribute('multiple', 'multiple');
                                    input.click();

                                    input.onchange = async () => {
                                        const files = Array.from(input.files || []);
                                        if (!files.length) return;

                                        for (const file of files) {
                                            const formData = new FormData();
                                            formData.append('image', file);
                                            try {
                                                const res = await fetch("{{ route('admin.editor.upload') }}", {
                                                    method: 'POST',
                                                    headers: { 'X-CSRF-TOKEN': csrfToken },
                                                    body: formData
                                                });
                                                const data = await res.json();
                                                if (data.url) {
                                                    const range = quill.getSelection(true) || { index: quill.getLength() };
                                                    quill.insertEmbed(range.index, 'image', data.url);
                                                    quill.setSelection(range.index + 1);
                                                } else {
                                                    alert('Gagal mengunggah gambar: ' + (data.message || 'Unknown error'));
                                                }
                                            } catch (err) {
                                                console.error('Upload error:', err);
                                                alert('Terjadi kesalahan saat mengunggah foto.');
                                            }
                                        }
                                    };
                                }
                            }
                        }
                    }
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
        });
    </script>

    @yield('scripts')
</body>
</html>

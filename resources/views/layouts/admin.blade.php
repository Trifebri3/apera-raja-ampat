@php
    $lang = session('locale', 'id');
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Console - Dayan Dive Homestay')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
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

        /* Quill.js Dark Theme Overrides for Admin Panel */
        .ql-toolbar.ql-snow {
            background-color: #0f172a;
            border: 1px solid #334155 !important;
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
            padding: 6px 10px !important;
        }
        .ql-toolbar.ql-snow button {
            padding: 3px 5px !important;
            border-radius: 0.375rem !important;
        }
        .ql-toolbar.ql-snow .ql-stroke { stroke: #cbd5e1 !important; }
        .ql-toolbar.ql-snow .ql-fill { fill: #cbd5e1 !important; }
        .ql-toolbar.ql-snow .ql-picker { color: #cbd5e1 !important; }
        .ql-toolbar.ql-snow .ql-picker-options {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }
        .ql-toolbar.ql-snow button:hover .ql-stroke,
        .ql-toolbar.ql-snow button.ql-active .ql-stroke { stroke: #22d3ee !important; }
        .ql-toolbar.ql-snow button:hover .ql-fill,
        .ql-toolbar.ql-snow button.ql-active .ql-fill { fill: #22d3ee !important; }
        .ql-container.ql-snow {
            background-color: #020617;
            border: 1px solid #334155 !important;
            border-top: none !important;
            border-bottom-left-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
            color: #e2e8f0;
            font-family: 'Instrument Sans', sans-serif;
            font-size: 0.9375rem;
        }
        .ql-editor {
            min-height: 220px;
            max-height: 420px;
            overflow-y: auto;
            line-height: 1.7;
        }
        .rich-editor-compact .ql-editor {
            min-height: 120px;
            max-height: 260px;
        }
        .ql-editor.ql-blank::before {
            color: #64748b !important;
            font-style: normal !important;
        }
        .ql-editor img {
            max-width: 100%;
            border-radius: 0.5rem;
            margin: 0.75rem 0;
            border: 1px solid #334155;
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

                <!-- Navigation List (4 Main Groups: ANALISIS, KONTEN & KATALOG, ARTIKEL/BERITA, KONFIGURASI WEB) -->
                <nav class="space-y-1 text-sm">
                    <!-- 1. ANALISIS -->
                    <span class="text-[10px] font-extrabold text-cyan-400/80 uppercase tracking-widest block px-2 mb-1.5">Analisis</span>

                    <button onclick="switchAdminTab('tab-analytics')" id="btn-tab-analytics" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all bg-cyan-400 text-slate-950 shadow flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-chart-line w-4 text-center"></i> Dashboard Analisis
                    </button>
                    <button onclick="switchAdminTab('tab-bookings')" id="btn-tab-bookings" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-file-signature w-4 text-center"></i> Booking &amp; Sertifikat
                    </button>

                    <hr class="border-gray-800/80 my-3">

                    <!-- 2. KONTEN & KATALOG -->
                    <span class="text-[10px] font-extrabold text-cyan-400/80 uppercase tracking-widest block px-2 mb-1.5">Konten &amp; Katalog</span>

                    <button onclick="switchAdminTab('tab-resorts')" id="btn-tab-resorts" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-bed w-4 text-center"></i> Katalog Resorts
                    </button>
                    <button onclick="switchAdminTab('tab-divesites')" id="btn-tab-divesites" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-water w-4 text-center"></i> Titik Selam (Diving)
                    </button>
                    <button onclick="switchAdminTab('tab-activities')" id="btn-tab-activities" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-person-hiking w-4 text-center"></i> Aktivitas &amp; Budaya
                    </button>
                    <button onclick="switchAdminTab('tab-packages')" id="btn-tab-packages" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-compass w-4 text-center"></i> Paket Wisata
                    </button>
                    <button onclick="switchAdminTab('tab-products')" id="btn-tab-products" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-store w-4 text-center"></i> Katalog Pasar Lokal
                    </button>
                    <button onclick="switchAdminTab('tab-conservation')" id="btn-tab-conservation" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-draw-polygon w-4 text-center"></i> Zona Konservasi
                    </button>
                    <button onclick="switchAdminTab('tab-spots')" id="btn-tab-spots" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-map-location-dot w-4 text-center"></i> Titik Peta GIS
                    </button>
                    <button onclick="switchAdminTab('tab-gallery')" id="btn-tab-gallery" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-images w-4 text-center"></i> Galeri Foto
                    </button>
                    <button onclick="switchAdminTab('tab-team')" id="btn-tab-team" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-users w-4 text-center"></i> Tim &amp; Pengelola
                    </button>

                    <hr class="border-gray-800/80 my-3">

                    <!-- 3. ARTIKEL / BERITA -->
                    <span class="text-[10px] font-extrabold text-cyan-400/80 uppercase tracking-widest block px-2 mb-1.5">Artikel / Berita</span>

                    <button onclick="switchAdminTab('tab-articles')" id="btn-tab-articles" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-newspaper w-4 text-center"></i> Artikel &amp; Berita
                    </button>

                    <hr class="border-gray-800/80 my-3">

                    <!-- 4. KONFIGURASI WEB -->
                    <span class="text-[10px] font-extrabold text-cyan-400/80 uppercase tracking-widest block px-2 mb-1.5">Konfigurasi Web</span>

                    <button onclick="switchAdminTab('tab-homepage')" id="btn-tab-homepage" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-sliders w-4 text-center"></i> Konfigurasi Web
                    </button>
                    <button onclick="switchAdminTab('tab-guide')" id="btn-tab-guide" class="w-full text-left px-3.5 py-2.5 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm">
                        <i class="fa-solid fa-circle-question w-4 text-center"></i> Panduan Pengelola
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

    <script>
        // Universal Quill.js Rich Text Editor Manager with Multi-Photo Upload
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
                                    input.setAttribute('multiple', 'multiple'); // Allow selecting multiple photos at once!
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


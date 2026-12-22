@extends('layouts.admin')

@section('title', 'Admin Sign In - Dayan Dive Homestay & APERA')

@section('content')
<div class="w-full max-w-4xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-12 rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-xl shadow-slate-900/10">
        
        <!-- Left Visual Brand Panel -->
        <div class="hidden md:flex md:col-span-5 relative flex-col justify-between p-8 bg-[#153D46] text-white overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center opacity-35" style="background-image: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1000&q=80');"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-[#0B1F24]/85 via-[#153D46]/75 to-[#081519]/95"></div>

            <div class="relative z-10 flex items-center gap-3">
                <div class="h-12 w-12 rounded-2xl bg-white/95 p-1.5 flex items-center justify-center shadow-lg">
                    <img src="{{ asset('images/logo.png') }}" alt="Dayan Dive Logo" class="h-full w-auto object-contain">
                </div>
                <div>
                    <div class="text-xs font-extrabold tracking-[0.22em] text-cyan-300 uppercase">DAYAN DIVE &times; APERA</div>
                    <div class="text-[10px] text-slate-300 tracking-wider uppercase">Raja Ampat Control Center</div>
                </div>
            </div>

            <div class="relative z-10 space-y-4 my-8">
                <span class="inline-block px-3 py-1 rounded-full bg-cyan-400/15 border border-cyan-400/30 text-cyan-300 text-[10px] font-bold uppercase tracking-widest">
                    Management Portal
                </span>
                <h1 class="text-2xl font-extrabold leading-snug text-white">
                    Rooted in the Islands.<br>Connected to the Ocean.
                </h1>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Kelola analisis pengunjung real-time, katalog penginapan &amp; titik selam, artikel multi-foto, konservasi karang, hingga sertifikat tamu dalam satu dashboard terpadu.
                </p>
            </div>

            <div class="relative z-10 space-y-2 text-[11px] text-slate-200 border-t border-white/15 pt-4">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-chart-line text-cyan-300 w-4"></i>
                    <span>Dashboard Analisis &amp; Trafik Live</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-layer-group text-emerald-300 w-4"></i>
                    <span>100% Konten &amp; Katalog Dinamis</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-book-bookmark text-amber-300 w-4"></i>
                    <span>Dilengkapi Panduan Pengelola Interaktif</span>
                </div>
            </div>
        </div>

        <!-- Right Sign-In Form Panel (Clean Bright White) -->
        <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center space-y-6 bg-white">
            <!-- Mobile Logo -->
            <div class="flex md:hidden items-center gap-3 pb-2 border-b border-slate-100">
                <div class="h-10 w-10 rounded-xl bg-slate-50 border border-slate-200 p-1 flex items-center justify-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Dayan Dive Logo" class="h-full w-auto object-contain">
                </div>
                <div>
                    <div class="text-xs font-extrabold tracking-widest text-[#153D46] uppercase">DAYAN DIVE &times; APERA</div>
                    <div class="text-[10px] text-slate-400 uppercase">Panel Pengelola</div>
                </div>
            </div>

            <div class="space-y-1.5">
                <span class="text-[11px] font-bold text-[#527B78] uppercase tracking-[0.2em]">
                    Akses Khusus Pengelola
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#153D46] tracking-tight">
                    Masuk ke Admin Panel
                </h2>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Masukkan email dan kata sandi administrator untuk mengelola konten website dan melihat laporan analisis.
                </p>
            </div>

            @if($errors->has('login_error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs flex items-center gap-2.5">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm shrink-0"></i>
                <span>{{ $errors->first('login_error') }}</span>
            </div>
            @endif

            @if(session('admin_success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs flex items-center gap-2.5">
                <i class="fa-solid fa-circle-check text-emerald-500 text-sm shrink-0"></i>
                <span>{{ session('admin_success') }}</span>
            </div>
            @endif

            <form action="{{ route('admin.login') }}" method="POST" class="space-y-5">
                @csrf

                <div class="space-y-1.5">
                    <label for="admin-email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Email Administrator
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </span>
                        <input
                            id="admin-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="admin@dayandive.com"
                            style="padding-left: 2.5rem !important;"
                            class="w-full bg-slate-50 border border-slate-300 focus:border-[#153D46] focus:bg-white focus:ring-2 focus:ring-[#153D46]/15 text-slate-900 placeholder-slate-400 rounded-xl text-sm transition-all outline-none"
                        >
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="admin-password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                            <i class="fa-solid fa-key text-sm"></i>
                        </span>
                        <input
                            id="admin-password"
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            style="padding-left: 2.5rem !important; padding-right: 2.75rem !important;"
                            class="w-full bg-slate-50 border border-slate-300 focus:border-[#153D46] focus:bg-white focus:ring-2 focus:ring-[#153D46]/15 text-slate-900 placeholder-slate-400 rounded-xl text-sm transition-all outline-none"
                        >
                        <button
                            type="button"
                            onclick="toggleAdminPassword()"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#153D46] transition-colors cursor-pointer"
                            title="Tampilkan / Sembunyikan Password"
                        >
                            <i id="toggle-pwd-icon" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full py-3.5 px-5 bg-[#153D46] hover:bg-[#0F2C33] active:scale-[0.99] text-white font-extrabold text-xs uppercase tracking-[0.15em] rounded-xl transition-all flex items-center justify-center gap-2 shadow-md shadow-[#153D46]/25 cursor-pointer"
                >
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Dashboard Admin
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-[#153D46] transition-colors flex items-center gap-1.5 font-semibold">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i> Kembali ke Website Utama
                </a>
                <span class="text-[11px] text-slate-400">&copy; {{ date('Y') }} APERA &times; Dayan Dive</span>
            </div>
        </div>

    </div>
</div>

<script>
    function toggleAdminPassword() {
        const input = document.getElementById('admin-password');
        const icon = document.getElementById('toggle-pwd-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
@endsection

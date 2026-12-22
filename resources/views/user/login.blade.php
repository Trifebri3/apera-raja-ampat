@extends('layouts.user')

@section('title', session('locale', 'id') == 'en' ? 'Traveler Portal - Dayan Dive Homestay Raja Ampat' : 'Portal Wisatawan - Dayan Dive Homestay Raja Ampat')

@section('content')
@php
    $lang = session('locale', 'id');
@endphp
<div class="min-h-[82vh] flex items-center justify-center px-4 sm:px-6 py-12 bg-[#FAF8F5]">
    <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-12 rounded-3xl overflow-hidden bg-white border border-[#D7C7A5]/50 shadow-xl shadow-[#153D46]/10">

        <!-- Left Editorial Island Visual -->
        <div class="hidden md:flex md:col-span-5 relative flex-col justify-between p-8 bg-[#153D46] text-white overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center opacity-45" style="background-image: url('https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1000&q=80');"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-[#0E2B32]/80 via-[#153D46]/65 to-[#0B2025]/95"></div>

            <div class="relative z-10 flex items-center gap-3">
                <div class="h-11 w-11 rounded-2xl bg-white/95 p-1.5 flex items-center justify-center shadow">
                    <img src="{{ asset('images/logo.png') }}" alt="Dayan Dive Logo" class="h-full w-auto object-contain">
                </div>
                <div>
                    <div class="text-[11px] font-extrabold tracking-[0.2em] text-[#D7C7A5] uppercase">ECO-PASSPORT</div>
                    <div class="text-[10px] text-slate-200 tracking-wider uppercase">Dayan Dive &times; APERA</div>
                </div>
            </div>

            <div class="relative z-10 space-y-3 my-8">
                <span class="inline-block px-3 py-1 rounded-full bg-white/10 border border-[#D7C7A5]/40 text-[#D7C7A5] text-[10px] font-bold uppercase tracking-widest">
                    {{ $lang == 'en' ? 'Raja Ampat Traveler Hub' : 'Portal Wisatawan Raja Ampat' }}
                </span>
                <h1 class="font-editorial text-2xl lg:text-3xl leading-snug text-white font-medium">
                    {{ $lang == 'en' ? 'Track Your Ocean Impact.' : 'Jejak Langkah Anda di Selat Dampier.' }}
                </h1>
                <p class="text-xs text-slate-200/90 leading-relaxed">
                    {{ $lang == 'en'
                        ? 'View your island bookings, track coral & mangrove conservation contributions, and download your official Raja Ampat eco-certificate.'
                        : 'Pantau riwayat reservasi pondok, kontribusi restorasi karang & mangrove, serta unduh sertifikat konservasi resmi Anda.' }}
                </p>
            </div>

            <div class="relative z-10 space-y-2.5 text-[11px] text-slate-100 border-t border-white/15 pt-4">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-certificate text-[#D7C7A5] w-4"></i>
                    <span>{{ $lang == 'en' ? 'Official Conservation Eco-Certificate' : 'Sertifikat Konservasi Resmi APERA' }}</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-seedling text-emerald-300 w-4"></i>
                    <span>{{ $lang == 'en' ? 'Live Blue Carbon & Reef Impact' : 'Pantauan Dampak Karang & Mangrove' }}</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-key text-cyan-300 w-4"></i>
                    <span>{{ $lang == 'en' ? 'Instant Login with Booking Code' : 'Masuk Instan dengan Kode Booking' }}</span>
                </div>
            </div>
        </div>

        <!-- Right Auth Panel -->
        <div class="md:col-span-7 p-7 sm:p-10 flex flex-col justify-center space-y-6 bg-white">
            <div class="space-y-1.5">
                <span class="text-[10px] font-extrabold text-[#527B78] uppercase tracking-[0.2em]">
                    {{ $lang == 'en' ? 'Dayan Dive Homestay Traveler Portal' : 'Portal Wisatawan Dayan Dive Homestay' }}
                </span>
                <h2 class="font-editorial text-2xl sm:text-3xl font-semibold text-[#153D46] tracking-tight">
                    {{ $lang == 'en' ? 'Access Your Dashboard' : 'Masuk ke Dashboard Anda' }}
                </h2>
                <p class="text-xs text-slate-500 leading-relaxed">
                    {{ $lang == 'en'
                        ? 'Sign in with your account or booking code, or create a new traveler profile.'
                        : 'Masuk dengan akun atau kode booking Anda, atau buat akun wisatawan baru.' }}
                </p>
            </div>

            @if($errors->has('auth_error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs flex items-center gap-2.5">
                <i class="fa-solid fa-circle-exclamation text-rose-500 shrink-0"></i>
                <span>{{ $errors->first('auth_error') }}</span>
            </div>
            @endif

            @if($errors->has('cert_error'))
            <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl text-xs flex items-center gap-2.5">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 shrink-0"></i>
                <span>{{ $errors->first('cert_error') }}</span>
            </div>
            @endif

            <!-- Pill Tab Switcher -->
            <div class="grid grid-cols-2 p-1 bg-[#F5F2EA] rounded-xl border border-[#D7C7A5]/40 text-xs font-bold">
                <button type="button" onclick="toggleTab('login-tab')" id="btn-login-tab" class="py-2.5 rounded-lg bg-[#153D46] text-white shadow-sm transition-all cursor-pointer">
                    <i class="fa-solid fa-right-to-bracket mr-1.5"></i> {{ $lang == 'en' ? 'Sign In' : 'Masuk' }}
                </button>
                <button type="button" onclick="toggleTab('register-tab')" id="btn-register-tab" class="py-2.5 rounded-lg text-[#153D46]/70 hover:text-[#153D46] transition-all cursor-pointer">
                    <i class="fa-solid fa-user-plus mr-1.5"></i> {{ $lang == 'en' ? 'Register' : 'Daftar Akun Baru' }}
                </button>
            </div>

            <!-- Login Form Panel -->
            <div id="login-form-panel" class="space-y-4">
                <form action="{{ route('traveler.login') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="block text-[11px] font-bold text-[#153D46] uppercase tracking-wider">
                            {{ $lang == 'en' ? 'Email Address' : 'Alamat Email' }}
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-envelope text-xs"></i>
                            </span>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="email@contoh.com"
                                class="w-full pl-10 pr-4 py-3 bg-[#FAF8F5] border border-[#D7C7A5]/70 focus:border-[#153D46] focus:bg-white rounded-xl text-sm text-[#252B29] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#153D46]/15 transition-all"
                            >
                        </div>
                    </div>

                    <div class="space-y-1">
                        <div class="flex justify-between items-center">
                            <label class="block text-[11px] font-bold text-[#153D46] uppercase tracking-wider">
                                {{ $lang == 'en' ? 'Password or Booking Code' : 'Kata Sandi atau Kode Booking' }}
                            </label>
                            <span class="text-[10px] text-[#527B78] font-bold uppercase tracking-wider">
                                {{ $lang == 'en' ? 'e.g. #DB-00001' : 'Contoh: #DB-00001' }}
                            </span>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-lock text-xs"></i>
                            </span>
                            <input
                                type="text"
                                name="password_or_code"
                                required
                                placeholder="{{ $lang == 'en' ? 'Enter password or #DB-xxxxx code' : 'Masukkan password atau kode #DB-xxxxx' }}"
                                class="w-full pl-10 pr-4 py-3 bg-[#FAF8F5] border border-[#D7C7A5]/70 focus:border-[#153D46] focus:bg-white rounded-xl text-sm text-[#252B29] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#153D46]/15 transition-all"
                            >
                        </div>
                        <p class="text-[11px] text-slate-500 leading-relaxed pt-1">
                            {{ $lang == 'en'
                                ? '*You can log in instantly using your email and Booking Code (#DB-xxxxx) from your booking confirmation.'
                                : '*Anda dapat masuk instan menggunakan alamat email dan Kode Booking (#DB-xxxxx) dari konfirmasi pemesanan.' }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3.5 px-5 bg-[#153D46] hover:bg-[#0E2B32] active:scale-[0.99] text-white font-bold text-xs uppercase tracking-[0.15em] rounded-xl transition-all flex items-center justify-center gap-2 shadow-md shadow-[#153D46]/25 cursor-pointer"
                    >
                        <i class="fa-solid fa-right-to-bracket"></i>
                        {{ $lang == 'en' ? 'Sign In to Traveler Dashboard' : 'Masuk ke Dashboard Wisatawan' }}
                    </button>
                </form>
            </div>

            <!-- Register Form Panel -->
            <div id="register-form-panel" class="hidden space-y-4">
                <form action="{{ route('traveler.register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="block text-[11px] font-bold text-[#153D46] uppercase tracking-wider">
                            {{ $lang == 'en' ? 'Full Name' : 'Nama Lengkap' }}
                        </label>
                        <input
                            type="text"
                            name="name"
                            required
                            placeholder="{{ $lang == 'en' ? 'Your full name' : 'Nama Lengkap Anda' }}"
                            class="w-full px-4 py-3 bg-[#FAF8F5] border border-[#D7C7A5]/70 focus:border-[#153D46] focus:bg-white rounded-xl text-sm text-[#252B29] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#153D46]/15 transition-all"
                        >
                        @error('name') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="block text-[11px] font-bold text-[#153D46] uppercase tracking-wider">
                            {{ $lang == 'en' ? 'Email Address' : 'Alamat Email' }}
                        </label>
                        <input
                            type="email"
                            name="email"
                            required
                            placeholder="email@contoh.com"
                            class="w-full px-4 py-3 bg-[#FAF8F5] border border-[#D7C7A5]/70 focus:border-[#153D46] focus:bg-white rounded-xl text-sm text-[#252B29] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#153D46]/15 transition-all"
                        >
                        @error('email') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="block text-[11px] font-bold text-[#153D46] uppercase tracking-wider">
                            {{ $lang == 'en' ? 'Password' : 'Kata Sandi Baru' }}
                        </label>
                        <input
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full px-4 py-3 bg-[#FAF8F5] border border-[#D7C7A5]/70 focus:border-[#153D46] focus:bg-white rounded-xl text-sm text-[#252B29] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#153D46]/15 transition-all"
                        >
                        @error('password') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3.5 px-5 bg-[#153D46] hover:bg-[#0E2B32] active:scale-[0.99] text-white font-bold text-xs uppercase tracking-[0.15em] rounded-xl transition-all flex items-center justify-center gap-2 shadow-md shadow-[#153D46]/25 cursor-pointer"
                    >
                        <i class="fa-solid fa-user-plus"></i>
                        {{ $lang == 'en' ? 'Create Traveler Account' : 'Daftar Akun Eko-Wisatawan' }}
                    </button>
                </form>
            </div>

            <div class="pt-3 border-t border-[#D7C7A5]/40 flex items-center justify-between text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-[#153D46] font-semibold flex items-center gap-1.5 transition-colors">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i> {{ $lang == 'en' ? 'Back to Website' : 'Kembali ke Website' }}
                </a>
                <a href="{{ route('admin') }}" class="text-[#527B78] hover:text-[#153D46] font-semibold transition-colors">
                    Admin Portal &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleTab(tabId) {
        const loginTab = document.getElementById('btn-login-tab');
        const registerTab = document.getElementById('btn-register-tab');
        const loginPanel = document.getElementById('login-form-panel');
        const registerPanel = document.getElementById('register-form-panel');

        if (tabId === 'login-tab') {
            loginTab.className = "py-2.5 rounded-lg bg-[#153D46] text-white shadow-sm transition-all cursor-pointer";
            registerTab.className = "py-2.5 rounded-lg text-[#153D46]/70 hover:text-[#153D46] transition-all cursor-pointer";
            loginPanel.classList.remove('hidden');
            registerPanel.classList.add('hidden');
        } else {
            loginTab.className = "py-2.5 rounded-lg text-[#153D46]/70 hover:text-[#153D46] transition-all cursor-pointer";
            registerTab.className = "py-2.5 rounded-lg bg-[#153D46] text-white shadow-sm transition-all cursor-pointer";
            loginPanel.classList.add('hidden');
            registerPanel.classList.remove('hidden');
        }
    }
</script>
@endsection

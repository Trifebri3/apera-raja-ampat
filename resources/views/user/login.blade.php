@extends('layouts.user')

@section('title', session('locale', 'id') == 'en' ? 'Traveler Login - Dayan Dive Homestay' : 'Login Wisatawan - Dayan Dive Homestay')

@section('content')
@php
    $lang = session('locale', 'id');
@endphp
<div class="max-w-md mx-auto px-6 py-16 text-deep-sea">
    
    <!-- Header -->
    <div class="text-center space-y-2 mb-8">
        <span class="text-xs font-bold text-cyan-bright uppercase tracking-widest">
            {{ $lang == 'en' ? 'Dayan Dive Homestay Traveler Portal' : 'Portal Wisatawan Dayan Dive Homestay' }}
        </span>
        <h2 class="text-3xl font-extrabold tracking-tight text-deep-sea">
            {{ $lang == 'en' ? 'Access Your Dashboard' : 'Masuk ke Dashboard Anda' }}
        </h2>
        <p class="text-xs text-slate-500 max-w-sm mx-auto leading-relaxed">
            {{ $lang == 'en' 
                ? 'Track your carbon footprint offsets, check active conservation challenges, and print your certified eco-piagam.' 
                : 'Pantau serapan karbon perjalanan Anda, ikuti tantangan konservasi laut, dan cetak sertifikat lingkungan resmi Anda.' }}
        </p>
    </div>

    <!-- Main Container -->
    <div class="glass-panel p-6 md:p-8 rounded-2xl border border-slate-200 bg-white shadow-lg space-y-6">
        
        <!-- Auth Error Alert -->
        @if($errors->has('auth_error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-3 rounded-lg text-xs flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ $errors->first('auth_error') }}</span>
        </div>
        @endif

        @if($errors->has('cert_error'))
        <div class="bg-amber-50 border border-amber-200 text-amber-800 p-3 rounded-lg text-xs flex items-center gap-2">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>{{ $errors->first('cert_error') }}</span>
        </div>
        @endif

        <!-- Tab Headers -->
        <div class="flex border-b border-slate-100 pb-0.5 text-xs font-bold text-slate-400">
            <button onclick="toggleTab('login-tab')" id="btn-login-tab" class="flex-1 pb-3 text-center border-b-2 border-slate-900 text-deep-sea transition-all">
                {{ $lang == 'en' ? 'Sign In' : 'Masuk' }}
            </button>
            <button onclick="toggleTab('register-tab')" id="btn-register-tab" class="flex-1 pb-3 text-center border-b-2 border-transparent hover:text-deep-sea transition-all">
                {{ $lang == 'en' ? 'Register Account' : 'Daftar Akun Baru' }}
            </button>
        </div>

        <!-- Login Form Panel -->
        <div id="login-form-panel" class="space-y-4">
            <form action="{{ route('traveler.login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">{{ $lang == 'en' ? 'Email Address' : 'Alamat Email' }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@contoh.com" class="w-full mt-1 px-3 py-2 bg-white border border-slate-250 rounded-lg text-xs text-deep-sea focus:outline-none focus:border-cyan-bright">
                </div>

                <div>
                    <div class="flex justify-between items-center">
                        <label class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">
                            {{ $lang == 'en' ? 'Password or Booking Code' : 'Kata Sandi atau Kode Booking' }}
                        </label>
                        <span class="text-[8px] text-slate-400 font-semibold uppercase tracking-wider">
                            {{ $lang == 'en' ? 'e.g. #DB-00001' : 'Contoh: #DB-00001' }}
                        </span>
                    </div>
                    <input type="text" name="password_or_code" required placeholder="{{ $lang == 'en' ? 'Enter password or #DB-xxxxx code' : 'Masukkan password atau kode #DB-xxxxx' }}" class="w-full mt-1 px-3 py-2 bg-white border border-slate-250 rounded-lg text-xs text-deep-sea focus:outline-none focus:border-cyan-bright">
                    <p class="text-[9px] text-slate-400 leading-snug mt-1.5">
                        {{ $lang == 'en' 
                            ? '*You can log in instantly by entering the email and Booking Code (#DB-xxxxx) you received during booking confirmation.' 
                            : '*Anda dapat masuk secara instan menggunakan alamat email dan Kode Booking (#DB-xxxxx) yang didapatkan saat memesan paket ekowisata.' }}
                    </p>
                </div>

                <button type="submit" class="w-full py-3.5 btn-cyan-solid text-white font-bold text-xs uppercase tracking-wider rounded-lg transition-all flex items-center justify-center gap-1.5 shadow">
                    <i class="fa-solid fa-right-to-bracket"></i> {{ $lang == 'en' ? 'Sign In to Dayan Dive Homestay' : 'Masuk ke Dayan Dive Homestay' }}
                </button>
            </form>
        </div>

        <!-- Register Form Panel -->
        <div id="register-form-panel" class="hidden space-y-4">
            <form action="{{ route('traveler.register') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">{{ $lang == 'en' ? 'Full Name' : 'Nama Lengkap' }}</label>
                    <input type="text" name="name" required placeholder="{{ $lang == 'en' ? 'Your full name' : 'Nama Lengkap Anda' }}" class="w-full mt-1 px-3 py-2 bg-white border border-slate-250 rounded-lg text-xs text-deep-sea focus:outline-none focus:border-cyan-bright">
                    @error('name') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">{{ $lang == 'en' ? 'Email Address' : 'Alamat Email' }}</label>
                    <input type="email" name="email" required placeholder="email@contoh.com" class="w-full mt-1 px-3 py-2 bg-white border border-slate-250 rounded-lg text-xs text-deep-sea focus:outline-none focus:border-cyan-bright">
                    @error('email') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">{{ $lang == 'en' ? 'Password' : 'Kata Sandi Baru' }}</label>
                    <input type="password" name="password" required placeholder="••••••••" class="w-full mt-1 px-3 py-2 bg-white border border-slate-250 rounded-lg text-xs text-deep-sea focus:outline-none focus:border-cyan-bright">
                    @error('password') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full py-3.5 btn-cyan-solid text-white font-bold text-xs uppercase tracking-wider rounded-lg transition-all flex items-center justify-center gap-1.5 shadow">
                    <i class="fa-solid fa-user-plus"></i> {{ $lang == 'en' ? 'Create Traveler Account' : 'Daftar Akun Eko-Wisatawan' }}
                </button>
            </form>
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
            loginTab.className = "flex-1 pb-3 text-center border-b-2 border-slate-900 text-deep-sea transition-all";
            registerTab.className = "flex-1 pb-3 text-center border-b-2 border-transparent hover:text-deep-sea transition-all";
            loginPanel.classList.remove('hidden');
            registerPanel.classList.add('hidden');
        } else {
            loginTab.className = "flex-1 pb-3 text-center border-b-2 border-transparent hover:text-deep-sea transition-all";
            registerTab.className = "flex-1 pb-3 text-center border-b-2 border-slate-900 text-deep-sea transition-all";
            loginPanel.classList.add('hidden');
            registerPanel.classList.remove('hidden');
        }
    }
</script>
@endsection


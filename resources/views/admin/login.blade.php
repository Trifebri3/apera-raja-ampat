@extends('layouts.admin')

@section('title', 'Admin Sign In - Dayan Dive Homestay')

@section('content')
<div class="max-w-md mx-auto px-6 py-20 text-deep-sea">
    
    <!-- Header -->
    <div class="text-center space-y-2 mb-8">
        <span class="text-xs font-bold text-cyan-bright uppercase tracking-widest">
            Dayan Dive Homestay Management System
        </span>
        <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight text-deep-sea">
            Administrator Portal
        </h2>
        <p class="text-xs text-slate-500 max-w-sm mx-auto leading-relaxed">
            Enter your credentials to modify conservation coordinates, team members, tour packages, educational articles, homepage content, and approve traveler certificates.
        </p>
    </div>

    <!-- Login card -->
    <div class="glass-panel p-6 md:p-8 rounded-2xl border border-slate-200 bg-white shadow-lg space-y-5">
        
        @if($errors->has('login_error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-850 p-3 rounded-lg text-xs flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
            <span>{{ $errors->first('login_error') }}</span>
        </div>
        @endif

        @if(session('admin_success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-3 rounded-lg text-xs flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('admin_success') }}</span>
        </div>
        @endif

        <form action="{{ route('admin.login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Admin Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="admin@dayandive.com" class="w-full mt-1 px-3 py-2 bg-white border border-slate-250 rounded-lg text-xs text-deep-sea focus:outline-none focus:border-cyan-bright">
            </div>

            <div>
                <label class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full mt-1 px-3 py-2 bg-white border border-slate-250 rounded-lg text-xs text-deep-sea focus:outline-none focus:border-cyan-bright">
            </div>

            <button type="submit" class="w-full py-3.5 btn-cyan-solid text-white font-bold text-xs uppercase tracking-wider rounded-lg transition-all flex items-center justify-center gap-1.5 shadow">
                <i class="fa-solid fa-lock"></i> Authorize & Enter
            </button>
        </form>
    </div>

</div>
@endsection


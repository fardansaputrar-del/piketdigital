@extends('layouts.auth')

@section('title', 'Daftar Akun Baru')

@section('content')
<div class="max-w-5xl w-full mx-auto" x-data="{
    name: '{{ old('name') }}',
    email: '{{ old('email') }}',
    password: '',
    password_confirmation: '',
    showPassword: false,
    loading: false
}">
    <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800 rounded-3xl shadow-card overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        
        <!-- Left Side: Brand Showcase (Desktop) -->
        <div class="lg:col-span-5 bg-gradient-to-br from-blue-950 via-slate-900 to-brand-950 p-8 sm:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800/80 relative overflow-hidden">
            <!-- Background Glow -->
            <div class="absolute -bottom-24 -left-24 w-60 h-60 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>

            <div>
                <!-- Brand Header -->
                <a href="{{ route('dashboard') }}" class="inline-flex items-center space-x-3 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-brand-600 to-sky-500 flex items-center justify-center text-white shadow-lg shadow-brand-500/30 group-hover:scale-105 transition-transform">
                        <i data-lucide="calendar-check-2" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="text-xl font-extrabold tracking-tight text-white group-hover:text-brand-300 transition">PiketDigital</div>
                        <div class="text-[11px] font-semibold text-brand-400 tracking-wider uppercase">Class Duty Roster</div>
                    </div>
                </a>

                <div class="mt-8 space-y-4">
                    <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-300 border border-emerald-500/20">
                        <i data-lucide="user-plus" class="w-3.5 h-3.5 text-emerald-400"></i>
                        <span>Registrasi Pengguna</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-white leading-tight">
                        Mulai Transformasi Roster Digital Kelas Anda.
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                        Daftar akun sekarang untuk mendapatkan akses penuh ke manajemen anggota piket, verifikasi kebersihan, serta rekap denda kas kelas.
                    </p>
                </div>

                <!-- Feature Badges -->
                <div class="mt-6 space-y-2.5">
                    <div class="flex items-center space-x-3 text-xs text-slate-300 bg-slate-800/40 p-2.5 rounded-xl border border-slate-700/40">
                        <div class="w-6 h-6 rounded-lg bg-brand-500/20 text-brand-400 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="font-medium">Autentikasi aman & privasi terjamin</span>
                    </div>
                    <div class="flex items-center space-x-3 text-xs text-slate-300 bg-slate-800/40 p-2.5 rounded-xl border border-slate-700/40">
                        <div class="w-6 h-6 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="users-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="font-medium">Kelola puluhan anggota dengan mudah</span>
                    </div>
                    <div class="flex items-center space-x-3 text-xs text-slate-300 bg-slate-800/40 p-2.5 rounded-xl border border-slate-700/40">
                        <div class="w-6 h-6 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="camera" class="w-3.5 h-3.5"></i>
                        </div>
                        <span class="font-medium">Verifikasi foto dokumentasi kebersihan</span>
                    </div>
                </div>
            </div>

            <!-- Guarantee Box -->
            <div class="mt-8 pt-6 border-t border-slate-800/80">
                <div class="flex items-center space-x-3 text-xs text-slate-400">
                    <div class="w-8 h-8 rounded-xl bg-slate-800/80 flex items-center justify-center text-emerald-400 border border-slate-700">
                        <i data-lucide="check-check" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-300">Siap Pakai & Cepat</p>
                        <p class="text-[11px] text-slate-500">Langsung diarahkan ke dashboard setelah registrasi.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Registration Form -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
            <div class="max-w-md w-full mx-auto">
                
                <!-- Back Link for Convenience -->
                <div class="mb-6 flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center space-x-1.5 text-xs font-semibold text-slate-400 hover:text-white transition group">
                        <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
                        <span>Ke Beranda</span>
                    </a>
                    <span class="text-xs text-slate-500">PiketDigital Auth</span>
                </div>

                <!-- Form Header -->
                <div class="space-y-1 mb-8">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        Buat Akun Baru ✨
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-400">
                        Isi formulir pendaftaran di bawah ini untuk memulai.
                    </p>
                </div>

                <!-- Validation Alerts -->
                @if ($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-950/60 border border-rose-800/80 text-rose-200 text-xs space-y-1">
                    <div class="flex items-center space-x-2 font-bold text-rose-300">
                        <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Gagal Mendaftar</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-rose-300/90 pl-1">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Register Form -->
                <form method="POST" action="{{ route('register.submit') }}" @submit="loading = true" class="space-y-4">
                    @csrf

                    <!-- Name Input -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Nama Lengkap
                        </label>
                        <div class="relative rounded-2xl">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <input id="name" 
                                   name="name" 
                                   type="text" 
                                   x-model="name"
                                   required 
                                   autocomplete="name" 
                                   placeholder="Contoh: Muhammad Fardan"
                                   class="block w-full pl-10 pr-4 py-3 bg-slate-800/60 border @error('name') border-rose-500 ring-1 ring-rose-500 @else border-slate-700/80 hover:border-slate-600 focus:border-brand-500 @enderror rounded-2xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition">
                        </div>
                        @error('name')
                        <p class="mt-1.5 text-xs text-rose-400 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Alamat Email
                        </label>
                        <div class="relative rounded-2xl">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <input id="email" 
                                   name="email" 
                                   type="email" 
                                   x-model="email"
                                   required 
                                   autocomplete="email" 
                                   placeholder="nama@email.com"
                                   class="block w-full pl-10 pr-4 py-3 bg-slate-800/60 border @error('email') border-rose-500 ring-1 ring-rose-500 @else border-slate-700/80 hover:border-slate-600 focus:border-brand-500 @enderror rounded-2xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition">
                        </div>
                        @error('email')
                        <p class="mt-1.5 text-xs text-rose-400 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-bold text-slate-300 uppercase tracking-wider">
                                Kata Sandi
                            </label>
                            <span class="text-[11px] text-slate-500 font-medium">Min. 8 karakter</span>
                        </div>
                        <div class="relative rounded-2xl">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input id="password" 
                                   name="password" 
                                   :type="showPassword ? 'text' : 'password'" 
                                   x-model="password"
                                   required 
                                   autocomplete="new-password" 
                                   placeholder="Minimal 8 karakter"
                                   class="block w-full pl-10 pr-11 py-3 bg-slate-800/60 border @error('password') border-rose-500 ring-1 ring-rose-500 @else border-slate-700/80 hover:border-slate-600 focus:border-brand-500 @enderror rounded-2xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition">
                            <button type="button" 
                                    @click="showPassword = !showPassword" 
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-slate-300 transition">
                                <i x-show="!showPassword" data-lucide="eye" class="w-4 h-4"></i>
                                <i x-show="showPassword" data-lucide="eye-off" class="w-4 h-4" x-cloak></i>
                            </button>
                        </div>
                        @error('password')
                        <p class="mt-1.5 text-xs text-rose-400 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Confirmation Input -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Ulangi Kata Sandi
                        </label>
                        <div class="relative rounded-2xl">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <i data-lucide="shield-check" class="w-4 h-4"></i>
                            </div>
                            <input id="password_confirmation" 
                                   name="password_confirmation" 
                                   :type="showPassword ? 'text' : 'password'" 
                                   x-model="password_confirmation"
                                   required 
                                   autocomplete="new-password" 
                                   placeholder="Ulangi kata sandi di atas"
                                   class="block w-full pl-10 pr-4 py-3 bg-slate-800/60 border border-slate-700/80 hover:border-slate-600 focus:border-brand-500 rounded-2xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" 
                                :disabled="loading"
                                class="w-full py-3.5 px-4 rounded-2xl bg-gradient-to-r from-brand-600 via-blue-600 to-brand-600 hover:from-brand-500 hover:to-blue-500 text-white font-bold text-sm shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 focus:ring-offset-slate-900 transition-all duration-200 flex items-center justify-center space-x-2 disabled:opacity-60 disabled:cursor-not-allowed group">
                            <span x-show="!loading">Daftar Akun Sekarang</span>
                            <i x-show="!loading" data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                            <span x-show="loading" class="flex items-center space-x-2" x-cloak>
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Mendaftarkan...</span>
                            </span>
                        </button>
                    </div>
                </form>

                <!-- Footer Sign In Navigation -->
                <div class="mt-8 pt-6 border-t border-slate-800/80 text-center text-xs text-slate-400">
                    <span>Sudah memiliki akun?</span>
                    <a href="{{ route('login') }}" class="font-bold text-brand-400 hover:text-brand-300 ml-1.5 transition underline-offset-4 hover:underline">
                        Masuk di Sini
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection

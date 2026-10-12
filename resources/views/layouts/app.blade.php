<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50 antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jadwal Piket Digital') - Duty Roster System</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5', // Deep Indigo Primary
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    },
                    boxShadow: {
                        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                        'card': '0 0 0 1px rgba(0, 0, 0, 0.05), 0 2px 4px rgba(0,0,0,0.05)',
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom scrollbar for modern feel */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    @stack('styles')
</head>
<body class="h-full flex flex-col font-sans text-slate-800 bg-slate-50 min-h-screen"
      x-data="{
          mobileMenuOpen: false,
          currentTime: '',
          initClock() {
              const update = () => {
                  const now = new Date();
                  this.currentTime = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
              };
              update();
              setInterval(update, 1000);
          }
      }"
      x-init="initClock(); $nextTick(() => { lucide.createIcons(); });">

    <!-- Toast Notification Container -->
    <div x-data="{
            show: false,
            type: 'success',
            message: '',
            timeout: null,
            trigger(detail) {
                this.type = detail.type || 'success';
                this.message = detail.message || '';
                this.show = true;
                clearTimeout(this.timeout);
                this.timeout = setTimeout(() => { this.show = false; }, 4000);
                this.$nextTick(() => lucide.createIcons());
            }
         }"
         x-on:toast.window="trigger($event.detail)"
         @if(session('toast'))
         x-init="trigger({{ json_encode(session('toast')) }})"
         @endif
         class="fixed top-5 right-5 z-50 max-w-md w-full pointer-events-none p-4"
         x-cloak>
        <div x-show="show"
             x-transition:enter="transform ease-out duration-300 transition"
             x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4"
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="pointer-events-auto rounded-2xl p-4 shadow-xl border backdrop-blur-md flex items-center space-x-3"
             :class="{
                 'bg-white/95 border-emerald-200 text-emerald-900 shadow-emerald-500/10': type === 'success',
                 'bg-white/95 border-rose-200 text-rose-900 shadow-rose-500/10': type === 'error',
                 'bg-white/95 border-amber-200 text-amber-900 shadow-amber-500/10': type === 'warning',
                 'bg-white/95 border-brand-200 text-brand-900 shadow-brand-500/10': type === 'info'
             }">
            
            <!-- Icon -->
            <div class="flex-shrink-0 w-10 h-10 rounded-xl flex items-center justify-center"
                 :class="{
                     'bg-emerald-100 text-emerald-600': type === 'success',
                     'bg-rose-100 text-rose-600': type === 'error',
                     'bg-amber-100 text-amber-600': type === 'warning',
                     'bg-brand-100 text-brand-600': type === 'info'
                 }">
                <template x-if="type === 'success'"><i data-lucide="check-circle-2" class="w-5 h-5"></i></template>
                <template x-if="type === 'error'"><i data-lucide="alert-circle" class="w-5 h-5"></i></template>
                <template x-if="type === 'warning'"><i data-lucide="alert-triangle" class="w-5 h-5"></i></template>
                <template x-if="type === 'info'"><i data-lucide="info" class="w-5 h-5"></i></template>
            </div>

            <!-- Message -->
            <div class="flex-1 text-sm font-medium" x-text="message"></div>

            <!-- Dismiss -->
            <button @click="show = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg transition">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-slate-200/80 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand Logo -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-500 flex items-center justify-center text-white shadow-md shadow-brand-500/25 group-hover:scale-105 transition-transform">
                            <i data-lucide="calendar-check-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-lg font-bold tracking-tight text-slate-900 group-hover:text-brand-600 transition">PiketDigital</span>
                            <span class="ml-1.5 px-2 py-0.5 text-[10px] font-semibold tracking-wider text-brand-700 bg-brand-50 border border-brand-200/60 rounded-full uppercase">Roster</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}" 
                       class="px-3.5 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="{{ route('members.index') }}" 
                       class="px-3.5 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('members.*') ? 'bg-brand-50 text-brand-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <span>Kelola Anggota</span>
                    </a>

                    <a href="{{ route('schedules.print') }}" target="_blank"
                       class="px-3.5 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center space-x-1.5 text-slate-600 hover:text-slate-900 hover:bg-slate-100/70">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Cetak Roster</span>
                    </a>
                </nav>

                <!-- Right Side Widget: Realtime Clock & Quick Help -->
                <div class="hidden sm:flex items-center space-x-3">
                    <div class="flex items-center space-x-2 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200">
                        <i data-lucide="clock" class="w-3.5 h-3.5 text-brand-600 animate-pulse"></i>
                        <span x-text="currentTime">--:--:-- WIB</span>
                    </div>
                </div>

                <!-- Mobile Menu Hamburger Button -->
                <div class="flex md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" 
                            type="button" 
                            class="p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none transition">
                        <i x-show="!mobileMenuOpen" data-lucide="menu" class="w-6 h-6"></i>
                        <i x-show="mobileMenuOpen" data-lucide="x" class="w-6 h-6" x-cloak></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden border-b border-slate-200 bg-white px-4 pt-2 pb-4 space-y-1"
             x-cloak>
            <a href="{{ route('dashboard') }}" 
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-700 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5 text-brand-600"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="{{ route('members.index') }}" 
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('members.*') ? 'bg-brand-50 text-brand-700 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                <i data-lucide="users" class="w-5 h-5 text-brand-600"></i>
                <span>Kelola Anggota</span>
            </a>

            <a href="{{ route('schedules.print') }}" target="_blank"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50">
                <i data-lucide="printer" class="w-5 h-5 text-brand-600"></i>
                <span>Cetak Roster (PDF)</span>
            </a>

            <div class="pt-2 border-t border-slate-100 mt-2 flex items-center justify-between text-xs text-slate-500 px-3">
                <span>Waktu Server Saat Ini:</span>
                <span class="font-semibold text-slate-700" x-text="currentTime"></span>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-slate-200/80 bg-white/60 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></div>
                <span class="font-medium text-slate-700">PiketDigital System</span>
                <span>&bull;</span>
                <span>Laravel 11 & Tailwind CSS</span>
            </div>
            <div>
                &copy; {{ date('Y') }} Sistem Jadwal Piket & Rekapitulasi Roster. Seluruh Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>

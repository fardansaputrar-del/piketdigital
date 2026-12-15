<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50 dark:bg-[#0b0f19] antialiased transition-colors duration-200">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jadwal Piket Digital') - Duty Roster System</title>
    
    <!-- Dark Mode Init Script (Prevents FOUC) -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb', // Royal Blue Primary
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#172554',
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

        .dark ::-webkit-scrollbar-track {
            background: #0f172a;
        }
        .dark ::-webkit-scrollbar-thumb {
            background: #334155;
        }
        .dark ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
    </style>
    @stack('styles')
</head>
<body class="h-full flex flex-col font-sans text-slate-800 dark:text-slate-100 bg-slate-50 dark:bg-[#0b0f19] min-h-screen transition-colors duration-200"
      x-data="{
          mobileMenuOpen: false,
          currentTime: '',
          isDarkMode: document.documentElement.classList.contains('dark'),
          toggleTheme() {
              if (document.documentElement.classList.contains('dark')) {
                  document.documentElement.classList.remove('dark');
                  localStorage.setItem('theme', 'light');
                  this.isDarkMode = false;
              } else {
                  document.documentElement.classList.add('dark');
                  localStorage.setItem('theme', 'dark');
                  this.isDarkMode = true;
              }
              this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
          },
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
    <header class="sticky top-0 z-40 bg-white/85 dark:bg-slate-900/85 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand Logo -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-sky-500 flex items-center justify-center text-white shadow-md shadow-brand-500/25 group-hover:scale-105 transition-transform">
                            <i data-lucide="calendar-check-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 transition">PiketDigital</span>
                            <span class="ml-1.5 px-2 py-0.5 text-[10px] font-semibold tracking-wider text-brand-700 dark:text-brand-300 bg-brand-50 dark:bg-brand-950/80 border border-brand-200/60 dark:border-brand-800/60 rounded-full uppercase">Roster</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}" 
                       class="px-3 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-700 font-bold dark:bg-brand-950/70 dark:text-brand-300 dark:border dark:border-brand-800/60' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100/70 dark:hover:bg-slate-800/70' }}">
                        <i data-lucide="calendar-days" class="w-4 h-4"></i>
                        <span>Jadwal Piket</span>
                    </a>

                    <!-- Piket MBG (3 Siswa) Menu -->
                    <a href="{{ route('mbg.index') }}" 
                       class="px-3 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('mbg.*') ? 'bg-amber-50 text-amber-800 font-bold dark:bg-amber-950/60 dark:text-amber-300 dark:border dark:border-amber-700/60' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100/70 dark:hover:bg-slate-800/70' }}">
                        <i data-lucide="utensils" class="w-4 h-4 text-amber-600 dark:text-amber-400"></i>
                        <span>Piket MBG</span>
                        <span class="px-1.5 py-0.2 text-[9px] font-black uppercase rounded-full bg-amber-100 dark:bg-amber-900/80 text-amber-800 dark:text-amber-200 border border-amber-300/40">3 Petugas</span>
                    </a>
                    
                    <a href="{{ route('members.index') }}" 
                       class="px-3 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('members.*') ? 'bg-brand-50 text-brand-700 font-bold dark:bg-brand-950/70 dark:text-brand-300 dark:border dark:border-brand-800/60' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100/70 dark:hover:bg-slate-800/70' }}">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <span>Anggota</span>
                    </a>

                    <a href="{{ route('fines.index') }}" 
                       class="px-3 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('fines.*') ? 'bg-brand-50 text-brand-700 font-bold dark:bg-brand-950/70 dark:text-brand-300 dark:border dark:border-brand-800/60' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100/70 dark:hover:bg-slate-800/70' }}">
                        <i data-lucide="receipt" class="w-4 h-4"></i>
                        <span>Denda Kas</span>
                    </a>

                    <a href="{{ route('schedules.print') }}" target="_blank"
                       class="px-3 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center space-x-1.5 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100/70 dark:hover:bg-slate-800/70">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Cetak</span>
                    </a>

                    @if(Auth::check() && Auth::user()->isAdmin())
                    <a href="{{ route('admin.index') }}" 
                       class="px-3 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('admin.*') ? 'bg-brand-600 text-white shadow-sm font-bold' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100/70 dark:hover:bg-slate-800/70' }}">
                        <i data-lucide="shield-check" class="w-4 h-4 {{ request()->routeIs('admin.*') ? 'text-white' : 'text-brand-600 dark:text-brand-400' }}"></i>
                        <span>Panel Admin</span>
                    </a>
                    @endif
                </nav>

                <!-- Right Side Widget: Theme Switcher, Realtime Clock & Auth Actions -->
                <div class="hidden sm:flex items-center space-x-2.5">
                    <!-- Realtime Clock -->
                    <div class="flex items-center space-x-2 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold border border-slate-200 dark:border-slate-700/80">
                        <i data-lucide="clock" class="w-3.5 h-3.5 text-brand-600 dark:text-brand-400 animate-pulse"></i>
                        <span x-text="currentTime">--:--:-- WIB</span>
                    </div>

                    <!-- Theme Toggle Button (Light/Dark Mode) -->
                    <button @click="toggleTheme()" 
                            type="button" 
                            aria-label="Ubah Mode Gelap / Terang"
                            class="flex items-center justify-center w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-amber-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition shadow-xs cursor-pointer focus:outline-none"
                            :title="isDarkMode ? 'Beralih ke Mode Terang (Light Mode)' : 'Beralih ke Mode Gelap (Dark Mode)'">
                        <template x-if="!isDarkMode">
                            <i data-lucide="moon" class="w-4 h-4 text-brand-600"></i>
                        </template>
                        <template x-if="isDarkMode">
                            <i data-lucide="sun" class="w-4 h-4 text-amber-400"></i>
                        </template>
                    </button>

                    @guest
                    <div class="flex items-center space-x-2 pl-2 border-l border-slate-200 dark:border-slate-700">
                        <a href="{{ route('login') }}" 
                           class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-brand-600 dark:hover:text-brand-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" 
                           class="px-3.5 py-1.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-brand-600 to-blue-500 hover:from-brand-500 hover:to-blue-400 shadow-sm shadow-brand-500/20 transition">
                            Daftar
                        </a>
                    </div>
                    @endguest

                    @auth
                    <!-- User Dropdown Menu -->
                    <div class="relative pl-2 border-l border-slate-200 dark:border-slate-700" x-data="{ userMenuOpen: false }">
                        <button @click="userMenuOpen = !userMenuOpen" 
                                @click.outside="userMenuOpen = false" 
                                type="button" 
                                class="flex items-center space-x-2.5 p-1 pl-2 pr-2.5 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:border-brand-300 dark:hover:border-brand-500 transition">
                            <div class="w-7 h-7 rounded-xl {{ Auth::user()->isAdmin() ? 'bg-gradient-to-tr from-brand-600 to-indigo-600' : 'bg-gradient-to-tr from-sky-500 to-teal-500' }} text-white flex items-center justify-center font-black text-xs shadow-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="text-left hidden lg:block">
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-200 max-w-[100px] truncate block">{{ Auth::user()->name }}</span>
                                <span class="text-[9px] font-black uppercase tracking-wider {{ Auth::user()->isAdmin() ? 'text-brand-600 dark:text-brand-400' : 'text-sky-600 dark:text-sky-400' }}">
                                    {{ Auth::user()->isAdmin() ? '👑 Admin' : '🎓 Siswa' }}
                                </span>
                            </div>
                            <span class="lg:hidden text-xs font-bold text-slate-800 dark:text-slate-200 max-w-[80px] truncate">{{ Auth::user()->name }}</span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 transition-transform" :class="{'rotate-180': userMenuOpen}"></i>
                        </button>

                        <div x-show="userMenuOpen" 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                             class="absolute right-0 mt-2 w-60 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 p-2 z-50 divide-y divide-slate-100 dark:divide-slate-800"
                             x-cloak>
                            <div class="px-3 py-2 space-y-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->name }}</p>
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider {{ Auth::user()->isAdmin() ? 'bg-brand-100 dark:bg-brand-950 text-brand-700 dark:text-brand-300' : 'bg-sky-100 dark:bg-sky-950 text-sky-700 dark:text-sky-300' }}">
                                        {{ Auth::user()->isAdmin() ? 'Admin' : 'Siswa' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <div class="py-1">
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl text-xs font-semibold text-brand-600 dark:text-brand-400 hover:bg-brand-50 dark:hover:bg-brand-950/50 transition">
                                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                                        <span>Panel Admin (Kelola Web)</span>
                                    </a>
                                @endif
                                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-brand-600 dark:hover:text-brand-400 transition">
                                    <i data-lucide="calendar-days" class="w-4 h-4"></i>
                                    <span>Lihat Jadwal Piket</span>
                                </a>
                                <a href="{{ route('mbg.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-amber-600 dark:hover:text-amber-400 transition">
                                    <i data-lucide="utensils" class="w-4 h-4 text-amber-500"></i>
                                    <span>Piket MBG (3 Siswa)</span>
                                </a>
                            </div>
                            <div class="pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center space-x-2 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition text-left">
                                        <i data-lucide="log-out" class="w-4 h-4"></i>
                                        <span>Keluar (Logout)</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endauth
                </div>

                <!-- Mobile Menu Hamburger & Theme Button -->
                <div class="flex items-center space-x-2 md:hidden">
                    <button @click="toggleTheme()" 
                            type="button" 
                            aria-label="Ubah Mode Gelap / Terang"
                            class="p-2 rounded-xl text-slate-600 dark:text-amber-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700">
                        <template x-if="!isDarkMode">
                            <i data-lucide="moon" class="w-5 h-5 text-brand-600"></i>
                        </template>
                        <template x-if="isDarkMode">
                            <i data-lucide="sun" class="w-5 h-5 text-amber-400"></i>
                        </template>
                    </button>

                    <button @click="mobileMenuOpen = !mobileMenuOpen" 
                            type="button" 
                            class="p-2 rounded-xl text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none transition">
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
             class="md:hidden border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 pt-2 pb-4 space-y-1"
             x-cloak>
            <a href="{{ route('dashboard') }}" 
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-brand-50 dark:bg-brand-950/70 text-brand-700 dark:text-brand-300 font-bold' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                <i data-lucide="calendar-days" class="w-5 h-5 text-brand-600 dark:text-brand-400"></i>
                <span>Jadwal Piket Siswa</span>
            </a>

            <a href="{{ route('mbg.index') }}" 
               class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('mbg.*') ? 'bg-amber-50 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300 font-bold' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                <div class="flex items-center space-x-3">
                    <i data-lucide="utensils" class="w-5 h-5 text-amber-600 dark:text-amber-400"></i>
                    <span>Piket MBG (Makan Bergizi)</span>
                </div>
                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-amber-100 dark:bg-amber-900/60 text-amber-800 dark:text-amber-200">3 Petugas</span>
            </a>
            
            <a href="{{ route('members.index') }}" 
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('members.*') ? 'bg-brand-50 dark:bg-brand-950/70 text-brand-700 dark:text-brand-300 font-bold' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                <i data-lucide="users" class="w-5 h-5 text-brand-600 dark:text-brand-400"></i>
                <span>Daftar Anggota</span>
            </a>

            <a href="{{ route('fines.index') }}" 
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('fines.*') ? 'bg-brand-50 dark:bg-brand-950/70 text-brand-700 dark:text-brand-300 font-bold' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                <i data-lucide="receipt" class="w-5 h-5 text-brand-600 dark:text-brand-400"></i>
                <span>Denda Kas Piket</span>
            </a>

            <a href="{{ route('schedules.print') }}" target="_blank"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800">
                <i data-lucide="printer" class="w-5 h-5 text-brand-600 dark:text-brand-400"></i>
                <span>Cetak Roster (PDF)</span>
            </a>

            @if(Auth::check() && Auth::user()->isAdmin())
            <a href="{{ route('admin.index') }}" 
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.*') ? 'bg-brand-50 dark:bg-brand-950/70 text-brand-700 dark:text-brand-300 font-bold' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                <i data-lucide="shield-check" class="w-5 h-5 text-brand-600 dark:text-brand-400"></i>
                <span>Panel Admin</span>
            </a>
            @endif

            <!-- Mobile Theme Switcher -->
            <div class="pt-2 border-t border-slate-100 dark:border-slate-800 mt-2 flex items-center justify-between px-3 py-1">
                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Mode Tampilan:</span>
                <button @click="toggleTheme()" type="button" class="flex items-center space-x-2 px-3 py-1.5 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-amber-300">
                    <span x-text="isDarkMode ? '🌙 Mode Gelap' : '☀️ Mode Terang'"></span>
                </button>
            </div>

            @guest
            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 mt-2 grid grid-cols-2 gap-2">
                <a href="{{ route('login') }}" class="flex items-center justify-center space-x-1.5 py-2 px-3 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Masuk</span>
                </a>
                <a href="{{ route('register') }}" class="flex items-center justify-center space-x-1.5 py-2 px-3 rounded-xl text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 transition">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>Daftar</span>
                </a>
            </div>
            @endguest

            @auth
            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 mt-2 space-y-2">
                <div class="flex items-center space-x-2.5 px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800">
                    <div class="w-7 h-7 rounded-lg bg-brand-600 text-white flex items-center justify-center font-bold text-xs">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="px-1">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center space-x-2 py-2 px-3 rounded-xl text-xs font-bold text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 transition">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
            @endauth

            <div class="pt-2 border-t border-slate-100 dark:border-slate-800 mt-2 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 px-3">
                <span>Waktu Server:</span>
                <span class="font-semibold text-slate-700 dark:text-slate-300" x-text="currentTime"></span>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-slate-200/80 dark:border-slate-800 bg-white/60 dark:bg-slate-900/60 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500 dark:text-slate-400">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></div>
                <span class="font-medium text-slate-700 dark:text-slate-300">PiketDigital System</span>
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

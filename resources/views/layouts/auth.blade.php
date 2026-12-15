<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-900 antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Autentikasi') - PiketDigital Roster</title>
    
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
                        'glow': '0 0 50px -10px rgba(37, 99, 235, 0.35)',
                        'card': '0 20px 40px -15px rgba(0, 0, 0, 0.3)',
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
    </style>
    @stack('styles')
</head>
<body class="min-h-full flex flex-col font-sans text-slate-100 bg-[#0b0f19] relative overflow-x-hidden selection:bg-brand-500 selection:text-white"
      x-init="$nextTick(() => { lucide.createIcons(); });">

    <!-- Ambient Glowing Background Spheres -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-brand-600/25 rounded-full blur-[128px]"></div>
        <div class="absolute top-1/2 -right-40 w-96 h-96 bg-sky-500/20 rounded-full blur-[140px]"></div>
        <div class="absolute -bottom-40 left-1/3 w-80 h-80 bg-blue-600/20 rounded-full blur-[128px]"></div>
        <!-- Grid pattern overlay -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b15_1px,transparent_1px),linear-gradient(to_bottom,#1e293b15_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_50%,#000_70%,transparent_100%)]"></div>
    </div>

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
             class="pointer-events-auto rounded-2xl p-4 shadow-xl border backdrop-blur-md flex items-center space-x-3 bg-slate-900/95"
             :class="{
                 'border-emerald-500/50 text-emerald-200 shadow-emerald-500/10': type === 'success',
                 'border-rose-500/50 text-rose-200 shadow-rose-500/10': type === 'error',
                 'border-amber-500/50 text-amber-200 shadow-amber-500/10': type === 'warning',
                 'border-brand-500/50 text-brand-200 shadow-brand-500/10': type === 'info'
             }">
            
            <div class="flex-shrink-0 w-10 h-10 rounded-xl flex items-center justify-center"
                 :class="{
                     'bg-emerald-500/20 text-emerald-400': type === 'success',
                     'bg-rose-500/20 text-rose-400': type === 'error',
                     'bg-amber-500/20 text-amber-400': type === 'warning',
                     'bg-brand-500/20 text-brand-400': type === 'info'
                 }">
                <template x-if="type === 'success'"><i data-lucide="check-circle-2" class="w-5 h-5"></i></template>
                <template x-if="type === 'error'"><i data-lucide="alert-circle" class="w-5 h-5"></i></template>
                <template x-if="type === 'warning'"><i data-lucide="alert-triangle" class="w-5 h-5"></i></template>
                <template x-if="type === 'info'"><i data-lucide="info" class="w-5 h-5"></i></template>
            </div>

            <div class="flex-1 text-sm font-medium" x-text="message"></div>

            <button @click="show = false" class="text-slate-400 hover:text-slate-200 p-1 rounded-lg transition">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    <!-- Auth Content Slot -->
    <main class="flex-1 flex flex-col justify-center py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <!-- Simple Bottom Footer -->
    <footer class="py-6 text-center text-xs text-slate-500 border-t border-slate-800/60">
        <p>&copy; {{ date('Y') }} PiketDigital &bull; Sistem Jadwal Piket & Rekapitulasi Roster Digital</p>
    </footer>

    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>

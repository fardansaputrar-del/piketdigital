@extends('layouts.app')

@section('title', 'Jadwal Piket Siswa & Monitoring Kebersihan')

@section('content')
<div x-data="{
    openUploadProofModal: false,
    openViewProofModal: false,
    openDanaQrModal: false,
    copiedDana: false,
    copyDanaNumber(num) {
        if (!num) return;
        navigator.clipboard.writeText(num);
        this.copiedDana = true;
        setTimeout(() => { this.copiedDana = false; }, 2500);
    },
    uploadSchedule: { id: '', member_name: '', shift: '' },
    proofPreviewUrl: null,
    viewProofData: { imageUrl: '', memberName: '', timestamp: '', notes: '' },
    searchQuery: '',
    selectedDayFilter: 'Semua',
    filterMember(name, day) {
        if (this.selectedDayFilter !== 'Semua' && this.selectedDayFilter !== day) {
            return false;
        }
        if (this.searchQuery.trim() === '') {
            return true;
        }
        return name.toLowerCase().includes(this.searchQuery.toLowerCase());
    },
    openUploadModal(id, memberName, shift) {
        this.uploadSchedule = { id: id, member_name: memberName, shift: shift };
        this.proofPreviewUrl = null;
        this.openUploadProofModal = true;
        this.$nextTick(() => lucide.createIcons());
    },
    previewProofImage(event) {
        const file = event.target.files[0];
        if (file) {
            this.proofPreviewUrl = URL.createObjectURL(file);
        } else {
            this.proofPreviewUrl = null;
        }
    },
    openProofView(imageUrl, memberName, timestamp, notes) {
        this.viewProofData = {
            imageUrl: imageUrl,
            memberName: memberName,
            timestamp: timestamp,
            notes: notes
        };
        this.openViewProofModal = true;
        this.$nextTick(() => lucide.createIcons());
    },
    scrollToSearch() {
        const el = document.getElementById('search-roster-input');
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            el.focus();
        }
    }
}" class="space-y-8">

    <!-- 1. HERO HEADER SECTION (STUDENT TAILORED) -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-950 via-blue-950 to-slate-900 p-6 sm:p-10 text-white shadow-xl">
        <!-- Ambient Glow Elements -->
        <div class="absolute -right-12 -top-12 w-80 h-80 rounded-full bg-brand-500/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-12 -bottom-12 w-80 h-80 rounded-full bg-blue-500/20 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <!-- Left Info -->
            <div class="space-y-2.5">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-blue-200 text-xs font-semibold backdrop-blur-md">
                    <i data-lucide="{{ $greetingIcon }}" class="w-3.5 h-3.5 text-amber-300"></i>
                    <span>{{ $formattedDate }}</span>
                    <span>&bull;</span>
                    <span class="text-white font-bold">{{ $currentDayIndo }}</span>
                    <span>&bull;</span>
                    <span class="text-emerald-300 font-semibold">{{ $siteSettings['shift_time'] ?? 'Shift Sore' }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight">
                    Jadwal Piket Digital
                </h1>
                <p class="text-sm sm:text-base text-blue-200/90 max-w-2xl font-normal leading-relaxed">
                    Portal monitoring jadwal piket & kebersihan ruangan. Cek jadwal bertugasmu, pantau pelaksanaan piket hari ini, dan pastikan ruangan tetap bersih, rapi, serta nyaman.
                </p>
            </div>

            <!-- Right Student Action Buttons -->
            <div class="flex flex-wrap items-center gap-3">
                <button @click="openDanaQrModal = true; $nextTick(() => lucide.createIcons());" 
                        type="button" 
                        class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-gradient-to-r from-rose-600 via-red-600 to-sky-600 hover:from-rose-700 hover:to-sky-700 text-white text-sm font-semibold shadow-lg shadow-rose-600/25 hover:-translate-y-0.5 transition-all">
                    <i data-lucide="qr-code" class="w-4 h-4"></i>
                    <span>Scan QRIS / Bayar TF</span>
                </button>

                <button @click="scrollToSearch()" 
                        type="button" 
                        class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-gradient-to-r from-brand-500 to-blue-600 hover:from-brand-600 hover:to-blue-700 text-white text-sm font-semibold shadow-lg shadow-brand-600/30 hover:shadow-brand-600/40 hover:-translate-y-0.5 transition-all">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span>Cari Jadwal Saya</span>
                </button>

                <a href="{{ route('schedules.print') }}" target="_blank"
                   class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-white text-slate-900 hover:bg-slate-100 text-sm font-bold shadow-md hover:-translate-y-0.5 transition-all">
                    <i data-lucide="printer" class="w-4 h-4 text-brand-600"></i>
                    <span>Cetak Roster (PDF)</span>
                </a>
            </div>
        </div>
    </div>

    @auth
        @if(Auth::user()->isAdmin())
        <div class="rounded-2xl p-4 bg-gradient-to-r from-brand-600 to-indigo-700 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-md">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                    <i data-lucide="shield-check" class="w-5 h-5 text-amber-300"></i>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-200">Mode Administrator Terdeteksi</p>
                    <p class="text-sm font-semibold">Anda sedang melihat tampilan jadwal siswa. Untuk kelola anggota, reset, dan acak roster, buka Panel Admin.</p>
                </div>
            </div>
            <a href="{{ route('admin.index') }}" class="shrink-0 inline-flex items-center space-x-2 px-4 py-2 rounded-xl bg-white text-brand-700 text-xs font-extrabold hover:bg-brand-50 transition shadow-sm">
                <span>Buka Panel Admin</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
        @else
        <div class="rounded-2xl p-4 bg-sky-50 dark:bg-slate-900 border border-sky-200 dark:border-slate-800 text-sky-900 dark:text-sky-200 flex items-center space-x-3 shadow-xs">
            <div class="w-9 h-9 rounded-xl bg-sky-100 dark:bg-sky-950/80 text-sky-600 dark:text-sky-400 flex items-center justify-center shrink-0">
                <i data-lucide="graduation-cap" class="w-5 h-5"></i>
            </div>
            <div class="text-xs">
                <p class="font-bold text-slate-900 dark:text-white">Selamat Datang, {{ Auth::user()->name }}! (Akun Siswa)</p>
                <p class="text-slate-600 dark:text-slate-400 mt-0.5">Anda memiliki hak akses untuk memantau jadwal piket kelas harian, tim piket MBG, dan rekap denda kas.</p>
            </div>
        </div>
        @endif
    @endauth

    <!-- 2. STATS & INFO OVERVIEW CARDS FOR STUDENTS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Total Anggota / Siswa -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-soft relative overflow-hidden group hover:border-brand-300 dark:hover:border-brand-500 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Anggota</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $totalMembers }}</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-brand-50 dark:bg-brand-950/80 text-brand-600 dark:text-brand-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs font-medium text-slate-500 dark:text-slate-400">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                <span><strong class="text-slate-800 dark:text-slate-200">{{ $activeMembers }}</strong> Siswa Aktif Piket</span>
            </div>
        </div>

        <!-- Petugas Hari Ini -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-soft relative overflow-hidden group hover:border-amber-300 dark:hover:border-amber-500 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Piket Kebersihan</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $todayDutiesCount }}</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-amber-50 dark:bg-amber-950/80 text-amber-600 dark:text-amber-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs font-medium text-slate-500 dark:text-slate-400">
                <span class="text-amber-600 dark:text-amber-400 font-semibold">{{ $todayPendingCount }} Belum</span>
                <span class="text-emerald-600 dark:text-emerald-400 font-semibold">{{ $todayCompletedCount }} Selesai</span>
                @if($todaySkippedCount > 0)
                    <span class="text-rose-600 dark:text-rose-400 font-semibold">{{ $todaySkippedCount }} Izin/Bolos</span>
                @endif
            </div>
        </div>

        <!-- Penyelesaian Kebersihan (%) -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-soft relative overflow-hidden group hover:border-emerald-300 dark:hover:border-emerald-500 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Kebersihan Hari Ini</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $todayCompletionRate }}%</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 dark:bg-emerald-950/80 text-emerald-600 dark:text-emerald-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
            </div>
            <!-- Progress Bar -->
            <div class="mt-4 w-full bg-slate-100 dark:bg-slate-800 rounded-full h-2 overflow-hidden">
                <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-2 rounded-full transition-all duration-500" style="width: {{ $todayCompletionRate }}%"></div>
            </div>
        </div>

        <!-- Jam Pelaksanaan Shift Sore -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-soft relative overflow-hidden group hover:border-blue-300 dark:hover:border-blue-500 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Waktu Piket</span>
                    <div class="text-base sm:text-lg font-extrabold text-brand-700 dark:text-brand-300 truncate" title="{{ $siteSettings['shift_time'] ?? '16:00 - 17:30 WIB' }}">
                        {{ $siteSettings['shift_time'] ?? '16:00 - 17:30 WIB' }}
                    </div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-blue-50 dark:bg-blue-950/80 text-blue-600 dark:text-blue-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-slate-500 dark:text-slate-400 font-medium">
                <span class="inline-block px-2 py-0.5 rounded-md bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800 text-[10px] font-bold mr-1.5">Shift Sore</span>
                <span>Setiap Hari Kerja</span>
            </div>
        </div>

        <!-- Kas Denda Piket -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-soft relative overflow-hidden group hover:border-rose-300 dark:hover:border-rose-500 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Denda Kas</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
                        Rp {{ number_format($totalPaidFines, 0, ',', '.') }}
                    </div>
                </div>
                <a href="{{ route('fines.index') }}" title="Lihat Rekap Denda Uang Piket" class="w-11 h-11 rounded-2xl bg-rose-50 dark:bg-rose-950/80 text-rose-600 dark:text-rose-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="receipt" class="w-5 h-5"></i>
                </a>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs font-medium text-slate-500 dark:text-slate-400">
                <span class="text-rose-600 dark:text-rose-400 font-semibold">Rp {{ number_format($totalUnpaidFines, 0, ',', '.') }} belum</span>
                <button @click="openDanaQrModal = true; $nextTick(() => lucide.createIcons());" type="button" class="text-rose-600 dark:text-rose-400 hover:underline font-bold flex items-center space-x-1">
                    <i data-lucide="qr-code" class="w-3.5 h-3.5"></i>
                    <span>Scan QRIS &rarr;</span>
                </button>
            </div>
        </div>
    </div>

    <!-- TATA TERTIB & PIC KOORDINATOR BANNER -->
    @if(!empty($siteSettings['rules_note']) || !empty($siteSettings['coordinator_name']))
        <div class="rounded-3xl bg-gradient-to-r from-brand-50 to-blue-50 dark:from-brand-950/40 dark:to-blue-950/40 border border-brand-100/80 dark:border-brand-900/60 p-5 sm:p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-start space-x-3.5">
                <div class="w-10 h-10 rounded-2xl bg-brand-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-brand-500/20 mt-0.5">
                    <i data-lucide="info" class="w-5 h-5"></i>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Tata Tertib & Petunjuk Piket Kelas</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed max-w-3xl">
                        {{ $siteSettings['rules_note'] ?? 'Petugas piket wajib melaksanakan kebersihan setelah kegiatan usai, merapikan meja & kursi, membuang sampah, serta mengunci pintu.' }}
                    </p>
                </div>
            </div>

            @if(!empty($siteSettings['coordinator_name']))
                <div class="flex items-center space-x-3 bg-white dark:bg-slate-800 p-3 rounded-2xl border border-brand-200/60 dark:border-slate-700 shadow-xs shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-950 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase font-bold text-slate-400">Koordinator Piket</div>
                        <div class="text-xs font-bold text-slate-900 dark:text-white">{{ $siteSettings['coordinator_name'] }}</div>
                        @if(!empty($siteSettings['coordinator_phone']))
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['coordinator_phone']) }}" target="_blank" class="text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold hover:underline flex items-center space-x-1 mt-0.5">
                                <i data-lucide="phone" class="w-3 h-3"></i>
                                <span>{{ $siteSettings['coordinator_phone'] }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- 2.5 SECTION: PIKET MAKAN BERGIZI GRATIS (MBG) 3 ORANG HARI INI -->
    <div class="rounded-3xl bg-gradient-to-br from-amber-500/10 via-orange-500/5 to-transparent dark:from-amber-950/30 dark:via-slate-900 dark:to-slate-900 border border-amber-200/90 dark:border-amber-800/60 p-6 sm:p-8 shadow-soft space-y-6">
        <!-- Header -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-amber-200/60 dark:border-slate-800">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-amber-100 dark:bg-amber-950/80 text-amber-800 dark:text-amber-300 text-xs font-bold border border-amber-200/60 dark:border-amber-800 mb-2">
                    <i data-lucide="utensils" class="w-3.5 h-3.5 text-amber-600 dark:text-amber-400"></i>
                    <span>PROGRAM MBG NASIONAL</span>
                    <span>&bull;</span>
                    <span>3 PETUGAS PIKET HARI INI</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight flex items-center space-x-2">
                    <span>Petugas Piket Makan Bergizi Gratis (MBG) Hari Ini ({{ $dutyDay }})</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1 max-w-2xl leading-relaxed">
                    Setiap hari sekolah ada 3 orang siswa yang bertugas mengelola distribusi makan siang bergizi, memastikan seluruh teman menerima porsi lengkap, serta mengumpulkan wadah ompreng setelah makan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 border border-amber-200/80 dark:border-slate-700 text-xs font-bold text-amber-800 dark:text-amber-300 shadow-xs flex items-center space-x-1.5">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500"></i>
                    <span>{{ $todayMbgCompletedCount }}/{{ $todayMbgSchedules->count() }} Petugas Selesai</span>
                </div>

                <a href="{{ route('mbg.index') }}" 
                   class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-amber-600 hover:bg-amber-700 text-white shadow-md shadow-amber-600/20 transition">
                    <span>Kelola & Roster MBG &rarr;</span>
                </a>
            </div>
        </div>

        <!-- Menu & Porsi Bar -->
        <div class="p-4 rounded-2xl bg-white/90 dark:bg-slate-800/90 border border-amber-200/70 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-950 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <i data-lucide="soup" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 dark:text-slate-500 tracking-wider">Menu Makan Bergizi Hari Ini:</span>
                    <p class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">{{ $todayMbgMenu }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-900 px-3 py-1.5 rounded-xl border border-slate-200/60 dark:border-slate-800 shrink-0">
                <i data-lucide="package-check" class="w-4 h-4 text-emerald-500"></i>
                <span>{{ $todayMbgPortions }} Porsi Siswa</span>
            </div>
        </div>

        <!-- 3 Cards for the 3 MBG Officers -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse($todayMbgSchedules as $sched)
                @php
                    $log = $sched->todayDutyLog;
                    $isDone = $log && $log->status === \App\Models\MbgDutyLog::STATUS_COMPLETED;
                    $rolesMeta = [
                        1 => ['badge' => 'bg-blue-100 dark:bg-blue-950/80 text-blue-800 dark:text-blue-300 border-blue-200 dark:border-blue-800', 'desc' => 'Ambil box MBG & cek kelengkapan porsi makanan'],
                        2 => ['badge' => 'bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800', 'desc' => 'Bagikan porsi makanan secara tertib ke setiap siswa'],
                        3 => ['badge' => 'bg-amber-100 dark:bg-amber-950/80 text-amber-800 dark:text-amber-300 border-amber-200 dark:border-amber-800', 'desc' => 'Kumpulkan kotak/ompreng & bersihkan sisa makanan'],
                    ];
                    $roleMeta = $rolesMeta[$sched->slot] ?? $rolesMeta[1];
                @endphp
                <div class="rounded-2xl p-4 sm:p-5 border flex flex-col justify-between transition-all {{ $isDone ? 'bg-emerald-50/70 dark:bg-emerald-950/30 border-emerald-300 dark:border-emerald-800/70 shadow-sm' : 'bg-white dark:bg-slate-800/80 border-slate-200 dark:border-slate-700 shadow-sm' }}">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-lg border {{ $roleMeta['badge'] }}">
                                Petugas {{ $sched->slot }}: {{ $sched->role_name }}
                            </span>
                            @if($isDone)
                                <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-900 text-emerald-800 dark:text-emerald-200 border border-emerald-200">
                                    <i data-lucide="check" class="w-3 h-3 text-emerald-600"></i>
                                    <span>Selesai</span>
                                </span>
                            @else
                                <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 dark:bg-amber-900 text-amber-800 dark:text-amber-200 border border-amber-200">
                                    <i data-lucide="clock" class="w-3 h-3 text-amber-600"></i>
                                    <span>Bertugas</span>
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center space-x-3 pt-1">
                            <img src="{{ $sched->member->avatar_url }}" alt="{{ $sched->member->name }}" class="w-12 h-12 rounded-xl object-cover ring-2 {{ $isDone ? 'ring-emerald-400' : 'ring-amber-300 dark:ring-amber-500' }}">
                            <div class="min-w-0 flex-1">
                                <h4 class="font-bold text-slate-900 dark:text-white text-sm sm:text-base truncate">{{ $sched->member->name }}</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $sched->member->position }}</p>
                            </div>
                        </div>

                        <div class="text-[11px] text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-900/60 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800">
                            {{ $roleMeta['desc'] }}
                        </div>

                        @if($isDone && $log->completed_at)
                            <div class="text-[10px] text-emerald-700 dark:text-emerald-300 font-semibold flex items-center space-x-1">
                                <i data-lucide="check-check" class="w-3.5 h-3.5 text-emerald-500"></i>
                                <span>Selesai pukul {{ $log->completed_at->format('H:i') }} WIB</span>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700/80">
                        <form method="POST" action="{{ route('mbg.duty.toggle', $sched) }}">
                            @csrf
                            <button type="submit" 
                                    class="w-full py-2 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center space-x-1.5 {{ $isDone ? 'bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200' : 'bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white shadow-sm' }}">
                                <i data-lucide="{{ $isDone ? 'rotate-ccw' : 'check' }}" class="w-3.5 h-3.5"></i>
                                <span>{{ $isDone ? 'Batal Selesai' : 'Tandai Selesai MBG' }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-6 text-slate-400 dark:text-slate-500">
                    Belum ada petugas MBG hari ini.
                </div>
            @endforelse
        </div>
    </div>

    <!-- 3. SECTION: PETUGAS PIKET HARI INI (FOR STUDENTS) -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 border border-slate-200/80 dark:border-slate-800 shadow-soft space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
            <div>
                <div class="flex items-center space-x-2">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight">Petugas Piket Kebersihan Hari Ini ({{ $dutyDay }})</h2>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Berikut rekan-rekan yang bertugas hari ini. Silakan laksanakan tugas piket dan kirimkan foto bukti kebersihan jika sudah selesai.
                </p>
            </div>

            <!-- Shift Badge Indicator -->
            <div class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl bg-amber-50 dark:bg-amber-950/80 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-800/80 text-xs font-bold">
                <i data-lucide="sun-medium" class="w-4 h-4 text-amber-600 dark:text-amber-400"></i>
                <span>Jadwal Bertugas: Shift Sore</span>
            </div>
        </div>

        @if($todaySchedules->isEmpty())
            <div class="text-center py-12 px-4 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border border-dashed border-slate-200 dark:border-slate-700">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mb-3">
                    <i data-lucide="coffee" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-200">Tidak Ada Petugas Terjadwal Hari Ini</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 max-w-md mx-auto mt-1">
                    Hari ini adalah hari libur atau belum ada jadwal piket yang dialokasikan untuk hari {{ $dutyDay }}.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($todaySchedules as $schedule)
                    @php
                        $dutyLog = $schedule->todayDutyLog;
                        $isCompleted = $dutyLog && $dutyLog->status === \App\Models\DutyLog::STATUS_COMPLETED;
                        $isSkipped = $dutyLog && $dutyLog->status === \App\Models\DutyLog::STATUS_SKIPPED;
                        $hasProof = $isCompleted && !empty($dutyLog->proof_image);
                        $fine = $dutyLog ? $dutyLog->fine : null;
                    @endphp
                    <div class="rounded-2xl p-4 sm:p-5 border transition-all duration-200 flex flex-col justify-between {{ $isCompleted ? 'bg-emerald-50/40 dark:bg-emerald-950/20 border-emerald-200/80 dark:border-emerald-800/60 shadow-sm' : ($isSkipped ? 'bg-rose-50/40 dark:bg-rose-950/20 border-rose-200/80 dark:border-rose-800/60 shadow-sm' : 'bg-white dark:bg-slate-800/80 border-slate-200 dark:border-slate-700 hover:border-brand-200 dark:hover:border-brand-700 shadow-sm') }}">
                        <div>
                            <!-- Top Info -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center space-x-3.5">
                                    <img src="{{ $schedule->member->avatar_url }}" alt="{{ $schedule->member->name }}" class="w-12 h-12 rounded-2xl object-cover ring-2 {{ $isCompleted ? 'ring-emerald-400' : ($isSkipped ? 'ring-rose-400' : 'ring-brand-200 dark:ring-slate-600') }}">
                                    <div>
                                        <h4 class="font-bold text-slate-900 dark:text-white text-sm sm:text-base leading-tight">{{ $schedule->member->name }}</h4>
                                        <div class="flex items-center space-x-2 mt-1">
                                            <span class="text-xs text-slate-500 dark:text-slate-400">{{ $schedule->member->position }}</span>
                                            <span class="text-slate-300 dark:text-slate-600">&bull;</span>
                                            <span class="px-2 py-0.5 text-[10px] font-semibold rounded-md bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                                Shift Sore
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Pill Badge -->
                                <div>
                                    @if($isCompleted)
                                        <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 dark:bg-emerald-900/80 text-emerald-800 dark:text-emerald-200 border border-emerald-200 dark:border-emerald-700">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400"></i>
                                            <span>Selesai</span>
                                        </span>
                                    @elseif($isSkipped)
                                        <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 dark:bg-rose-900/80 text-rose-800 dark:text-rose-200 border border-rose-200 dark:border-rose-700">
                                            <i data-lucide="alert-octagon" class="w-3.5 h-3.5 text-rose-600 dark:text-rose-400"></i>
                                            <span>Tidak Piket</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 dark:bg-amber-900/80 text-amber-800 dark:text-amber-200 border border-amber-200 dark:border-amber-700">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 text-amber-600 dark:text-amber-400"></i>
                                            <span>Belum</span>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- If Completed: Show Timestamp & Proof Preview -->
                            @if($isCompleted && $dutyLog->completed_at)
                                <div class="mt-3.5 p-2.5 rounded-xl bg-emerald-100/60 dark:bg-emerald-950/60 border border-emerald-200/70 dark:border-emerald-800/70 text-emerald-900 dark:text-emerald-200 space-y-1">
                                    <div class="flex items-center justify-between text-[11px] font-semibold">
                                        <div class="flex items-center space-x-1.5">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400"></i>
                                            <span>Waktu Selesai:</span>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-md bg-white dark:bg-slate-800 text-emerald-800 dark:text-emerald-300 font-bold shadow-xs">
                                            {{ $dutyLog->completed_at->format('H:i:s') }} WIB
                                        </span>
                                    </div>
                                    <div class="text-[10px] text-emerald-700 dark:text-emerald-400 pl-5">
                                        {{ $dutyLog->completed_at->isoFormat('dddd, D MMMM Y') }}
                                    </div>
                                </div>
                            @endif

                            <!-- If Skipped: Show Denda Info Note -->
                            @if($isSkipped)
                                <div class="mt-3.5 p-3 rounded-xl bg-rose-100/60 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-900 dark:text-rose-200 space-y-1.5">
                                    <div class="flex items-center justify-between text-xs font-bold">
                                        <span class="flex items-center space-x-1.5">
                                            <i data-lucide="receipt" class="w-3.5 h-3.5 text-rose-600 dark:text-rose-400"></i>
                                            <span>Sanksi Denda Piket:</span>
                                        </span>
                                        <span class="px-2 py-0.5 rounded-md bg-white dark:bg-slate-800 text-rose-700 dark:text-rose-300 font-extrabold shadow-xs">
                                            {{ $fine ? $fine->formatted_amount : 'Rp 5.000' }}
                                        </span>
                                    </div>
                                    <div class="text-[11px] text-rose-700 dark:text-rose-300 flex items-center justify-between pt-0.5">
                                        <span>Status Denda: <strong>{{ $fine && $fine->status === \App\Models\Fine::STATUS_PAID ? 'Lunas ✅' : 'Belum Lunas ⚠️' }}</strong></span>
                                        <a href="{{ route('fines.index') }}" class="font-bold underline text-rose-800 dark:text-rose-300 hover:text-rose-950 dark:hover:text-rose-100">Lihat Denda &rarr;</a>
                                    </div>
                                    @if($dutyLog->notes)
                                        <div class="text-[10px] text-rose-600 dark:text-rose-400 italic border-t border-rose-200/50 dark:border-rose-800/50 pt-1">"{{ $dutyLog->notes }}"</div>
                                    @endif
                                </div>
                            @endif

                            <!-- Proof Photo Display if available -->
                            @if($hasProof)
                                <div class="mt-3 relative group rounded-2xl overflow-hidden border border-emerald-200 dark:border-emerald-800 bg-slate-900 cursor-pointer shadow-sm hover:shadow-md transition"
                                     @click="openProofView('{{ $dutyLog->proof_image_url }}', '{{ addslashes($schedule->member->name) }}', '{{ $dutyLog->formatted_completed_at }}', '{{ addslashes($dutyLog->notes ?? '') }}')">
                                    <img src="{{ $dutyLog->proof_image_url }}" alt="Bukti Piket {{ $schedule->member->name }}" class="w-full h-28 object-cover group-hover:scale-105 transition-transform duration-300 opacity-90 group-hover:opacity-100">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent flex items-end justify-between p-2.5">
                                        <span class="text-[11px] font-bold text-white flex items-center space-x-1">
                                            <i data-lucide="image" class="w-3.5 h-3.5 text-emerald-400"></i>
                                            <span>Bukti Foto Ada</span>
                                        </span>
                                        <span class="text-[10px] bg-white/20 backdrop-blur-md text-white px-2 py-0.5 rounded-lg font-medium flex items-center space-x-1 group-hover:bg-white/30 transition">
                                            <i data-lucide="maximize-2" class="w-3 h-3"></i>
                                            <span>Perbesar</span>
                                        </span>
                                    </div>
                                </div>
                            @endif

                            @if($isCompleted && $dutyLog->notes)
                                <div class="mt-2 text-[11px] text-slate-600 dark:text-slate-300 bg-white/80 dark:bg-slate-800/80 p-2 rounded-xl border border-slate-100 dark:border-slate-700 flex items-start space-x-1.5">
                                    <i data-lucide="file-text" class="w-3 h-3 text-slate-400 mt-0.5 shrink-0"></i>
                                    <span class="italic leading-relaxed">"{{ $dutyLog->notes }}"</span>
                                </div>
                            @endif
                        </div>

                        <!-- Bottom Actions for Students -->
                        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700/80">
                            @if($isCompleted)
                                @if($hasProof)
                                    <button type="button" 
                                            @click="openProofView('{{ $dutyLog->proof_image_url }}', '{{ addslashes($schedule->member->name) }}', '{{ $dutyLog->formatted_completed_at }}', '{{ addslashes($dutyLog->notes ?? '') }}')" 
                                            class="w-full py-2 px-3 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold flex items-center justify-center space-x-1.5 transition shadow-xs">
                                        <i data-lucide="eye" class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400"></i>
                                        <span>Lihat Bukti Foto</span>
                                    </button>
                                @else
                                    <button type="button" 
                                            @click="openUploadModal({{ $schedule->id }}, '{{ addslashes($schedule->member->name) }}', '{{ $schedule->shift }}')" 
                                            class="w-full py-2 px-3 rounded-xl border border-dashed border-emerald-300 dark:border-emerald-700 bg-emerald-50/50 dark:bg-emerald-950/40 hover:bg-emerald-100/50 dark:hover:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 text-xs font-semibold flex items-center justify-center space-x-1.5 transition">
                                        <i data-lucide="camera" class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400"></i>
                                        <span>+ Unggah Foto Dokumentasi</span>
                                    </button>
                                @endif
                            @elseif($isSkipped)
                                <div class="text-center py-1.5 text-xs font-medium text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/40 rounded-xl border border-rose-100 dark:border-rose-900">
                                    <i data-lucide="alert-circle" class="w-3.5 h-3.5 inline mr-1"></i>
                                    <span>Telah Dicatat Tidak Piket</span>
                                </div>
                            @else
                                <button type="button" 
                                        @click="openUploadModal({{ $schedule->id }}, '{{ addslashes($schedule->member->name) }}', '{{ $schedule->shift }}')" 
                                        class="w-full justify-center inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-brand-600/20 bg-brand-600 hover:bg-brand-700 text-white">
                                    <i data-lucide="camera" class="w-4 h-4"></i>
                                    <span>Kirim Bukti Foto Piket</span>
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 4. SECTION: JADWAL PIKET MINGGUAN SISWA (ROSTER 5 HARI BERS झाल) -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 border border-slate-200/80 dark:border-slate-800 shadow-soft space-y-6">
        <!-- Header with Instant Search & Filters -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight">Jadwal Piket Mingguan Siswa</h2>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Jadwal bertugas dari Senin hingga Jumat (Shift Sore). Cari namamu secara langsung atau gunakan filter hari.
                </p>
            </div>

            <!-- Search and Filter Bar -->
            <div class="flex flex-wrap items-center gap-3">
                <!-- Search Input with Lucide Icon -->
                <div class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" 
                           id="search-roster-input"
                           x-model="searchQuery" 
                           placeholder="Cari namamu di sini..." 
                           class="w-full pl-9 pr-4 py-2 rounded-xl text-xs sm:text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    <button x-show="searchQuery" @click="searchQuery = ''" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200" x-cloak>
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>

                <!-- Day Filter Buttons -->
                <div class="flex items-center overflow-x-auto space-x-1 p-1 bg-slate-100 dark:bg-slate-800 rounded-xl max-w-full border border-slate-200/60 dark:border-slate-700/60">
                    <button @click="selectedDayFilter = 'Semua'" 
                            type="button"
                            :class="selectedDayFilter === 'Semua' ? 'bg-white dark:bg-slate-700 text-brand-700 dark:text-brand-300 font-bold shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                            class="px-2.5 py-1 text-xs rounded-lg transition whitespace-nowrap">
                        Semua
                    </button>
                    @foreach($daysOfWeek as $day)
                        <button @click="selectedDayFilter = '{{ $day }}'" 
                                type="button"
                                :class="selectedDayFilter === '{{ $day }}' ? 'bg-white dark:bg-slate-700 text-brand-700 dark:text-brand-300 font-bold shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                class="px-2.5 py-1 text-xs rounded-lg transition whitespace-nowrap">
                            {{ $day }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 5-Columns Responsive Board (Read-only for Students) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
            @foreach($daysOfWeek as $day)
                @php
                    $isCurrentDay = ($day === $dutyDay);
                    $daySchedules = $weeklySchedules[$day] ?? collect();
                @endphp
                <div class="rounded-2xl border flex flex-col {{ $isCurrentDay ? 'bg-brand-50/20 dark:bg-brand-950/20 border-brand-300 dark:border-brand-700/80 ring-2 ring-brand-500/20' : 'bg-slate-50/60 dark:bg-slate-800/40 border-slate-200 dark:border-slate-800' }}"
                     x-show="selectedDayFilter === 'Semua' || selectedDayFilter === '{{ $day }}'">
                    
                    <!-- Column Header -->
                    <div class="p-3.5 border-b flex items-center justify-between {{ $isCurrentDay ? 'bg-brand-600 text-white rounded-t-2xl' : 'bg-white/80 dark:bg-slate-800/80 border-slate-200 dark:border-slate-700 rounded-t-2xl' }}">
                        <div class="flex items-center space-x-2">
                            <span class="font-extrabold text-sm {{ $isCurrentDay ? 'text-white' : 'text-slate-800 dark:text-slate-100' }}">{{ $day }}</span>
                            @if($isCurrentDay)
                                <span class="px-1.5 py-0.5 text-[9px] font-black uppercase rounded bg-white text-brand-700">Hari Ini</span>
                            @endif
                        </div>
                        <span class="w-5 h-5 rounded-full text-[10px] font-bold flex items-center justify-center {{ $isCurrentDay ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300' }}">
                            {{ $daySchedules->count() }}
                        </span>
                    </div>

                    <!-- Column Cards List -->
                    <div class="p-3 space-y-2.5 flex-1 min-h-[160px]">
                        @forelse($daySchedules as $sched)
                            <div x-show="filterMember('{{ addslashes($sched->member->name) }}', '{{ $day }}')"
                                 class="bg-white dark:bg-slate-800 p-3 rounded-xl border border-slate-200/80 dark:border-slate-700 shadow-card hover:shadow-md hover:border-brand-300 dark:hover:border-brand-500 transition">
                                
                                <div class="flex items-center space-x-2.5">
                                    <img src="{{ $sched->member->avatar_url }}" alt="{{ $sched->member->name }}" class="w-8 h-8 rounded-xl object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                                    <div class="min-w-0 flex-1">
                                        <h5 class="text-xs font-bold text-slate-900 dark:text-white truncate leading-snug">{{ $sched->member->name }}</h5>
                                        <div class="flex items-center justify-between mt-0.5">
                                            <span class="text-[10px] text-slate-500 dark:text-slate-400 truncate">{{ $sched->member->position }}</span>
                                            <span class="text-[9px] font-semibold px-1.5 py-0.5 rounded bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/60">
                                                Shift Sore
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="h-full flex flex-col items-center justify-center text-center p-4 text-slate-400 dark:text-slate-500">
                                <i data-lucide="calendar-x" class="w-6 h-6 mb-1 opacity-50"></i>
                                <span class="text-[11px]">Belum ada jadwal</span>
                            </div>
                        @endforelse
                    </div>

                    <!-- Column Footer info -->
                    <div class="p-2 border-t border-slate-200/60 dark:border-slate-800 bg-white/40 dark:bg-slate-800/40 rounded-b-2xl text-center">
                        <span class="text-[10px] font-medium text-slate-500 dark:text-slate-400">
                            {{ $daySchedules->count() }} Siswa Terjadwal
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 5. MODAL: UNGGAH BUKTI FOTO & WAKTU PIKET (UNTUK SISWA) -->
    <div x-show="openUploadProofModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="openUploadProofModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6 sm:p-8 space-y-6"
                 @click.away="openUploadProofModal = false">
                
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shadow-xs">
                            <i data-lucide="camera" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Kirim Bukti Foto Piket</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Konfirmasi penyelesaian tugas beserta bukti dokumentasi</p>
                        </div>
                    </div>
                    <button type="button" @click="openUploadProofModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-xl">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Info Box: Petugas & Timestamp Real-time -->
                <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700 flex items-center justify-between">
                    <div>
                        <div class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Petugas Piket</div>
                        <div class="font-bold text-slate-900 dark:text-white text-sm" x-text="uploadSchedule.member_name"></div>
                        <div class="text-xs text-brand-600 dark:text-brand-400 font-medium">Shift <span x-text="uploadSchedule.shift"></span></div>
                    </div>
                    <div class="text-right">
                        <div class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Bukti Waktu</div>
                        <div class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 text-xs font-bold mt-0.5">
                            <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                            <span x-text="currentTime"></span>
                        </div>
                    </div>
                </div>

                <form :action="'/duty-logs/' + uploadSchedule.id + '/toggle'" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <!-- Upload Area -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                            Foto Bukti Kebersihan / Ruangan <span class="text-rose-500">*</span>
                        </label>
                        
                        <div class="relative border-2 border-dashed border-slate-300 dark:border-slate-700 hover:border-brand-500 dark:hover:border-brand-400 rounded-2xl p-4 text-center cursor-pointer bg-slate-50/50 dark:bg-slate-800/40 hover:bg-brand-50/30 dark:hover:bg-slate-800/80 transition group">
                            <input type="file" 
                                   name="proof_image" 
                                   accept="image/*" 
                                   capture="environment" 
                                   @change="previewProofImage($event)" 
                                   required 
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                            <!-- Image Preview if selected -->
                            <template x-if="proofPreviewUrl">
                                <div class="space-y-2">
                                    <div class="relative inline-block">
                                        <img :src="proofPreviewUrl" alt="Preview Bukti" class="max-h-48 mx-auto rounded-xl object-contain border border-slate-200 dark:border-slate-700 shadow-sm">
                                        <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-md bg-slate-900/80 text-white text-[10px] font-semibold">Pratinjau</span>
                                    </div>
                                    <p class="text-xs text-brand-600 dark:text-brand-400 font-semibold">Klik untuk mengganti foto</p>
                                </div>
                            </template>

                            <!-- Placeholder when no image selected -->
                            <template x-if="!proofPreviewUrl">
                                <div class="py-6 space-y-2">
                                    <div class="w-12 h-12 mx-auto rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-brand-600 dark:text-brand-400 flex items-center justify-center shadow-xs group-hover:scale-110 transition-transform">
                                        <i data-lucide="image-plus" class="w-6 h-6"></i>
                                    </div>
                                    <div class="text-xs font-bold text-slate-700 dark:text-slate-300">Ambil foto atau pilih dari galeri</div>
                                    <p class="text-[11px] text-slate-400 dark:text-slate-500">Mendukung format JPG, PNG, WebP (Maksimal 5MB)</p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Catatan / Keterangan (Opsional)</label>
                        <textarea name="notes" 
                                  rows="2" 
                                  placeholder="Contoh: Lantai sudah disapu dan dipel, papan tulis bersih, AC dan lampu telah dimatikan." 
                                  class="w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition resize-none"></textarea>
                    </div>

                    <div class="pt-4 flex items-center justify-end space-x-3 border-t border-slate-100 dark:border-slate-800">
                        <button type="button" @click="openUploadProofModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/25 flex items-center space-x-1.5 transition">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Kirim Bukti Selesai</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 6. MODAL: LIHAT DETAIL BUKTI FOTO & TIMESTAMP (LIGHTBOX) -->
    <div x-show="openViewProofModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-md transition-opacity" @click="openViewProofModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl p-6 sm:p-8 space-y-5"
                 @click.away="openViewProofModal = false">
                
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                            <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">Dokumentasi Bukti Piket</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Verifikasi fisik dan catatan pelaksanaan kebersihan</p>
                        </div>
                    </div>
                    <button type="button" @click="openViewProofModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Proof Image Display -->
                <div class="rounded-2xl overflow-hidden bg-slate-950 flex items-center justify-center border border-slate-200 dark:border-slate-700">
                    <img :src="viewProofData.imageUrl" 
                         alt="Foto Bukti Piket" 
                         class="max-h-[55vh] w-auto max-w-full object-contain mx-auto">
                </div>

                <!-- Detail Metadata Box -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-xs">
                    <div>
                        <span class="text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider text-[10px]">Petugas Pelaksana:</span>
                        <div class="font-extrabold text-slate-900 dark:text-white text-sm mt-0.5" x-text="viewProofData.memberName"></div>
                    </div>
                    <div>
                        <span class="text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider text-[10px]">Waktu Selesai (Timestamp Presisi):</span>
                        <div class="font-bold text-emerald-700 dark:text-emerald-400 flex items-center space-x-1 mt-0.5">
                            <i data-lucide="check-check" class="w-4 h-4 text-emerald-600 dark:text-emerald-400"></i>
                            <span x-text="viewProofData.timestamp"></span>
                        </div>
                    </div>
                    <div class="sm:col-span-2 pt-2 border-t border-slate-200/60 dark:border-slate-700" x-show="viewProofData.notes">
                        <span class="text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider text-[10px]">Catatan Petugas:</span>
                        <p class="text-slate-700 dark:text-slate-300 italic mt-0.5" x-text="viewProofData.notes"></p>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <span class="inline-flex items-center space-x-1.5 text-xs font-bold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 px-3 py-1.5 rounded-xl border border-emerald-200 dark:border-emerald-800">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600 dark:text-emerald-400"></i>
                        <span>Tugas Terverifikasi Selesai</span>
                    </span>
                    <button type="button" @click="openViewProofModal = false" class="px-5 py-2 rounded-xl bg-slate-900 dark:bg-slate-800 hover:bg-slate-800 dark:hover:bg-slate-700 text-white text-xs font-bold transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: BARCODE DANA & PETUNJUK TRANSFER TF -->
    <div x-show="openDanaQrModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" 
         x-cloak>
        <div @click.away="openDanaQrModal = false" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border border-slate-100 dark:border-slate-800">
            
            <!-- Modal Header QRIS / Pembayaran Digital -->
            <div class="bg-gradient-to-r from-rose-600 via-red-600 to-sky-600 p-5 sm:p-6 text-white relative">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center font-black text-white text-xs tracking-wider shadow-inner">
                            QRIS
                        </div>
                        <div>
                            <div class="flex items-center space-x-2">
                                <h3 class="text-base font-extrabold tracking-tight">QRIS Pembayaran Digital</h3>
                                <span class="bg-white/20 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">GPN</span>
                            </div>
                            <p class="text-xs text-rose-100">Denda Kas Piket • Semua Bank & E-Wallet</p>
                        </div>
                    </div>
                    <button @click="openDanaQrModal = false" class="text-white/80 hover:text-white p-1.5 rounded-xl hover:bg-white/10 transition">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Content -->
            <div class="p-6 space-y-4 text-center max-h-[82vh] overflow-y-auto">
                <!-- QR Code Box -->
                <div class="relative mx-auto max-w-[270px] p-2.5 bg-white rounded-3xl shadow-xl border border-slate-200/90 flex flex-col items-center justify-center group">
                    <img src="{{ $danaQrUrl }}" 
                         alt="QRIS {{ $danaSettings['dana_account_name'] ?? 'ekalstore' }}" 
                         class="w-full h-auto object-contain rounded-2xl shadow-xs transition hover:scale-[1.01]">
                    
                    <div class="mt-2.5 flex items-center justify-center gap-2 w-full">
                        <a href="{{ $danaQrUrl }}" 
                           target="_blank" 
                           download="QRIS-Piket.jpg" 
                           class="inline-flex items-center space-x-1 px-3 py-1 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-[11px] font-bold transition">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                            <span>Simpan QRIS</span>
                        </a>
                        <a href="{{ $danaQrUrl }}" 
                           target="_blank" 
                           class="inline-flex items-center space-x-1 px-3 py-1 rounded-xl bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 text-[11px] font-bold transition">
                            <i data-lucide="maximize-2" class="w-3.5 h-3.5"></i>
                            <span>Layar Penuh</span>
                        </a>
                    </div>
                </div>

                <!-- Account Info & NMID -->
                <div class="space-y-2 pt-1">
                    <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        Merchant: <strong class="text-slate-800 dark:text-slate-200">{{ $danaSettings['dana_account_name'] ?? 'ekalstore' }}</strong>
                    </div>

                    <!-- NMID / Nomor DANA with Copy Button -->
                    <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-2xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                        <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase">NMID:</span>
                        <span class="font-mono text-sm font-extrabold text-slate-900 dark:text-white tracking-wider">
                            {{ $danaSettings['dana_number'] ?? 'ID1026489927982' }}
                        </span>
                        <button type="button" 
                                @click="copyDanaNumber('{{ $danaSettings['dana_number'] ?? 'ID1026489927982' }}')"
                                title="Salin NMID"
                                class="p-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white transition flex items-center space-x-1 text-xs font-bold shadow-xs">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                            <span x-text="copiedDana ? 'Tersalin!' : 'Salin'">Salin</span>
                        </button>
                    </div>

                    <!-- Copied Feedback Notification -->
                    <div x-show="copiedDana" x-transition class="text-xs font-bold text-emerald-600 dark:text-emerald-400">
                        ✓ NMID berhasil disalin ke clipboard!
                    </div>
                </div>

                <!-- Petunjuk Transfer -->
                <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-left text-xs text-slate-600 dark:text-slate-300 space-y-1.5 leading-relaxed">
                    <div class="font-bold text-slate-800 dark:text-slate-200 flex items-center space-x-1.5">
                        <i data-lucide="info" class="w-3.5 h-3.5 text-rose-500"></i>
                        <span>Petunjuk Pembayaran QRIS:</span>
                    </div>
                    <p>
                        {{ $danaSettings['dana_note'] ?? '1. Buka aplikasi m-Banking (BCA, Mandiri, BRI, BNI) atau e-Wallet (DANA, GoPay, OVO, ShopeePay). 2. Pilih menu Bayar / Scan QRIS. 3. Arahkan kamera ke barcode QR di atas atau unggah foto QRIS. 4. Pastikan nama merchant "ekalstore", masukkan nominal denda, lalu bayar. 5. Kirim bukti transfer ke bendahara.' }}
                    </p>
                </div>

                <!-- Actions -->
                <div class="pt-2 flex flex-col sm:flex-row items-center gap-2">
                    @php
                        $coordPhone = $danaSettings['coordinator_phone'] ?? '';
                        $cleanPhone = preg_replace('/[^0-9]/', '', $coordPhone);
                        $confirmMsg = "Halo Bendahara, saya ingin mengonfirmasi pembayaran denda uang piket via transfer QRIS (ekalstore). Berikut bukti transfernya: ";
                        $waConfirmLink = $cleanPhone ? 'https://wa.me/'.$cleanPhone.'?text='.rawurlencode($confirmMsg) : '#';
                    @endphp

                    @if($cleanPhone)
                        <a href="{{ $waConfirmLink }}" target="_blank"
                           class="w-full sm:flex-1 py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center justify-center space-x-1.5 shadow-md shadow-emerald-600/25 transition">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>Kirim Bukti TF (WhatsApp)</span>
                        </a>
                    @endif

                    <button type="button" @click="openDanaQrModal = false" 
                            class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

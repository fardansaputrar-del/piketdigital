@extends('layouts.app')

@section('title', 'Panel Admin & Kelola Jadwal Piket')

@section('content')
<div class="space-y-8" 
     x-data="{
        activeTab: 'schedules',
        openAddScheduleModal: false,
        openGenerateModal: false,
        openGenerateMbgModal: false,
        openResetModal: false,
        openSkipModal: false,
        openViewProofModal: false,
        selectedSchedule: { id: '', member_id: '', day_of_week: 'Senin', shift: 'Sore' },
        skipData: { scheduleId: '', memberName: '', amount: {{ (int) ($settings['fine_amount'] ?? 5000) }}, notes: 'Tidak hadir piket' },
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
        openAddModal(day = 'Senin') {
            this.selectedSchedule = {
                id: '',
                member_id: '',
                day_of_week: day,
                shift: 'Sore'
            };
            this.openAddScheduleModal = true;
            this.$nextTick(() => lucide.createIcons());
        },
        openSkip(id, memberName) {
            this.skipData = {
                scheduleId: id,
                memberName: memberName,
                amount: {{ (int) ($settings['fine_amount'] ?? 5000) }},
                notes: 'Tidak hadir piket'
            };
            this.openSkipModal = true;
            this.$nextTick(() => lucide.createIcons());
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
        quickMove(scheduleId, targetDay, shift) {
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = '/schedules/' + scheduleId;
            
            let csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);

            let method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'PUT';
            form.appendChild(method);

            let dayInput = document.createElement('input');
            dayInput.type = 'hidden';
            dayInput.name = 'day_of_week';
            dayInput.value = targetDay;
            form.appendChild(dayInput);

            let shiftInput = document.createElement('input');
            shiftInput.type = 'hidden';
            shiftInput.name = 'shift';
            shiftInput.value = shift;
            form.appendChild(shiftInput);

            document.body.appendChild(form);
            form.submit();
        }
     }">

    <!-- Page Header & Welcome Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-blue-950 to-slate-900 text-white p-6 sm:p-8 shadow-2xl border border-slate-800">
        <!-- Background Ambient Glow -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-blue-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-blue-200 text-xs font-semibold">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-brand-400"></i>
                    <span>Pusat Kendali Administrasi</span>
                    <span>&bull;</span>
                    <span class="text-emerald-400 flex items-center space-x-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block animate-pulse"></span>
                        <span>Shift Sore & MBG Aktif</span>
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white">
                    Panel Admin & Kelola Jadwal Piket
                </h1>
                <p class="text-slate-300 text-sm sm:text-base max-w-2xl leading-relaxed">
                    Input jadwal piket siswa, atur petugas piket MBG (3 orang/hari), acak roster otomatis, serta kelola pengaturan portal web secara terpusat.
                </p>
            </div>

            <!-- Quick Action Buttons -->
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('mbg.index') }}" 
                   class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 text-amber-200 font-semibold text-sm backdrop-blur-md border border-amber-400/30 transition shadow-sm">
                    <i data-lucide="utensils" class="w-4 h-4 text-amber-300"></i>
                    <span>Piket MBG (3 Orang)</span>
                </a>

                <a href="{{ route('dashboard') }}" 
                   class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm backdrop-blur-md border border-white/10 transition">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 text-slate-300"></i>
                    <span>Lihat Dashboard</span>
                </a>

                <a href="{{ route('schedules.print') }}" target="_blank"
                   class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-600 to-blue-600 hover:from-brand-500 hover:to-blue-500 text-white font-bold text-sm shadow-lg shadow-brand-500/30 transition transform hover:-translate-y-0.5">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak Roster (PDF)</span>
                </a>
            </div>
        </div>

        <!-- Quick Summary Ribbon -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-8 pt-6 border-t border-white/10 text-xs">
            <div>
                <span class="text-slate-400 block font-medium">Total Anggota</span>
                <span class="text-lg font-bold text-white mt-0.5 block">{{ $totalMembers }} Terdaftar</span>
            </div>
            <div>
                <span class="text-slate-400 block font-medium">Siswa Aktif</span>
                <span class="text-lg font-bold text-emerald-400 mt-0.5 block">{{ $activeMembers }} Anggota</span>
            </div>
            <div>
                <span class="text-slate-400 block font-medium">Jadwal Shift Sore</span>
                <span class="text-lg font-bold text-blue-300 mt-0.5 block">{{ $totalSchedules }} Penugasan</span>
            </div>
            <div>
                <span class="text-slate-400 block font-medium">Piket MBG</span>
                <span class="text-lg font-bold text-amber-300 mt-0.5 block">3 Orang / Hari (15 Slot)</span>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-2">
        <div class="flex items-center space-x-2 sm:space-x-3 overflow-x-auto">
            <!-- TAB 1 BUTTON: KELOLA JADWAL PIKET -->
            <button @click="activeTab = 'schedules'; $nextTick(() => lucide.createIcons());" 
                    type="button" 
                    class="px-4 py-2.5 rounded-xl text-sm font-bold transition flex items-center space-x-2 whitespace-nowrap"
                    :class="activeTab === 'schedules' ? 'bg-brand-600 text-white shadow-md shadow-brand-500/25' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'">
                <i data-lucide="calendar-range" class="w-4 h-4"></i>
                <span>Jadwal Kebersihan (Shift Sore)</span>
                <span class="ml-1 px-2 py-0.5 text-xs rounded-full bg-white/20 text-white font-extrabold" x-show="activeTab === 'schedules'">
                    {{ $totalSchedules }}
                </span>
            </button>

            <!-- TAB 2 BUTTON: KELOLA PIKET MBG -->
            <button @click="activeTab = 'mbg'; $nextTick(() => lucide.createIcons());" 
                    type="button" 
                    class="px-4 py-2.5 rounded-xl text-sm font-bold transition flex items-center space-x-2 whitespace-nowrap"
                    :class="activeTab === 'mbg' ? 'bg-amber-600 text-white shadow-md shadow-amber-500/25' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'">
                <i data-lucide="utensils" class="w-4 h-4"></i>
                <span>Piket MBG (3 Orang)</span>
                <span class="ml-1 px-2 py-0.5 text-xs rounded-full bg-white/20 text-white font-extrabold" x-show="activeTab === 'mbg'">
                    15
                </span>
            </button>

            <!-- TAB 3 BUTTON: PENGATURAN WEB -->
            <button @click="activeTab = 'settings'; $nextTick(() => lucide.createIcons());" 
                    type="button" 
                    class="px-4 py-2.5 rounded-xl text-sm font-bold transition flex items-center space-x-2 whitespace-nowrap"
                    :class="activeTab === 'settings' ? 'bg-brand-600 text-white shadow-md shadow-brand-500/25' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'">
                <i data-lucide="sliders" class="w-4 h-4"></i>
                <span>Pengaturan Web</span>
            </button>

            <!-- TAB 4 BUTTON: RINGKASAN & OPERASIONAL -->
            <button @click="activeTab = 'overview'; $nextTick(() => lucide.createIcons());" 
                    type="button" 
                    class="px-4 py-2.5 rounded-xl text-sm font-bold transition flex items-center space-x-2 whitespace-nowrap"
                    :class="activeTab === 'overview' ? 'bg-brand-600 text-white shadow-md shadow-brand-500/25' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'">
                <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                <span>Statistik & Operasional</span>
            </button>
        </div>

        <div class="hidden sm:block text-xs text-slate-500 dark:text-slate-400">
            Shift: <span class="font-bold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/60 px-2 py-0.5 rounded-md border border-amber-200 dark:border-amber-800/60">Shift Sore & MBG</span>
        </div>
    </div>

    <!-- TAB 1: KELOLA & INPUT JADWAL PIKET (CORE ADMIN FEATURE) -->
    <div x-show="activeTab === 'schedules'" 
         x-transition:enter="transition ease-out duration-200" 
         x-transition:enter-start="opacity-0 translate-y-1" 
         x-transition:enter-end="opacity-100 translate-y-0" 
         class="space-y-6">

        <!-- Top Action Card for Schedules -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white flex items-center space-x-2">
                        <i data-lucide="calendar-plus" class="w-5 h-5 text-brand-600 dark:text-brand-400"></i>
                        <span>Input & Pengelolaan Jadwal Roster Siswa</span>
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Tugaskan siswa ke hari piket tertentu, acak pembagian jadwal otomatis secara merata, atau atur perpindahan hari petugas.
                    </p>
                </div>

                <!-- Action Buttons: Tambah, Acak, Reset -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <button @click="openAddModal('Senin')" 
                            type="button" 
                            class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-md shadow-brand-500/25 hover:-translate-y-0.5 transition">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>+ Tugaskan Siswa (Manual)</span>
                    </button>

                    <button @click="openGenerateModal = true" 
                            type="button" 
                            class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl bg-blue-50 dark:bg-blue-950/40 hover:bg-blue-100 dark:hover:bg-blue-900/40 text-brand-700 dark:text-brand-300 border border-brand-200 dark:border-brand-800 text-xs font-bold hover:-translate-y-0.5 transition">
                        <i data-lucide="shuffle" class="w-4 h-4"></i>
                        <span>Acak Jadwal Otomatis</span>
                    </button>

                    <button @click="openResetModal = true" 
                            type="button" 
                            class="inline-flex items-center space-x-2 px-3.5 py-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-900/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-900 text-xs font-bold transition">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                        <span>Kosongkan Roster</span>
                    </button>
                </div>
            </div>

            <!-- Search and Filter Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="relative w-full sm:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" 
                           x-model="searchQuery" 
                           placeholder="Cari siswa di dalam roster..." 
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
                        Semua Hari
                    </button>
                    @foreach($daysOfWeek as $day)
                        <button @click="selectedDayFilter = '{{ $day }}'" 
                                type="button"
                                :class="selectedDayFilter === '{{ $day }}' ? 'bg-white dark:bg-slate-700 text-brand-700 dark:text-brand-300 font-bold shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                class="px-2.5 py-1 text-xs rounded-lg transition whitespace-nowrap">
                            {{ $day }} ({{ $weeklySchedules[$day]->count() }})
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- 5-Columns Interactive Admin Roster Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                @foreach($daysOfWeek as $day)
                    @php
                        $isCurrentDay = ($day === $dutyDay);
                        $daySchedules = $weeklySchedules[$day] ?? collect();
                    @endphp
                    <div class="rounded-2xl border flex flex-col {{ $isCurrentDay ? 'bg-brand-50/20 dark:bg-brand-950/20 border-brand-300 dark:border-brand-700/80 ring-2 ring-brand-500/20' : 'bg-slate-50/60 dark:bg-slate-800/40 border-slate-200 dark:border-slate-800' }}"
                         x-show="selectedDayFilter === 'Semua' || selectedDayFilter === '{{ $day }}'">
                        
                        <!-- Column Header -->
                        <div class="p-3.5 border-b flex items-center justify-between {{ $isCurrentDay ? 'bg-brand-600 text-white rounded-t-2xl' : 'bg-white/90 dark:bg-slate-800/90 border-slate-200 dark:border-slate-700 rounded-t-2xl' }}">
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
                                     class="bg-white dark:bg-slate-800 p-3 rounded-xl border border-slate-200/80 dark:border-slate-700 shadow-card hover:shadow-md hover:border-brand-300 dark:hover:border-brand-500 transition group relative">
                                    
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

                                    <!-- Admin Management Action Bar -->
                                    <div class="mt-2.5 pt-2 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-[11px]">
                                        <!-- Quick Move Day Dropdown -->
                                        <div x-data="{ openMove: false }" class="relative">
                                            <button @click="openMove = !openMove" type="button" class="text-slate-400 dark:text-slate-500 hover:text-brand-600 dark:hover:text-brand-400 flex items-center space-x-1" title="Pindah Hari">
                                                <i data-lucide="arrow-right-left" class="w-3 h-3"></i>
                                                <span class="text-[10px]">Pindah</span>
                                            </button>
                                            <div x-show="openMove" @click.away="openMove = false" class="absolute left-0 mt-1 w-28 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 py-1 z-30" x-cloak>
                                                <div class="px-2 py-1 text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Pindah ke:</div>
                                                @foreach($daysOfWeek as $targetDay)
                                                    @if($targetDay !== $day)
                                                        <button @click="quickMove({{ $sched->id }}, '{{ $targetDay }}', '{{ $sched->shift }}')" 
                                                                type="button" 
                                                                class="w-full text-left px-2.5 py-1 text-xs text-slate-700 dark:text-slate-300 hover:bg-brand-50 dark:hover:bg-slate-700 hover:text-brand-700 dark:hover:text-brand-300">
                                                            {{ $targetDay }}
                                                        </button>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Delete Schedule Action -->
                                        <form action="{{ route('schedules.destroy', $sched->id) }}" method="POST" onsubmit="return confirm('Hapus {{ $sched->member->name }} dari jadwal hari {{ $day }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-slate-400 dark:text-slate-500 hover:text-rose-600 dark:hover:text-rose-400 transition" title="Hapus dari jadwal hari {{ $day }}">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="h-full flex flex-col items-center justify-center text-center p-4 text-slate-400 dark:text-slate-500">
                                    <i data-lucide="calendar-x" class="w-6 h-6 mb-1 opacity-50"></i>
                                    <span class="text-[11px]">Belum ada jadwal</span>
                                </div>
                            @endforelse
                        </div>

                        <!-- Column Footer: Quick Add Member to this Day -->
                        <div class="p-2 border-t border-slate-200/60 dark:border-slate-800 bg-white/40 dark:bg-slate-800/40 rounded-b-2xl">
                            <button @click="openAddModal('{{ $day }}')" 
                                    type="button" 
                                    class="w-full py-1.5 px-2 rounded-xl text-center text-xs font-semibold text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 hover:bg-brand-50 dark:hover:bg-slate-700 border border-dashed border-slate-300 dark:border-slate-700 hover:border-brand-300 dark:hover:border-brand-500 transition flex items-center justify-center space-x-1">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                <span>+ Tambah ke {{ $day }}</span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Panel Verifikasi & Rekap Petugas Piket Hari Ini (Admin Control) -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 border border-slate-200/90 dark:border-slate-800 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white flex items-center space-x-2">
                        <i data-lucide="clipboard-check" class="w-5 h-5 text-emerald-600 dark:text-emerald-400"></i>
                        <span>Verifikasi Kehadiran & Pelaksanaan Piket Hari Ini ({{ $dutyDay }})</span>
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Verifikasi tugas piket hari ini, tandai selesai, terapkan denda bagi yang tidak piket, atau batalkan tanda.
                    </p>
                </div>

                @if($todaySchedules->isNotEmpty())
                    <form action="{{ route('duty-logs.bulk-complete') }}" method="POST" onsubmit="return confirm('Tandai semua petugas piket hari ini sebagai selesai?')">
                        @csrf
                        <button type="submit" class="inline-flex items-center space-x-2 px-3.5 py-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 hover:bg-emerald-100 dark:hover:bg-emerald-900/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-xs font-bold transition">
                            <i data-lucide="check-check" class="w-4 h-4"></i>
                            <span>Tandai Semua Selesai</span>
                        </button>
                    </form>
                @endif
            </div>

            @if($todaySchedules->isEmpty())
                <div class="text-center py-8 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 text-xs">
                    Tidak ada petugas piket yang terjadwal untuk hari ini ({{ $dutyDay }}).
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
                        <div class="p-4 rounded-2xl border transition-all flex flex-col justify-between {{ $isCompleted ? 'bg-emerald-50/40 dark:bg-emerald-950/30 border-emerald-200 dark:border-emerald-800/60' : ($isSkipped ? 'bg-rose-50/40 dark:bg-rose-950/30 border-rose-200 dark:border-rose-900/60' : 'bg-slate-50/50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700') }}">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ $schedule->member->avatar_url }}" alt="{{ $schedule->member->name }}" class="w-10 h-10 rounded-xl object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                                        <div>
                                            <h4 class="font-bold text-slate-900 dark:text-white text-sm leading-tight">{{ $schedule->member->name }}</h4>
                                            <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ $schedule->member->position }}</span>
                                        </div>
                                    </div>

                                    @if($isCompleted)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300">Selesai</span>
                                    @elseif($isSkipped)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 dark:bg-rose-900/60 text-rose-800 dark:text-rose-300">Bolos (Denda)</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 dark:bg-amber-900/60 text-amber-800 dark:text-amber-300">Belum</span>
                                    @endif
                                </div>

                                @if($hasProof)
                                    <div class="mt-3 cursor-pointer" @click="openProofView('{{ $dutyLog->proof_image_url }}', '{{ addslashes($schedule->member->name) }}', '{{ $dutyLog->formatted_completed_at }}', '{{ addslashes($dutyLog->notes ?? '') }}')">
                                        <img src="{{ $dutyLog->proof_image_url }}" alt="Bukti Foto" class="w-full h-24 object-cover rounded-xl border border-slate-200 dark:border-slate-700">
                                        <span class="text-[10px] text-emerald-700 dark:text-emerald-400 font-bold block mt-1">Lihat Bukti Foto &rarr;</span>
                                    </div>
                                @endif

                                @if($isSkipped && $fine)
                                    <div class="mt-2 text-[11px] text-rose-700 dark:text-rose-300 bg-rose-100/60 dark:bg-rose-950/60 p-2 rounded-xl border border-rose-200 dark:border-rose-900">
                                        Denda: <strong>{{ $fine->formatted_amount }}</strong> ({{ $fine->status === \App\Models\Fine::STATUS_PAID ? 'Lunas' : 'Belum Lunas' }})
                                    </div>
                                @endif
                            </div>

                            <!-- Action Controls for Admin -->
                            <div class="mt-3 pt-3 border-t border-slate-200/60 dark:border-slate-700 flex items-center gap-2">
                                @if($isCompleted)
                                    <form action="{{ route('duty-logs.toggle', $schedule->id) }}" method="POST" class="w-full">
                                        @csrf
                                        <input type="hidden" name="action" value="revert">
                                        <button type="submit" class="w-full py-1.5 px-2 rounded-xl bg-white dark:bg-slate-800 border border-rose-200 dark:border-rose-800 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 text-xs font-bold transition">
                                            Batal Selesai
                                        </button>
                                    </form>
                                @elseif($isSkipped)
                                    <form action="{{ route('duty-logs.toggle', $schedule->id) }}" method="POST" class="w-full">
                                        @csrf
                                        <input type="hidden" name="action" value="revert">
                                        <button type="submit" class="w-full py-1.5 px-2 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 text-xs font-bold transition">
                                            Batalkan Sanksi
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('duty-logs.toggle', $schedule->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full py-1.5 px-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                            Selesai
                                        </button>
                                    </form>
                                    <button type="button" @click="openSkip({{ $schedule->id }}, '{{ addslashes($schedule->member->name) }}')" class="flex-1 py-1.5 px-2 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900 text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/40 text-xs font-bold transition">
                                        Denda
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- TAB 2: KELOLA PIKET MBG (MAKAN BERGIZI GRATIS - 3 SISWA PER HARI) -->
    <div x-show="activeTab === 'mbg'" 
         x-transition:enter="transition ease-out duration-200" 
         x-transition:enter-start="opacity-0 translate-y-1" 
         x-transition:enter-end="opacity-100 translate-y-0" 
         class="space-y-6"
         x-cloak>

        <!-- Top Header & Actions for MBG -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 text-xs font-bold border border-amber-200/60 dark:border-amber-800/60 mb-2">
                        <i data-lucide="utensils" class="w-3.5 h-3.5 text-amber-600"></i>
                        <span>Program Makan Bergizi Gratis (MBG) &bull; Roster 3 Orang / Hari</span>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">
                        Pengelolaan Jadwal & Petugas Piket MBG
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Sistem mendistribusikan 3 siswa per hari (Senin s/d Jumat = 15 tugas) dengan 3 peran utama: Pengambilan, Distribusi, dan Wadah.
                    </p>
                </div>

                <!-- Action Buttons for MBG -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('mbg.index') }}" 
                       class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-md shadow-amber-500/25 transition">
                        <i data-lucide="external-link" class="w-4 h-4"></i>
                        <span>Buka Halaman Piket MBG Lengkap</span>
                    </a>

                    <button @click="openGenerateMbgModal = true" 
                            type="button" 
                            class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 hover:bg-amber-100 dark:hover:bg-amber-900/40 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800 text-xs font-bold transition">
                        <i data-lucide="shuffle" class="w-4 h-4"></i>
                        <span>Acak Jadwal MBG (3 Orang/Hari)</span>
                    </button>

                    <a href="{{ route('mbg.print') }}" target="_blank"
                       class="inline-flex items-center space-x-2 px-3.5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 text-xs font-bold transition">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Cetak Roster MBG</span>
                    </a>
                </div>
            </div>

            <!-- Role Specification Info Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-4 rounded-2xl bg-amber-50/60 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 space-y-1.5">
                    <div class="flex items-center space-x-2 text-xs font-bold text-amber-800 dark:text-amber-300">
                        <span class="w-5 h-5 rounded-lg bg-amber-600 text-white flex items-center justify-center text-[10px]">1</span>
                        <span>Slot 1: Pengambilan & Porsi</span>
                    </div>
                    <p class="text-[11px] text-slate-600 dark:text-slate-400 leading-relaxed">
                        Mengambil makanan dari pos katering MBG sekolah, menghitung jumlah box, dan memastikan porsi sesuai kuota siswa.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-sky-50/60 dark:bg-sky-950/30 border border-sky-200 dark:border-sky-800/60 space-y-1.5">
                    <div class="flex items-center space-x-2 text-xs font-bold text-sky-800 dark:text-sky-300">
                        <span class="w-5 h-5 rounded-lg bg-sky-600 text-white flex items-center justify-center text-[10px]">2</span>
                        <span>Slot 2: Distribusi Siswa</span>
                    </div>
                    <p class="text-[11px] text-slate-600 dark:text-slate-400 leading-relaxed">
                        Membagikan makanan kepada teman sekelas secara tertib dan mencatat kehadiran siswa saat makan bersama.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-emerald-50/60 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/60 space-y-1.5">
                    <div class="flex items-center space-x-2 text-xs font-bold text-emerald-800 dark:text-emerald-300">
                        <span class="w-5 h-5 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-[10px]">3</span>
                        <span>Slot 3: Wadah & Kebersihan</span>
                    </div>
                    <p class="text-[11px] text-slate-600 dark:text-slate-400 leading-relaxed">
                        Mengumpulkan kembali wadah/ompreng makan, merapikan meja, dan mengembalikan keranjang MBG ke posko.
                    </p>
                </div>
            </div>

            <!-- Petugas MBG Hari Ini (3 Orang) Admin Controls -->
            <div class="pt-4 space-y-3">
                <h4 class="text-sm font-bold text-slate-900 dark:text-white flex items-center space-x-2">
                    <i data-lucide="clock" class="w-4 h-4 text-amber-600"></i>
                    <span>Petugas Piket MBG Hari Ini ({{ $dutyDay }})</span>
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @forelse($todayMbgSchedules as $mbgSched)
                        @php
                            $mbgLog = $mbgSched->todayDutyLog;
                            $isDone = $mbgLog && $mbgLog->status === \App\Models\MbgDutyLog::STATUS_COMPLETED;
                        @endphp
                        <div class="p-4 rounded-2xl border transition-all flex flex-col justify-between {{ $isDone ? 'bg-emerald-50/40 dark:bg-emerald-950/30 border-emerald-200 dark:border-emerald-800/60' : 'bg-slate-50/60 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700' }}">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $mbgSched->slot === 1 ? 'bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300' : ($mbgSched->slot === 2 ? 'bg-sky-100 dark:bg-sky-950/60 text-sky-800 dark:text-sky-300' : 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300') }}">
                                        Slot {{ $mbgSched->slot }}: {{ $mbgSched->slot_label }}
                                    </span>
                                    @if($isDone)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300">Selesai</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 dark:bg-amber-900/60 text-amber-800 dark:text-amber-300">Menunggu</span>
                                    @endif
                                </div>

                                <div class="flex items-center space-x-3 my-2">
                                    <img src="{{ $mbgSched->member->avatar_url }}" alt="{{ $mbgSched->member->name }}" class="w-10 h-10 rounded-xl object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                                    <div class="min-w-0 flex-1">
                                        <h5 class="font-bold text-sm text-slate-900 dark:text-white truncate">{{ $mbgSched->member->name }}</h5>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ $mbgSched->role_name }}</p>
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('mbg.duty.toggle', $mbgSched->id) }}" method="POST" class="mt-3 pt-3 border-t border-slate-200/60 dark:border-slate-700">
                                @csrf
                                <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center space-x-1.5 {{ $isDone ? 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700' : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-md shadow-emerald-600/25' }}">
                                    <i data-lucide="{{ $isDone ? 'rotate-ccw' : 'check' }}" class="w-3.5 h-3.5"></i>
                                    <span>{{ $isDone ? 'Batalkan Status Selesai' : 'Tandai Selesai Tugas MBG' }}</span>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="col-span-3 text-center py-6 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700 text-slate-400 text-xs">
                            Belum ada jadwal MBG untuk hari ini ({{ $dutyDay }}). Klik "Acak Jadwal MBG" di atas untuk menugaskan 3 siswa otomatis.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 5-Day Weekly MBG Matrix (3 slots per day) -->
            <div class="pt-4 space-y-3">
                <h4 class="text-sm font-bold text-slate-900 dark:text-white flex items-center space-x-2">
                    <i data-lucide="calendar" class="w-4 h-4 text-amber-600"></i>
                    <span>Roster Mingguan MBG (3 Orang / Hari)</span>
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                    @foreach($daysOfWeek as $day)
                        @php
                            $isCurrentDay = ($day === $dutyDay);
                            $dayMbgList = $weeklyMbgSchedules[$day] ?? collect();
                        @endphp
                        <div class="rounded-2xl border flex flex-col {{ $isCurrentDay ? 'bg-amber-50/20 dark:bg-amber-950/20 border-amber-300 dark:border-amber-700/80 ring-2 ring-amber-500/20' : 'bg-slate-50/60 dark:bg-slate-800/40 border-slate-200 dark:border-slate-800' }}">
                            <div class="p-3.5 border-b flex items-center justify-between {{ $isCurrentDay ? 'bg-amber-600 text-white rounded-t-2xl' : 'bg-white/90 dark:bg-slate-800/90 border-slate-200 dark:border-slate-700 rounded-t-2xl' }}">
                                <span class="font-extrabold text-sm {{ $isCurrentDay ? 'text-white' : 'text-slate-800 dark:text-slate-100' }}">{{ $day }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isCurrentDay ? 'bg-white/20 text-white' : 'bg-amber-100 dark:bg-amber-900/60 text-amber-800 dark:text-amber-300' }}">
                                    {{ $dayMbgList->count() }}/3 Siswa
                                </span>
                            </div>

                            <div class="p-3 space-y-2 flex-1 min-h-[180px]">
                                @forelse($dayMbgList as $mbgSlot)
                                    <div class="bg-white dark:bg-slate-800 p-2.5 rounded-xl border border-slate-200/80 dark:border-slate-700 shadow-xs flex items-center justify-between">
                                        <div class="flex items-center space-x-2 min-w-0">
                                            <span class="w-5 h-5 rounded-lg flex items-center justify-center text-[10px] font-bold {{ $mbgSlot->slot === 1 ? 'bg-amber-100 dark:bg-amber-950 text-amber-700 dark:text-amber-300' : ($mbgSlot->slot === 2 ? 'bg-sky-100 dark:bg-sky-950 text-sky-700 dark:text-sky-300' : 'bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300') }}">
                                                {{ $mbgSlot->slot }}
                                            </span>
                                            <div class="min-w-0">
                                                <h6 class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ $mbgSlot->member->name }}</h6>
                                                <span class="text-[9px] text-slate-400 block truncate">{{ $mbgSlot->slot_label }}</span>
                                            </div>
                                        </div>

                                        <form action="{{ route('mbg.schedules.destroy', $mbgSlot->id) }}" method="POST" onsubmit="return confirm('Hapus siswa dari slot MBG ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-slate-400 hover:text-rose-600 transition p-1">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <div class="h-full flex flex-col items-center justify-center text-center p-4 text-slate-400 text-xs">
                                        <i data-lucide="utensils" class="w-5 h-5 mb-1 opacity-50"></i>
                                        <span>Belum ada petugas</span>
                                    </div>
                                @endforelse
                            </div>

                            <div class="p-2 border-t border-slate-200/60 dark:border-slate-800 bg-white/40 dark:bg-slate-800/40 rounded-b-2xl">
                                <a href="{{ route('mbg.index') }}" class="w-full py-1.5 px-2 rounded-xl text-center text-xs font-semibold text-amber-700 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-950/40 border border-dashed border-amber-300 dark:border-amber-700 flex items-center justify-center space-x-1 transition">
                                    <i data-lucide="settings" class="w-3 h-3"></i>
                                    <span>Kelola di Halaman MBG</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 3: PENGATURAN WEB PIKET -->
    <div x-show="activeTab === 'settings'" 
         x-transition:enter="transition ease-out duration-200" 
         x-transition:enter-start="opacity-0 translate-y-1" 
         x-transition:enter-end="opacity-100 translate-y-0" 
         class="space-y-6" 
         x-cloak>
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-sm p-6 sm:p-8 space-y-6">
            <div>
                <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white flex items-center space-x-2">
                    <i data-lucide="sliders" class="w-5 h-5 text-brand-600 dark:text-brand-400"></i>
                    <span>Konfigurasi Portal Web Piket Digital</span>
                </h3>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Sesuaikan identitas kelas/instansi, waktu piket shift sore, standar nominal denda, dan kontak koordinator yang akan tampil di seluruh aplikasi.
                </p>
            </div>

            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Site Title -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                            Judul Portal / Aplikasi <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               name="site_title" 
                               value="{{ old('site_title', $settings['site_title'] ?? 'Piket Digital') }}" 
                               required
                               class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                        <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 block">Tampil pada logo judul dan bilah navigasi header.</span>
                    </div>

                    <!-- Organization Name -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                            Nama Organisasi / Ruangan / Kelas <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               name="organization_name" 
                               value="{{ old('organization_name', $settings['organization_name'] ?? 'Sistem Piket & Kebersihan Ruangan') }}" 
                               required
                               class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                        <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 block">Contoh: Kelas XII RPL 1, Laboratorium Komputer, dsb.</span>
                    </div>

                    <!-- Shift Time -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                            Jam Pelaksanaan Shift Sore <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               name="shift_time" 
                               value="{{ old('shift_time', $settings['shift_time'] ?? '16:00 - 17:30 WIB (Shift Sore)') }}" 
                               required
                               class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                        <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 block">Jadwal waktu operasional piket sore hari.</span>
                    </div>

                    <!-- Fine Amount -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                            Nominal Denda Piket Standar (Rp) <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 dark:text-slate-500">Rp</span>
                            <input type="number" 
                                   name="fine_amount" 
                                   value="{{ old('fine_amount', $settings['fine_amount'] ?? '5000') }}" 
                                   required min="0" step="1000"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                        </div>
                        <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 block">Diterapkan otomatis saat petugas ditandai Tidak Hadir Piket.</span>
                    </div>

                    <!-- Coordinator Name -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                            Nama Koordinator / Penanggung Jawab
                        </label>
                        <input type="text" 
                               name="coordinator_name" 
                               value="{{ old('coordinator_name', $settings['coordinator_name'] ?? 'Ahmad Fauzi (Koordinator)') }}" 
                               class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    </div>

                    <!-- Coordinator Phone -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                            Nomor WhatsApp PIC / Koordinator
                        </label>
                        <input type="text" 
                               name="coordinator_phone" 
                               value="{{ old('coordinator_phone', $settings['coordinator_phone'] ?? '081299887766') }}" 
                               placeholder="0812xxxxxxxx"
                               class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    </div>
                </div>

                <!-- Rules & Guidelines -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                        Instruksi & Tata Tertib Piket
                    </label>
                    <textarea name="rules_note" 
                              rows="3" 
                              class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition resize-none">{{ old('rules_note', $settings['rules_note'] ?? 'Petugas piket wajib melaksanakan kebersihan setelah kegiatan usai, merapikan meja & kursi, membuang sampah, serta mengunci pintu.') }}</textarea>
                </div>

                <!-- SECTION: PENGATURAN PEMBAYARAN DIGITAL (BARCODE DANA & TF) -->
                <div class="pt-6 border-t border-slate-200 dark:border-slate-800 space-y-5">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#118EEA] text-white flex items-center justify-center font-black text-xs shadow-md shadow-sky-500/25">
                            DANA
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center space-x-2">
                                <span>Pengaturan Pembayaran Digital (QRIS, DANA & Transfer)</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-sky-100 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border border-sky-300 dark:border-sky-800">Aktif</span>
                            </h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Konfigurasi nomor akun/NMID, nama merchant/bendahara, barcode QRIS kustom, dan instruksi transfer untuk siswa yang membayar denda piket secara digital.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-5 rounded-3xl bg-sky-50/50 dark:bg-sky-950/20 border border-sky-200/80 dark:border-sky-900/60">
                        <!-- Nomor DANA / NMID -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                                Nomor DANA / NMID QRIS
                            </label>
                            <input type="text" 
                                   name="dana_number" 
                                   value="{{ old('dana_number', $settings['dana_number'] ?? 'ID1026489927982') }}" 
                                   placeholder="Contoh: ID1026489927982 atau 081234567890"
                                   class="w-full px-4 py-2.5 rounded-xl text-sm bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 transition font-mono">
                            <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 block">NMID QRIS atau Nomor HP DANA yang tertera untuk pembayaran.</span>
                        </div>

                        <!-- Nama Akun / Atas Nama -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                                Nama Merchant / Atas Nama (QRIS & DANA)
                            </label>
                            <input type="text" 
                                   name="dana_account_name" 
                                   value="{{ old('dana_account_name', $settings['dana_account_name'] ?? 'ekalstore') }}" 
                                   placeholder="Contoh: ekalstore / Kas Piket"
                                   class="w-full px-4 py-2.5 rounded-xl text-sm bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 transition">
                            <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 block">Nama merchant yang akan dicek oleh pengirim saat memindai QRIS atau transfer.</span>
                        </div>

                        <!-- Barcode QR Upload & Preview -->
                        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-4 items-center bg-white dark:bg-slate-800/80 p-4 rounded-2xl border border-sky-100 dark:border-slate-700">
                            <div class="flex flex-col items-center justify-center p-3 bg-slate-50 dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700">
                                <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-2">Pratinjau QR Barcode:</div>
                                <img src="{{ $danaQrUrl }}" 
                                     alt="Preview QRIS" 
                                     class="w-36 h-auto max-h-52 object-contain rounded-xl bg-white p-1.5 border border-slate-200 dark:border-slate-700 shadow-xs">
                                <span class="text-[10px] text-sky-600 dark:text-sky-400 font-semibold mt-2">
                                    {{ !empty($settings['dana_qr_image']) ? 'File Kustom Aktif (QRIS)' : 'QR Otomatis' }}
                                </span>
                            </div>

                            <div class="sm:col-span-2 space-y-3">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                                        Unggah Gambar Barcode QRIS / DANA Kustom
                                    </label>
                                    <input type="file" 
                                           name="dana_qr_image" 
                                           accept="image/png,image/jpeg,image/jpg,image/webp"
                                           class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 dark:file:bg-sky-950/60 dark:file:text-sky-300 transition">
                                    <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 block">Format file: PNG, JPG, JPEG, WEBP. Maksimum 2 MB. Gambar ini akan tampil saat siswa menekan tombol Scan QRIS.</span>
                                </div>

                                @if(!empty($settings['dana_qr_image']))
                                    <label class="inline-flex items-center space-x-2 text-xs text-rose-600 dark:text-rose-400 cursor-pointer">
                                        <input type="checkbox" name="remove_dana_qr" value="1" class="rounded text-rose-600 focus:ring-rose-500">
                                        <span>Hapus barcode kustom (kembali ke QR otomatis)</span>
                                    </label>
                                @endif
                            </div>
                        </div>

                        <!-- Catatan & Panduan Transfer -->
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                                Catatan / Instruksi Pembayaran Transfer
                            </label>
                            <textarea name="dana_note" 
                                      rows="2" 
                                      class="w-full px-4 py-2.5 rounded-xl text-sm bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 transition resize-none">{{ old('dana_note', $settings['dana_note'] ?? 'Sertakan keterangan Nama & Tanggal Piket pada berita transfer, lalu kirim screenshot bukti ke bendahara.') }}</textarea>
                            <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 block">Instruksi ini akan ditampilkan kepada siswa saat membuka modal Barcode DANA.</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end">
                    <button type="submit" 
                            class="inline-flex items-center space-x-2 px-6 py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md shadow-brand-500/25 transition">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Pengaturan Web</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB 4: STATISTIK & OPERASIONAL -->
    <div x-show="activeTab === 'overview'" 
         x-transition:enter="transition ease-out duration-200" 
         x-transition:enter-start="opacity-0 translate-y-1" 
         x-transition:enter-end="opacity-100 translate-y-0" 
         class="space-y-6" 
         x-cloak>
        <!-- Schedule Distribution Cards -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 p-6 sm:p-8 shadow-sm space-y-6">
            <div>
                <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white flex items-center space-x-2">
                    <i data-lucide="calendar" class="w-5 h-5 text-blue-600 dark:text-blue-400"></i>
                    <span>Sebaran Petugas Piket per Hari (Shift Sore)</span>
                </h3>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Ringkasan alokasi petugas piket aktif yang terdaftar di sistem dari Senin sampai Jumat.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3.5">
                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $day)
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-center space-y-1">
                        <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase">{{ $day }}</span>
                        <div class="text-2xl font-extrabold text-slate-900 dark:text-white">
                            {{ $scheduleDistribution[$day] ?? 0 }}
                        </div>
                        <span class="inline-block text-[10px] font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/60 px-2 py-0.5 rounded-full border border-amber-200/60 dark:border-amber-800/60">
                            Shift Sore
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Management Actions Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card 1: Auto-Generate Roster Shift Sore -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4 flex flex-col justify-between">
                <div class="space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-brand-50 dark:bg-brand-950/60 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                        <i data-lucide="shuffle" class="w-5 h-5"></i>
                    </div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Acak Jadwal Piket Kebersihan</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                        Sistem mengacak seluruh siswa aktif secara merata ke hari Senin - Jumat dengan Shift Sore.
                    </p>
                </div>

                <button @click="openGenerateModal = true" 
                        type="button" 
                        class="w-full inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md shadow-brand-500/20 transition">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span>Acak Roster Kebersihan</span>
                </button>
            </div>

            <!-- Card 2: Auto-Generate Piket MBG (3 Orang) -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4 flex flex-col justify-between">
                <div class="space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <i data-lucide="utensils" class="w-5 h-5"></i>
                    </div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Acak Jadwal Piket MBG</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                        Membagikan 3 siswa per hari (total 15 slot) dengan 3 peran MBG (Pengambilan, Distribusi, dan Wadah).
                    </p>
                </div>

                <button @click="openGenerateMbgModal = true" 
                        type="button" 
                        class="w-full inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-md shadow-amber-500/20 transition">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span>Acak 3 Orang MBG / Hari</span>
                </button>
            </div>

            <!-- Card 3: Reset Roster -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4 flex flex-col justify-between">
                <div class="space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                        <i data-lucide="alert-octagon" class="w-5 h-5"></i>
                    </div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Kosongkan Jadwal Piket</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                        Menghapus seluruh alokasi jadwal petugas kebersihan saat ini. Data siswa dan kas denda tetap aman.
                    </p>
                </div>

                <button @click="openResetModal = true" 
                        type="button" 
                        class="w-full inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-900/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-900 font-bold text-xs transition">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    <span>Reset / Kosongkan Jadwal</span>
                </button>
            </div>
        </div>

        <!-- Quick Navigation Links -->
        <div class="bg-gradient-to-r from-slate-900 to-blue-950 rounded-3xl p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <h4 class="font-bold text-base">Kelola Anggota, Denda & Piket MBG</h4>
                <p class="text-xs text-slate-300">Akses cepat menu pengelolaan database anggota, denda uang piket, dan sistem piket MBG.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('mbg.index') }}" 
                   class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 text-amber-200 font-bold text-xs border border-amber-400/30 transition">
                    <i data-lucide="utensils" class="w-3.5 h-3.5 text-amber-300"></i>
                    <span>Piket MBG</span>
                </a>
                <a href="{{ route('members.index') }}" 
                   class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl bg-white text-slate-900 hover:bg-slate-100 font-bold text-xs transition">
                    <i data-lucide="users" class="w-3.5 h-3.5 text-blue-600"></i>
                    <span>Kelola Anggota</span>
                </a>
                <a href="{{ route('fines.index') }}" 
                   class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs border border-white/15 transition">
                    <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                    <span>Denda Uang Piket</span>
                </a>
            </div>
        </div>
    </div>

    <!-- MODAL 1: TAMBAH JADWAL MANUAL (TUGASKAN SISWA) -->
    <div x-show="openAddScheduleModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="openAddScheduleModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md p-6 sm:p-8 space-y-6"
                 @click.away="openAddScheduleModal = false">
                
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center space-x-3">
                        <div class="w-11 h-11 rounded-2xl bg-brand-50 dark:bg-brand-950/60 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                            <i data-lucide="calendar-plus" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">Tugaskan Siswa ke Jadwal</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Pilih siswa dan hari penugasan piket kebersihan</p>
                        </div>
                    </div>
                    <button type="button" @click="openAddScheduleModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-xl">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <form action="{{ route('schedules.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Pilih Siswa / Anggota <span class="text-rose-500">*</span></label>
                        <select name="member_id" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($allMembers as $mem)
                                <option value="{{ $mem->id }}">{{ $mem->name }} ({{ $mem->position }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Hari Piket <span class="text-rose-500">*</span></label>
                            <select name="day_of_week" x-model="selectedSchedule.day_of_week" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                                @foreach($daysOfWeek as $day)
                                    <option value="{{ $day }}">{{ $day }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Shift</label>
                            <div class="flex items-center px-3.5 py-2.5 rounded-xl text-sm bg-amber-50 dark:bg-amber-950/60 border border-amber-200/80 dark:border-amber-800/60 text-amber-800 dark:text-amber-300 font-semibold space-x-2">
                                <i data-lucide="sun-medium" class="w-4 h-4 text-amber-600"></i>
                                <span>Shift Sore</span>
                            </div>
                            <input type="hidden" name="shift" value="Sore">
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-end space-x-3 border-t border-slate-100 dark:border-slate-800">
                        <button type="button" @click="openAddScheduleModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-md shadow-brand-500/25 transition">
                            Simpan Penugasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: ACAK JADWAL OTOMATIS (SHIFT SORE) -->
    <div x-show="openGenerateModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="openGenerateModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6 sm:p-8 space-y-6"
                 @click.away="openGenerateModal = false">
                
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-brand-600 to-blue-600 text-white flex items-center justify-center shadow-lg shadow-brand-500/30">
                        <i data-lucide="shuffle" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Acak & Bagikan Jadwal Otomatis</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Distribusi proporsional ke 5 hari kerja (Senin - Jumat)</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-brand-50 dark:bg-brand-950/40 p-4 border border-brand-100 dark:border-brand-900 text-xs text-brand-900 dark:text-brand-300 space-y-1.5">
                    <div class="font-bold flex items-center space-x-1.5">
                        <i data-lucide="sparkles" class="w-4 h-4 text-brand-600 dark:text-brand-400"></i>
                        <span>Sistem Smart Round-Robin Kebersihan</span>
                    </div>
                    <p class="text-slate-600 dark:text-slate-400">
                        Sistem akan mengacak <strong class="text-brand-900 dark:text-white">{{ $activeMembers }} siswa aktif</strong> dan membagikannya secara adil ke hari Senin s/d Jumat pada Shift Sore.
                    </p>
                </div>

                <form action="{{ route('schedules.generate') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">Rentang Hari Kerja</label>
                        <div class="p-3.5 rounded-2xl border border-brand-200 dark:border-brand-800 bg-brand-50/50 dark:bg-brand-950/40 flex items-center justify-between">
                            <div class="flex items-center space-x-2.5">
                                <i data-lucide="calendar" class="w-4 h-4 text-brand-600 dark:text-brand-400"></i>
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Senin - Jumat (5 Hari Kerja)</span>
                            </div>
                            <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-brand-100 dark:bg-brand-900/60 text-brand-700 dark:text-brand-300">Aktif</span>
                        </div>
                        <input type="hidden" name="days_count" value="5">
                    </div>

                    <div class="pt-2">
                        <label class="flex items-start space-x-2.5 text-xs text-slate-600 dark:text-slate-400 cursor-pointer">
                            <input type="checkbox" name="overwrite" value="1" checked class="mt-0.5 rounded text-brand-600 focus:ring-brand-500">
                            <span>Perbarui & Gantikan seluruh jadwal yang sudah ada (Rekomendasi untuk jadwal baru).</span>
                        </label>
                    </div>

                    <div class="pt-4 flex items-center justify-end space-x-3 border-t border-slate-100 dark:border-slate-800">
                        <button type="button" @click="openGenerateModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-md shadow-brand-500/25 transition">
                            Mulai Acak Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 3: KONFIRMASI RESET ROSTER -->
    <div x-show="openResetModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
         x-cloak>
        <div @click.away="openResetModal = false"
             class="bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-900 dark:text-white text-base">Konfirmasi Reset Jadwal Piket</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                    Tindakan ini akan mengosongkan seluruh penugasan piket pada Senin hingga Jumat. Anda dapat mengacak kembali jadwal setelahnya. Apakah Anda yakin ingin melanjutkan?
                </p>
            </div>
            <form action="{{ route('admin.reset-roster') }}" method="POST" class="pt-2 flex items-center justify-end space-x-3 border-t border-slate-100 dark:border-slate-800">
                @csrf
                <button type="button" @click="openResetModal = false" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-500/20 transition">
                    Ya, Kosongkan Jadwal
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL 4: KONFIRMASI TIDAK PIKET & PENETAPAN DENDA -->
    <div x-show="openSkipModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" 
         x-cloak>
        <div @click.away="openSkipModal = false" 
             class="bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-slate-100 dark:border-slate-800 space-y-5">
            
            <div class="flex items-center space-x-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                <div class="w-10 h-10 rounded-2xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                    <i data-lucide="alert-octagon" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Tandai Tidak Piket & Denda</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Anggota akan dikenakan sanksi denda uang piket.</p>
                </div>
            </div>

            <div class="p-3.5 rounded-2xl bg-rose-50/60 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900 text-xs text-rose-900 dark:text-rose-300 space-y-1">
                <div>Nama Petugas: <strong class="text-slate-900 dark:text-white" x-text="skipData.memberName"></strong></div>
                <div>Jadwal Piket: <strong>Hari Ini ({{ $dutyDay }})</strong></div>
            </div>

            <form :action="'/duty-logs/' + skipData.scheduleId + '/toggle'" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="action" value="skip">

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Nominal Denda (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-400 dark:text-slate-500 text-sm">Rp</span>
                        <input type="number" name="fine_amount" x-model="skipData.amount" min="500" step="500" required class="w-full pl-11 pr-4 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition font-bold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Alasan / Catatan</label>
                    <input type="text" name="notes" x-model="skipData.notes" placeholder="Contoh: Tidak hadir tanpa keterangan" class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition">
                </div>

                <div class="pt-2 flex items-center justify-end space-x-2 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="openSkipModal = false" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs font-bold transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/25 transition">
                        Terapkan Denda
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 5: LIHAT DETAIL BUKTI FOTO (LIGHTBOX) -->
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

                <div class="rounded-2xl overflow-hidden bg-slate-950 flex items-center justify-center border border-slate-200 dark:border-slate-700">
                    <img :src="viewProofData.imageUrl" 
                         alt="Foto Bukti Piket" 
                         class="max-h-[55vh] w-auto max-w-full object-contain mx-auto">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-xs">
                    <div>
                        <span class="text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider text-[10px]">Petugas Pelaksana:</span>
                        <div class="font-extrabold text-slate-900 dark:text-white text-sm mt-0.5" x-text="viewProofData.memberName"></div>
                    </div>
                    <div>
                        <span class="text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider text-[10px]">Waktu Selesai:</span>
                        <div class="font-bold text-emerald-700 dark:text-emerald-400 flex items-center space-x-1 mt-0.5">
                            <i data-lucide="check-check" class="w-4 h-4 text-emerald-600 dark:text-emerald-400"></i>
                            <span x-text="viewProofData.timestamp"></span>
                        </div>
                    </div>
                    <div class="sm:col-span-2 pt-2 border-t border-slate-200/60 dark:border-slate-700" x-show="viewProofData.notes">
                        <span class="text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider text-[10px]">Catatan:</span>
                        <p class="text-slate-700 dark:text-slate-300 italic mt-0.5" x-text="viewProofData.notes"></p>
                    </div>
                </div>

                <div class="flex items-center justify-end pt-2">
                    <button type="button" @click="openViewProofModal = false" class="px-5 py-2 rounded-xl bg-slate-900 dark:bg-slate-800 hover:bg-slate-800 dark:hover:bg-slate-700 text-white text-xs font-bold transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 6: ACAK JADWAL PIKET MBG (3 ORANG / HARI) -->
    <div x-show="openGenerateMbgModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="openGenerateMbgModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6 sm:p-8 space-y-6"
                 @click.away="openGenerateMbgModal = false">
                
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-amber-600 to-orange-500 text-white flex items-center justify-center shadow-lg shadow-amber-500/30">
                        <i data-lucide="utensils" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Acak Jadwal Piket MBG (3 Orang / Hari)</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Distribusi tepat 3 siswa per hari (Senin - Jumat = 15 slot)</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-amber-50 dark:bg-amber-950/40 p-4 border border-amber-200 dark:border-amber-800 text-xs text-amber-900 dark:text-amber-300 space-y-2">
                    <div class="font-bold flex items-center space-x-1.5">
                        <i data-lucide="sparkles" class="w-4 h-4 text-amber-600 dark:text-amber-400"></i>
                        <span>Ketentuan Pembagian 3 Slot MBG:</span>
                    </div>
                    <ul class="list-disc pl-4 space-y-1 text-slate-600 dark:text-slate-400">
                        <li><strong>Slot 1:</strong> Pengambilan & Porsi (Wadah & Porsi MBG)</li>
                        <li><strong>Slot 2:</strong> Distribusi Siswa (Pembagian Makanan Tertib)</li>
                        <li><strong>Slot 3:</strong> Wadah & Kebersihan (Ompreng & Kebersihan Meja)</li>
                    </ul>
                </div>

                <form action="{{ route('mbg.generate') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="flex items-start space-x-2.5 text-xs text-slate-600 dark:text-slate-400 cursor-pointer">
                            <input type="checkbox" name="overwrite" value="1" checked class="mt-0.5 rounded text-amber-600 focus:ring-amber-500">
                            <span>Perbarui & Gantikan seluruh 15 slot MBG yang sudah ada dengan acakan baru.</span>
                        </label>
                    </div>

                    <div class="pt-4 flex items-center justify-end space-x-3 border-t border-slate-100 dark:border-slate-800">
                        <button type="button" @click="openGenerateMbgModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-md shadow-amber-500/25 transition flex items-center space-x-1.5">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                            <span>Mulai Acak Jadwal MBG</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

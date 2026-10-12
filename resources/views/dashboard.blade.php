@extends('layouts.app')

@section('title', 'Dashboard Jadwal Piket')

@section('content')
<div x-data="{
    openGenerateModal: false,
    openAddScheduleModal: false,
    openEditScheduleModal: false,
    openUploadProofModal: false,
    openViewProofModal: false,
    uploadSchedule: { id: '', member_name: '', shift: '' },
    proofPreviewUrl: null,
    viewProofData: { imageUrl: '', memberName: '', timestamp: '', notes: '' },
    selectedSchedule: { id: '', member_id: '', member_name: '', day_of_week: 'Senin', shift: 'Pagi' },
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
}" class="space-y-8">

    <!-- 1. HERO HEADER SECTION -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-indigo-900 to-slate-900 p-6 sm:p-10 text-white shadow-xl">
        <!-- Background subtle glow shapes -->
        <div class="absolute -right-12 -top-12 w-80 h-80 rounded-full bg-brand-500/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-12 -bottom-12 w-80 h-80 rounded-full bg-indigo-500/20 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <!-- Left Info -->
            <div class="space-y-2">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-indigo-200 text-xs font-semibold backdrop-blur-md">
                    <i data-lucide="{{ $greetingIcon }}" class="w-3.5 h-3.5 text-amber-300"></i>
                    <span>{{ $formattedDate }}</span>
                    <span>&bull;</span>
                    <span class="text-white font-bold">{{ $currentDayIndo }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight">
                    Selamat Datang di Piket Digital 👋
                </h1>
                <p class="text-sm sm:text-base text-indigo-200/90 max-w-2xl font-normal leading-relaxed">
                    Sistem monitoring jadwal dan dokumentasi piket. Pantau kepatuhan kebersihan, bagikan roster kerja harian, dan verifikasi kehadiran secara terpusat.
                </p>
            </div>

            <!-- Right Action Buttons -->
            <div class="flex flex-wrap items-center gap-3">
                <button @click="openGenerateModal = true" 
                        type="button" 
                        class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-gradient-to-r from-brand-500 to-indigo-600 hover:from-brand-600 hover:to-indigo-700 text-white text-sm font-semibold shadow-lg shadow-brand-600/30 hover:shadow-brand-600/40 hover:-translate-y-0.5 transition-all">
                    <i data-lucide="shuffle" class="w-4 h-4"></i>
                    <span>Acak Jadwal Otomatis</span>
                </button>

                <button @click="openAddScheduleModal = true" 
                        type="button" 
                        class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-sm font-semibold backdrop-blur-md hover:-translate-y-0.5 transition-all">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Tugaskan Petugas</span>
                </button>

                <a href="{{ route('schedules.print') }}" target="_blank"
                   class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-white text-slate-900 hover:bg-slate-100 text-sm font-bold shadow-md hover:-translate-y-0.5 transition-all">
                    <i data-lucide="printer" class="w-4 h-4 text-brand-600"></i>
                    <span>Cetak PDF</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. STATS OVERVIEW CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Anggota -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-soft relative overflow-hidden group hover:border-brand-300 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Anggota</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $totalMembers }}</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs font-medium text-slate-500">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                <span><strong class="text-slate-800">{{ $activeMembers }}</strong> Anggota Aktif Piket</span>
            </div>
        </div>

        <!-- Petugas Hari Ini -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-soft relative overflow-hidden group hover:border-amber-300 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Piket Hari Ini ({{ $dutyDay }})</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $todayDutiesCount }}</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="calendar" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs font-medium text-slate-500">
                <span class="text-amber-600 font-semibold">{{ $todayPendingCount }} Belum Piket</span>
                <span class="text-emerald-600 font-semibold">{{ $todayCompletedCount }} Selesai</span>
            </div>
        </div>

        <!-- Penyelesaian Hari Ini (%) -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-soft relative overflow-hidden group hover:border-emerald-300 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Penyelesaian Hari Ini</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ $todayCompletionRate }}%</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="check-circle" class="w-6 h-6"></i>
                </div>
            </div>
            <!-- Progress Bar -->
            <div class="mt-4 w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-2 rounded-full transition-all duration-500" style="width: {{ $todayCompletionRate }}%"></div>
            </div>
        </div>

        <!-- Kepatuhan Mingguan -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-soft relative overflow-hidden group hover:border-indigo-300 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kepatuhan Minggu Ini</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-brand-600">{{ $weekCompletionRate }}%</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="trending-up" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-slate-500 font-medium">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-amber-500 mr-1.5"></i>
                <span>Tingkat kehadiran terjadwal</span>
            </div>
        </div>
    </div>

    <!-- 3. SECTION: PETUGAS PIKET HARI INI -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-soft space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <div class="flex items-center space-x-2">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Petugas Piket Hari Ini ({{ $dutyDay }})</h2>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Berikut daftar rekan yang bertugas membersihkan area hari ini. Klik "Tandai Selesai" setelah selesai melaksanakan tugas.
                </p>
            </div>

            <!-- Bulk Complete Action -->
            @if($todaySchedules->isNotEmpty() && $todayPendingCount > 0)
                <form action="{{ route('duty-logs.bulk-complete') }}" method="POST" onsubmit="return confirm('Tandai semua petugas piket hari ini sebagai selesai?')">
                    @csrf
                    <button type="submit" class="inline-flex items-center space-x-2 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-xs font-bold transition">
                        <i data-lucide="check-check" class="w-4 h-4"></i>
                        <span>Tandai Semua Selesai</span>
                    </button>
                </form>
            @endif
        </div>

        @if($todaySchedules->isEmpty())
            <div class="text-center py-12 px-4 rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                    <i data-lucide="coffee" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800">Tidak Ada Petugas Terjadwal Hari Ini</h3>
                <p class="text-sm text-slate-500 max-w-md mx-auto mt-1">
                    Hari ini adalah hari libur atau belum ada jadwal yang ditugaskan untuk hari {{ $dutyDay }}.
                </p>
                <div class="mt-4">
                    <button @click="openAddScheduleModal = true" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-700 transition">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Tugaskan Anggota Sekarang</span>
                    </button>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($todaySchedules as $schedule)
                    @php
                        $dutyLog = $schedule->todayDutyLog;
                        $isCompleted = $dutyLog && $dutyLog->status === \App\Models\DutyLog::STATUS_COMPLETED;
                        $hasProof = $isCompleted && !empty($dutyLog->proof_image);
                    @endphp
                    <div class="rounded-2xl p-4 sm:p-5 border transition-all duration-200 flex flex-col justify-between {{ $isCompleted ? 'bg-emerald-50/40 border-emerald-200/80 shadow-sm' : 'bg-white border-slate-200 hover:border-brand-200 shadow-sm' }}">
                        <div>
                            <!-- Top Info -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center space-x-3.5">
                                    <img src="{{ $schedule->member->avatar_url }}" alt="{{ $schedule->member->name }}" class="w-12 h-12 rounded-2xl object-cover ring-2 {{ $isCompleted ? 'ring-emerald-400' : 'ring-brand-200' }}">
                                    <div>
                                        <h4 class="font-bold text-slate-900 text-sm sm:text-base leading-tight">{{ $schedule->member->name }}</h4>
                                        <div class="flex items-center space-x-2 mt-1">
                                            <span class="text-xs text-slate-500">{{ $schedule->member->position }}</span>
                                            <span class="text-slate-300">&bull;</span>
                                            <span class="px-2 py-0.5 text-[10px] font-semibold rounded-md {{ $schedule->shift === 'Pagi' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                                Shift {{ $schedule->shift }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Pill Badge -->
                                <div>
                                    @if($isCompleted)
                                        <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600"></i>
                                            <span>Selesai</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 text-amber-600"></i>
                                            <span>Belum</span>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- If Completed: Show Timestamp & Proof Preview -->
                            @if($isCompleted && $dutyLog->completed_at)
                                <div class="mt-3.5 p-2.5 rounded-xl bg-emerald-100/60 border border-emerald-200/70 text-emerald-900 space-y-1">
                                    <div class="flex items-center justify-between text-[11px] font-semibold">
                                        <div class="flex items-center space-x-1.5">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 text-emerald-600"></i>
                                            <span>Waktu Piket:</span>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-md bg-white text-emerald-800 font-bold shadow-xs">
                                            {{ $dutyLog->completed_at->format('H:i:s') }} WIB
                                        </span>
                                    </div>
                                    <div class="text-[10px] text-emerald-700 pl-5">
                                        {{ $dutyLog->completed_at->isoFormat('dddd, D MMMM Y') }}
                                    </div>
                                </div>
                            @endif

                            <!-- Proof Photo Display if available -->
                            @if($hasProof)
                                <div class="mt-3 relative group rounded-2xl overflow-hidden border border-emerald-200 bg-slate-900 cursor-pointer shadow-sm hover:shadow-md transition"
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
                            @elseif($isCompleted)
                                <div class="mt-3">
                                    <button type="button" 
                                            @click="openUploadModal({{ $schedule->id }}, '{{ addslashes($schedule->member->name) }}', '{{ $schedule->shift }}')" 
                                            class="w-full py-2 px-3 rounded-xl border border-dashed border-emerald-300 bg-emerald-50/50 hover:bg-emerald-100/50 text-emerald-700 text-xs font-semibold flex items-center justify-center space-x-1.5 transition">
                                        <i data-lucide="camera" class="w-3.5 h-3.5 text-emerald-600"></i>
                                        <span>+ Tambahkan Foto Bukti</span>
                                    </button>
                                </div>
                            @endif

                            @if($isCompleted && $dutyLog->notes)
                                <div class="mt-2 text-[11px] text-slate-600 bg-white/80 p-2 rounded-xl border border-slate-100 flex items-start space-x-1.5">
                                    <i data-lucide="file-text" class="w-3 h-3 text-slate-400 mt-0.5 shrink-0"></i>
                                    <span class="italic leading-relaxed">"{{ $dutyLog->notes }}"</span>
                                </div>
                            @endif
                        </div>

                        <!-- Bottom Actions -->
                        <div class="mt-4 pt-3 border-t border-slate-100">
                            @if($isCompleted)
                                <div class="flex items-center gap-2">
                                    @if($hasProof)
                                        <button type="button" 
                                                @click="openProofView('{{ $dutyLog->proof_image_url }}', '{{ addslashes($schedule->member->name) }}', '{{ $dutyLog->formatted_completed_at }}', '{{ addslashes($dutyLog->notes ?? '') }}')" 
                                                class="flex-1 py-2 px-3 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center justify-center space-x-1.5 transition shadow-xs">
                                            <i data-lucide="eye" class="w-3.5 h-3.5 text-emerald-600"></i>
                                            <span>Lihat Bukti</span>
                                        </button>
                                    @endif
                                    <form action="{{ route('duty-logs.toggle', $schedule->id) }}" method="POST" class="{{ $hasProof ? 'flex-1' : 'w-full' }}">
                                        @csrf
                                        <input type="hidden" name="action" value="revert">
                                        <button type="submit" 
                                                class="w-full justify-center inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition-all shadow-xs bg-white border border-rose-200 text-rose-600 hover:bg-rose-50">
                                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                            <span>Batal Selesai</span>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="space-y-2">
                                    <button type="button" 
                                            @click="openUploadModal({{ $schedule->id }}, '{{ addslashes($schedule->member->name) }}', '{{ $schedule->shift }}')" 
                                            class="w-full justify-center inline-flex items-center space-x-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-brand-600/20 bg-brand-600 hover:bg-brand-700 text-white">
                                        <i data-lucide="camera" class="w-4 h-4"></i>
                                        <span>Kirim Bukti Foto Piket</span>
                                    </button>
                                    <form action="{{ route('duty-logs.toggle', $schedule->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full justify-center inline-flex items-center space-x-1 text-[11px] font-semibold text-slate-500 hover:text-slate-800 py-1 transition">
                                            <i data-lucide="check" class="w-3 h-3 text-emerald-500"></i>
                                            <span>Tandai Selesai Tanpa Foto</span>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 4. SECTION: JADWAL PIKET MINGGUAN (GRID 5 HARI) -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-soft space-y-6">
        <!-- Header with Instant Search & Filters -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Roster Jadwal Mingguan</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Jadwal bertugas dari Senin hingga Jumat. Cari nama anggota secara langsung atau gunakan filter hari.
                </p>
            </div>

            <!-- Search and Filter Bar -->
            <div class="flex flex-wrap items-center gap-3">
                <!-- Search Input with Lucide Icon -->
                <div class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" 
                           x-model="searchQuery" 
                           placeholder="Cari nama anggota..." 
                           class="w-full pl-9 pr-4 py-2 rounded-xl text-xs sm:text-sm bg-slate-50 border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    <button x-show="searchQuery" @click="searchQuery = ''" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600" x-cloak>
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>

                <!-- Day Filter Buttons -->
                <div class="flex items-center overflow-x-auto space-x-1 p-1 bg-slate-100 rounded-xl max-w-full">
                    <button @click="selectedDayFilter = 'Semua'" 
                            type="button"
                            :class="selectedDayFilter === 'Semua' ? 'bg-white text-brand-700 font-bold shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                            class="px-2.5 py-1 text-xs rounded-lg transition whitespace-nowrap">
                        Semua
                    </button>
                    @foreach($daysOfWeek as $day)
                        <button @click="selectedDayFilter = '{{ $day }}'" 
                                type="button"
                                :class="selectedDayFilter === '{{ $day }}' ? 'bg-white text-brand-700 font-bold shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                                class="px-2.5 py-1 text-xs rounded-lg transition whitespace-nowrap">
                            {{ $day }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 5-Columns Responsive Board -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
            @foreach($daysOfWeek as $day)
                @php
                    $isCurrentDay = ($day === $dutyDay);
                    $daySchedules = $weeklySchedules[$day] ?? collect();
                @endphp
                <div class="rounded-2xl border flex flex-col {{ $isCurrentDay ? 'bg-brand-50/20 border-brand-300 ring-2 ring-brand-500/20' : 'bg-slate-50/60 border-slate-200' }}"
                     x-show="selectedDayFilter === 'Semua' || selectedDayFilter === '{{ $day }}'">
                    
                    <!-- Column Header -->
                    <div class="p-3.5 border-b flex items-center justify-between {{ $isCurrentDay ? 'bg-brand-600 text-white rounded-t-2xl' : 'bg-white/80 border-slate-200 rounded-t-2xl' }}">
                        <div class="flex items-center space-x-2">
                            <span class="font-extrabold text-sm {{ $isCurrentDay ? 'text-white' : 'text-slate-800' }}">{{ $day }}</span>
                            @if($isCurrentDay)
                                <span class="px-1.5 py-0.5 text-[9px] font-black uppercase rounded bg-white text-brand-700">Hari Ini</span>
                            @endif
                        </div>
                        <span class="w-5 h-5 rounded-full text-[10px] font-bold flex items-center justify-center {{ $isCurrentDay ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                            {{ $daySchedules->count() }}
                        </span>
                    </div>

                    <!-- Column Cards List -->
                    <div class="p-3 space-y-2.5 flex-1 min-h-[160px]">
                        @forelse($daySchedules as $sched)
                            <div x-show="filterMember('{{ addslashes($sched->member->name) }}', '{{ $day }}')"
                                 class="bg-white p-3 rounded-xl border border-slate-200/80 shadow-card hover:shadow-md hover:border-brand-300 transition group relative">
                                
                                <div class="flex items-center space-x-2.5">
                                    <img src="{{ $sched->member->avatar_url }}" alt="{{ $sched->member->name }}" class="w-8 h-8 rounded-xl object-cover ring-1 ring-slate-200">
                                    <div class="min-w-0 flex-1">
                                        <h5 class="text-xs font-bold text-slate-900 truncate leading-snug">{{ $sched->member->name }}</h5>
                                        <div class="flex items-center justify-between mt-0.5">
                                            <span class="text-[10px] text-slate-500 truncate">{{ $sched->member->position }}</span>
                                            <span class="text-[9px] font-semibold px-1.5 py-0.2 rounded {{ $sched->shift === 'Pagi' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                                                {{ $sched->shift }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action bar on hover -->
                                <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                    <!-- Quick Move Day Dropdown -->
                                    <div x-data="{ openMove: false }" class="relative">
                                        <button @click="openMove = !openMove" type="button" class="text-slate-400 hover:text-brand-600 flex items-center space-x-1" title="Pindah Hari">
                                            <i data-lucide="arrow-right-left" class="w-3 h-3"></i>
                                            <span class="text-[10px]">Pindah</span>
                                        </button>
                                        <div x-show="openMove" @click.away="openMove = false" class="absolute left-0 mt-1 w-28 bg-white rounded-xl shadow-lg border border-slate-200 py-1 z-30" x-cloak>
                                            <div class="px-2 py-1 text-[9px] font-bold text-slate-400 uppercase">Pindah ke:</div>
                                            @foreach($daysOfWeek as $targetDay)
                                                @if($targetDay !== $day)
                                                    <button @click="quickMove({{ $sched->id }}, '{{ $targetDay }}', '{{ $sched->shift }}')" 
                                                            type="button"
                                                            class="w-full text-left px-2.5 py-1 text-xs text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                                        {{ $targetDay }}
                                                    </button>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Delete Schedule -->
                                    <form action="{{ route('schedules.destroy', $sched->id) }}" method="POST" onsubmit="return confirm('Hapus {{ $sched->member->name }} dari jadwal hari {{ $day }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-rose-600 transition" title="Hapus dari jadwal">
                                            <i data-lucide="trash-2" class="w-3 h-3"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="h-full flex flex-col items-center justify-center text-center p-4 text-slate-400">
                                <i data-lucide="calendar-x" class="w-6 h-6 mb-1 opacity-50"></i>
                                <span class="text-[11px]">Belum ada jadwal</span>
                            </div>
                        @endforelse
                    </div>

                    <!-- Column Footer: Quick Add -->
                    <div class="p-2 border-t border-slate-200/60 bg-white/40 rounded-b-2xl">
                        <button @click="selectedSchedule.day_of_week = '{{ $day }}'; openAddScheduleModal = true" 
                                type="button" 
                                class="w-full py-1.5 px-2 rounded-xl text-center text-xs font-semibold text-slate-600 hover:text-brand-600 hover:bg-brand-50 border border-dashed border-slate-300 hover:border-brand-300 transition flex items-center justify-center space-x-1">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Tambah</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 5. MODAL: ACAK & BAGIKAN JADWAL OTOMATIS -->
    <div x-show="openGenerateModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="openGenerateModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6 sm:p-8 space-y-6"
                 @click.away="openGenerateModal = false">
                
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-brand-500/30">
                        <i data-lucide="shuffle" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Acak & Bagikan Jadwal Otomatis</h3>
                        <p class="text-xs text-slate-500">Distribusi merata ke seluruh hari kerja</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-brand-50 p-4 border border-brand-100 text-xs text-brand-900 space-y-1.5">
                    <div class="font-bold flex items-center space-x-1.5">
                        <i data-lucide="sparkles" class="w-4 h-4 text-brand-600"></i>
                        <span>Sistem Smart Round-Robin</span>
                    </div>
                    <p class="text-slate-600">
                        Sistem akan mengacak <strong class="text-brand-900">{{ $activeMembers }} anggota aktif</strong> dan membagikannya secara proporsional ke hari-hari kerja yang Anda pilih sehingga beban piket seimbang.
                    </p>
                </div>

                <form action="{{ route('schedules.generate') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Rentang Hari Kerja</label>
                        <div class="p-3.5 rounded-2xl border border-brand-200 bg-brand-50/50 flex items-center justify-between">
                            <div class="flex items-center space-x-2.5">
                                <i data-lucide="calendar" class="w-4 h-4 text-brand-600"></i>
                                <span class="text-xs font-bold text-slate-800">Senin - Jumat (5 Hari Kerja)</span>
                            </div>
                            <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-brand-100 text-brand-700">Aktif</span>
                        </div>
                        <input type="hidden" name="days_count" value="5">
                    </div>

                    <div class="pt-2">
                        <label class="flex items-start space-x-2.5 text-xs text-slate-600 cursor-pointer">
                            <input type="checkbox" name="overwrite" value="1" checked class="mt-0.5 rounded text-brand-600 focus:ring-brand-500">
                            <span>Perbarui & Gantikan jadwal yang sudah ada (Rekomendasi untuk roster baru yang bersih).</span>
                        </label>
                    </div>

                    <div class="pt-4 flex items-center justify-end space-x-3 border-t border-slate-100">
                        <button type="button" @click="openGenerateModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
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

    <!-- 6. MODAL: TAMBAH JADWAL MANUAL -->
    <div x-show="openAddScheduleModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="openAddScheduleModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md p-6 sm:p-8 space-y-6"
                 @click.away="openAddScheduleModal = false">
                
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center">
                        <i data-lucide="calendar-plus" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Tugaskan Petugas Piket</h3>
                        <p class="text-xs text-slate-500">Pilih anggota dan hari penugasan</p>
                    </div>
                </div>

                <form action="{{ route('schedules.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Pilih Anggota</label>
                        <select name="member_id" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($allMembers as $mem)
                                <option value="{{ $mem->id }}">{{ $mem->name }} ({{ $mem->position }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Hari</label>
                            <select name="day_of_week" x-model="selectedSchedule.day_of_week" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                                @foreach($daysOfWeek as $day)
                                    <option value="{{ $day }}">{{ $day }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Shift</label>
                            <select name="shift" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                                <option value="Pagi">Pagi</option>
                                <option value="Sore">Sore</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-end space-x-3 border-t border-slate-100">
                        <button type="button" @click="openAddScheduleModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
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

    <!-- 7. MODAL: UNGGAH BUKTI FOTO & WAKTU PIKET -->
    <div x-show="openUploadProofModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="openUploadProofModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6 sm:p-8 space-y-6"
                 @click.away="openUploadProofModal = false">
                
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-xs">
                            <i data-lucide="camera" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Kirim Bukti Foto Piket</h3>
                            <p class="text-xs text-slate-500">Konfirmasi penyelesaian tugas beserta bukti dokumentasi</p>
                        </div>
                    </div>
                    <button type="button" @click="openUploadProofModal = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-xl">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Info Box: Petugas & Timestamp Real-time -->
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Petugas Piket</div>
                        <div class="font-bold text-slate-900 text-sm" x-text="uploadSchedule.member_name"></div>
                        <div class="text-xs text-brand-600 font-medium">Shift <span x-text="uploadSchedule.shift"></span></div>
                    </div>
                    <div class="text-right">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Bukti Waktu</div>
                        <div class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold mt-0.5">
                            <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                            <span x-text="currentTime"></span>
                        </div>
                    </div>
                </div>

                <form :action="'/duty-logs/' + uploadSchedule.id + '/toggle'" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <!-- Upload Area -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Foto Bukti Kebersihan / Ruangan <span class="text-rose-500">*</span>
                        </label>
                        
                        <div class="relative border-2 border-dashed border-slate-300 hover:border-brand-500 rounded-2xl p-4 text-center cursor-pointer bg-slate-50/50 hover:bg-brand-50/30 transition group">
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
                                        <img :src="proofPreviewUrl" alt="Preview Bukti" class="max-h-48 mx-auto rounded-xl object-contain border border-slate-200 shadow-sm">
                                        <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-md bg-slate-900/80 text-white text-[10px] font-semibold">Pratinjau</span>
                                    </div>
                                    <p class="text-xs text-brand-600 font-semibold">Klik untuk mengganti foto</p>
                                </div>
                            </template>

                            <!-- Placeholder when no image selected -->
                            <template x-if="!proofPreviewUrl">
                                <div class="py-6 space-y-2">
                                    <div class="w-12 h-12 mx-auto rounded-2xl bg-white border border-slate-200 text-brand-600 flex items-center justify-center shadow-xs group-hover:scale-110 transition-transform">
                                        <i data-lucide="image-plus" class="w-6 h-6"></i>
                                    </div>
                                    <div class="text-xs font-bold text-slate-700">Ambil foto atau pilih dari galeri</div>
                                    <p class="text-[11px] text-slate-400">Mendukung format JPG, PNG, WebP (Maksimal 5MB)</p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Catatan / Keterangan (Opsional)</label>
                        <textarea name="notes" 
                                  rows="2" 
                                  placeholder="Contoh: Lantai sudah dipel, papan tulis bersih, AC dan lampu telah dimatikan." 
                                  class="w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm bg-slate-50 border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition resize-none"></textarea>
                    </div>

                    <div class="pt-4 flex items-center justify-end space-x-3 border-t border-slate-100">
                        <button type="button" @click="openUploadProofModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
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

    <!-- 8. MODAL: LIHAT DETAIL BUKTI FOTO & TIMESTAMP (LIGHTBOX) -->
    <div x-show="openViewProofModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-md transition-opacity" @click="openViewProofModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl p-6 sm:p-8 space-y-5"
                 @click.away="openViewProofModal = false">
                
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-slate-900">Dokumentasi Bukti Piket</h3>
                            <p class="text-xs text-slate-500">Verifikasi fisik dan catatan pelaksanaan tugas</p>
                        </div>
                    </div>
                    <button type="button" @click="openViewProofModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100 transition">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Proof Image Display -->
                <div class="rounded-2xl overflow-hidden bg-slate-950 flex items-center justify-center border border-slate-200">
                    <img :src="viewProofData.imageUrl" 
                         alt="Foto Bukti Piket" 
                         class="max-h-[55vh] w-auto max-w-full object-contain mx-auto">
                </div>

                <!-- Detail Metadata Box -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs">
                    <div>
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Petugas Pelaksana:</span>
                        <div class="font-extrabold text-slate-900 text-sm mt-0.5" x-text="viewProofData.memberName"></div>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Waktu Selesai (Timestamp Presisi):</span>
                        <div class="font-bold text-emerald-700 flex items-center space-x-1 mt-0.5">
                            <i data-lucide="check-check" class="w-4 h-4 text-emerald-600"></i>
                            <span x-text="viewProofData.timestamp"></span>
                        </div>
                    </div>
                    <div class="sm:col-span-2 pt-2 border-t border-slate-200/60" x-show="viewProofData.notes">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Catatan Petugas:</span>
                        <p class="text-slate-700 italic mt-0.5" x-text="viewProofData.notes"></p>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <span class="inline-flex items-center space-x-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                        <span>Tugas Terverifikasi Sah</span>
                    </span>
                    <button type="button" @click="openViewProofModal = false" class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

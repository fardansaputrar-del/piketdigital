@extends('layouts.app')

@section('title', 'Piket Makan Bergizi Gratis (MBG) - 3 Petugas')

@section('content')
<div class="space-y-8" 
     x-data="{
        openAddMbgModal: false,
        openGenerateMbgModal: false,
        openMenuModal: false,
        selectedSlot: { day: 'Senin', slot: 1, role_name: 'Pengambilan & Porsi MBG' },
        menuData: {
            menu_description: '{{ addslashes($todayMenu) }}',
            portions_served: {{ (int) $todayPortions }}
        },
        openAssign(day, slot, roleName) {
            this.selectedSlot = { day: day, slot: slot, role_name: roleName };
            this.openAddMbgModal = true;
            this.$nextTick(() => lucide.createIcons());
        }
     }">

    <!-- Hero Header MBG Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-600 via-orange-600 to-amber-700 dark:from-amber-950 dark:via-orange-950 dark:to-slate-900 text-white p-6 sm:p-10 shadow-xl border border-amber-500/30">
        <!-- Ambient Glow -->
        <div class="absolute -right-12 -top-12 w-80 h-80 rounded-full bg-amber-400/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-12 -bottom-12 w-80 h-80 rounded-full bg-orange-400/20 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-2.5">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/15 dark:bg-amber-900/40 border border-white/20 text-white text-xs font-semibold backdrop-blur-md">
                    <i data-lucide="utensils" class="w-3.5 h-3.5 text-amber-200"></i>
                    <span>Program Makan Bergizi Gratis (MBG)</span>
                    <span>&bull;</span>
                    <span class="font-bold">3 Petugas / Hari</span>
                </div>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight">
                    Jadwal Piket Makan Bergizi Gratis (MBG)
                </h1>
                <p class="text-sm sm:text-base text-amber-100 dark:text-amber-200/80 max-w-2xl font-normal leading-relaxed">
                    Sistem rotasi piket 3 orang siswa per hari untuk pengelolaan program MBG di kelas: pembagian makanan sehat & higienis, pengecekan porsi, serta pengumpulan kembali wadah ompreng.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-3">
                <button @click="openMenuModal = true; $nextTick(() => lucide.createIcons());"
                        type="button" 
                        class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-white/20 hover:bg-white/30 text-white text-sm font-semibold backdrop-blur-md border border-white/20 transition-all">
                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                    <span>Atur Menu Hari Ini</span>
                </button>

                <button @click="openGenerateMbgModal = true; $nextTick(() => lucide.createIcons());"
                        type="button" 
                        class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-white text-amber-900 hover:bg-amber-50 text-sm font-bold shadow-md hover:-translate-y-0.5 transition-all">
                    <i data-lucide="shuffle" class="w-4 h-4 text-amber-600"></i>
                    <span>Acak Roster (3 Orang/Hari)</span>
                </button>

                <a href="{{ route('mbg.print') }}" target="_blank"
                   class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-amber-900/60 hover:bg-amber-900 text-white text-sm font-semibold border border-white/10 transition-all">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak Roster MBG</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Info Card: Menu & Porsi Hari Ini -->
    <div class="rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-5 sm:p-6 shadow-soft flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 dark:bg-amber-950/80 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 border border-amber-200/60 dark:border-amber-800/60 mt-0.5">
                <i data-lucide="soup" class="w-6 h-6"></i>
            </div>
            <div class="space-y-1">
                <div class="flex items-center space-x-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400">Menu Makan Siang Hari Ini ({{ $dutyDay }})</span>
                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200/50">
                        {{ $todayPortions }} Porsi
                    </span>
                </div>
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white leading-snug">
                    {{ $todayMenu }}
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Dibagikan pada waktu istirahat siang. 3 Petugas piket wajib bersiap 15 menit sebelum distribusi.
                </p>
            </div>
        </div>

        @if(Auth::check() && Auth::user()->isAdmin())
        <button @click="openMenuModal = true; $nextTick(() => lucide.createIcons());" 
                type="button" 
                class="self-start md:self-center shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/60 hover:bg-amber-100 dark:hover:bg-amber-900/60 border border-amber-200/60 dark:border-amber-800/60 transition">
            Ubah Menu & Porsi &rarr;
        </button>
        @endif
    </div>

    <!-- 3 Petugas MBG Hari Ini Highlight Section -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 border border-slate-200/80 dark:border-slate-800 shadow-soft space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
            <div>
                <div class="flex items-center space-x-2">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                    </span>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight">
                        3 Petugas Piket MBG Hari Ini ({{ $dutyDay }})
                    </h2>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Petugas piket yang bertanggung jawab mendistribusikan makan bergizi gratis hari ini.
                </p>
            </div>

            <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800 text-xs font-bold">
                <i data-lucide="check-circle" class="w-4 h-4 text-amber-600 dark:text-amber-400"></i>
                <span>{{ $todayMbg->filter(fn($s) => $s->todayDutyLog && $s->todayDutyLog->status === \App\Models\MbgDutyLog::STATUS_COMPLETED)->count() }} dari 3 Petugas Telah Selesai</span>
            </div>
        </div>

        @if($todayMbg->isEmpty())
            <div class="text-center py-10 px-4 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border border-dashed border-slate-200 dark:border-slate-700">
                <i data-lucide="utensils" class="w-8 h-8 mx-auto text-slate-400 mb-2"></i>
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">Belum ada jadwal piket MBG untuk hari {{ $dutyDay }}.</p>
                <button @click="openGenerateMbgModal = true; $nextTick(() => lucide.createIcons());" class="mt-3 text-xs font-bold text-amber-600 hover:underline">
                    + Acak Roster MBG Otomatis Sekarang
                </button>
            </div>
        @else
            <!-- 3 Officer Responsive Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($todayMbg as $sched)
                    @php
                        $log = $sched->todayDutyLog;
                        $isCompleted = $log && $log->status === \App\Models\MbgDutyLog::STATUS_COMPLETED;
                        $slotColors = [
                            1 => ['badge' => 'bg-blue-50 dark:bg-blue-950/80 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800', 'role' => 'Pengambilan & Porsi'],
                            2 => ['badge' => 'bg-emerald-50 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800', 'role' => 'Distribusi Makanan'],
                            3 => ['badge' => 'bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800', 'role' => 'Pengumpulan Wadah & Sampah'],
                        ];
                        $slotInfo = $slotColors[$sched->slot] ?? $slotColors[1];
                    @endphp
                    <div class="rounded-2xl p-5 border transition-all duration-200 flex flex-col justify-between {{ $isCompleted ? 'bg-emerald-50/50 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-800/60 shadow-sm' : 'bg-slate-50/50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 shadow-sm' }}">
                        <div class="space-y-3.5">
                            <!-- Card Header: Slot Badge & Status Pill -->
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-lg border {{ $slotInfo['badge'] }}">
                                    Petugas {{ $sched->slot }}: {{ $sched->role_name }}
                                </span>

                                @if($isCompleted)
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-900/80 text-emerald-800 dark:text-emerald-200 border border-emerald-200 dark:border-emerald-700">
                                        <i data-lucide="check" class="w-3 h-3 text-emerald-600"></i>
                                        <span>Selesai</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 dark:bg-amber-900/80 text-amber-800 dark:text-amber-200 border border-amber-200 dark:border-amber-700">
                                        <i data-lucide="clock" class="w-3 h-3 text-amber-600"></i>
                                        <span>Belum Selesai</span>
                                    </span>
                                @endif
                            </div>

                            <!-- Student Info -->
                            <div class="flex items-center space-x-3.5 pt-1">
                                <img src="{{ $sched->member->avatar_url }}" alt="{{ $sched->member->name }}" class="w-12 h-12 rounded-2xl object-cover ring-2 {{ $isCompleted ? 'ring-emerald-400' : 'ring-amber-300 dark:ring-amber-500' }}">
                                <div class="min-w-0 flex-1">
                                    <h4 class="font-bold text-slate-900 dark:text-white text-base truncate">{{ $sched->member->name }}</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $sched->member->position }}</p>
                                </div>
                            </div>

                            <!-- Role Description -->
                            <div class="text-xs text-slate-600 dark:text-slate-300 bg-white/80 dark:bg-slate-800/80 p-2.5 rounded-xl border border-slate-100 dark:border-slate-700/80">
                                @if($sched->slot === 1)
                                    <p class="flex items-start space-x-1.5">
                                        <i data-lucide="box" class="w-4 h-4 text-blue-500 shrink-0 mt-0.5"></i>
                                        <span>Menjemput box makanan MBG dari petugas sekolah & menghitung kelengkapan porsi.</span>
                                    </p>
                                @elseif($sched->slot === 2)
                                    <p class="flex items-start space-x-1.5">
                                        <i data-lucide="hand-heart" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i>
                                        <span>Membagikan kotak makan siang bergizi secara tertib & merata ke meja seluruh siswa.</span>
                                    </p>
                                @else
                                    <p class="flex items-start space-x-1.5">
                                        <i data-lucide="trash-2" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5"></i>
                                        <span>Mengumpulkan ompreng/wadah setelah selesai makan & membersihkan meja serta sisa makanan.</span>
                                    </p>
                                @endif
                            </div>

                            @if($isCompleted && $log->completed_at)
                                <div class="text-[11px] text-emerald-700 dark:text-emerald-300 font-semibold flex items-center space-x-1">
                                    <i data-lucide="check-check" class="w-3.5 h-3.5 text-emerald-500"></i>
                                    <span>Telah selesai pukul {{ $log->completed_at->format('H:i') }} WIB</span>
                                </div>
                            @endif
                        </div>

                        <!-- Action Button -->
                        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700/80">
                            @if(Auth::check() && Auth::user()->isAdmin())
                            <form method="POST" action="{{ route('mbg.duty.toggle', $sched) }}">
                                @csrf
                                <button type="submit" 
                                        class="w-full py-2 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center space-x-1.5 {{ $isCompleted ? 'bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200' : 'bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white shadow-md shadow-amber-600/20' }}">
                                    <i data-lucide="{{ $isCompleted ? 'rotate-ccw' : 'check' }}" class="w-3.5 h-3.5"></i>
                                    <span>{{ $isCompleted ? 'Batal Selesai' : 'Tandai Selesai Tugas MBG' }}</span>
                                </button>
                            </form>
                            @else
                            <div class="w-full py-1.5 text-center text-[11px] font-bold rounded-xl {{ $isCompleted ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300' }}">
                                {{ $isCompleted ? '✓ Selesai Terverifikasi' : '⏳ Dalam Penugasan' }}
                            </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Weekly MBG Matrix (Senin - Jumat, Exactly 3 Officers Each Day) -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 border border-slate-200/80 dark:border-slate-800 shadow-soft space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight">
                    Roster Piket MBG Mingguan (Senin - Jumat)
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Setiap hari kerja dialokasikan tepat 3 orang petugas piket makan bergizi gratis.
                </p>
            </div>

            @if(Auth::check() && Auth::user()->isAdmin())
            <div class="flex items-center space-x-2">
                <button @click="openGenerateMbgModal = true; $nextTick(() => lucide.createIcons());"
                        type="button" 
                        class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800 hover:bg-amber-100 dark:hover:bg-amber-900/60 transition">
                    <i data-lucide="shuffle" class="w-3.5 h-3.5"></i>
                    <span>Acak Otomatis</span>
                </button>
            </div>
            @endif
        </div>

        <!-- 5-Day Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
            @foreach(\App\Models\Schedule::DAYS as $day)
                @php
                    $isCurrent = ($day === $dutyDay);
                    $dayMbg = $weeklyMbg[$day] ?? collect();
                @endphp
                <div class="rounded-2xl border flex flex-col {{ $isCurrent ? 'bg-amber-50/20 dark:bg-amber-950/20 border-amber-300 dark:border-amber-700/80 ring-2 ring-amber-500/20' : 'bg-slate-50/60 dark:bg-slate-800/40 border-slate-200 dark:border-slate-700/80' }}">
                    <!-- Column Header -->
                    <div class="p-3.5 border-b flex items-center justify-between {{ $isCurrent ? 'bg-amber-600 text-white rounded-t-2xl' : 'bg-white/80 dark:bg-slate-800 border-slate-200 dark:border-slate-700 rounded-t-2xl' }}">
                        <div class="flex items-center space-x-2">
                            <span class="font-extrabold text-sm {{ $isCurrent ? 'text-white' : 'text-slate-800 dark:text-white' }}">{{ $day }}</span>
                            @if($isCurrent)
                                <span class="px-1.5 py-0.5 text-[9px] font-black uppercase rounded bg-white text-amber-700">Hari Ini</span>
                            @endif
                        </div>
                        <span class="w-5 h-5 rounded-full text-[10px] font-bold flex items-center justify-center {{ $isCurrent ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300' }}">
                            {{ $dayMbg->count() }}/3
                        </span>
                    </div>

                    <!-- 3 Slots per Day -->
                    <div class="p-3 space-y-2.5 flex-1 min-h-[220px]">
                        @for($slot = 1; $slot <= 3; $slot++)
                            @php
                                $assigned = $dayMbg->firstWhere('slot', $slot);
                                $roles = \App\Models\MbgSchedule::ROLES;
                                $roleTitle = $roles[$slot] ?? 'Petugas MBG';
                            @endphp

                            @if($assigned)
                                <div class="bg-white dark:bg-slate-800 p-2.5 rounded-xl border border-slate-200/80 dark:border-slate-700 shadow-card hover:shadow-md transition group relative">
                                    <div class="flex items-center space-x-2.5">
                                        <img src="{{ $assigned->member->avatar_url }}" alt="{{ $assigned->member->name }}" class="w-8 h-8 rounded-lg object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[9px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400">Petugas {{ $slot }}</span>
                                                @if(Auth::check() && Auth::user()->isAdmin())
                                                <!-- Delete button -->
                                                <form method="POST" action="{{ route('mbg.schedules.destroy', $assigned) }}" onsubmit="return confirm('Hapus petugas MBG ini?')" class="opacity-0 group-hover:opacity-100 transition">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-500 hover:text-rose-700 p-0.5" title="Hapus petugas">
                                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                            <h5 class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ $assigned->member->name }}</h5>
                                            <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate">{{ $assigned->role_name }}</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                @if(Auth::check() && Auth::user()->isAdmin())
                                <!-- Empty Slot Button (Admin) -->
                                <button @click="openAssign('{{ $day }}', {{ $slot }}, '{{ addslashes($roleTitle) }}')"
                                        type="button" 
                                        class="w-full border border-dashed border-slate-300 dark:border-slate-700 hover:border-amber-400 dark:hover:border-amber-500 p-2.5 rounded-xl text-center flex items-center justify-center space-x-1.5 text-slate-400 dark:text-slate-500 hover:text-amber-600 dark:hover:text-amber-400 hover:bg-amber-50/50 dark:hover:bg-amber-950/20 transition">
                                    <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                                    <span class="text-[11px] font-semibold">+ Isi Slot {{ $slot }}</span>
                                </button>
                                @else
                                <div class="w-full border border-dashed border-slate-200 dark:border-slate-800 p-2.5 rounded-xl text-center text-slate-400 dark:text-slate-500 text-[11px] italic">
                                    Slot {{ $slot }} Kosong
                                </div>
                                @endif
                            @endif
                        @endfor
                    </div>

                    <div class="p-2 border-t border-slate-200/60 dark:border-slate-700/80 bg-white/40 dark:bg-slate-800/40 rounded-b-2xl text-center">
                        <span class="text-[10px] font-medium text-slate-500 dark:text-slate-400">
                            {{ $dayMbg->count() }} dari 3 Petugas Terisi
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modal: Tambah / Isi Slot Petugas MBG -->
    <div x-show="openAddMbgModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="openAddMbgModal = false"></div>

            <div class="relative bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 z-10 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center space-x-2 text-amber-600 dark:text-amber-400 font-bold text-sm">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Isi Slot Petugas MBG</span>
                    </div>
                    <button @click="openAddMbgModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-lg">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('mbg.schedules.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Hari Bertugas</label>
                        <select name="day_of_week" x-model="selectedSlot.day" class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                            @foreach(\App\Models\Schedule::DAYS as $d)
                                <option value="{{ $d }}">{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Pilih Slot (1 - 3)</label>
                        <select name="slot" x-model="selectedSlot.slot" class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                            <option value="1">Slot 1 - Pengambilan & Porsi MBG</option>
                            <option value="2">Slot 2 - Distribusi Makanan Siswa</option>
                            <option value="3">Slot 3 - Pengumpulan Wadah & Sampah</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Pilih Siswa / Anggota</label>
                        <select name="member_id" required class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($allMembers as $m)
                                <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->position }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Peran / Tugas Khusus</label>
                        <input type="text" name="role_name" x-model="selectedSlot.role_name" placeholder="Misal: Pengambilan Porsi" class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>

                    <div class="pt-3 flex items-center justify-end space-x-2">
                        <button @click="openAddMbgModal = false" type="button" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-md transition">
                            Simpan Petugas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Auto Generate MBG (3 Orang / Hari) -->
    <div x-show="openGenerateMbgModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="openGenerateMbgModal = false"></div>

            <div class="relative bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 z-10 space-y-4">
                <div class="flex items-center space-x-3 text-amber-600 dark:text-amber-400">
                    <div class="w-10 h-10 rounded-2xl bg-amber-100 dark:bg-amber-950/80 flex items-center justify-center shrink-0">
                        <i data-lucide="shuffle" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Acak Roster Piket MBG</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Otomatis 3 orang per hari (Senin - Jumat)</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                    Sistem akan mengacak siswa aktif secara adil dan mengisi 3 slot per hari kerja (total 15 slot petugas MBG). Setiap slot memiliki pembagian tugas spesifik.
                </p>

                <form method="POST" action="{{ route('mbg.generate') }}" class="pt-2">
                    @csrf
                    <label class="flex items-center space-x-2 text-xs text-slate-700 dark:text-slate-300 mb-4 cursor-pointer">
                        <input type="checkbox" name="overwrite" value="1" checked class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        <span>Timpa jadwal piket MBG yang lama</span>
                    </label>

                    <div class="flex items-center justify-end space-x-2">
                        <button @click="openGenerateMbgModal = false" type="button" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-md transition">
                            Mulai Acak MBG
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Update Menu & Porsi MBG -->
    <div x-show="openMenuModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="openMenuModal = false"></div>

            <div class="relative bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 z-10 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center space-x-2 text-amber-600 dark:text-amber-400 font-bold text-sm">
                        <i data-lucide="soup" class="w-4 h-4"></i>
                        <span>Ubah Menu & Porsi MBG Hari Ini</span>
                    </div>
                    <button @click="openMenuModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-lg">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('mbg.menu.update') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Rincian Menu MBG Hari Ini</label>
                        <textarea name="menu_description" rows="3" required x-model="menuData.menu_description" placeholder="Misal: Nasi Putih, Ayam Bakar Madu, Sayur Sop, Buah Pisang & Susu UHT" class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Jumlah Porsi yang Diterima</label>
                        <input type="number" name="portions_served" required min="1" x-model="menuData.portions_served" class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>

                    <div class="pt-2 flex items-center justify-end space-x-2">
                        <button @click="openMenuModal = false" type="button" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-md transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

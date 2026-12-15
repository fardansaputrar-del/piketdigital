@extends('layouts.app')

@section('title', 'Kelola Denda Uang Piket')

@section('content')
<div x-data="{
    openAddFineModal: false,
    openEditFineModal: false,
    openPayModal: false,
    openDanaQrModal: false,
    copiedDana: false,
    copyDanaNumber(num) {
        if (!num) return;
        navigator.clipboard.writeText(num);
        this.copiedDana = true;
        setTimeout(() => { this.copiedDana = false; }, 2500);
    },
    addForm: {
        member_id: '',
        amount: 5000,
        reason: 'Tidak hadir piket',
        fine_date: '{{ date('Y-m-d') }}',
        status: 'unpaid',
        payment_method: 'cash',
        payment_note: '',
        notes: ''
    },
    editForm: {
        id: null,
        member_id: '',
        amount: 5000,
        reason: '',
        fine_date: '',
        status: 'unpaid',
        payment_method: 'cash',
        notes: '',
        payment_note: ''
    },
    payData: {
        id: null,
        memberName: '',
        amountFormatted: '',
        paymentMethod: 'cash',
        tfBank: 'DANA',
        tfRef: '',
        paymentNote: 'Dibayar tunai ke bendahara piket.'
    },
    setReason(reason) {
        this.addForm.reason = reason;
    },
    setAmount(val) {
        this.addForm.amount = val;
    },
    setPayMethod(method) {
        this.payData.paymentMethod = method;
        if (method === 'cash') {
            this.payData.paymentNote = 'Dibayar tunai ke bendahara piket.';
        } else {
            this.updatePayTfNote();
        }
    },
    setPayBank(bank) {
        this.payData.tfBank = bank;
        this.updatePayTfNote();
    },
    updatePayTfNote() {
        let refStr = this.payData.tfRef ? ' (Ref: ' + this.payData.tfRef.trim() + ')' : '';
        this.payData.paymentNote = 'Transfer via ' + this.payData.tfBank + refStr;
    },
    openEdit(fine) {
        this.editForm = {
            id: fine.id,
            member_id: fine.member_id,
            amount: fine.amount,
            reason: fine.reason,
            fine_date: fine.fine_date_raw,
            status: fine.status,
            payment_method: fine.payment_method || 'cash',
            notes: fine.notes || '',
            payment_note: fine.payment_note || ''
        };
        this.openEditFineModal = true;
        this.$nextTick(() => lucide.createIcons());
    },
    openPay(id, memberName, amountFormatted, defaultMethod = 'cash', defaultNote = '') {
        this.payData = {
            id: id,
            memberName: memberName,
            amountFormatted: amountFormatted,
            paymentMethod: defaultMethod || 'cash',
            tfBank: 'DANA',
            tfRef: '',
            paymentNote: defaultNote || (defaultMethod === 'transfer' ? 'Transfer via DANA' : 'Dibayar tunai ke bendahara piket.')
        };
        this.openPayModal = true;
        this.$nextTick(() => lucide.createIcons());
    }
}" class="space-y-8">

    <!-- 1. HERO HEADER SECTION -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-blue-950 to-brand-950 p-6 sm:p-8 text-white shadow-xl">
        <div class="absolute -right-10 -top-10 w-72 h-72 rounded-full bg-rose-500/15 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-10 -bottom-10 w-72 h-72 rounded-full bg-sky-500/15 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-rose-200 text-xs font-semibold backdrop-blur-md">
                    <i data-lucide="receipt" class="w-3.5 h-3.5 text-rose-300"></i>
                    <span>Denda Uang Piket</span>
                    <span>&bull;</span>
                    <span class="text-white font-bold">Standar Rp 5.000</span>
                    <span>&bull;</span>
                    <span class="text-sky-300 font-bold flex items-center space-x-1">
                        <i data-lucide="qr-code" class="w-3 h-3"></i>
                        <span>DANA & TF Aktif</span>
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Denda Uang Piket 💰
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                    Catat pelanggaran piket harian, kelola status pembayaran (Tunai atau Transfer Barcode DANA), dan catat bukti referensi transaksi secara rapi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- QRIS / Barcode DANA Button -->
                <button @click="openDanaQrModal = true; $nextTick(() => lucide.createIcons());" 
                        type="button" 
                        class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-gradient-to-r from-rose-600 via-red-600 to-sky-600 hover:from-rose-700 hover:to-sky-700 text-white text-sm font-semibold shadow-lg shadow-rose-600/25 hover:-translate-y-0.5 transition-all">
                    <i data-lucide="qr-code" class="w-4 h-4"></i>
                    <span>Scan QRIS / Bayar TF</span>
                </button>

                @if(Auth::check() && Auth::user()->isAdmin())
                <!-- Catat Denda Baru Button -->
                <button @click="openAddFineModal = true; $nextTick(() => lucide.createIcons());" 
                        type="button" 
                        class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-gradient-to-r from-rose-500 to-rose-600 hover:from-rose-600 hover:to-rose-700 text-white text-sm font-semibold shadow-lg shadow-rose-600/30 hover:-translate-y-0.5 transition-all">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Catat Denda Baru</span>
                </button>
                @endif

                <!-- Cetak Laporan Button -->
                <a href="{{ route('fines.print') }}" target="_blank"
                   class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-white text-slate-900 hover:bg-slate-100 text-sm font-bold shadow-md hover:-translate-y-0.5 transition-all">
                    <i data-lucide="printer" class="w-4 h-4 text-brand-600"></i>
                    <span>Cetak Laporan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. STATS OVERVIEW CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Denda Terkumpul (Lunas) dengan Pemisahan Kas vs TF -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-soft relative overflow-hidden group hover:border-emerald-300 dark:hover:border-emerald-700 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Denda Terkumpul (Lunas)</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">
                        Rp {{ number_format($totalPaidAmount, 0, ',', '.') }}
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="wallet-2" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs font-medium text-slate-500 dark:text-slate-400">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                <span><strong class="text-slate-800 dark:text-slate-200">{{ $paidFinesCount }}</strong> Pelanggaran lunas</span>
            </div>
            <!-- Sub-breakdown: Tunai vs Transfer -->
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-[11px] text-slate-600 dark:text-slate-400">
                <span class="flex items-center space-x-1" title="Diterima Tunai Langsung">
                    <i data-lucide="banknote" class="w-3.5 h-3.5 text-emerald-500"></i>
                    <span>Tunai: <strong>Rp {{ number_format($totalCashAmount, 0, ',', '.') }}</strong></span>
                </span>
                <span class="flex items-center space-x-1" title="Diterima via Transfer Bank / DANA">
                    <i data-lucide="smartphone" class="w-3.5 h-3.5 text-sky-500"></i>
                    <span>TF/DANA: <strong>Rp {{ number_format($totalTransferAmount, 0, ',', '.') }}</strong></span>
                </span>
            </div>
        </div>

        <!-- Denda Tertunggak (Belum Lunas) -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-soft relative overflow-hidden group hover:border-rose-300 dark:hover:border-rose-700 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Denda Tertunggak</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-rose-600 dark:text-rose-400">
                        Rp {{ number_format($totalUnpaidAmount, 0, ',', '.') }}
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="alert-octagon" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs font-medium text-slate-500 dark:text-slate-400">
                <span class="inline-block w-2 h-2 rounded-full bg-rose-500 mr-2"></span>
                <span><strong class="text-slate-800 dark:text-slate-200">{{ $unpaidFinesCount }}</strong> Pelanggaran belum lunas</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-[11px] text-slate-500">
                <span>Dapat dibayar via QRIS / Semua Bank & E-Wallet</span>
                <button @click="openDanaQrModal = true; $nextTick(() => lucide.createIcons());" type="button" class="text-rose-600 dark:text-rose-400 hover:underline font-bold">
                    Scan QRIS &rarr;
                </button>
            </div>
        </div>

        <!-- Total Keseluruhan Denda -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-soft relative overflow-hidden group hover:border-blue-300 dark:hover:border-blue-700 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Nominal Denda</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
                        Rp {{ number_format($totalOverallAmount, 0, ',', '.') }}
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-brand-50 dark:bg-brand-950/60 text-brand-600 dark:text-brand-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="calculator" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs font-medium text-slate-500 dark:text-slate-400">
                <i data-lucide="history" class="w-3.5 h-3.5 text-slate-400 mr-1.5"></i>
                <span>Dari total <strong class="text-slate-800 dark:text-slate-200">{{ $totalFinesCount }}</strong> catatan denda</span>
            </div>
        </div>

        <!-- Tingkat Pelunasan Denda -->
        @php
            $payRate = $totalFinesCount > 0 ? (int) round(($paidFinesCount / $totalFinesCount) * 100) : 100;
        @endphp
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-soft relative overflow-hidden group hover:border-sky-300 dark:hover:border-sky-700 transition-all">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Tingkat Pelunasan</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-sky-600 dark:text-sky-400">
                        {{ $payRate }}%
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="check-check" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-4 w-full bg-slate-100 dark:bg-slate-800 rounded-full h-2 overflow-hidden">
                <div class="bg-gradient-to-r from-sky-500 to-blue-600 h-2 rounded-full transition-all duration-500" style="width: {{ $payRate }}%"></div>
            </div>
        </div>
    </div>

    <!-- 3. TOP TUNGGAKAN HIGHLIGHT (IF ANY) -->
    @if($debtorMembers->isNotEmpty())
        <div class="bg-gradient-to-r from-amber-50/70 via-rose-50/50 to-white dark:from-rose-950/30 dark:via-slate-900 dark:to-slate-900 rounded-3xl p-5 sm:p-6 border border-rose-200/70 dark:border-rose-900/60 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center space-x-2">
                    <div class="w-7 h-7 rounded-xl bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                        <i data-lucide="bell-ring" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Perhatian: Anggota Dengan Tunggakan Denda Terbanyak</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Gunakan tombol WhatsApp untuk mengirim pengingat sopan pembayaran denda uang piket (Tunai atau via DANA).</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 pt-2">
                @foreach($debtorMembers as $debtor)
                    <div class="p-3.5 bg-white dark:bg-slate-800 rounded-2xl border border-rose-200/80 dark:border-slate-700 shadow-xs flex items-center justify-between space-x-3">
                        <div class="flex items-center space-x-3 min-w-0">
                            <img src="{{ $debtor->avatar_url }}" alt="{{ $debtor->name }}" class="w-9 h-9 rounded-xl object-cover ring-1 ring-rose-200 dark:ring-rose-800 shrink-0">
                            <div class="truncate">
                                <div class="font-bold text-xs text-slate-900 dark:text-white truncate">{{ $debtor->name }}</div>
                                <div class="text-[11px] text-rose-600 dark:text-rose-400 font-extrabold">
                                    Rp {{ number_format($debtor->unpaid_total, 0, ',', '.') }}
                                    <span class="text-slate-400 dark:text-slate-500 font-normal">({{ $debtor->unpaid_count }}x)</span>
                                </div>
                            </div>
                        </div>

                        @if($debtor->whatsapp_url)
                            @php
                                $danaNum = $danaSettings['dana_number'] ?? '';
                                $reminderMsg = "Halo {$debtor->name}, mengingatkan bahwa kamu memiliki {$debtor->unpaid_count} tunggakan denda piket dengan total nominal Rp ".number_format($debtor->unpaid_total, 0, ',', '.').". Pembayaran dapat diserahkan tunai ke bendahara atau transfer via DANA".($danaNum ? " ({$danaNum})" : "").". Terima kasih! 🙏";
                                $waLink = 'https://wa.me/'.preg_replace('/[^0-9]/', '', $debtor->whatsapp_url).'?text='.rawurlencode($reminderMsg);
                            @endphp
                            <a href="{{ $waLink }}" target="_blank" title="Kirim Pengingat WhatsApp" class="p-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 transition shrink-0">
                                <i data-lucide="message-circle" class="w-4 h-4"></i>
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- 4. FILTER & SEARCH SECTION -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-5 border border-slate-200/80 dark:border-slate-800 shadow-soft flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form method="GET" action="{{ route('fines.index') }}" class="flex-1 flex flex-wrap items-center gap-3">
            <!-- Search Input -->
            <div class="relative w-full sm:w-64">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Cari nama, alasan, ref TF..." 
                       class="w-full pl-9 pr-4 py-2 rounded-xl text-xs sm:text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
            </div>

            <!-- Status Filter -->
            <div class="w-full sm:w-40">
                <select name="status" 
                        onchange="this.form.submit()" 
                        class="w-full px-3 py-2 rounded-xl text-xs sm:text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    <option value="">Semua Status</option>
                    <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                </select>
            </div>

            <!-- Metode Pembayaran Filter -->
            <div class="w-full sm:w-44">
                <select name="payment_method" 
                        onchange="this.form.submit()" 
                        class="w-full px-3 py-2 rounded-xl text-xs sm:text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    <option value="">Semua Metode</option>
                    <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>💵 Tunai (Cash)</option>
                    <option value="transfer" {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>📱 Transfer (TF / DANA)</option>
                </select>
            </div>

            <!-- Filter Member -->
            <div class="w-full sm:w-44">
                <select name="member_id" 
                        onchange="this.form.submit()" 
                        class="w-full px-3 py-2 rounded-xl text-xs sm:text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    <option value="">Semua Anggota</option>
                    @foreach($allMembers as $m)
                        <option value="{{ $m->id }}" {{ request('member_id') == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold transition">
                Filter
            </button>

            @if(request('search') || request('status') || request('payment_method') || request('member_id') || request('date_from') || request('date_to'))
                <a href="{{ route('fines.index') }}" class="text-xs text-rose-600 dark:text-rose-400 hover:underline font-semibold">
                    Reset Filter
                </a>
            @endif
        </form>

        <div class="text-xs text-slate-500 dark:text-slate-400 font-medium whitespace-nowrap">
            Menampilkan <strong class="text-slate-800 dark:text-slate-200">{{ $fines->total() }}</strong> catatan
        </div>
    </div>

    <!-- 5. FINES DATA TABLE -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-800/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        <th class="py-4 px-6">Anggota</th>
                        <th class="py-4 px-6">Tanggal & Pelanggaran</th>
                        <th class="py-4 px-6">Nominal Denda</th>
                        <th class="py-4 px-6">Status & Catatan Bayar / TF</th>
                        @if(Auth::check() && Auth::user()->isAdmin())
                        <th class="py-4 px-6 text-right">Aksi & Reminder</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs sm:text-sm">
                    @forelse($fines as $fine)
                        @php
                            $fineJson = [
                                'id' => $fine->id,
                                'member_id' => $fine->member_id,
                                'amount' => $fine->amount,
                                'reason' => $fine->reason,
                                'fine_date_raw' => $fine->fine_date ? $fine->fine_date->toDateString() : date('Y-m-d'),
                                'status' => $fine->status,
                                'payment_method' => $fine->payment_method ?? 'cash',
                                'notes' => $fine->notes,
                                'payment_note' => $fine->payment_note,
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/50 transition">
                            <!-- Member Info -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3.5">
                                    <img src="{{ $fine->member->avatar_url }}" alt="{{ $fine->member->name }}" class="w-10 h-10 rounded-2xl object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                                    <div>
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $fine->member->name }}</div>
                                        <div class="text-[11px] text-slate-400 dark:text-slate-500">{{ $fine->member->position }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Reason & Date -->
                            <td class="py-4 px-6">
                                <div class="space-y-1">
                                    <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $fine->reason }}</div>
                                    <div class="flex items-center space-x-2 text-[11px] text-slate-400 dark:text-slate-500">
                                        <span class="flex items-center space-x-1">
                                            <i data-lucide="calendar" class="w-3 h-3 text-slate-400 dark:text-slate-500"></i>
                                            <span>{{ $fine->formatted_fine_date }}</span>
                                        </span>
                                        @if($fine->duty_log_id)
                                            <span>&bull;</span>
                                            <span class="px-1.5 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 text-[10px] font-semibold border border-blue-100 dark:border-blue-900">
                                                Otomatis Roster
                                            </span>
                                        @else
                                            <span>&bull;</span>
                                            <span class="px-1.5 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[10px] font-medium border border-slate-200 dark:border-slate-700">
                                                Manual
                                            </span>
                                        @endif
                                    </div>
                                    @if($fine->notes)
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 italic">"{{ $fine->notes }}"</div>
                                    @endif
                                </div>
                            </td>

                            <!-- Amount -->
                            <td class="py-4 px-6 font-extrabold text-slate-900 dark:text-white text-sm">
                                <span class="px-2.5 py-1 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-slate-700">
                                    {{ $fine->formatted_amount }}
                                </span>
                            </td>

                            <!-- Status & Payment Info / Catatan TF -->
                            <td class="py-4 px-6">
                                @if($fine->status === \App\Models\Fine::STATUS_PAID)
                                    <div class="space-y-1.5 max-w-xs">
                                        <div class="flex items-center space-x-1.5">
                                            <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                                <i data-lucide="check-circle" class="w-3 h-3 text-emerald-600 dark:text-emerald-400"></i>
                                                <span>Lunas</span>
                                            </span>

                                            <!-- Badge Metode Pembayaran: Tunai vs Transfer -->
                                            @if($fine->is_transfer)
                                                <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800" title="Dibayar via Transfer Bank / E-Wallet DANA">
                                                    <i data-lucide="smartphone" class="w-3 h-3 text-sky-500"></i>
                                                    <span>Transfer (TF)</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800" title="Dibayar tunai langsung">
                                                    <i data-lucide="banknote" class="w-3 h-3 text-emerald-500"></i>
                                                    <span>Tunai</span>
                                                </span>
                                            @endif
                                        </div>

                                        @if($fine->paid_at)
                                            <div class="text-[10px] text-slate-400 dark:text-slate-500 flex items-center space-x-1">
                                                <i data-lucide="clock" class="w-3 h-3"></i>
                                                <span>Dibayar: {{ $fine->formatted_paid_at }}</span>
                                            </div>
                                        @endif

                                        <!-- Catatan Pembayaran via TF -->
                                        @if($fine->payment_note)
                                            <div class="p-1.5 rounded-lg bg-slate-50 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700 text-[11px] text-slate-700 dark:text-slate-300 flex items-start space-x-1.5 shadow-2xs">
                                                <i data-lucide="file-text" class="w-3 h-3 text-brand-500 shrink-0 mt-0.5"></i>
                                                <div class="break-words">
                                                    <span class="font-bold text-slate-800 dark:text-slate-200">Catatan TF:</span> 
                                                    <span>{{ $fine->payment_note }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-900">
                                        <i data-lucide="alert-circle" class="w-3 h-3 text-rose-600 dark:text-rose-400"></i>
                                        <span>Belum Lunas</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            @if(Auth::check() && Auth::user()->isAdmin())
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    @if($fine->status === \App\Models\Fine::STATUS_UNPAID)
                                        <!-- Bayar Sekarang Button -->
                                        <button @click="openPay({{ $fine->id }}, '{{ addslashes($fine->member->name) }}', '{{ $fine->formatted_amount }}')" 
                                                type="button" 
                                                class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition flex items-center space-x-1 hover:-translate-y-0.5">
                                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                            <span>Bayar</span>
                                        </button>

                                        <!-- WhatsApp Reminder Button -->
                                        @if($fine->whatsapp_reminder_url)
                                            <a href="{{ $fine->whatsapp_reminder_url }}" target="_blank"
                                               title="Kirim Tagihan via WhatsApp" 
                                               class="p-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 transition">
                                                <i data-lucide="message-circle" class="w-4 h-4"></i>
                                            </a>
                                        @endif
                                    @else
                                        <!-- Revert to Unpaid -->
                                        <form action="{{ route('fines.toggle-pay', $fine->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    title="Batalkan status lunas" 
                                                    onclick="return confirm('Ubah status denda ini kembali menjadi Belum Lunas?')"
                                                    class="px-2.5 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 text-xs font-semibold transition flex items-center space-x-1">
                                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                                <span>Batal Lunas</span>
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Edit Button -->
                                    <button @click="openEdit({{ json_encode($fineJson) }})" 
                                            type="button" 
                                            title="Edit Catatan Denda" 
                                            class="p-2 rounded-xl text-slate-400 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <!-- Delete Button -->
                                    <form action="{{ route('fines.destroy', $fine->id) }}" method="POST" onsubmit="return confirm('Hapus catatan denda ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                title="Hapus Denda" 
                                                class="p-2 rounded-xl text-slate-400 dark:text-slate-500 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 transition">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 dark:text-slate-500">
                                <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 dark:text-slate-500 mb-3">
                                    <i data-lucide="receipt" class="w-6 h-6"></i>
                                </div>
                                <div class="font-bold text-slate-700 dark:text-slate-300 text-sm">Tidak Ada Catatan Denda Ditemukan</div>
                                <div class="text-xs text-slate-400 dark:text-slate-500 mt-1">Belum ada pelanggaran atau tidak ada data yang cocok dengan filter pencarian.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($fines->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
                {{ $fines->links() }}
            </div>
        @endif
    </div>

    <!-- 6. MODAL: CATAT DENDA BARU -->
    <div x-show="openAddFineModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" 
         x-cloak>
        <div @click.away="openAddFineModal = false" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white dark:bg-slate-900 rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 dark:border-slate-800 space-y-6">
            
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-2xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                        <i data-lucide="receipt" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Catat Denda Pelanggaran</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Tambahkan catatan denda uang piket untuk anggota yang melanggar.</p>
                    </div>
                </div>
                <button @click="openAddFineModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('fines.store') }}" method="POST" class="space-y-4">
                @csrf
                <!-- Pilih Anggota -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Pilih Anggota *</label>
                    <select name="member_id" x-model="addForm.member_id" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                        <option value="">-- Pilih Anggota Terdaftar --</option>
                        @foreach($allMembers as $m)
                            <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->position }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Nominal Denda & Quick Presets -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Nominal Denda (Rp) *</label>
                    <div class="flex items-center space-x-2 mb-2">
                        <button type="button" @click="setAmount(2000)" :class="addForm.amount == 2000 ? 'bg-brand-600 text-white font-bold' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'" class="px-2.5 py-1 text-xs rounded-lg transition">Rp 2.000</button>
                        <button type="button" @click="setAmount(5000)" :class="addForm.amount == 5000 ? 'bg-brand-600 text-white font-bold' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'" class="px-2.5 py-1 text-xs rounded-lg transition">Rp 5.000 (Standar)</button>
                        <button type="button" @click="setAmount(10000)" :class="addForm.amount == 10000 ? 'bg-brand-600 text-white font-bold' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'" class="px-2.5 py-1 text-xs rounded-lg transition">Rp 10.000</button>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-400 dark:text-slate-500 text-sm">Rp</span>
                        <input type="number" name="amount" x-model="addForm.amount" min="500" step="500" required class="w-full pl-11 pr-4 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition font-bold">
                    </div>
                </div>

                <!-- Alasan Denda & Quick Chips -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Alasan Pelanggaran *</label>
                    <div class="flex flex-wrap gap-1.5 mb-2">
                        <button type="button" @click="setReason('Tidak hadir piket')" class="px-2 py-0.5 text-[11px] rounded-md bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300">Tidak hadir piket</button>
                        <button type="button" @click="setReason('Terlambat hadir piket')" class="px-2 py-0.5 text-[11px] rounded-md bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300">Terlambat hadir piket</button>
                        <button type="button" @click="setReason('Piket tidak bersih')" class="px-2 py-0.5 text-[11px] rounded-md bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300">Piket tidak bersih</button>
                        <button type="button" @click="setReason('Meninggalkan piket sebelum selesai')" class="px-2 py-0.5 text-[11px] rounded-md bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300">Meninggalkan piket</button>
                    </div>
                    <input type="text" name="reason" x-model="addForm.reason" placeholder="Contoh: Tidak hadir piket hari Senin" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                </div>

                <!-- Tanggal Pelanggaran -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Tanggal Pelanggaran *</label>
                    <input type="date" name="fine_date" x-model="addForm.fine_date" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                </div>

                <!-- Status Pembayaran Awal -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Status Pembayaran</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center space-x-2.5 p-3 rounded-xl border cursor-pointer transition"
                               :class="addForm.status === 'unpaid' ? 'bg-rose-50 dark:bg-rose-950/40 border-rose-300 dark:border-rose-800 text-rose-900 dark:text-rose-200 font-bold' : 'border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300'">
                            <input type="radio" name="status" value="unpaid" x-model="addForm.status" class="text-rose-600 focus:ring-rose-500">
                            <span class="text-xs">Belum Lunas</span>
                        </label>
                        <label class="flex items-center space-x-2.5 p-3 rounded-xl border cursor-pointer transition"
                               :class="addForm.status === 'paid' ? 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-300 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200 font-bold' : 'border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300'">
                            <input type="radio" name="status" value="paid" x-model="addForm.status" class="text-emerald-600 focus:ring-emerald-500">
                            <span class="text-xs">Langsung Lunas</span>
                        </label>
                    </div>
                </div>

                <!-- Jika Langsung Lunas: Pilih Metode & Catatan TF -->
                <div x-show="addForm.status === 'paid'" class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 space-y-3" x-cloak>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Metode Pembayaran</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center space-x-2 p-2 rounded-xl border cursor-pointer text-xs"
                                   :class="addForm.payment_method === 'cash' ? 'bg-emerald-100/70 border-emerald-400 font-bold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'border-slate-200 dark:border-slate-700'">
                                <input type="radio" name="payment_method" value="cash" x-model="addForm.payment_method" class="text-emerald-600">
                                <span>💵 Tunai (Cash)</span>
                            </label>
                            <label class="flex items-center space-x-2 p-2 rounded-xl border cursor-pointer text-xs"
                                   :class="addForm.payment_method === 'transfer' ? 'bg-sky-100/70 border-sky-400 font-bold text-sky-800 dark:bg-sky-950/60 dark:text-sky-300' : 'border-slate-200 dark:border-slate-700'">
                                <input type="radio" name="payment_method" value="transfer" x-model="addForm.payment_method" class="text-sky-600">
                                <span>📱 Transfer / DANA</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Catatan Pembayaran / Referensi TF</label>
                        <input type="text" name="payment_note" x-model="addForm.payment_note" placeholder="Contoh: Transfer DANA Ref #99281 atau Tunai" class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                    </div>
                </div>

                <!-- Catatan Tambahan (Internal) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Catatan Tambahan (Opsional)</label>
                    <textarea name="notes" x-model="addForm.notes" rows="2" placeholder="Catatan internal pengurus..." class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition"></textarea>
                </div>

                <div class="pt-3 flex items-center justify-end space-x-2 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="openAddFineModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs font-bold transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/25 transition">
                        Simpan Catatan Denda
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 7. MODAL: BAYAR DENDA (TUNAI ATAU TRANSFER VIA DANA/TF) -->
    <div x-show="openPayModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" 
         x-cloak>
        <div @click.away="openPayModal = false" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white dark:bg-slate-900 rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 dark:border-slate-800 space-y-5">
            
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <i data-lucide="check-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Konfirmasi Pembayaran Denda</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Pilih metode Tunai atau Transfer (TF) / DANA.</p>
                    </div>
                </div>
                <button @click="openPayModal = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-xl">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Ringkasan Anggota & Nominal -->
            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 flex items-center justify-between">
                <div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">Nama Petugas Piket:</div>
                    <div class="font-extrabold text-sm text-slate-900 dark:text-white" x-text="payData.memberName"></div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Nominal Denda:</div>
                    <div class="font-extrabold text-xl text-emerald-600 dark:text-emerald-400" x-text="payData.amountFormatted"></div>
                </div>
            </div>

            <form :action="'/fines/' + payData.id + '/toggle-pay'" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <input type="hidden" name="payment_method" :value="payData.paymentMethod">

                <!-- Pilihan Tab Metode: Tunai vs Transfer -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">Metode Pembayaran</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" 
                                @click="setPayMethod('cash')"
                                class="flex items-center justify-center space-x-2 py-3 px-4 rounded-2xl border text-xs font-bold transition"
                                :class="payData.paymentMethod === 'cash' ? 'bg-emerald-50 dark:bg-emerald-950/50 border-emerald-500 text-emerald-700 dark:text-emerald-300 ring-2 ring-emerald-500/20' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'">
                            <i data-lucide="banknote" class="w-4 h-4"></i>
                            <span>💵 Tunai (Cash)</span>
                        </button>

                        <button type="button" 
                                @click="setPayMethod('transfer')"
                                class="flex items-center justify-center space-x-2 py-3 px-4 rounded-2xl border text-xs font-bold transition"
                                :class="payData.paymentMethod === 'transfer' ? 'bg-sky-50 dark:bg-sky-950/50 border-sky-500 text-sky-700 dark:text-sky-300 ring-2 ring-sky-500/20' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'">
                            <i data-lucide="smartphone" class="w-4 h-4"></i>
                            <span>📱 Transfer (TF) / DANA</span>
                        </button>
                    </div>
                </div>

                <!-- Bagian Khusus Transfer / TF / DANA -->
                <div x-show="payData.paymentMethod === 'transfer'" class="p-4 rounded-2xl bg-sky-50/60 dark:bg-sky-950/30 border border-sky-200 dark:border-sky-900 space-y-3.5" x-cloak>
                    <!-- Mini DANA Account Info & Copy -->
                    <div class="flex items-center justify-between bg-white dark:bg-slate-800 p-3 rounded-xl border border-sky-100 dark:border-slate-700 shadow-2xs">
                        <div class="flex items-center space-x-2.5 min-w-0">
                            <div class="w-9 h-9 rounded-lg bg-[#118EEA] text-white flex items-center justify-center font-black text-xs shrink-0 shadow-xs">
                                DANA
                            </div>
                            <div class="truncate">
                                <div class="text-[11px] text-slate-500 dark:text-slate-400">Nomor DANA Bendahara:</div>
                                <div class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white truncate">
                                    {{ $danaSettings['dana_number'] ?? '081234567890' }}
                                    <span class="text-slate-400 font-normal">({{ $danaSettings['dana_account_name'] ?? 'Kas Piket' }})</span>
                                </div>
                            </div>
                        </div>

                        <button type="button" 
                                @click="copyDanaNumber('{{ $danaSettings['dana_number'] ?? '081234567890' }}')"
                                class="px-2.5 py-1.5 rounded-lg bg-sky-100 dark:bg-sky-900/60 text-sky-700 dark:text-sky-300 hover:bg-sky-200 text-xs font-bold flex items-center space-x-1 shrink-0 transition">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                            <span x-text="copiedDana ? 'Tersalin!' : 'Salin'">Salin</span>
                        </button>
                    </div>

                    <!-- Pilihan Bank / E-Wallet Chips -->
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 block mb-1.5">Pilih Rekening / Sumber TF:</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach(['DANA', 'QRIS DANA', 'BCA', 'BRI', 'Mandiri', 'GoPay/OVO'] as $bankChip)
                                <button type="button" 
                                        @click="setPayBank('{{ $bankChip }}')"
                                        :class="payData.tfBank === '{{ $bankChip }}' ? 'bg-[#118EEA] text-white font-bold' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-100'"
                                        class="px-2.5 py-1 rounded-lg text-xs transition">
                                    {{ $bankChip }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Input Referensi Transaksi -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                            No. Referensi / ID Transaksi / Atas Nama Pengirim TF:
                        </label>
                        <input type="text" 
                               x-model="payData.tfRef" 
                               @input="updatePayTfNote()"
                               placeholder="Contoh: Ref #90123 / a.n Budi" 
                               class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-sky-500/30">
                    </div>
                </div>

                <!-- Catatan Pembayaran via TF (Bisa Diedit Bebas) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        <span x-text="payData.paymentMethod === 'transfer' ? 'Catatan Pembayaran via TF *' : 'Catatan Pembayaran Tunai'">Catatan Pembayaran</span>
                    </label>
                    <textarea name="payment_note" 
                              x-model="payData.paymentNote" 
                              rows="2" 
                              required
                              placeholder="Keterangan pembayaran..." 
                              class="w-full px-3.5 py-2 rounded-xl text-xs sm:text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition"></textarea>
                    <span class="text-[11px] text-slate-400 mt-1 block">Catatan ini akan tersimpan pada riwayat denda dan laporan keuangan piket.</span>
                </div>

                <div class="pt-2 flex items-center justify-end space-x-2 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="openPayModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs font-bold transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/25 transition flex items-center space-x-1.5">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Konfirmasi Lunas</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 8. MODAL: EDIT DENDA -->
    <div x-show="openEditFineModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" 
         x-cloak>
        <div @click.away="openEditFineModal = false" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white dark:bg-slate-900 rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 dark:border-slate-800 space-y-6">
            
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-2xl bg-brand-50 dark:bg-brand-950/40 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Edit Data Denda</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Perbarui rincian denda, nominal, atau catatan pembayaran TF.</p>
                    </div>
                </div>
                <button @click="openEditFineModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'/fines/' + editForm.id" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Anggota -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Anggota *</label>
                    <select name="member_id" x-model="editForm.member_id" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                        @foreach($allMembers as $m)
                            <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->position }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Nominal Denda -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Nominal Denda (Rp) *</label>
                    <input type="number" name="amount" x-model="editForm.amount" min="500" step="500" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition font-bold">
                </div>

                <!-- Alasan Denda -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Alasan Pelanggaran *</label>
                    <input type="text" name="reason" x-model="editForm.reason" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                </div>

                <!-- Tanggal -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Tanggal Pelanggaran *</label>
                    <input type="date" name="fine_date" x-model="editForm.fine_date" required class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                </div>

                <!-- Status Pembayaran -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Status Pembayaran</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center space-x-2.5 p-3 rounded-xl border cursor-pointer transition"
                               :class="editForm.status === 'unpaid' ? 'bg-rose-50 dark:bg-rose-950/40 border-rose-300 dark:border-rose-800 text-rose-900 dark:text-rose-200 font-bold' : 'border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300'">
                            <input type="radio" name="status" value="unpaid" x-model="editForm.status" class="text-rose-600 focus:ring-rose-500">
                            <span class="text-xs">Belum Lunas</span>
                        </label>
                        <label class="flex items-center space-x-2.5 p-3 rounded-xl border cursor-pointer transition"
                               :class="editForm.status === 'paid' ? 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-300 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200 font-bold' : 'border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300'">
                            <input type="radio" name="status" value="paid" x-model="editForm.status" class="text-emerald-600 focus:ring-emerald-500">
                            <span class="text-xs">Lunas</span>
                        </label>
                    </div>
                </div>

                <!-- Metode Pembayaran & Catatan Pembayaran via TF saat Edit -->
                <div x-show="editForm.status === 'paid'" class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 space-y-3" x-cloak>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Metode Pembayaran</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center space-x-2 p-2 rounded-xl border cursor-pointer text-xs"
                                   :class="editForm.payment_method === 'cash' ? 'bg-emerald-100/70 border-emerald-400 font-bold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'border-slate-200 dark:border-slate-700'">
                                <input type="radio" name="payment_method" value="cash" x-model="editForm.payment_method" class="text-emerald-600">
                                <span>💵 Tunai (Cash)</span>
                            </label>
                            <label class="flex items-center space-x-2 p-2 rounded-xl border cursor-pointer text-xs"
                                   :class="editForm.payment_method === 'transfer' ? 'bg-sky-100/70 border-sky-400 font-bold text-sky-800 dark:bg-sky-950/60 dark:text-sky-300' : 'border-slate-200 dark:border-slate-700'">
                                <input type="radio" name="payment_method" value="transfer" x-model="editForm.payment_method" class="text-sky-600">
                                <span>📱 Transfer (TF) / DANA</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Catatan Pembayaran via TF / Tunai</label>
                        <input type="text" name="payment_note" x-model="editForm.payment_note" placeholder="Contoh: Transfer DANA Ref #891823" class="w-full px-3.5 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    </div>
                </div>

                <!-- Catatan Tambahan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Catatan Tambahan (Opsional)</label>
                    <textarea name="notes" x-model="editForm.notes" rows="2" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition"></textarea>
                </div>

                <div class="pt-3 flex items-center justify-end space-x-2 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="openEditFineModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs font-bold transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-md shadow-brand-600/25 transition">
                        Perbarui Denda
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 9. MODAL: BARCODE DANA & PETUNJUK TRANSFER TF -->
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

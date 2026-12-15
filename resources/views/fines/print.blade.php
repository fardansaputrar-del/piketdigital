<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Denda Uang Piket - PiketDigital</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
            }
            .print-container {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
            @page {
                size: A4 portrait;
                margin: 1.2cm;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 font-sans p-4 sm:p-8 min-h-screen">

    <!-- Print Action Bar (Hidden when printing) -->
    <div class="no-print max-w-4xl mx-auto mb-6 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('fines.index') }}" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Kelola Denda</span>
            </a>
            <div class="text-xs text-slate-500 hidden sm:block">
                Laporan Rekapitulasi Denda Uang Piket
            </div>
        </div>

        <button onclick="window.print()" class="inline-flex items-center space-x-2 px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/25 transition">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak / Cetak PDF</span>
        </button>
    </div>

    <!-- Main Printable Sheet Container -->
    <div class="print-container max-w-4xl mx-auto bg-white p-8 sm:p-12 rounded-3xl shadow-md border border-slate-200">
        
        <!-- Header -->
        <div class="text-center pb-6 border-b-2 border-slate-900 space-y-1.5">
            <div class="text-[11px] font-extrabold uppercase tracking-widest text-blue-700">LAPORAN KEDISIPLINAN & DENDA PIKET</div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">REKAPITULASI DENDA UANG PIKET</h1>
            <p class="text-xs text-slate-600">Sistem Pencatatan Pelanggaran & Denda Uang Piket Digital</p>
            <div class="pt-2 text-xs font-semibold text-slate-500">
                <span>Tanggal Cetak: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }} WIB</span>
            </div>
        </div>

        <!-- Summary Statistics Grid -->
        <div class="mt-6 grid grid-cols-3 gap-4 text-center">
            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50">
                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Denda Terkumpul (Lunas)</div>
                <div class="text-xl font-black text-emerald-700 mt-1">
                    Rp {{ number_format($paidAmount, 0, ',', '.') }}
                </div>
            </div>
            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50">
                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Denda Tertunggak</div>
                <div class="text-xl font-black text-rose-700 mt-1">
                    Rp {{ number_format($unpaidAmount, 0, ',', '.') }}
                </div>
            </div>
            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50">
                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Keseluruhan</div>
                <div class="text-xl font-black text-slate-900 mt-1">
                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="mt-6 overflow-x-auto">
            <table class="w-full border-collapse border border-slate-300 text-left text-xs">
                <thead>
                    <tr class="bg-slate-900 text-white font-bold text-[11px]">
                        <th class="py-2.5 px-3 border border-slate-700 text-center w-10">No</th>
                        <th class="py-2.5 px-3 border border-slate-700">Tanggal</th>
                        <th class="py-2.5 px-3 border border-slate-700">Nama Anggota</th>
                        <th class="py-2.5 px-3 border border-slate-700">Pelanggaran / Alasan</th>
                        <th class="py-2.5 px-3 border border-slate-700 text-right">Nominal</th>
                        <th class="py-2.5 px-3 border border-slate-700 text-center">Status</th>
                        <th class="py-2.5 px-3 border border-slate-700">Catatan Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($fines as $index => $fine)
                        <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-slate-50/70' }}">
                            <td class="py-2 px-3 border border-slate-300 text-center">{{ $index + 1 }}</td>
                            <td class="py-2 px-3 border border-slate-300 font-medium">{{ $fine->formatted_fine_date }}</td>
                            <td class="py-2 px-3 border border-slate-300 font-bold text-slate-900">{{ $fine->member->name }}</td>
                            <td class="py-2 px-3 border border-slate-300">{{ $fine->reason }}</td>
                            <td class="py-2 px-3 border border-slate-300 text-right font-bold">{{ $fine->formatted_amount }}</td>
                            <td class="py-2 px-3 border border-slate-300 text-center">
                                @if($fine->status === \App\Models\Fine::STATUS_PAID)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Lunas</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="py-2 px-3 border border-slate-300 text-[11px] text-slate-600">
                                {{ $fine->payment_note ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada catatan denda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Signature Block -->
        <div class="mt-12 grid grid-cols-2 gap-8 text-center text-xs">
            <div>
                <p class="text-slate-500">Mengetahui,</p>
                <p class="font-bold text-slate-900 mt-1">Koordinator Piket</p>
                <div class="h-20"></div>
                <p class="font-bold text-slate-900 underline">( ........................................... )</p>
            </div>
            <div>
                <p class="text-slate-500">Diverifikasi Oleh,</p>
                <p class="font-bold text-slate-900 mt-1">Bendahara Piket</p>
                <div class="h-20"></div>
                <p class="font-bold text-slate-900 underline">( ........................................... )</p>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>

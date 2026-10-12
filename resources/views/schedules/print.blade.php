<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Jadwal Piket Mingguan - Roster Digital</title>
    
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
                size: A4 landscape;
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 font-sans p-4 sm:p-8 min-h-screen">

    <!-- Print Action Bar (Hidden when printing) -->
    <div class="no-print max-w-5xl mx-auto mb-6 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Dashboard</span>
            </a>
            <div class="text-xs text-slate-500 hidden sm:block">
                Tips: Gunakan orientasi <strong>Landscape (Mendatar)</strong> untuk hasil cetak dinding terbaik.
            </div>
        </div>

        <button onclick="window.print()" class="inline-flex items-center space-x-2 px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md shadow-indigo-600/25 transition">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    <!-- Main Printable Sheet Container -->
    <div class="print-container max-w-5xl mx-auto bg-white p-8 sm:p-12 rounded-3xl shadow-md border border-slate-200">
        
        <!-- Header Roster -->
        <div class="text-center pb-6 border-b-2 border-slate-900 space-y-1.5">
            <div class="text-[11px] font-extrabold uppercase tracking-widest text-indigo-700">DOKUMEN RESMI PELAKSANAAN TUGAS</div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">JADWAL PIKET KEBERSIHAN & KETERTIBAN</h1>
            <p class="text-xs text-slate-600">Sistem Otomasi Roster Kerja & Kedisiplinan Lingkungan</p>
            <div class="pt-2 text-xs font-semibold text-slate-500">
                <span>Berlaku Periode: Semester Aktif {{ date('Y') }}</span>
                <span class="mx-2">&bull;</span>
                <span>Dicetak pada: {{ $today->isoFormat('D MMMM Y') ?? $today->format('d/m/Y') }}</span>
            </div>
        </div>

        <!-- Weekly Schedule Table Grid -->
        <div class="mt-8 overflow-x-auto">
            <table class="w-full border-collapse border border-slate-300 text-left text-xs">
                <thead>
                    <tr class="bg-slate-900 text-white text-center font-bold">
                        @foreach($weeklySchedules as $day => $schedules)
                            <th class="py-3 px-3 border border-slate-700 uppercase tracking-wider text-[11px]">
                                {{ $day }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="align-top">
                    <tr>
                        @foreach($weeklySchedules as $day => $schedules)
                            <td class="p-3 border border-slate-300 bg-white space-y-3">
                                @forelse($schedules as $sched)
                                    <div class="p-2.5 rounded-lg border border-slate-200 bg-slate-50/70">
                                        <div class="font-bold text-slate-900 text-xs">{{ $sched->member->name }}</div>
                                        <div class="flex items-center justify-between text-[10px] text-slate-500 mt-1">
                                            <span>{{ $sched->member->position }}</span>
                                            <span class="font-semibold text-indigo-700 uppercase">{{ $sched->shift }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-6 text-slate-400 italic text-[11px]">
                                        Libur / Kosong
                                    </div>
                                @endforelse
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Duty Rules & Guidelines Box -->
        <div class="mt-8 p-4 rounded-xl border border-slate-200 bg-slate-50 text-xs text-slate-700 space-y-1.5">
            <div class="font-bold text-slate-900 flex items-center space-x-1.5 uppercase tracking-wide text-[11px]">
                <i data-lucide="clipboard-check" class="w-4 h-4 text-indigo-600"></i>
                <span>Tata Tertib & Kewajiban Petugas Piket:</span>
            </div>
            <ol class="list-decimal list-inside space-y-0.5 text-slate-600 pl-1 text-[11px]">
                <li>Hadir paling lambat 15 menit sebelum kegiatan dimulai (Shift Pagi) atau setelah kegiatan usai (Shift Sore).</li>
                <li>Menyapu lantai, merapikan meja & kursi, membersihkan papan tulis, serta membuang sampah ke tempat pembuangan luar.</li>
                <li>Memastikan pendingin ruangan (AC), proyektor, lampu, dan pintu dalam keadaan aman terkunci setelah selesai.</li>
                <li>Segera melakukan konfirmasi tanda selesai piket pada dashboard sistem Piket Digital.</li>
            </ol>
        </div>

        <!-- Signatures Section -->
        <div class="mt-12 pt-4 flex justify-between items-end text-xs text-slate-800">
            <div class="text-center space-y-16">
                <div>Mengetahui,<br><span class="font-bold text-slate-900">Penanggung Jawab / Pembina</span></div>
                <div>
                    <div class="font-bold underline text-slate-900 text-sm">................................................</div>
                    <div class="text-[11px] text-slate-500">NIP / ID: .................................</div>
                </div>
            </div>

            <div class="text-center space-y-16">
                <div>Menyetujui,<br><span class="font-bold text-slate-900">Koordinator Piket</span></div>
                <div>
                    <div class="font-bold underline text-slate-900 text-sm">{{ $coordinator ? $coordinator->name : 'Ahmad Fauzi Rahman' }}</div>
                    <div class="text-[11px] text-slate-500">{{ $coordinator ? $coordinator->position : 'Koordinator Piket' }}</div>
                </div>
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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Roster Piket MBG (3 Petugas) - Jadwal Makan Bergizi Gratis</title>
    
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
                margin: 1.2cm;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 font-sans p-4 sm:p-8 min-h-screen">

    <!-- Print Action Bar (Hidden when printing) -->
    <div class="no-print max-w-5xl mx-auto mb-6 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('mbg.index') }}" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Kelola MBG</span>
            </a>
            <div class="text-xs text-slate-500 hidden sm:block">
                Tips: Gunakan orientasi <strong>Landscape</strong> untuk hasil cetak terbaik.
            </div>
        </div>

        <button onclick="window.print()" class="inline-flex items-center space-x-2 px-5 py-2 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-md transition">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak Dokumen Sekarang</span>
        </button>
    </div>

    <!-- Printable Paper Sheet -->
    <div class="print-container max-w-5xl mx-auto bg-white p-8 sm:p-12 rounded-3xl shadow-lg border border-slate-200 space-y-6">
        <!-- Sheet Header -->
        <div class="text-center pb-6 border-b-2 border-slate-900">
            <div class="text-xs font-extrabold uppercase tracking-widest text-amber-700 mb-1">
                KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 uppercase tracking-tight">
                JADWAL ROSTER PIKET MAKAN BERGIZI GRATIS (MBG)
            </h1>
            <p class="text-xs text-slate-600 mt-1 font-medium">
                Sistem Penugasan 3 Orang Siswa per Hari Kerja (Senin - Jumat) &bull; Tahun Ajaran {{ date('Y') }}/{{ date('Y', strtotime('+1 year')) }}
            </p>
        </div>

        <!-- Role Descriptions Guide -->
        <div class="grid grid-cols-3 gap-3 p-3 bg-amber-50 rounded-xl border border-amber-200 text-xs">
            <div>
                <span class="font-bold text-amber-900">Petugas 1: Pengambilan Porsi</span>
                <p class="text-[10px] text-amber-800 leading-tight mt-0.5">Menjemput paket box MBG dari drop zone dan menghitung kelengkapan porsi.</p>
            </div>
            <div>
                <span class="font-bold text-amber-900">Petugas 2: Distribusi Siswa</span>
                <p class="text-[10px] text-amber-800 leading-tight mt-0.5">Membagikan makanan kepada seluruh siswa di kelas dengan tertib dan higienis.</p>
            </div>
            <div>
                <span class="font-bold text-amber-900">Petugas 3: Wadah & Kebersihan</span>
                <p class="text-[10px] text-amber-800 leading-tight mt-0.5">Mengumpulkan ompreng/wadah makan dan memastikan ruang kelas bersih kembali.</p>
            </div>
        </div>

        <!-- 5 Days Schedule Table -->
        <div class="overflow-hidden rounded-xl border border-slate-300">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-900 text-white font-bold uppercase text-[11px]">
                        <th class="p-3 border-r border-slate-700 w-32">Hari</th>
                        <th class="p-3 border-r border-slate-700">Petugas 1 (Pengambilan Porsi)</th>
                        <th class="p-3 border-r border-slate-700">Petugas 2 (Distribusi Makanan)</th>
                        <th class="p-3">Petugas 3 (Pengumpulan & Kebersihan)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 font-medium">
                    @foreach(\App\Models\Schedule::DAYS as $day)
                        @php
                            $dayMbg = $weeklyMbg[$day] ?? collect();
                            $p1 = $dayMbg->firstWhere('slot', 1);
                            $p2 = $dayMbg->firstWhere('slot', 2);
                            $p3 = $dayMbg->firstWhere('slot', 3);
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3 font-extrabold text-slate-900 bg-slate-50 border-r border-slate-200">
                                {{ $day }}
                            </td>
                            <td class="p-3 border-r border-slate-200">
                                @if($p1)
                                    <div class="font-bold text-slate-900">{{ $p1->member->name }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $p1->member->position }}</div>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">- Belum Diisi -</span>
                                @endif
                            </td>
                            <td class="p-3 border-r border-slate-200">
                                @if($p2)
                                    <div class="font-bold text-slate-900">{{ $p2->member->name }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $p2->member->position }}</div>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">- Belum Diisi -</span>
                                @endif
                            </td>
                            <td class="p-3">
                                @if($p3)
                                    <div class="font-bold text-slate-900">{{ $p3->member->name }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $p3->member->position }}</div>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">- Belum Diisi -</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Signatures & Notes -->
        <div class="pt-6 flex justify-between items-end text-xs text-slate-700">
            <div class="space-y-1">
                <div class="font-bold text-slate-900">Ketentuan Bertugas Piket MBG:</div>
                <ol class="list-decimal list-inside text-[11px] text-slate-600 space-y-0.5">
                    <li>3 Petugas wajib menggunakan sarung tangan / menjaga kebersihan saat bertugas.</li>
                    <li>Segera laporkan jika porsi makanan kurang atau tidak sesuai standar.</li>
                    <li>Sisa makanan dibuang di tempat sampah terpisah dan ompreng disusun rapi.</li>
                </ol>
            </div>

            <div class="text-center w-60">
                <p class="text-[11px] text-slate-500 mb-1">Ditetapkan pada: {{ $today->isoFormat('D MMMM Y') }}</p>
                <p class="font-bold text-slate-900">Koordinator / Wali Kelas</p>
                <div class="h-16"></div>
                <p class="font-extrabold text-slate-900 underline">{{ $coordinator->name ?? 'Ahmad Fauzi Rahman' }}</p>
                <p class="text-[10px] text-slate-500">NIP / Jabatan: Koordinator Roster</p>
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

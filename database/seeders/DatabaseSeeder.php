<?php

namespace Database\Seeders;

use App\Models\DutyLog;
use App\Models\Member;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $membersData = [
            [
                'name' => 'Ahmad Fauzi Rahman',
                'phone_number' => '081234567801',
                'position' => 'Koordinator Piket',
                'is_active' => true,
            ],
            [
                'name' => 'Siti Nurhaliza',
                'phone_number' => '081234567802',
                'position' => 'Wakil Koordinator',
                'is_active' => true,
            ],
            [
                'name' => 'Budi Santoso',
                'phone_number' => '081234567803',
                'position' => 'Sekretaris',
                'is_active' => true,
            ],
            [
                'name' => 'Dewi Lestari',
                'phone_number' => '081234567804',
                'position' => 'Bendahara',
                'is_active' => true,
            ],
            [
                'name' => 'Rizky Pratama',
                'phone_number' => '081234567805',
                'position' => 'Anggota',
                'is_active' => true,
            ],
            [
                'name' => 'Anisa Rahmawati',
                'phone_number' => '081234567806',
                'position' => 'Anggota',
                'is_active' => true,
            ],
            [
                'name' => 'Fajar Nugraha',
                'phone_number' => '081234567807',
                'position' => 'Anggota',
                'is_active' => true,
            ],
            [
                'name' => 'Putri Wulandari',
                'phone_number' => '081234567808',
                'position' => 'Anggota',
                'is_active' => true,
            ],
            [
                'name' => 'Dimas Aditya',
                'phone_number' => '081234567809',
                'position' => 'Anggota',
                'is_active' => true,
            ],
            [
                'name' => 'Rina Marlina',
                'phone_number' => '081234567810',
                'position' => 'Anggota',
                'is_active' => true,
            ],
            [
                'name' => 'Eko Prasetyo',
                'phone_number' => '081234567811',
                'position' => 'Anggota',
                'is_active' => true,
            ],
            [
                'name' => 'Mega Safitri',
                'phone_number' => '081234567812',
                'position' => 'Anggota',
                'is_active' => true,
            ],
            [
                'name' => 'Bayu Saputra',
                'phone_number' => '081234567813',
                'position' => 'Anggota',
                'is_active' => true,
            ],
            [
                'name' => 'Nadia Amanda',
                'phone_number' => '081234567814',
                'position' => 'Anggota',
                'is_active' => true,
            ],
        ];

        $members = [];
        foreach ($membersData as $data) {
            $members[] = Member::create($data);
        }

        // Schedule distribution across 5 days (Senin - Jumat)
        $schedulePlan = [
            'Senin' => [
                ['index' => 0, 'shift' => 'Pagi'], // Ahmad Fauzi
                ['index' => 1, 'shift' => 'Pagi'], // Siti Nurhaliza
                ['index' => 6, 'shift' => 'Sore'], // Fajar Nugraha
            ],
            'Selasa' => [
                ['index' => 2, 'shift' => 'Pagi'], // Budi Santoso
                ['index' => 7, 'shift' => 'Pagi'], // Putri Wulandari
                ['index' => 12, 'shift' => 'Sore'], // Bayu Saputra
            ],
            'Rabu' => [
                ['index' => 3, 'shift' => 'Pagi'], // Dewi Lestari
                ['index' => 8, 'shift' => 'Pagi'], // Dimas Aditya
                ['index' => 11, 'shift' => 'Sore'], // Mega Safitri
            ],
            'Kamis' => [
                ['index' => 4, 'shift' => 'Pagi'], // Rizky Pratama
                ['index' => 9, 'shift' => 'Pagi'], // Rina Marlina
                ['index' => 13, 'shift' => 'Sore'], // Nadia Amanda
            ],
            'Jumat' => [
                ['index' => 5, 'shift' => 'Pagi'], // Anisa Rahmawati
                ['index' => 10, 'shift' => 'Pagi'], // Eko Prasetyo
                ['index' => 0, 'shift' => 'Sore'], // Ahmad Fauzi (Koordinator)
            ],
        ];

        $createdSchedules = [];
        foreach ($schedulePlan as $day => $items) {
            foreach ($items as $item) {
                $member = $members[$item['index']];
                $createdSchedules[$day][] = Schedule::create([
                    'member_id' => $member->id,
                    'day_of_week' => $day,
                    'shift' => $item['shift'],
                ]);
            }
        }

        // Seed Duty Logs for current week
        $today = Carbon::today();
        $daysMap = [
            Carbon::MONDAY => 'Senin',
            Carbon::TUESDAY => 'Selasa',
            Carbon::WEDNESDAY => 'Rabu',
            Carbon::THURSDAY => 'Kamis',
            Carbon::FRIDAY => 'Jumat',
            Carbon::SATURDAY => 'Sabtu',
            Carbon::SUNDAY => 'Minggu',
        ];
        $currentDayIndo = $daysMap[$today->dayOfWeek] ?? 'Senin';

        // Create sample proof image directory and placeholder file
        $proofDir = storage_path('app/public/proofs');
        if (! file_exists($proofDir)) {
            mkdir($proofDir, 0755, true);
        }
        $sampleProofPath = 'proofs/sample-clean.svg';
        $sampleFullFile = storage_path('app/public/'.$sampleProofPath);
        if (! file_exists($sampleFullFile)) {
            $svgContent = '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500"><defs><linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#0f172a"/><stop offset="100%" stop-color="#1e293b"/></linearGradient></defs><rect width="100%" height="100%" fill="url(#bg)"/><rect x="30" y="30" width="740" height="440" rx="24" fill="#1e293b" stroke="#334155" stroke-width="2"/><circle cx="400" cy="200" r="60" fill="#10b981" fill-opacity="0.2"/><circle cx="400" cy="200" r="45" fill="#10b981"/><path d="M385 200l10 10 20-20" stroke="#ffffff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" fill="none"/><text x="400" y="300" text-anchor="middle" fill="#ffffff" font-family="Plus Jakarta Sans, sans-serif" font-size="24" font-weight="800">DOKUMENTASI KEBERSIHAN RUANGAN</text><text x="400" y="335" text-anchor="middle" fill="#94a3b8" font-family="Plus Jakarta Sans, sans-serif" font-size="15">Lantai telah dipel, meja tersusun rapi, dan proyektor dinonaktifkan</text><rect x="290" y="370" width="220" height="36" rx="10" fill="#047857"/><text x="400" y="393" text-anchor="middle" fill="#ecfdf5" font-family="Plus Jakarta Sans, sans-serif" font-size="12" font-weight="700">STATUS: TERVERIFIKASI</text></svg>';
            file_put_contents($sampleFullFile, $svgContent);
        }

        // If today is weekend (Sabtu or Minggu), preview Senin's duty logs
        $targetDay = in_array($currentDayIndo, ['Sabtu', 'Minggu'], true) ? 'Senin' : $currentDayIndo;
        if (isset($createdSchedules[$targetDay])) {
            foreach ($createdSchedules[$targetDay] as $i => $schedule) {
                // Set first one as completed with photo proof, others as pending for demo realism
                $status = ($i === 0) ? DutyLog::STATUS_COMPLETED : DutyLog::STATUS_PENDING;
                DutyLog::create([
                    'schedule_id' => $schedule->id,
                    'date' => $today,
                    'status' => $status,
                    'completed_at' => ($status === DutyLog::STATUS_COMPLETED) ? Carbon::now()->subHours(2) : null,
                    'proof_image' => ($status === DutyLog::STATUS_COMPLETED) ? $sampleProofPath : null,
                    'notes' => ($status === DutyLog::STATUS_COMPLETED) ? 'Area kelas, papan tulis, dan tempat sampah telah dibersihkan rapi.' : null,
                ]);
            }
        }
    }
}

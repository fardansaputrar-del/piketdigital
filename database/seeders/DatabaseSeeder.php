<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\DutyLog;
use App\Models\Fine;
use App\Models\MbgDutyLog;
use App\Models\MbgSchedule;
use App\Models\Member;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with exactly 50 members.
     */
    public function run(): void
    {
        $membersData = [
            // 1 - 10 (Pengurus & Seksi)
            ['name' => 'Ahmad Fauzi Rahman', 'phone_number' => '081234567801', 'position' => 'Ketua Kelas', 'is_active' => true],
            ['name' => 'Siti Nurhaliza', 'phone_number' => '081234567802', 'position' => 'Wakil Ketua', 'is_active' => true],
            ['name' => 'Budi Santoso', 'phone_number' => '081234567803', 'position' => 'Sekretaris 1', 'is_active' => true],
            ['name' => 'Anisa Rahmawati', 'phone_number' => '081234567804', 'position' => 'Sekretaris 2', 'is_active' => true],
            ['name' => 'Dewi Lestari', 'phone_number' => '081234567805', 'position' => 'Bendahara 1', 'is_active' => true],
            ['name' => 'Mega Safitri', 'phone_number' => '081234567806', 'position' => 'Bendahara 2', 'is_active' => true],
            ['name' => 'Rizky Pratama', 'phone_number' => '081234567807', 'position' => 'Seksi Kebersihan', 'is_active' => true],
            ['name' => 'Fajar Nugraha', 'phone_number' => '081234567808', 'position' => 'Seksi Kebersihan', 'is_active' => true],
            ['name' => 'Putri Wulandari', 'phone_number' => '081234567809', 'position' => 'Seksi Keamanan', 'is_active' => true],
            ['name' => 'Dimas Aditya', 'phone_number' => '081234567810', 'position' => 'Seksi Peralatan', 'is_active' => true],

            // 11 - 20 (Siswa)
            ['name' => 'Rina Marlina', 'phone_number' => '081234567811', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Eko Prasetyo', 'phone_number' => '081234567812', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Bayu Saputra', 'phone_number' => '081234567813', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Nadia Amanda', 'phone_number' => '081234567814', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Hendra Wijaya', 'phone_number' => '081234567815', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Alifia Zahra', 'phone_number' => '081234567816', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Bagas Kurniawan', 'phone_number' => '081234567817', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Cinta Laura', 'phone_number' => '081234567818', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Daffa Pratama', 'phone_number' => '081234567819', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Elsa Puspita', 'phone_number' => '081234567820', 'position' => 'Anggota', 'is_active' => true],

            // 21 - 30 (Siswa)
            ['name' => 'Fardan Ramadhan S', 'phone_number' => '081234567821', 'position' => 'Ketua', 'is_active' => true],
            ['name' => 'Gita Gutawa', 'phone_number' => '081234567822', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Hafiz Syahrin', 'phone_number' => '081234567823', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Indah Permatasari', 'phone_number' => '081234567824', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Jaka Tarub', 'phone_number' => '081234567825', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Kayla Azzahra', 'phone_number' => '081234567826', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Lukman Hakim', 'phone_number' => '081234567827', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Maya Angelina', 'phone_number' => '081234567828', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Naufal Zaki', 'phone_number' => '081234567829', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Olivia Putri', 'phone_number' => '081234567830', 'position' => 'Anggota', 'is_active' => true],

            // 31 - 40 (Siswa)
            ['name' => 'Panji Gumilang', 'phone_number' => '081234567831', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Qonita Lutfia', 'phone_number' => '081234567832', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Raditya Dika', 'phone_number' => '081234567833', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Salma Salsabila', 'phone_number' => '081234567834', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Taufik Hidayat', 'phone_number' => '081234567835', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Ulya Faradiba', 'phone_number' => '081234567836', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Vina Panduwinata', 'phone_number' => '081234567837', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Wahyu Setiawan', 'phone_number' => '081234567838', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Yasmin Nabila', 'phone_number' => '081234567839', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Zidan Ramadhan', 'phone_number' => '081234567840', 'position' => 'Anggota', 'is_active' => true],

            // 41 - 50 (Siswa)
            ['name' => 'Aditya Nugroho', 'phone_number' => '081234567841', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Bella Safira', 'phone_number' => '081234567842', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Candra Wijaya', 'phone_number' => '081234567843', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Dinda Kirana', 'phone_number' => '081234567844', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Eric Hermawan', 'phone_number' => '081234567845', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Firman Utina', 'phone_number' => '081234567846', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Galih Firmansyah', 'phone_number' => '081234567847', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Hana Saraswati', 'phone_number' => '081234567848', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Irfan Bachdim', 'phone_number' => '081234567849', 'position' => 'Anggota', 'is_active' => true],
            ['name' => 'Jessica Mila', 'phone_number' => '081234567850', 'position' => 'Anggota', 'is_active' => true],
        ];

        $members = [];
        foreach ($membersData as $data) {
            $members[] = Member::create($data);
        }

        // Schedule distribution: 50 members distributed evenly across 5 days (10 students per day)
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $createdSchedules = [];

        foreach ($members as $index => $member) {
            $dayIndex = (int) floor($index / 10);
            $day = $days[$dayIndex] ?? 'Jumat';

            $createdSchedules[$day][] = Schedule::create([
                'member_id' => $member->id,
                'day_of_week' => $day,
                'shift' => 'Sore',
            ]);
        }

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

        // Seed Duty Logs for today's schedule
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
        $targetDay = in_array($currentDayIndo, ['Sabtu', 'Minggu'], true) ? 'Senin' : $currentDayIndo;

        if (isset($createdSchedules[$targetDay])) {
            foreach ($createdSchedules[$targetDay] as $i => $schedule) {
                if ($i === 0) {
                    // 1 completed with proof
                    DutyLog::create([
                        'schedule_id' => $schedule->id,
                        'date' => $today,
                        'status' => DutyLog::STATUS_COMPLETED,
                        'completed_at' => Carbon::now()->subHours(2),
                        'proof_image' => $sampleProofPath,
                        'notes' => 'Area kelas disapu, dipel, dan papan tulis dibersihkan.',
                    ]);
                } elseif ($i === 1) {
                    // 1 completed without proof
                    DutyLog::create([
                        'schedule_id' => $schedule->id,
                        'date' => $today,
                        'status' => DutyLog::STATUS_COMPLETED,
                        'completed_at' => Carbon::now()->subHour(),
                        'notes' => 'Sampah sudah dibuang ke TPS luar.',
                    ]);
                } elseif ($i === 2) {
                    // 1 skipped with fine
                    $log = DutyLog::create([
                        'schedule_id' => $schedule->id,
                        'date' => $today,
                        'status' => DutyLog::STATUS_SKIPPED,
                        'notes' => 'Tidak hadir piket tanpa izin keterangan.',
                    ]);

                    Fine::create([
                        'member_id' => $schedule->member_id,
                        'duty_log_id' => $log->id,
                        'amount' => 5000,
                        'reason' => 'Tidak hadir piket hari ini ('.$targetDay.')',
                        'fine_date' => $today,
                        'status' => Fine::STATUS_UNPAID,
                        'notes' => 'Denda otomatis sanksi piket.',
                    ]);
                } else {
                    // Remaining are pending
                    DutyLog::create([
                        'schedule_id' => $schedule->id,
                        'date' => $today,
                        'status' => DutyLog::STATUS_PENDING,
                    ]);
                }
            }
        }

        // Additional sample fines for realism
        Fine::create([
            'member_id' => $members[10]->id, // Rina Marlina
            'amount' => 5000,
            'reason' => 'Terlambat hadir piket sore',
            'fine_date' => $today->copy()->subDays(2),
            'status' => Fine::STATUS_PAID,
            'paid_at' => $today->copy()->subDays(1),
            'payment_note' => 'Dibayar lunas tunai ke Bendahara.',
            'notes' => 'Terlambat 30 menit.',
        ]);

        Fine::create([
            'member_id' => $members[12]->id, // Bayu Saputra
            'amount' => 5000,
            'reason' => 'Meninggalkan area sebelum selesai',
            'fine_date' => $today->copy()->subDays(1),
            'status' => Fine::STATUS_UNPAID,
            'notes' => 'Papan tulis belum dibersihkan.',
        ]);

        // Seed Piket MBG (Makan Bergizi Gratis) - Exactly 3 students per day (Senin - Jumat)
        $mbgRoles = [
            1 => 'Pengambilan & Porsi MBG',
            2 => 'Distribusi Makanan Siswa',
            3 => 'Pengumpulan Wadah & Sampah',
        ];
        $mbgIndex = 0;
        $createdMbgSchedules = [];

        foreach ($days as $day) {
            for ($slot = 1; $slot <= 3; $slot++) {
                $member = $members[$mbgIndex % count($members)];
                $mbgIndex++;

                $createdMbgSchedules[$day][] = MbgSchedule::create([
                    'member_id' => $member->id,
                    'day_of_week' => $day,
                    'slot' => $slot,
                    'role_name' => $mbgRoles[$slot],
                    'notes' => 'Piket MBG Slot '.$slot,
                ]);
            }
        }

        // Seed today's MBG duty logs
        if (isset($createdMbgSchedules[$targetDay])) {
            foreach ($createdMbgSchedules[$targetDay] as $i => $mbgSched) {
                if ($i === 0) {
                    MbgDutyLog::create([
                        'mbg_schedule_id' => $mbgSched->id,
                        'date' => $today,
                        'status' => MbgDutyLog::STATUS_COMPLETED,
                        'completed_at' => Carbon::now()->subHours(1),
                        'menu_description' => 'Nasi Putih, Ayam Goreng Lengkuas, Sayur Bayam, Buah Jeruk & Susu UHT',
                        'portions_served' => 50,
                        'notes' => '50 porsi lengkap telah dibagikan secara tertib dan higienis.',
                    ]);
                } else {
                    MbgDutyLog::create([
                        'mbg_schedule_id' => $mbgSched->id,
                        'date' => $today,
                        'status' => MbgDutyLog::STATUS_PENDING,
                        'menu_description' => 'Nasi Putih, Ayam Goreng Lengkuas, Sayur Bayam, Buah Jeruk & Susu UHT',
                        'portions_served' => 50,
                    ]);
                }
            }
        }

        // Seed Default App Settings
        foreach (AppSetting::DEFAULTS as $key => $value) {
            AppSetting::firstOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }

        // Seed Default Users (Admin & Siswa)
        User::updateOrCreate(
            ['email' => 'admin@piketdigital.test'],
            [
                'name' => 'Administrator Piket',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'fardan@piketdigital.test'],
            [
                'name' => 'Fardan Ramadhan (Admin)',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa@piketdigital.test'],
            [
                'name' => 'Siswa Piket (Akun Siswa)',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_SISWA,
                'email_verified_at' => now(),
            ]
        );
    }
}

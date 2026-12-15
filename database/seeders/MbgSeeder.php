<?php

namespace Database\Seeders;

use App\Models\MbgDutyLog;
use App\Models\MbgSchedule;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MbgSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = Member::active()->get();
        if ($members->isEmpty()) {
            return;
        }

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $roles = [
            1 => 'Pengambilan & Porsi MBG',
            2 => 'Distribusi Makanan Siswa',
            3 => 'Pengumpulan Wadah & Sampah',
        ];

        $idx = 0;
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

        foreach ($days as $day) {
            for ($slot = 1; $slot <= 3; $slot++) {
                $member = $members[$idx % $members->count()];
                $idx++;

                $sched = MbgSchedule::updateOrCreate(
                    [
                        'day_of_week' => $day,
                        'slot' => $slot,
                    ],
                    [
                        'member_id' => $member->id,
                        'role_name' => $roles[$slot],
                        'notes' => 'Petugas Piket MBG '.$slot,
                    ]
                );

                if ($day === $targetDay) {
                    MbgDutyLog::firstOrCreate(
                        [
                            'mbg_schedule_id' => $sched->id,
                            'date' => $today,
                        ],
                        [
                            'status' => $slot === 1 ? MbgDutyLog::STATUS_COMPLETED : MbgDutyLog::STATUS_PENDING,
                            'completed_at' => $slot === 1 ? Carbon::now()->subMinutes(30) : null,
                            'menu_description' => 'Nasi Putih, Ayam Goreng Lengkuas, Sayur Bayam, Buah Jeruk & Susu UHT',
                            'portions_served' => 50,
                            'notes' => $slot === 1 ? '50 porsi makanan bergizi telah diterima dan siap dibagikan.' : null,
                        ]
                    );
                }
            }
        }
    }
}

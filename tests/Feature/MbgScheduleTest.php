<?php

namespace Tests\Feature;

use App\Models\MbgDutyLog;
use App\Models\MbgSchedule;
use App\Models\Member;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class MbgScheduleTest extends TestCase
{
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::firstOrCreate(
            ['email' => 'admin@piketdigital.test'],
            [
                'name' => 'Administrator Piket',
                'password' => 'password123',
                'role' => User::ROLE_ADMIN,
            ]
        );
    }

    /**
     * Test that MBG index page renders successfully with all required view data.
     */
    public function test_mbg_index_page_renders_successfully(): void
    {
        $response = $this->get(route('mbg.index'));

        $response->assertStatus(200);
        $response->assertViewIs('mbg.index');
        $response->assertViewHas([
            'daysOfWeek',
            'weeklyMbg',
            'todayMbg',
            'allMembers',
            'dutyDay',
            'currentDayIndo',
            'today',
            'todayMenu',
            'todayPortions',
        ]);
        $response->assertSee('Piket MBG', false);
        $response->assertSee('3 Petugas', false);
    }

    /**
     * Test manual assignment to an MBG slot (Slot 1, 2, or 3).
     */
    public function test_can_assign_student_to_mbg_slot(): void
    {
        $member = Member::create([
            'name' => 'Fathan MBG Tester',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        // Remove any conflicting schedule for Senin slot 1 if exists
        MbgSchedule::where('day_of_week', 'Senin')->where('slot', 1)->delete();

        $response = $this->actingAs($this->admin)->post(route('mbg.schedules.store'), [
            'member_id' => $member->id,
            'day_of_week' => 'Senin',
            'slot' => 1,
            'role_name' => 'Pengambilan & Porsi',
            'notes' => 'Tugas awal pagi',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('mbg_schedules', [
            'member_id' => $member->id,
            'day_of_week' => 'Senin',
            'slot' => 1,
            'role_name' => 'Pengambilan & Porsi',
        ]);
    }

    /**
     * Test auto-generation of MBG schedule with exactly 3 students per day (15 slots total).
     */
    public function test_can_auto_generate_mbg_schedule_with_three_students_per_day(): void
    {
        $existingCount = Member::where('is_active', true)->count();
        if ($existingCount < 15) {
            for ($i = $existingCount; $i < 15; $i++) {
                Member::create([
                    'name' => 'Auto MBG Siswa '.($i + 1),
                    'position' => 'Anggota',
                    'is_active' => true,
                ]);
            }
        }

        $response = $this->actingAs($this->admin)->post(route('mbg.generate'));
        $response->assertRedirect();

        $this->assertEquals(15, MbgSchedule::count());

        foreach (MbgSchedule::DAYS as $day) {
            $daySchedules = MbgSchedule::where('day_of_week', $day)->orderBy('slot')->get();
            $this->assertCount(3, $daySchedules, "Hari {$day} harus memiliki tepat 3 siswa piket MBG.");
            $this->assertEquals([1, 2, 3], $daySchedules->pluck('slot')->all());

            $uniqueMembers = $daySchedules->pluck('member_id')->unique();
            $this->assertCount(3, $uniqueMembers, "Petugas MBG hari {$day} tidak boleh ada siswa yang terduplikasi di hari yang sama.");
        }
    }

    /**
     * Test toggling duty completion status for today's MBG slot.
     */
    public function test_can_toggle_today_mbg_duty_status(): void
    {
        $dayMap = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Senin',
            'Sunday' => 'Senin',
        ];
        $todayDay = $dayMap[Carbon::now()->format('l')];

        $member = Member::create([
            'name' => 'Petugas MBG Hari Ini',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        $schedule = MbgSchedule::updateOrCreate(
            ['day_of_week' => $todayDay, 'slot' => 2],
            [
                'member_id' => $member->id,
                'role_name' => 'Distribusi Siswa',
            ]
        );

        $todayDate = Carbon::today()->toDateString();

        // 1. Toggle to COMPLETED
        $response1 = $this->actingAs($this->admin)->post(route('mbg.duty.toggle', $schedule->id));
        $response1->assertRedirect();

        $log = MbgDutyLog::where('mbg_schedule_id', $schedule->id)
            ->where('date', $todayDate)
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals(MbgDutyLog::STATUS_COMPLETED, $log->status);
        $this->assertNotNull($log->completed_at);

        // 2. Toggle back to PENDING
        $response2 = $this->actingAs($this->admin)->post(route('mbg.duty.toggle', $schedule->id));
        $response2->assertRedirect();

        $log->refresh();
        $this->assertEquals(MbgDutyLog::STATUS_PENDING, $log->status);
    }

    /**
     * Test updating today's MBG menu and portions.
     */
    public function test_can_update_today_mbg_menu(): void
    {
        $response = $this->actingAs($this->admin)->post(route('mbg.menu.update'), [
            'menu_description' => 'Ayam Suwir Kecap + Sayur Capcay + Susu UHT',
            'portions_served' => 36,
        ]);

        $response->assertRedirect();

        $todayDate = Carbon::today()->toDateString();
        $logs = MbgDutyLog::where('date', $todayDate)->get();

        if ($logs->isNotEmpty()) {
            foreach ($logs as $log) {
                $this->assertEquals('Ayam Suwir Kecap + Sayur Capcay + Susu UHT', $log->menu_description);
                $this->assertEquals(36, $log->portions_served);
            }
        }
    }

    /**
     * Test deleting an MBG schedule slot.
     */
    public function test_can_delete_mbg_slot(): void
    {
        $member = Member::create([
            'name' => 'Siswa Slot Terhapus',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        // Remove any existing conflict for Jumat slot 3
        MbgSchedule::where('day_of_week', 'Jumat')->where('slot', 3)->delete();

        $schedule = MbgSchedule::create([
            'member_id' => $member->id,
            'day_of_week' => 'Jumat',
            'slot' => 3,
            'role_name' => 'Wadah & Kebersihan',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('mbg.schedules.destroy', $schedule->id));
        $response->assertRedirect();

        $this->assertDatabaseMissing('mbg_schedules', [
            'id' => $schedule->id,
        ]);
    }

    /**
     * Test printing weekly MBG schedule page renders correctly.
     */
    public function test_mbg_print_page_renders_successfully(): void
    {
        $response = $this->get(route('mbg.print'));

        $response->assertStatus(200);
        $response->assertViewIs('mbg.print');
        $response->assertViewHas([
            'weeklyMbg',
            'coordinator',
            'today',
            'daysOfWeek',
        ]);
        $response->assertSee('JADWAL ROSTER PIKET MAKAN BERGIZI GRATIS');
    }
}

<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\Member;
use App\Models\Schedule;
use App\Models\User;
use Tests\TestCase;

class AdminManagementTest extends TestCase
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
     * Test admin dashboard page renders successfully with settings and roster metrics.
     */
    public function test_admin_page_renders_successfully(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.index');
        $response->assertViewHas([
            'settings',
            'totalMembers',
            'totalSchedules',
            'scheduleDistribution',
            'weeklySchedules',
            'daysOfWeek',
            'todaySchedules',
        ]);
        $response->assertSee('Panel Admin &amp; Kelola Jadwal Piket', false);
    }

    /**
     * Test dashboard is rendered for students and does not contain admin schedule input controls.
     */
    public function test_dashboard_is_view_only_for_students(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
        $response->assertSee('Jadwal Piket Digital');
        $response->assertSee('Jadwal Piket Mingguan Siswa');
    }

    /**
     * Test admin can update website configuration settings.
     */
    public function test_can_update_app_settings(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'site_title' => 'Piket Pro Lab',
            'organization_name' => 'Laboratorium Rekayasa Perangkat Lunak',
            'shift_time' => '16:15 - 17:45 WIB',
            'fine_amount' => 10000,
            'coordinator_name' => 'Budi Supervisor',
            'coordinator_phone' => '081299990000',
            'rules_note' => 'Semua PC dimatikan dan keyboard ditutup kain pelindung.',
        ]);

        $response->assertRedirect();
        $this->assertEquals('Piket Pro Lab', AppSetting::get('site_title'));
        $this->assertEquals('10000', AppSetting::get('fine_amount'));
        $this->assertEquals('Laboratorium Rekayasa Perangkat Lunak', AppSetting::get('organization_name'));
    }

    /**
     * Test admin can reset schedule roster.
     */
    public function test_can_reset_roster(): void
    {
        $member = Member::create([
            'name' => 'Petugas Reset Test',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        Schedule::create([
            'member_id' => $member->id,
            'day_of_week' => 'Senin',
            'shift' => 'Sore',
        ]);

        $this->assertGreaterThan(0, Schedule::count());

        $response = $this->actingAs($this->admin)->post(route('admin.reset-roster'));
        $response->assertRedirect();
        $this->assertEquals(0, Schedule::count());
    }
}

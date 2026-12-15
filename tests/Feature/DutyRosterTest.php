<?php

namespace Tests\Feature;

use App\Models\DutyLog;
use App\Models\Member;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DutyRosterTest extends TestCase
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
     * Test that dashboard returns HTTP 200 with required view data.
     */
    public function test_dashboard_renders_successfully(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
        $response->assertViewHas([
            'greeting',
            'todaySchedules',
            'totalMembers',
            'activeMembers',
            'todayCompletionRate',
        ]);
    }

    /**
     * Test member creation and validation.
     */
    public function test_can_create_member(): void
    {
        $response = $this->actingAs($this->admin)->post(route('members.store'), [
            'name' => 'Kurniawan Dwi',
            'position' => 'Anggota',
            'phone_number' => '081299887766',
            'is_active' => true,
        ]);

        $response->assertRedirect(route('members.index'));
        $this->assertDatabaseHas('members', [
            'name' => 'Kurniawan Dwi',
            'position' => 'Anggota',
        ]);
    }

    /**
     * Test member status toggle.
     */
    public function test_can_toggle_member_status(): void
    {
        $member = Member::create([
            'name' => 'Tester Toggle',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('members.toggle-status', $member->id));

        $response->assertRedirect();
        $this->assertFalse($member->fresh()->is_active);
    }

    /**
     * Test duty log toggle completion status.
     */
    public function test_can_toggle_duty_log_status(): void
    {
        $member = Member::create([
            'name' => 'Petugas Test',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        $schedule = Schedule::create([
            'member_id' => $member->id,
            'day_of_week' => 'Senin',
            'shift' => 'Sore',
        ]);

        // First toggle: completes the duty
        $response = $this->actingAs($this->admin)->post(route('duty-logs.toggle', $schedule->id));
        $response->assertRedirect();

        $log = DutyLog::where('schedule_id', $schedule->id)->latest()->first();
        $this->assertNotNull($log);
        $this->assertEquals(DutyLog::STATUS_COMPLETED, $log->status);

        // Second toggle: reverts to pending
        $response = $this->actingAs($this->admin)->post(route('duty-logs.toggle', $schedule->id));
        $this->assertEquals(DutyLog::STATUS_PENDING, $log->fresh()->status);
    }

    /**
     * Test completing duty with photo proof and timestamp verification.
     */
    public function test_can_complete_duty_with_photo_proof_and_timestamp(): void
    {
        Storage::fake('public');

        $member = Member::create([
            'name' => 'Petugas Dokumentasi',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        $schedule = Schedule::create([
            'member_id' => $member->id,
            'day_of_week' => 'Senin',
            'shift' => 'Sore',
        ]);

        $fakePhoto = UploadedFile::fake()->image('bukti_ruangan_bersih.jpg');

        $response = $this->actingAs($this->admin)->post(route('duty-logs.toggle', $schedule->id), [
            'proof_image' => $fakePhoto,
            'notes' => 'Ruangan kelas 10A sudah disapu, dipel, dan AC dimatikan.',
        ]);

        $response->assertRedirect();

        $log = DutyLog::where('schedule_id', $schedule->id)->latest()->first();
        $this->assertNotNull($log);
        $this->assertEquals(DutyLog::STATUS_COMPLETED, $log->status);
        $this->assertNotNull($log->completed_at);
        $this->assertNotNull($log->proof_image);
        $this->assertStringContainsString('Ruangan kelas 10A', $log->notes);

        Storage::disk('public')->assertExists($log->proof_image);
    }

    /**
     * Test auto-generate schedules.
     */
    public function test_can_auto_generate_schedules(): void
    {
        $response = $this->actingAs($this->admin)->post(route('schedules.generate'), [
            'days_count' => 5,
            'overwrite' => 1,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertGreaterThan(0, Schedule::count());
        $this->assertDatabaseMissing('schedules', ['day_of_week' => 'Sabtu']);
        $this->assertDatabaseMissing('schedules', ['shift' => 'Pagi']);
        $this->assertEquals(0, Schedule::where('shift', '!=', 'Sore')->count());
    }

    /**
     * Test assigning member to schedule defaults to shift Sore.
     */
    public function test_can_assign_schedule_with_sore_shift(): void
    {
        $member = Member::create([
            'name' => 'Petugas Sore Baru',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->post(route('schedules.store'), [
            'member_id' => $member->id,
            'day_of_week' => 'Rabu',
            'shift' => 'Sore',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('schedules', [
            'member_id' => $member->id,
            'day_of_week' => 'Rabu',
            'shift' => 'Sore',
        ]);
    }

    /**
     * Test print roster view.
     */
    public function test_print_roster_renders_successfully(): void
    {
        $response = $this->get(route('schedules.print'));

        $response->assertStatus(200);
        $response->assertViewIs('schedules.print');
        $response->assertSee('JADWAL PIKET KEBERSIHAN');
    }
}

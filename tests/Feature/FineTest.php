<?php

namespace Tests\Feature;

use App\Models\DutyLog;
use App\Models\Fine;
use App\Models\Member;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class FineTest extends TestCase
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
     * Test that fines index page renders successfully with data.
     */
    public function test_fines_page_renders_successfully(): void
    {
        $response = $this->get(route('fines.index'));

        $response->assertStatus(200);
        $response->assertViewIs('fines.index');
        $response->assertViewHas([
            'fines',
            'totalFinesCount',
            'unpaidFinesCount',
            'paidFinesCount',
            'totalUnpaidAmount',
            'totalPaidAmount',
        ]);
    }

    /**
     * Test recording manual fine.
     */
    public function test_can_record_manual_fine(): void
    {
        $member = Member::create([
            'name' => 'Budi Terlambat',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->post(route('fines.store'), [
            'member_id' => $member->id,
            'amount' => 5000,
            'reason' => 'Terlambat piket pagi 30 menit',
            'fine_date' => Carbon::today()->toDateString(),
            'status' => Fine::STATUS_UNPAID,
            'notes' => 'Teguran pertama',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('fines', [
            'member_id' => $member->id,
            'amount' => 5000,
            'reason' => 'Terlambat piket pagi 30 menit',
            'status' => Fine::STATUS_UNPAID,
        ]);
    }

    /**
     * Test toggling fine payment status (unpaid to paid and back).
     */
    public function test_can_toggle_fine_payment_status(): void
    {
        $member = Member::create([
            'name' => 'Siti Denda',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        $fine = Fine::create([
            'member_id' => $member->id,
            'amount' => 5000,
            'reason' => 'Tidak hadir piket',
            'fine_date' => Carbon::today(),
            'status' => Fine::STATUS_UNPAID,
        ]);

        // Toggle to paid
        $response = $this->actingAs($this->admin)->patch(route('fines.toggle-pay', $fine->id), [
            'payment_note' => 'Dibayar tunai ke bendahara.',
        ]);

        $response->assertRedirect();
        $fine->refresh();
        $this->assertEquals(Fine::STATUS_PAID, $fine->status);
        $this->assertNotNull($fine->paid_at);
        $this->assertEquals('Dibayar tunai ke bendahara.', $fine->payment_note);

        // Toggle back to unpaid
        $response = $this->actingAs($this->admin)->patch(route('fines.toggle-pay', $fine->id));
        $response->assertRedirect();
        $fine->refresh();
        $this->assertEquals(Fine::STATUS_UNPAID, $fine->status);
        $this->assertNull($fine->paid_at);
    }

    /**
     * Test updating and deleting a fine.
     */
    public function test_can_update_and_delete_fine(): void
    {
        $member = Member::create([
            'name' => 'Ahmad Edit',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        $fine = Fine::create([
            'member_id' => $member->id,
            'amount' => 5000,
            'reason' => 'Alasan lama',
            'fine_date' => Carbon::today(),
            'status' => Fine::STATUS_UNPAID,
        ]);

        // Update
        $this->actingAs($this->admin)->put(route('fines.update', $fine->id), [
            'member_id' => $member->id,
            'amount' => 10000,
            'reason' => 'Alasan baru yang diperbarui',
            'fine_date' => Carbon::today()->toDateString(),
            'status' => Fine::STATUS_UNPAID,
        ]);

        $this->assertDatabaseHas('fines', [
            'id' => $fine->id,
            'amount' => 10000,
            'reason' => 'Alasan baru yang diperbarui',
        ]);

        // Delete
        $this->actingAs($this->admin)->delete(route('fines.destroy', $fine->id));
        $this->assertDatabaseMissing('fines', ['id' => $fine->id]);
    }

    /**
     * Test marking duty as skipped generates a fine automatically.
     */
    public function test_marking_duty_as_skipped_generates_fine_automatically(): void
    {
        $member = Member::create([
            'name' => 'Petugas Bolos',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        $schedule = Schedule::create([
            'member_id' => $member->id,
            'day_of_week' => 'Senin',
            'shift' => 'Sore',
        ]);

        $response = $this->actingAs($this->admin)->post(route('duty-logs.toggle', $schedule->id), [
            'action' => 'skip',
            'fine_amount' => 5000,
            'notes' => 'Tidak hadir piket tanpa alasan jelas',
        ]);

        $response->assertRedirect();

        $log = DutyLog::where('schedule_id', $schedule->id)->latest()->first();
        $this->assertNotNull($log);
        $this->assertEquals(DutyLog::STATUS_SKIPPED, $log->status);

        $this->assertDatabaseHas('fines', [
            'member_id' => $member->id,
            'duty_log_id' => $log->id,
            'amount' => 5000,
            'status' => Fine::STATUS_UNPAID,
        ]);
    }

    /**
     * Test reverting skipped duty removes unpaid fine automatically.
     */
    public function test_reverting_skipped_duty_removes_unpaid_fine(): void
    {
        $member = Member::create([
            'name' => 'Petugas Revert',
            'position' => 'Anggota',
            'is_active' => true,
        ]);

        $schedule = Schedule::create([
            'member_id' => $member->id,
            'day_of_week' => 'Senin',
            'shift' => 'Sore',
        ]);

        // First skip
        $this->actingAs($this->admin)->post(route('duty-logs.toggle', $schedule->id), [
            'action' => 'skip',
            'fine_amount' => 5000,
        ]);

        $this->assertDatabaseHas('fines', [
            'member_id' => $member->id,
            'status' => Fine::STATUS_UNPAID,
        ]);

        // Revert
        $response = $this->actingAs($this->admin)->post(route('duty-logs.toggle', $schedule->id), [
            'action' => 'revert',
        ]);

        $response->assertRedirect();
        $log = DutyLog::where('schedule_id', $schedule->id)->latest()->first();
        $this->assertEquals(DutyLog::STATUS_PENDING, $log->status);

        // Fine should be deleted
        $this->assertDatabaseMissing('fines', [
            'member_id' => $member->id,
        ]);
    }

    /**
     * Test print fine report renders successfully.
     */
    public function test_fine_print_report_renders_successfully(): void
    {
        $response = $this->get(route('fines.print'));

        $response->assertStatus(200);
        $response->assertViewIs('fines.print');
        $response->assertSee('REKAPITULASI DENDA UANG PIKET', false);
    }
}

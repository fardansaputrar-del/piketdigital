<?php

namespace App\Http\Controllers;

use App\Models\DutyLog;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DutyLogController extends Controller
{
    /**
     * Toggle completion status of today's duty for a schedule.
     */
    public function toggle(Request $request, Schedule $schedule): JsonResponse|RedirectResponse
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
            'proof_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'action' => ['nullable', 'string', 'in:revert,complete'],
        ]);

        $today = Carbon::today();
        $dutyLog = DutyLog::firstOrCreate(
            [
                'schedule_id' => $schedule->id,
                'date' => $today->toDateString(),
            ],
            [
                'status' => DutyLog::STATUS_PENDING,
            ]
        );

        $wantsRevert = $request->input('action') === 'revert' || ($dutyLog->status === DutyLog::STATUS_COMPLETED && ! $request->hasFile('proof_image') && ! $request->filled('notes'));

        if ($wantsRevert && $dutyLog->status === DutyLog::STATUS_COMPLETED) {
            $dutyLog->markPending();
            $message = 'Status piket '.$schedule->member->name.' diubah menjadi Belum Piket.';
            $newStatus = DutyLog::STATUS_PENDING;
        } else {
            $proofPath = null;
            if ($request->hasFile('proof_image')) {
                $proofPath = $request->file('proof_image')->store('proofs', 'public');
            }

            $notes = $request->input('notes');
            $dutyLog->markCompleted($notes, $proofPath);

            $timeString = $dutyLog->completed_at ? $dutyLog->completed_at->format('H:i:s').' WIB' : '';
            if ($proofPath) {
                $message = 'Bukti foto piket '.$schedule->member->name.' berhasil dikirim pada pukul '.$timeString.'!';
            } else {
                $message = 'Hebat! '.$schedule->member->name.' telah menyelesaikan tugas piket pada pukul '.$timeString.'.';
            }
            $newStatus = DutyLog::STATUS_COMPLETED;
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $newStatus,
                'completed_at' => $dutyLog->completed_at ? $dutyLog->completed_at->format('H:i:s') : null,
                'formatted_completed_at' => $dutyLog->formatted_completed_at,
                'proof_image_url' => $dutyLog->proof_image_url,
                'duty_log_id' => $dutyLog->id,
            ]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => $message,
        ]);
    }

    /**
     * Mark all duties for today as completed.
     */
    public function bulkComplete(Request $request): RedirectResponse
    {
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
        $dutyDay = $currentDayIndo === 'Minggu' ? 'Senin' : $currentDayIndo;

        $schedules = Schedule::where('day_of_week', $dutyDay)->get();

        foreach ($schedules as $schedule) {
            $dutyLog = DutyLog::firstOrCreate(
                [
                    'schedule_id' => $schedule->id,
                    'date' => $today->toDateString(),
                ],
                [
                    'status' => DutyLog::STATUS_PENDING,
                ]
            );

            if ($dutyLog->status !== DutyLog::STATUS_COMPLETED) {
                $dutyLog->markCompleted('Ditandai selesai secara massal.');
            }
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Semua petugas piket hari ini telah berhasil ditandai selesai!',
        ]);
    }
}

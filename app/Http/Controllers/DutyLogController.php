<?php

namespace App\Http\Controllers;

use App\Models\DutyLog;
use App\Models\Fine;
use App\Models\Schedule;
use App\Support\ImageUpload;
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
            'action' => ['nullable', 'string', 'in:revert,complete,skip'],
            'fine_amount' => ['nullable', 'integer', 'min:0'],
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

        $action = $request->input('action');
        $isToggleBackFromCompleted = $dutyLog->status === DutyLog::STATUS_COMPLETED && ! $request->hasFile('proof_image') && ! $request->filled('notes') && ! $action;
        $isToggleBackFromSkipped = $dutyLog->status === DutyLog::STATUS_SKIPPED && ! $action;
        $wantsRevert = $action === 'revert' || $isToggleBackFromCompleted || $isToggleBackFromSkipped;
        $wantsSkip = $action === 'skip';

        if ($wantsSkip) {
            $notes = $request->input('notes') ?: 'Tidak hadir piket';
            $dutyLog->markSkipped($notes);

            $amount = (int) $request->input('fine_amount', Fine::DEFAULT_AMOUNT);
            $reason = $request->input('notes') ?: 'Tidak hadir piket '.$schedule->day_of_week.' (Shift '.$schedule->shift.')';

            $fine = Fine::updateOrCreate(
                [
                    'duty_log_id' => $dutyLog->id,
                ],
                [
                    'member_id' => $schedule->member_id,
                    'amount' => $amount,
                    'reason' => $reason,
                    'fine_date' => $today,
                    'status' => Fine::STATUS_UNPAID,
                ]
            );

            $message = 'Status '.$schedule->member->name.' ditandai Tidak Piket & dikenakan denda '.$fine->formatted_amount.'.';
            $newStatus = DutyLog::STATUS_SKIPPED;
        } elseif ($wantsRevert) {
            // If there's an unpaid fine attached to this duty log, remove it upon revert
            if ($dutyLog->fine && $dutyLog->fine->status === Fine::STATUS_UNPAID) {
                $dutyLog->fine->delete();
            }

            $dutyLog->markPending();
            $message = 'Status piket '.$schedule->member->name.' diubah menjadi Belum Piket.';
            $newStatus = DutyLog::STATUS_PENDING;
        } else {
            // If there was an unpaid fine, delete it since the duty is now completed
            if ($dutyLog->fine && $dutyLog->fine->status === Fine::STATUS_UNPAID) {
                $dutyLog->fine->delete();
            }

            $proofPath = null;
            if ($request->hasFile('proof_image')) {
                $proofPath = ImageUpload::store($request->file('proof_image'), 'proofs');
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

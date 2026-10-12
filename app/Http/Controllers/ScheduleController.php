<?php

namespace App\Http\Controllers;

use App\Models\DutyLog;
use App\Models\Member;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    /**
     * Store a newly created schedule assignment in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'day_of_week' => ['required', Rule::in(Schedule::DAYS)],
            'shift' => ['required', Rule::in(Schedule::SHIFTS)],
        ]);

        $exists = Schedule::where('member_id', $validated['member_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where('shift', $validated['shift'])
            ->exists();

        if ($exists) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Anggota sudah terdaftar pada jadwal hari dan shift tersebut.',
            ]);
        }

        $schedule = Schedule::create($validated);
        $member = Member::find($validated['member_id']);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Berhasil menambahkan '.$member->name.' ke jadwal hari '.$validated['day_of_week'].'.',
        ]);
    }

    /**
     * Update the specified schedule assignment (e.g. quick move).
     */
    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'day_of_week' => ['required', Rule::in(Schedule::DAYS)],
            'shift' => ['required', Rule::in(Schedule::SHIFTS)],
        ]);

        $exists = Schedule::where('member_id', $schedule->member_id)
            ->where('day_of_week', $validated['day_of_week'])
            ->where('shift', $validated['shift'])
            ->where('id', '!=', $schedule->id)
            ->exists();

        if ($exists) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Anggota sudah memiliki jadwal di hari dan shift tersebut.',
            ]);
        }

        $schedule->update($validated);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Jadwal '.$schedule->member->name.' berhasil diperbarui ke hari '.$validated['day_of_week'].' ('.$validated['shift'].').',
        ]);
    }

    /**
     * Remove the specified schedule assignment.
     */
    public function destroy(Schedule $schedule): RedirectResponse
    {
        $memberName = $schedule->member->name;
        $day = $schedule->day_of_week;
        $schedule->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Jadwal '.$memberName.' pada hari '.$day.' berhasil dihapus.',
        ]);
    }

    /**
     * Auto-generate balanced and randomized duty roster for all active members.
     */
    public function generate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'days_count' => ['nullable', 'integer', 'in:5'],
            'overwrite' => ['nullable', 'boolean'],
        ]);

        $daysCount = 5;
        $overwrite = $request->boolean('overwrite', true);

        $members = Member::active()->get();

        if ($members->isEmpty()) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Tidak ada anggota aktif untuk diacak ke dalam jadwal.',
            ]);
        }

        $assignedCount = 0;

        DB::transaction(function () use ($overwrite, $members, &$assignedCount) {
            if ($overwrite) {
                DutyLog::query()->delete();
                Schedule::query()->delete();
            }

            // Selected days (Senin - Jumat)
            $selectedDays = Schedule::DAYS;

            // Shuffle members to ensure fair and randomized distribution
            $shuffledMembers = $members->shuffle()->values();

            foreach ($shuffledMembers as $index => $member) {
                $day = $selectedDays[$index % count($selectedDays)];

                // Assign shift: default Pagi, unless multiple members on same day
                $existingOnDay = Schedule::where('day_of_week', $day)->count();
                $shift = ($existingOnDay >= 2) ? 'Sore' : 'Pagi';

                Schedule::create([
                    'member_id' => $member->id,
                    'day_of_week' => $day,
                    'shift' => $shift,
                ]);

                $assignedCount++;
            }
        });

        return redirect()->route('dashboard')->with('toast', [
            'type' => 'success',
            'message' => "Jadwal berhasil diacak dan didistribusikan secara adil untuk {$assignedCount} anggota ke 5 hari kerja (Senin - Jumat)!",
        ]);
    }

    /**
     * Display printable weekly duty roster.
     */
    public function print(): View
    {
        $weeklySchedules = [];
        foreach (Schedule::DAYS as $day) {
            $weeklySchedules[$day] = Schedule::with('member')
                ->where('day_of_week', $day)
                ->orderBy('shift', 'asc')
                ->get();
        }

        $coordinator = Member::where('position', 'like', '%Koordinator%')
            ->orWhere('position', 'like', '%Ketua%')
            ->first() ?? Member::first();

        $today = Carbon::today();

        return view('schedules.print', compact('weeklySchedules', 'coordinator', 'today'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\MbgDutyLog;
use App\Models\MbgSchedule;
use App\Models\Member;
use App\Models\Schedule;
use App\Support\ImageUpload;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MbgScheduleController extends Controller
{
    private const DAYS_MAP = [
        Carbon::MONDAY => 'Senin',
        Carbon::TUESDAY => 'Selasa',
        Carbon::WEDNESDAY => 'Rabu',
        Carbon::THURSDAY => 'Kamis',
        Carbon::FRIDAY => 'Jumat',
        Carbon::SATURDAY => 'Sabtu',
        Carbon::SUNDAY => 'Minggu',
    ];

    /**
     * Display the MBG schedule management page.
     */
    public function index(Request $request): View
    {
        $today = Carbon::today();
        $currentDayIndo = self::DAYS_MAP[$today->dayOfWeek] ?? 'Senin';
        $dutyDay = in_array($currentDayIndo, ['Sabtu', 'Minggu'], true) ? 'Senin' : $currentDayIndo;

        $weeklyMbg = [];
        foreach (Schedule::DAYS as $day) {
            $weeklyMbg[$day] = MbgSchedule::with('member')
                ->where('day_of_week', $day)
                ->ordered()
                ->get();
        }

        $todayMbg = MbgSchedule::with(['member', 'todayDutyLog'])
            ->where('day_of_week', $dutyDay)
            ->ordered()
            ->get();

        foreach ($todayMbg as $sched) {
            if (! $sched->todayDutyLog) {
                $sched->setRelation('todayDutyLog', MbgDutyLog::firstOrCreate(
                    [
                        'mbg_schedule_id' => $sched->id,
                        'date' => $today->toDateString(),
                    ],
                    [
                        'status' => MbgDutyLog::STATUS_PENDING,
                        'portions_served' => 50,
                    ]
                ));
            }
        }

        $allMembers = Member::active()->orderBy('name')->get();
        $todayMenu = $todayMbg->first()?->todayDutyLog?->menu_description
            ?? 'Menu Bergizi Seimbang: Nasi, Lauk Utama, Sayur Segar, Buah & Susu';
        $todayPortions = $todayMbg->first()?->todayDutyLog?->portions_served ?? 50;

        $daysOfWeek = Schedule::DAYS;

        return view('mbg.index', compact(
            'weeklyMbg',
            'todayMbg',
            'allMembers',
            'dutyDay',
            'currentDayIndo',
            'today',
            'todayMenu',
            'todayPortions',
            'daysOfWeek'
        ));
    }

    /**
     * Store or assign an MBG officer slot (1, 2, or 3).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'day_of_week' => ['required', Rule::in(Schedule::DAYS)],
            'slot' => ['required', 'integer', 'between:1,3'],
            'role_name' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $defaultRoles = MbgSchedule::ROLES;
        $validated['role_name'] = $validated['role_name'] ?: ($defaultRoles[$validated['slot']] ?? 'Petugas MBG');

        // Check if member is already assigned on this day in another slot
        $alreadyAssigned = MbgSchedule::where('day_of_week', $validated['day_of_week'])
            ->where('member_id', $validated['member_id'])
            ->where('slot', '!=', $validated['slot'])
            ->first();

        if ($alreadyAssigned) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Anggota tersebut sudah ditugaskan pada hari '.$validated['day_of_week'].' di Slot '.$alreadyAssigned->slot.'.',
            ]);
        }

        // Update or create slot
        $mbg = MbgSchedule::updateOrCreate(
            [
                'day_of_week' => $validated['day_of_week'],
                'slot' => $validated['slot'],
            ],
            [
                'member_id' => $validated['member_id'],
                'role_name' => $validated['role_name'],
                'notes' => $validated['notes'] ?? null,
            ]
        );

        $member = Member::find($validated['member_id']);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Berhasil menugaskan '.$member->name.' sebagai Petugas MBG (Slot '.$validated['slot'].') pada hari '.$validated['day_of_week'].'.',
        ]);
    }

    /**
     * Remove an MBG officer assignment.
     */
    public function destroy(MbgSchedule $mbgSchedule): RedirectResponse
    {
        $name = $mbgSchedule->member->name;
        $day = $mbgSchedule->day_of_week;
        $slot = $mbgSchedule->slot;

        $mbgSchedule->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Petugas MBG Slot '.$slot.' ('.$name.') hari '.$day.' berhasil dihapus.',
        ]);
    }

    /**
     * Auto-generate balanced 3 MBG officers per day (15 slots total).
     */
    public function generate(Request $request): RedirectResponse
    {
        $overwrite = $request->boolean('overwrite', true);
        $members = Member::active()->get();

        if ($members->count() < 3) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Dibutuhkan minimal 3 anggota aktif untuk mengacak jadwal MBG.',
            ]);
        }

        $roles = MbgSchedule::ROLES;
        $days = Schedule::DAYS;
        $shuffled = $members->shuffle()->values();
        $assignedCount = 0;

        DB::transaction(function () use ($days, $shuffled, $roles, $overwrite, &$assignedCount) {
            if ($overwrite) {
                MbgDutyLog::query()->delete();
                MbgSchedule::query()->delete();
            }

            $idx = 0;
            foreach ($days as $day) {
                for ($slot = 1; $slot <= 3; $slot++) {
                    $member = $shuffled[$idx % $shuffled->count()];
                    $idx++;

                    MbgSchedule::updateOrCreate(
                        [
                            'day_of_week' => $day,
                            'slot' => $slot,
                        ],
                        [
                            'member_id' => $member->id,
                            'role_name' => $roles[$slot] ?? 'Petugas MBG',
                            'notes' => 'Petugas Piket MBG '.$slot,
                        ]
                    );

                    $assignedCount++;
                }
            }
        });

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Jadwal Piket MBG 3 orang per hari (total {$assignedCount} slot tugas) berhasil diacak secara merata!",
        ]);
    }

    /**
     * Toggle duty log status for today's MBG duty.
     */
    public function toggleDuty(Request $request, MbgSchedule $mbgSchedule): RedirectResponse
    {
        $today = Carbon::today();

        $log = MbgDutyLog::firstOrCreate(
            [
                'mbg_schedule_id' => $mbgSchedule->id,
                'date' => $today->toDateString(),
            ],
            [
                'status' => MbgDutyLog::STATUS_PENDING,
                'portions_served' => 50,
            ]
        );

        if ($log->status === MbgDutyLog::STATUS_COMPLETED) {
            $log->update([
                'status' => MbgDutyLog::STATUS_PENDING,
                'completed_at' => null,
            ]);

            return back()->with('toast', [
                'type' => 'info',
                'message' => 'Status piket MBG '.$mbgSchedule->member->name.' diubah kembali menjadi Belum Selesai.',
            ]);
        }

        // If completed
        $notes = $request->input('notes', 'Tugas piket MBG telah selesai dilaksanakan.');
        $proofPath = null;

        if ($request->hasFile('proof_image')) {
            $request->validate([
                'proof_image' => ['image', 'max:5120'], // max 5MB
            ]);
            $proofPath = ImageUpload::store($request->file('proof_image'), 'mbg_proofs');
        }

        $log->update([
            'status' => MbgDutyLog::STATUS_COMPLETED,
            'completed_at' => Carbon::now(),
            'notes' => $notes,
            'proof_image' => $proofPath ?? $log->proof_image,
        ]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Tugas piket MBG '.$mbgSchedule->member->name.' ('.$mbgSchedule->role_name.') berhasil ditandai selesai!',
        ]);
    }

    /**
     * Update menu & portions for today's MBG.
     */
    public function updateTodayMenu(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'menu_description' => ['required', 'string', 'max:255'],
            'portions_served' => ['required', 'integer', 'min:1'],
        ]);

        $today = Carbon::today();
        $daysMap = self::DAYS_MAP;
        $currentDayIndo = $daysMap[$today->dayOfWeek] ?? 'Senin';
        $dutyDay = in_array($currentDayIndo, ['Sabtu', 'Minggu'], true) ? 'Senin' : $currentDayIndo;

        $todaySchedules = MbgSchedule::where('day_of_week', $dutyDay)->get();

        foreach ($todaySchedules as $sched) {
            MbgDutyLog::updateOrCreate(
                [
                    'mbg_schedule_id' => $sched->id,
                    'date' => $today->toDateString(),
                ],
                [
                    'menu_description' => $validated['menu_description'],
                    'portions_served' => $validated['portions_served'],
                ]
            );
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Data menu & porsi Makan Bergizi Gratis (MBG) hari ini berhasil diperbarui!',
        ]);
    }

    /**
     * Printable weekly roster for 3-member MBG.
     */
    public function print(): View
    {
        $weeklyMbg = [];
        foreach (Schedule::DAYS as $day) {
            $weeklyMbg[$day] = MbgSchedule::with('member')
                ->where('day_of_week', $day)
                ->ordered()
                ->get();
        }

        $coordinator = Member::where('position', 'like', '%Koordinator%')
            ->orWhere('position', 'like', '%Ketua%')
            ->first() ?? Member::first();

        $today = Carbon::today();
        $daysOfWeek = Schedule::DAYS;

        return view('mbg.print', compact('weeklyMbg', 'coordinator', 'today', 'daysOfWeek'));
    }
}

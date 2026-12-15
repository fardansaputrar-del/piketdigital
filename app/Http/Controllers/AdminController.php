<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\DutyLog;
use App\Models\Fine;
use App\Models\MbgSchedule;
use App\Models\Member;
use App\Models\Schedule;
use App\Support\ImageUpload;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Map English day of week to Indonesian.
     */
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
     * Display the admin control panel dashboard.
     */
    public function index(Request $request): View
    {
        $settings = AppSetting::allSettings();

        // System Overview Statistics
        $totalMembers = Member::count();
        $activeMembers = Member::active()->count();
        $totalSchedules = Schedule::count();
        $totalDutyLogs = DutyLog::count();
        $completedLogsCount = DutyLog::where('status', DutyLog::STATUS_COMPLETED)->count();
        $skippedLogsCount = DutyLog::where('status', DutyLog::STATUS_SKIPPED)->count();

        // Finance Statistics
        $totalFinesCount = Fine::count();
        $totalUnpaidFines = (int) Fine::unpaid()->sum('amount');
        $totalPaidFines = (int) Fine::paid()->sum('amount');
        $unpaidFinesCount = Fine::unpaid()->count();

        // Schedule distribution per day
        $scheduleDistribution = [];
        foreach (Schedule::DAYS as $day) {
            $scheduleDistribution[$day] = Schedule::where('day_of_week', $day)->count();
        }

        // Weekly schedule roster for admin management
        $daysOfWeek = Schedule::DAYS;
        $weeklySchedules = [];
        foreach ($daysOfWeek as $day) {
            $weeklySchedules[$day] = Schedule::with('member')
                ->where('day_of_week', $day)
                ->orderBy('shift', 'asc')
                ->get();
        }

        // Today's schedule preview & verification in admin
        $today = Carbon::today();
        $currentDayIndo = self::DAYS_MAP[$today->dayOfWeek] ?? 'Senin';
        $dutyDay = in_array($currentDayIndo, ['Sabtu', 'Minggu'], true) ? 'Senin' : $currentDayIndo;

        $todaySchedules = Schedule::with(['member', 'todayDutyLog.fine'])
            ->where('day_of_week', $dutyDay)
            ->whereHas('member', function ($q) {
                $q->where('is_active', true);
            })
            ->orderBy('shift', 'asc')
            ->get();

        $allMembers = Member::active()->orderBy('name')->get();

        // Weekly and Today MBG Schedules for Admin Management
        $weeklyMbgSchedules = [];
        foreach ($daysOfWeek as $day) {
            $weeklyMbgSchedules[$day] = MbgSchedule::with('member')
                ->where('day_of_week', $day)
                ->ordered()
                ->get();
        }

        $todayMbgSchedules = MbgSchedule::with(['member', 'todayDutyLog'])
            ->where('day_of_week', $dutyDay)
            ->ordered()
            ->get();

        $danaQrUrl = AppSetting::getDanaQrUrl();

        return view('admin.index', compact(
            'settings',
            'danaQrUrl',
            'totalMembers',
            'activeMembers',
            'totalSchedules',
            'totalDutyLogs',
            'completedLogsCount',
            'skippedLogsCount',
            'totalFinesCount',
            'totalUnpaidFines',
            'totalPaidFines',
            'unpaidFinesCount',
            'scheduleDistribution',
            'allMembers',
            'daysOfWeek',
            'weeklySchedules',
            'todaySchedules',
            'dutyDay',
            'currentDayIndo',
            'weeklyMbgSchedules',
            'todayMbgSchedules'
        ));
    }

    /**
     * Update website and duty roster configuration settings.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_title' => ['required', 'string', 'max:100'],
            'organization_name' => ['required', 'string', 'max:150'],
            'shift_time' => ['required', 'string', 'max:100'],
            'fine_amount' => ['required', 'integer', 'min:0'],
            'coordinator_name' => ['nullable', 'string', 'max:100'],
            'coordinator_phone' => ['nullable', 'string', 'max:30'],
            'rules_note' => ['nullable', 'string'],
            'dana_number' => ['nullable', 'string', 'max:30'],
            'dana_account_name' => ['nullable', 'string', 'max:100'],
            'dana_note' => ['nullable', 'string', 'max:500'],
            'dana_qr_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('dana_qr_image')) {
            $oldImage = AppSetting::get('dana_qr_image');
            ImageUpload::delete($oldImage);
            $path = ImageUpload::store($request->file('dana_qr_image'), 'settings');
            AppSetting::set('dana_qr_image', $path);
        } elseif ($request->boolean('remove_dana_qr')) {
            $oldImage = AppSetting::get('dana_qr_image');
            ImageUpload::delete($oldImage);
            AppSetting::set('dana_qr_image', '');
        }

        unset($validated['dana_qr_image']);
        foreach ($validated as $key => $value) {
            AppSetting::set($key, (string) $value);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Pengaturan web dan data pembayaran DANA berhasil diperbarui!',
        ]);
    }

    /**
     * Reset/wipe all current schedule assignments.
     */
    public function resetRoster(Request $request): RedirectResponse
    {
        Schedule::query()->delete();

        return back()->with('toast', [
            'type' => 'warning',
            'message' => 'Seluruh penugasan jadwal piket telah direset. Silakan buat atau acak jadwal baru.',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\DutyLog;
use App\Models\Fine;
use App\Models\MbgDutyLog;
use App\Models\MbgSchedule;
use App\Models\Member;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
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
     * Map Indonesian month names.
     */
    private const MONTHS_MAP = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /**
     * Display the main duty roster dashboard.
     */
    public function index(Request $request): View
    {
        $today = Carbon::today();
        $now = Carbon::now();

        // 1. Dynamic Greeting
        $hour = (int) $now->format('H');
        if ($hour >= 4 && $hour < 11) {
            $greeting = 'Selamat Pagi';
            $greetingIcon = 'sunrise';
        } elseif ($hour >= 11 && $hour < 15) {
            $greeting = 'Selamat Siang';
            $greetingIcon = 'sun';
        } elseif ($hour >= 15 && $hour < 18) {
            $greeting = 'Selamat Sore';
            $greetingIcon = 'sunset';
        } else {
            $greeting = 'Selamat Malam';
            $greetingIcon = 'moon';
        }

        // 2. Formatted Date in Indonesian
        $currentDayIndo = self::DAYS_MAP[$today->dayOfWeek] ?? 'Senin';
        $formattedDate = $currentDayIndo.', '.$today->day.' '.self::MONTHS_MAP[$today->month].' '.$today->year;

        // If today is weekend (Sabtu or Minggu), preview Monday's duties
        $dutyDay = in_array($currentDayIndo, ['Sabtu', 'Minggu'], true) ? 'Senin' : $currentDayIndo;

        // 3. Today's Scheduled Duties
        $todaySchedules = Schedule::with(['member', 'todayDutyLog.fine'])
            ->where('day_of_week', $dutyDay)
            ->whereHas('member', function ($q) {
                $q->where('is_active', true);
            })
            ->orderBy('shift', 'asc')
            ->get();

        // Ensure each active scheduled officer has a duty log for today
        foreach ($todaySchedules as $schedule) {
            if (! $schedule->todayDutyLog) {
                $schedule->setRelation('todayDutyLog', DutyLog::firstOrCreate(
                    [
                        'schedule_id' => $schedule->id,
                        'date' => $today->toDateString(),
                    ],
                    [
                        'status' => DutyLog::STATUS_PENDING,
                    ]
                ));
            }
        }

        // 4. Statistics Calculation
        $totalMembers = Member::count();
        $activeMembers = Member::active()->count();
        $todayDutiesCount = $todaySchedules->count();
        $todayCompletedCount = $todaySchedules->filter(function ($s) {
            return $s->todayDutyLog && $s->todayDutyLog->status === DutyLog::STATUS_COMPLETED;
        })->count();
        $todaySkippedCount = $todaySchedules->filter(function ($s) {
            return $s->todayDutyLog && $s->todayDutyLog->status === DutyLog::STATUS_SKIPPED;
        })->count();
        $todayPendingCount = $todayDutiesCount - $todayCompletedCount - $todaySkippedCount;
        $todayCompletionRate = $todayDutiesCount > 0
            ? (int) round(($todayCompletedCount / $todayDutiesCount) * 100)
            : 0;

        // Fines (Kas Denda) Statistics
        $totalUnpaidFines = (int) Fine::unpaid()->sum('amount');
        $totalPaidFines = (int) Fine::paid()->sum('amount');
        $unpaidFinesCount = Fine::unpaid()->count();

        // Weekly attendance rate (Senin - Jumat)
        $startOfWeek = $today->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $today->copy()->endOfWeek(Carbon::FRIDAY);
        $weekLogs = DutyLog::whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])->get();
        $weekTotal = $weekLogs->count();
        $weekCompleted = $weekLogs->where('status', DutyLog::STATUS_COMPLETED)->count();
        $weekCompletionRate = $weekTotal > 0
            ? (int) round(($weekCompleted / $weekTotal) * 100)
            : ($todayCompletionRate ?: 100);

        // 5. Weekly Schedule Matrix (grouped by Monday - Friday)
        $daysOfWeek = Schedule::DAYS;
        $weeklySchedules = [];
        foreach ($daysOfWeek as $day) {
            $weeklySchedules[$day] = Schedule::with('member')
                ->where('day_of_week', $day)
                ->orderBy('shift', 'asc')
                ->get();
        }

        // 6. MBG (Makan Bergizi Gratis) - 3 Officers for Today & Week
        $todayMbgSchedules = MbgSchedule::with(['member', 'todayDutyLog'])
            ->where('day_of_week', $dutyDay)
            ->whereHas('member', function ($q) {
                $q->where('is_active', true);
            })
            ->ordered()
            ->get();

        foreach ($todayMbgSchedules as $mbgSched) {
            if (! $mbgSched->todayDutyLog) {
                $mbgSched->setRelation('todayDutyLog', MbgDutyLog::firstOrCreate(
                    [
                        'mbg_schedule_id' => $mbgSched->id,
                        'date' => $today->toDateString(),
                    ],
                    [
                        'status' => MbgDutyLog::STATUS_PENDING,
                        'portions_served' => 50,
                    ]
                ));
            }
        }

        $todayMbgCompletedCount = $todayMbgSchedules->filter(function ($s) {
            return $s->todayDutyLog && $s->todayDutyLog->status === MbgDutyLog::STATUS_COMPLETED;
        })->count();

        $weeklyMbgSchedules = [];
        foreach ($daysOfWeek as $day) {
            $weeklyMbgSchedules[$day] = MbgSchedule::with('member')
                ->where('day_of_week', $day)
                ->ordered()
                ->get();
        }

        $todayMbgMenu = $todayMbgSchedules->first()?->todayDutyLog?->menu_description
            ?? 'Menu Bergizi Seimbang: Nasi Putih, Lauk Berprotein, Sayur Segar, Buah & Susu';
        $todayMbgPortions = $todayMbgSchedules->first()?->todayDutyLog?->portions_served ?? 50;

        $allMembers = Member::active()->orderBy('name')->get();
        $siteSettings = AppSetting::allSettings();
        $danaSettings = $siteSettings;
        $danaQrUrl = AppSetting::getDanaQrUrl();

        return view('dashboard', compact(
            'greeting',
            'greetingIcon',
            'formattedDate',
            'currentDayIndo',
            'dutyDay',
            'todaySchedules',
            'totalMembers',
            'activeMembers',
            'todayDutiesCount',
            'todayCompletedCount',
            'todaySkippedCount',
            'todayPendingCount',
            'todayCompletionRate',
            'weekCompletionRate',
            'totalUnpaidFines',
            'totalPaidFines',
            'unpaidFinesCount',
            'daysOfWeek',
            'weeklySchedules',
            'allMembers',
            'siteSettings',
            'todayMbgSchedules',
            'todayMbgCompletedCount',
            'weeklyMbgSchedules',
            'todayMbgMenu',
            'todayMbgPortions',
            'danaSettings',
            'danaQrUrl'
        ));
    }
}

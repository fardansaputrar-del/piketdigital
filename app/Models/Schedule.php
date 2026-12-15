<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Schedule extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'member_id',
        'day_of_week',
        'shift',
    ];

    /**
     * The valid days of the week in Indonesian.
     *
     * @var list<string>
     */
    public const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    /**
     * The valid shifts (single shift: Sore).
     *
     * @var list<string>
     */
    public const SHIFTS = ['Sore'];

    /**
     * Get the member that owns the schedule.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the duty logs for this schedule.
     */
    public function dutyLogs(): HasMany
    {
        return $this->hasMany(DutyLog::class);
    }

    /**
     * Get today's duty log for this schedule.
     */
    public function todayDutyLog(): HasOne
    {
        return $this->hasOne(DutyLog::class)->whereDate('date', Carbon::today());
    }

    /**
     * Scope query to a specific day of week.
     */
    public function scopeForDay(Builder $query, string $day): Builder
    {
        return $query->where('day_of_week', $day);
    }
}

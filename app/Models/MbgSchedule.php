<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MbgSchedule extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'member_id',
        'day_of_week',
        'slot',
        'role_name',
        'notes',
    ];

    /**
     * The valid days of the week in Indonesian.
     *
     * @var list<string>
     */
    public const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    /**
     * 3 Standard MBG roles per slot.
     *
     * @var array<int, string>
     */
    public const ROLES = [
        1 => 'Pengambilan & Porsi MBG',
        2 => 'Distribusi Makanan Siswa',
        3 => 'Pengumpulan Wadah & Sampah',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'slot' => 'integer',
    ];

    /**
     * Get the member assigned to this MBG duty.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the duty logs for this MBG schedule.
     */
    public function dutyLogs(): HasMany
    {
        return $this->hasMany(MbgDutyLog::class);
    }

    /**
     * Get today's duty log for this MBG schedule.
     */
    public function todayDutyLog(): HasOne
    {
        return $this->hasOne(MbgDutyLog::class)->whereDate('date', Carbon::today());
    }

    /**
     * Scope query to a specific day of week.
     */
    public function scopeForDay(Builder $query, string $day): Builder
    {
        return $query->where('day_of_week', $day);
    }

    /**
     * Scope query ordered by slot (1, 2, 3).
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('slot', 'asc');
    }
}

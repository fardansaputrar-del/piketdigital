<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DutyLog extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'schedule_id',
        'date',
        'status',
        'completed_at',
        'proof_image',
        'notes',
    ];

    /**
     * The valid duty log statuses.
     *
     * @var list<string>
     */
    public const STATUS_PENDING = 'pending';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_SKIPPED = 'skipped';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the schedule that owns the duty log.
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * Get the fine associated with this duty log, if any.
     */
    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }

    /**
     * Scope query to only logs for today.
     */
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('date', Carbon::today());
    }

    /**
     * Scope query to completed logs.
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope query to pending logs.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Get the public URL for the proof image.
     */
    public function getProofImageUrlAttribute(): ?string
    {
        if (! $this->proof_image) {
            return null;
        }

        if (str_starts_with($this->proof_image, 'data:') || str_starts_with($this->proof_image, 'http://') || str_starts_with($this->proof_image, 'https://')) {
            return $this->proof_image;
        }

        return asset('storage/'.$this->proof_image);
    }

    /**
     * Get human-readable Indonesian formatted completion time.
     */
    public function getFormattedCompletedAtAttribute(): ?string
    {
        if (! $this->completed_at) {
            return null;
        }

        return $this->completed_at->isoFormat('D MMMM Y, HH:mm:ss').' WIB';
    }

    /**
     * Mark the duty as completed.
     */
    public function markCompleted(?string $notes = null, ?string $proofImage = null): void
    {
        $data = [
            'status' => self::STATUS_COMPLETED,
            'completed_at' => Carbon::now(),
            'notes' => $notes ?? $this->notes,
        ];

        if ($proofImage) {
            $data['proof_image'] = $proofImage;
        }

        $this->update($data);
    }

    /**
     * Mark the duty as pending.
     */
    public function markPending(): void
    {
        $this->update([
            'status' => self::STATUS_PENDING,
            'completed_at' => null,
        ]);
    }

    /**
     * Mark the duty as skipped.
     */
    public function markSkipped(?string $notes = null): void
    {
        $this->update([
            'status' => self::STATUS_SKIPPED,
            'completed_at' => null,
            'notes' => $notes ?? $this->notes,
        ]);
    }
}

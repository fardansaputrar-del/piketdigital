<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MbgDutyLog extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_COMPLETED = 'completed';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'mbg_schedule_id',
        'date',
        'status',
        'completed_at',
        'menu_description',
        'portions_served',
        'proof_image',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'completed_at' => 'datetime',
        'portions_served' => 'integer',
    ];

    /**
     * Get the MBG schedule slot that owns this duty log.
     */
    public function mbgSchedule(): BelongsTo
    {
        return $this->belongsTo(MbgSchedule::class);
    }

    /**
     * Get the accessible public URL for the proof image.
     */
    protected function proofImageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (! $this->proof_image) {
                    return null;
                }

                if (str_starts_with($this->proof_image, 'data:') || str_starts_with($this->proof_image, 'http://') || str_starts_with($this->proof_image, 'https://')) {
                    return $this->proof_image;
                }

                return Storage::url($this->proof_image);
            }
        );
    }

    /**
     * Get formatted completion timestamp in Indonesian format.
     */
    protected function formattedCompletedAt(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (! $this->completed_at) {
                    return '-';
                }

                return $this->completed_at->isoFormat('dddd, D MMMM Y - HH:mm').' WIB';
            }
        );
    }
}

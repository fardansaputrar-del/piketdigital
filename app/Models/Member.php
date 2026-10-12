<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Member extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'avatar',
        'phone_number',
        'position',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get schedules assigned to this member.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Scope query to only include active members.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Get avatar image URL or fallback to dynamic UI avatar.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::url($this->avatar);
        }

        if ($this->avatar && filter_var($this->avatar, FILTER_VALIDATE_URL)) {
            return $this->avatar;
        }

        $bgColors = ['4f46e5', '0d9488', '2563eb', '7c3aed', 'db2777', '059669'];
        $colorIndex = abs(crc32($this->name)) % count($bgColors);
        $bgColor = $bgColors[$colorIndex];

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background='.$bgColor.'&color=ffffff&bold=true&rounded=true&size=128';
    }

    /**
     * Format phone number for WhatsApp links.
     */
    public function getWhatsappUrlAttribute(): ?string
    {
        if (! $this->phone_number) {
            return null;
        }

        $cleaned = preg_replace('/[^0-9]/', '', $this->phone_number);
        if (str_starts_with($cleaned, '0')) {
            $cleaned = '62'.substr($cleaned, 1);
        }

        return 'https://wa.me/'.$cleaned;
    }
}

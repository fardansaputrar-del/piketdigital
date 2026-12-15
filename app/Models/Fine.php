<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'member_id',
        'duty_log_id',
        'amount',
        'reason',
        'fine_date',
        'status',
        'payment_method',
        'paid_at',
        'payment_note',
        'notes',
    ];

    /**
     * Fine status constants.
     */
    public const STATUS_UNPAID = 'unpaid';

    public const STATUS_PAID = 'paid';

    /**
     * Payment method constants.
     */
    public const METHOD_CASH = 'cash';

    public const METHOD_TRANSFER = 'transfer';

    /**
     * Standard default fine amount in IDR.
     */
    public const DEFAULT_AMOUNT = 5000;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fine_date' => 'date',
            'paid_at' => 'datetime',
            'amount' => 'integer',
        ];
    }

    /**
     * Get the member who received this fine.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the duty log associated with this fine, if any.
     */
    public function dutyLog(): BelongsTo
    {
        return $this->belongsTo(DutyLog::class);
    }

    /**
     * Scope query to only unpaid fines.
     */
    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_UNPAID);
    }

    /**
     * Scope query to only paid fines.
     */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PAID);
    }

    /**
     * Format currency in Indonesian Rupiah.
     */
    public function getFormattedAmountAttribute(): string
    {
        return 'Rp '.number_format($this->amount, 0, ',', '.');
    }

    /**
     * Format Indonesian date.
     */
    public function getFormattedFineDateAttribute(): string
    {
        return $this->fine_date ? $this->fine_date->isoFormat('D MMMM Y') : '-';
    }

    /**
     * Format payment timestamp.
     */
    public function getFormattedPaidAtAttribute(): ?string
    {
        return $this->paid_at ? $this->paid_at->isoFormat('D MMMM Y, HH:mm').' WIB' : null;
    }

    /**
     * Generate friendly WhatsApp reminder link.
     */
    public function getWhatsappReminderUrlAttribute(): ?string
    {
        if (! $this->member || ! $this->member->phone_number) {
            return null;
        }

        $cleanedPhone = preg_replace('/[^0-9]/', '', $this->member->phone_number);
        if (str_starts_with($cleanedPhone, '0')) {
            $cleanedPhone = '62'.substr($cleanedPhone, 1);
        }

        $message = "Halo {$this->member->name}, mengingatkan untuk pembayaran denda uang piket sebesar {$this->formatted_amount} ({$this->reason}) tanggal {$this->fine_date->format('d/m/Y')}. Mohon dapat diselesaikan ke bendahara ya. Terima kasih! 🙏";

        return 'https://wa.me/'.$cleanedPhone.'?text='.rawurlencode($message);
    }

    /**
     * Determine if payment was made via transfer (TF / DANA).
     */
    public function getIsTransferAttribute(): bool
    {
        return $this->payment_method === self::METHOD_TRANSFER
            || ($this->payment_note && (
                stripos($this->payment_note, 'tf') !== false
                || stripos($this->payment_note, 'transfer') !== false
                || stripos($this->payment_note, 'dana') !== false
                || stripos($this->payment_note, 'qris') !== false
            ));
    }

    /**
     * Get human-friendly payment method label.
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        if ($this->is_transfer) {
            return 'Transfer (TF)';
        }

        return 'Tunai (Cash)';
    }

    /**
     * Mark the fine as paid.
     */
    public function markAsPaid(?string $paymentNote = null, string $paymentMethod = self::METHOD_CASH): void
    {
        $this->update([
            'status' => self::STATUS_PAID,
            'paid_at' => Carbon::now(),
            'payment_method' => $paymentMethod,
            'payment_note' => $paymentNote ?? ($paymentMethod === self::METHOD_TRANSFER ? 'Transfer lunas.' : 'Lunas diserahkan ke bendahara piket.'),
        ]);
    }

    /**
     * Mark the fine as unpaid.
     */
    public function markAsUnpaid(): void
    {
        $this->update([
            'status' => self::STATUS_UNPAID,
            'paid_at' => null,
            'payment_note' => null,
            'payment_method' => self::METHOD_CASH,
        ]);
    }
}

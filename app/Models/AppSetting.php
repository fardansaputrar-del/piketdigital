<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class AppSetting extends Model
{
    /**
     * Default settings configuration.
     */
    public const DEFAULTS = [
        'site_title' => 'Piket Digital',
        'organization_name' => 'Sistem Piket & Kebersihan Ruangan',
        'shift_time' => '16:00 - 17:30 WIB (Shift Sore)',
        'fine_amount' => '5000',
        'coordinator_name' => 'Ahmad Fauzi (Koordinator)',
        'coordinator_phone' => '081299887766',
        'rules_note' => 'Petugas piket wajib melaksanakan kebersihan setelah kegiatan usai, merapikan meja & kursi, membuang sampah, serta mengunci pintu.',
        'dana_number' => 'ID1026489927982',
        'dana_account_name' => 'ekalstore',
        'dana_qr_image' => 'settings/qris_ekalstore.jpg',
        'dana_note' => 'Buka aplikasi e-wallet (DANA, GoPay, OVO, ShopeePay) atau Mobile Banking berlogo QRIS, scan kode QR di atas untuk pembayaran denda piket.',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * Get a setting value by key with cache and fallback.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $cached = Cache::remember("app_setting:{$key}", 3600, function () use ($key) {
            $setting = static::where('key', $key)->first();

            return $setting ? $setting->value : null;
        });

        if ($cached !== null) {
            return $cached;
        }

        return $default ?? (self::DEFAULTS[$key] ?? null);
    }

    /**
     * Set/update a setting value by key and invalidate cache.
     */
    public static function set(string $key, ?string $value, string $group = 'general'): self
    {
        Cache::forget("app_setting:{$key}");

        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }

    /**
     * Get all settings merged with defaults as an associative array.
     */
    public static function allSettings(): array
    {
        $stored = static::pluck('value', 'key')->toArray();

        return array_merge(self::DEFAULTS, $stored);
    }

    /**
     * Get DANA Barcode/QR image URL or fallback to auto-generated QR Code.
     */
    public static function getDanaQrUrl(): string
    {
        $qrPath = static::get('dana_qr_image');
        if ($qrPath && (str_starts_with($qrPath, 'data:') || str_starts_with($qrPath, 'http://') || str_starts_with($qrPath, 'https://'))) {
            return $qrPath;
        }

        if ($qrPath && Storage::disk('public')->exists($qrPath)) {
            return Storage::url($qrPath);
        }

        if (Storage::disk('public')->exists('settings/qris_ekalstore.jpg')) {
            return Storage::url('settings/qris_ekalstore.jpg');
        }

        if (file_exists(public_path('images/qris.jpg'))) {
            return asset('images/qris.jpg');
        }

        $danaNumber = static::get('dana_number', 'ID1026489927982');
        $accountName = static::get('dana_account_name', 'ekalstore');
        $qrData = "https://link.dana.id/qr/{$danaNumber}?name=".rawurlencode($accountName);

        return 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&margin=8&data='.urlencode($qrData);
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('app_settings')->updateOrInsert(
            ['key' => 'dana_qr_image'],
            ['value' => 'settings/qris_ekalstore.jpg', 'group' => 'general', 'updated_at' => now(), 'created_at' => now()]
        );
        DB::table('app_settings')->updateOrInsert(
            ['key' => 'dana_account_name'],
            ['value' => 'ekalstore', 'group' => 'general', 'updated_at' => now(), 'created_at' => now()]
        );
        DB::table('app_settings')->updateOrInsert(
            ['key' => 'dana_number'],
            ['value' => 'ID1026489927982', 'group' => 'general', 'updated_at' => now(), 'created_at' => now()]
        );
        DB::table('app_settings')->updateOrInsert(
            ['key' => 'dana_note'],
            ['value' => 'Buka aplikasi e-wallet (DANA, GoPay, OVO, ShopeePay) atau Mobile Banking berlogo QRIS, scan kode QR di atas untuk pembayaran denda.', 'group' => 'general', 'updated_at' => now(), 'created_at' => now()]
        );
        Cache::flush();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('app_settings')->where('key', 'dana_qr_image')->delete();
        Cache::flush();
    }
};

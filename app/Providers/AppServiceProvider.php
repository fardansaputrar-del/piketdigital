<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
            $marker = '/tmp/db_bootstrapped_v2.flag';
            if (! file_exists($marker)) {
                try {
                    if (! Schema::hasTable('mbg_duty_logs') || ! Schema::hasTable('sessions')) {
                        if (DB::getDriverName() === 'pgsql') {
                            DB::statement('SELECT pg_advisory_lock(847291)');
                        }
                        try {
                            if (! Schema::hasTable('mbg_duty_logs') || ! Schema::hasTable('sessions')) {
                                Artisan::call('migrate', ['--force' => true]);
                            }
                        } finally {
                            if (DB::getDriverName() === 'pgsql') {
                                DB::statement('SELECT pg_advisory_unlock(847291)');
                            }
                        }
                    }

                    if (Schema::hasTable('users') && User::count() === 0) {
                        Artisan::call('db:seed', ['--force' => true]);
                    }

                    @file_put_contents($marker, '1');
                } catch (\Throwable $e) {
                    logger()->error('Serverless DB bootstrap failed: '.$e->getMessage());
                }
            }
        }
    }
}

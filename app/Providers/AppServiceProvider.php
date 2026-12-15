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
            $marker = '/tmp/db_bootstrapped_v3.flag';
            if (! file_exists($marker)) {
                try {
                    $needsFresh = ! Schema::hasTable('mbg_duty_logs')
                        || ! Schema::hasTable('sessions')
                        || ! Schema::hasColumn('users', 'role');

                    if ($needsFresh) {
                        if (DB::getDriverName() === 'pgsql') {
                            DB::statement('SELECT pg_advisory_lock(847292)');
                        }
                        try {
                            $stillNeedsFresh = ! Schema::hasTable('mbg_duty_logs')
                                || ! Schema::hasTable('sessions')
                                || ! Schema::hasColumn('users', 'role');

                            if ($stillNeedsFresh) {
                                Artisan::call('migrate:fresh', ['--force' => true]);
                                Artisan::call('db:seed', ['--force' => true]);
                            }
                        } finally {
                            if (DB::getDriverName() === 'pgsql') {
                                DB::statement('SELECT pg_advisory_unlock(847292)');
                            }
                        }
                    } elseif (User::count() === 0) {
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

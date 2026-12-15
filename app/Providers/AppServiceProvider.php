<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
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
            $marker = '/tmp/db_bootstrapped.flag';
            if (! file_exists($marker)) {
                try {
                    if (! Schema::hasTable('migrations')) {
                        Artisan::call('migrate', ['--force' => true]);
                    }
                    if (User::count() === 0) {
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

<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Zona waktu & bahasa tanggal mengikuti sekolah (WITA, Bahasa Indonesia)
        date_default_timezone_set('Asia/Makassar');
        app()->setLocale('id');
        Carbon::setLocale('id');
    }
}

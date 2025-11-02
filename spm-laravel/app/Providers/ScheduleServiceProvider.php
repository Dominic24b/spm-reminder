<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\ServiceProvider;

class ScheduleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Jadwalkan command untuk mengirim reminder SPM setiap hari pukul 09:00
        Schedule::command('app:send-spm-reminders')
            ->dailyAt('09:00')
            ->withoutOverlapping();
    }
}

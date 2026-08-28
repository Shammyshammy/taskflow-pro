<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Task Schedule
|--------------------------------------------------------------------------
|
| Migrated from app/Console/Kernel.php for Laravel 11 compatibility.
|
*/

Schedule::command('copytrade:generate-profits')->everyThirtyMinutes();
Schedule::command('update:crypto')->hourly();

// ROI cron job every 5 minutes
Schedule::command('plans:process-roi')->everyFiveMinutes();

// Real estate ROI — hourly (supports all interval types incl. Daily/Weekly/Monthly)
Schedule::command('realestate:process-roi')->hourly();

// Automatic tasks: ROI, trading, copy trading, bot trading, demo trading
Schedule::command('auto:run-tasks')->everyFiveMinutes();

// Clean up old notifications once a week (keep last 30 days)
Schedule::command('notifications:cleanup')->weekly();

// Update stocks, forex, commodities, bonds via Twelve Data
Schedule::command('update:twelvedata')->everyThreeHours();

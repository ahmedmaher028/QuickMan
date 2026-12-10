<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('quickman:generate-delivery-slots --days=4')->dailyAt('02:00');
Schedule::command('quickman:check-low-stock --notify')->hourly();
Schedule::command('quickman:prune-abandoned-carts --days=7')->dailyAt('03:30');
Schedule::command('quickman:warm-cache')->everyFifteenMinutes();

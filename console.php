<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:sync-appointment-reminders')
    ->everyMinute()
    ->withoutOverlapping(5)
    ->appendOutputTo(storage_path('logs/appointment-reminders.log'));

Schedule::command('app:run-monthly-system-backup')
    ->everyMinute()
    ->withoutOverlapping(60)
    ->appendOutputTo(storage_path('logs/system-backups.log'));

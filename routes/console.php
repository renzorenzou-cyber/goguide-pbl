<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
Schedule::command('bookings:cancel-expired')->everyMinute();
Schedule::command('jadwal:perbarui')->dailyAt('00:10');
Schedule::command('tour:pengingat')->dailyAt('08:00');

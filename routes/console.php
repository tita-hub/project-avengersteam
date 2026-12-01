<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Untuk hosting (cron) atau saat `php artisan schedule:work` dijalankan.
// withoutOverlapping: tidak jalan dobel kalau sinkron sebelumnya belum selesai.
Schedule::command('news:sync-newsmaker --limit=30')
    ->everyFifteenMinutes()
    ->withoutOverlapping();

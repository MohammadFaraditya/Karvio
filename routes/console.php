<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Scheduled Task Harian — Memeriksa jadwal servis & jatuh tempo pajak kendaraan setiap pukul 07:00 WIB
 */
Schedule::command('karvi:cek-pengingat')->dailyAt('07:00');

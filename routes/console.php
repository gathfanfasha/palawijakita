<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(InspiringQuote::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('sys:alarm')->dailyAt('10:00');

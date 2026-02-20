<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('price:check')->everyMinute()->appendOutputTo(storage_path('logs/price_checks.log')); // Forces output;

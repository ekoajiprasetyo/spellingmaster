<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('session-logs:prune')
    ->dailyAt(config('session-logs.pruning.run_at', '03:15'))
    ->withoutOverlapping()
    ->runInBackground();

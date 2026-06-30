<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:decrease-priority-days')
    ->dailyAt('00:01')
    ->timezone('Asia/Kolkata')
    ->onSuccess(function () {
        \Log::info('Priority days decreased successfully at ' . now());
    })
    ->onFailure(function () {
        \Log::error('Priority days decrease FAILED at ' . now());
    });
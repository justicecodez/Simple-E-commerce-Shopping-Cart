<?php

use App\Jobs\Report\DailySalesReportJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(DailySalesReportJob::class)
    ->dailyAt('23:59')
    ->onSuccess(function () {
        logger()->info('Daily sales report sent successfully.');
    })
    ->onFailure(function () {
        logger()->error('Failed to send daily sales report.');
    });

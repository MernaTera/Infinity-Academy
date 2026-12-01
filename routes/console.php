<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Services\LeadService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::call(function () {
    app(LeadService::class)->releaseExpiredLeads();
})->everyMinute();


Schedule::call(function () {
    app(LeadService::class)->archiveOldLeads();
})->everyMinute();

Schedule::command('patches:update-statuses')->dailyAt('00:01');

Schedule::command('outstanding:process')->hourly();

Schedule::command('reports:check-deadlines')->hourly();

// Schedule::command('postponements:expire')->dailyAt('00:05');   // Disabled automatic postpone expire for now, as it is not needed from the SC users

Schedule::command('sessions:complete-past')->everyFiveMinutes();

Schedule::command('packages:process')->everyFiveMinutes();
Schedule::command('attendance:reminders')->everyMinute();
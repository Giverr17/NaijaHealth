<?php

use App\Enums\AccessRequestStatus;
use App\Models\AccessRequest;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Daily task: expire any AccessRequest rows that have been Approved
 * but whose expires_at timestamp is now in the past.
 */
Schedule::call(function () {
    AccessRequest::where('status', AccessRequestStatus::Approved->value)
        ->whereNotNull('expires_at')
        ->where('expires_at', '<', now())
        ->update(['status' => AccessRequestStatus::Expired->value]);
})->daily()->name('expire-access-requests')->withoutOverlapping();

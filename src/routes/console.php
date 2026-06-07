<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;
use App\Models\Rental;
use App\Jobs\RentalReminderJob;

Schedule::call(function () {
    $expiringRentals = Rental::where('status', 'active')
        ->where('notification_sent', false)
        ->where('end_time', '<=', now()->addMinutes(10))
        ->get();

    foreach ($expiringRentals as $rental) {
        RentalReminderJob::dispatch($rental);
    }
})->everyMinute();

Schedule::command('sewa:cek-aktif')->everyMinute();

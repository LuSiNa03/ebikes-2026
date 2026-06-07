<?php

namespace App\Jobs;

use App\Models\Rental;
use App\Mail\RentalReminderMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class RentalReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Rental $rental)
    {
    }

    public function handle(): void
    {
        // Check if rental is still active and notification hasn't been sent yet
        if ($this->rental->status === 'active' && !$this->rental->notification_sent) {
            Mail::to($this->rental->user->email)->send(new RentalReminderMail($this->rental));
            
            $this->rental->update(['notification_sent' => true]);
        }
    }
}

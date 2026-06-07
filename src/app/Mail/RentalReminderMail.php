<?php

namespace App\Mail;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RentalReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Rental $rental)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Peringatan: Waktu Sewa Sepeda Anda Hampir Habis!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.rental_reminder',
        );
    }
}

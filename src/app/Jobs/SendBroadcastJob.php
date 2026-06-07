<?php

namespace App\Jobs;

use App\Models\Broadcast;
use App\Models\User;
use App\Services\FontteWhatsApp;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendBroadcastJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected Broadcast $broadcast;

    public function __construct(Broadcast $broadcast)
    {
        $this->broadcast = $broadcast;
    }

    public function handle(): void
    {
        $target = $this->broadcast->target;
        $channel = $this->broadcast->channel;
        $title = $this->broadcast->title;
        $messageContent = $this->broadcast->message;

        $query = User::query();
        if ($target === 'users') {
            $query->whereHas('roles', fn ($q) => $q->where('name', 'user'));
        } elseif ($target === 'owners') {
            $query->whereHas('roles', fn ($q) => $q->where('name', 'pemilik_rental'));
        } else {
            $query->whereHas('roles', fn ($q) => $q->whereIn('name', ['user', 'pemilik_rental']));
        }

        $recipients = $query->get();
        $count = 0;

        $whatsappService = new FontteWhatsApp();

        foreach ($recipients as $recipient) {
            $sent = false;

            if ($channel === 'email' || $channel === 'both') {
                try {
                    Mail::raw($messageContent, function ($m) use ($recipient, $title) {
                        $m->to($recipient->email)->subject($title);
                    });
                    $sent = true;
                } catch (\Exception $e) {
                    Log::error("SendBroadcastJob: Failed to send email to {$recipient->email} - " . $e->getMessage());
                }
            }

            if ($channel === 'whatsapp' || $channel === 'both') {
                if ($recipient->phone) {
                    try {
                        $waSent = $whatsappService->kirimPesan($recipient->phone, "*{$title}*\n\n{$messageContent}");
                        if ($waSent) {
                            $sent = true;
                        }
                    } catch (\Exception $e) {
                        Log::error("SendBroadcastJob: Failed to send WhatsApp to {$recipient->phone} - " . $e->getMessage());
                    }
                }
            }

            if ($sent) {
                $count++;
            }
        }

        $this->broadcast->update([
            'recipient_count' => $count,
            'sent_at' => now(),
        ]);
    }
}

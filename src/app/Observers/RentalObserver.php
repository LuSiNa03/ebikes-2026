<?php

namespace App\Observers;

use App\Models\Rental;

class RentalObserver
{
    /**
     * Handle the Rental "updated" event.
     * Sinkronisasi status payment ketika status rental berubah.
     */
    public function updated(Rental $rental): void
    {
        // Cek apakah kolom 'status' yang berubah
        if (! $rental->wasChanged('status')) {
            return;
        }

        $payment = $rental->payment;
        if (! $payment) {
            return;
        }

        $statusMap = [
            'active'    => 'success',
            'completed' => 'success',
            'cancelled' => 'cancelled',
            'pending'   => 'pending',
        ];

        $newPaymentStatus = $statusMap[$rental->status] ?? null;

        if ($newPaymentStatus && $payment->status !== $newPaymentStatus) {
            $payment->update(['status' => $newPaymentStatus]);
        }
    }
}

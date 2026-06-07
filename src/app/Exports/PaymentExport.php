<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PaymentExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function query()
    {
        $query = Payment::query()->with(['rental.user', 'rental.bike']);

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ID Pembayaran',
            'ID Rental',
            'Penyewa (User)',
            'Sepeda (Bike)',
            'Metode Pembayaran',
            'Jumlah (Amount)',
            'Status',
            'Tanggal Pembayaran',
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->id,
            $payment->rental_id,
            $payment->rental?->user?->name ?? 'N/A',
            $payment->rental?->bike?->name ?? 'N/A',
            $payment->payment_method,
            $payment->amount,
            $payment->status,
            $payment->created_at ? $payment->created_at->format('Y-m-d H:i:s') : '',
        ];
    }
}

<?php

namespace App\Exports;

use App\Models\Rental;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RentalExport implements FromQuery, WithHeadings, WithMapping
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
        $query = Rental::query()->with(['user', 'bike']);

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
            'ID Rental',
            'Penyewa (User)',
            'Sepeda (Bike)',
            'Waktu Mulai',
            'Waktu Selesai',
            'Durasi (Menit)',
            'Total Harga',
            'Biaya Platform (Aplikasi)',
            'Denda Keterlambatan',
            'Bagian Owner',
            'Bagian Platform',
            'Status',
            'Tanggal Dibuat',
        ];
    }

    public function map($rental): array
    {
        return [
            $rental->id,
            $rental->user?->name ?? 'N/A',
            $rental->bike?->name ?? 'N/A',
            $rental->start_time ? $rental->start_time->format('Y-m-d H:i:s') : '',
            $rental->end_time ? $rental->end_time->format('Y-m-d H:i:s') : '',
            $rental->duration,
            $rental->total_price,
            $rental->platform_fee,
            $rental->late_fee,
            $rental->owner_share,
            $rental->platform_share,
            $rental->status,
            $rental->created_at ? $rental->created_at->format('Y-m-d H:i:s') : '',
        ];
    }
}

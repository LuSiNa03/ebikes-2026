<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Rental;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class RentalActivityChart extends ChartWidget
{
    protected static ?string $heading = 'Aktivitas Sewa (30 Hari Terakhir)';
    protected static ?int $sort = 4;

    protected function getData(): array
    {
        $since = Carbon::now()->subDays(29)->startOfDay();
        $rentals = Rental::where('created_at', '>=', $since)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        $labels = [];
        $data = [];

        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::now()->subDays(29 - $i)->format('Y-m-d');
            $labels[] = Carbon::parse($date)->format('d M');
            $data[] = $rentals[$date] ?? 0;
        }

        return [
            'datasets' => [[
                'label' => 'Transaksi Sewa',
                'data' => $data,
                'borderColor' => '#1B7A53',
                'backgroundColor' => 'rgba(27, 122, 83, 0.14)',
                'fill' => true,
                'tension' => 0.4,
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}

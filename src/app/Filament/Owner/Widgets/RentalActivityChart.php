<?php

namespace App\Filament\Owner\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Rental;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RentalActivityChart extends ChartWidget
{
    protected static ?string $heading = 'Aktivitas Sewa (30 Hari Terakhir)';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $userId = Auth::id();
        $thirtyDaysAgo = Carbon::now()->subDays(29)->startOfDay();

        $rentals = Rental::whereHas('bike', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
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
            'datasets' => [
                [
                    'label' => 'Jumlah Rental',
                    'data' => $data,
                    'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}

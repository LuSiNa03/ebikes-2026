<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\User;
use App\Models\Rental;
use App\Models\Payment;

class AdminStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Pengguna', User::whereHas('roles', fn($q) => $q->where('name', 'user'))->count())
                ->description('Penyewa aktif')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
            Stat::make('Total Transaksi', Rental::count())
                ->description('Jumlah penyewaan sepeda')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Total Pendapatan (Simulasi)', 'Rp ' . number_format(Payment::where('status', 'success')->sum('amount'), 0, ',', '.'))
                ->description('Pendapatan kotor platform')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),
        ];
    }
}

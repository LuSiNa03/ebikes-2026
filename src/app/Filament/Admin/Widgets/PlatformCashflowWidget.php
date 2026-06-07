<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Payment;
use App\Models\Rental;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PlatformCashflowWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalTransactions = Payment::where('status', 'success')->sum('amount');
        $totalPlatformFee = Rental::sum('platform_fee');
        $serverCost = $totalPlatformFee * 0.30;
        $netIncome = $totalPlatformFee - $serverCost;

        return [
            Stat::make('Total Nilai Transaksi', 'Rp ' . number_format($totalTransactions, 0, ',', '.'))
                ->description('Total uang masuk dari semua penyewaan')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
                
            Stat::make('Total Platform Fee', 'Rp ' . number_format($totalPlatformFee, 0, ',', '.'))
                ->description('10% dari tarif dasar penyewaan')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary'),
                
            Stat::make('Potongan Biaya Server', 'Rp ' . number_format($serverCost, 0, ',', '.'))
                ->description('30% dari Total Platform Fee')
                ->descriptionIcon('heroicon-m-server')
                ->color('danger'),
                
            Stat::make('Pendapatan Bersih', 'Rp ' . number_format($netIncome, 0, ',', '.'))
                ->description('Pendapatan bersih masuk ke platform')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
        ];
    }
}

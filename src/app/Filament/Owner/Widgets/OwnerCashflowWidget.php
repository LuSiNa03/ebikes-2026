<?php

namespace App\Filament\Owner\Widgets;

use App\Models\Rental;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class OwnerCashflowWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $userId = Auth::id();
        
        $myRentals = Rental::whereHas('bike', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('status', 'completed')->get();

        $pendapatanRental = $myRentals->sum('total_price');
        $totalDenda = $myRentals->sum('late_fee');
        $totalTransaksi = $myRentals->count();
        $pendapatanBersih = $pendapatanRental + $totalDenda;

        return [
            Stat::make('Pendapatan Rental', 'Rp ' . number_format($pendapatanRental, 0, ',', '.'))
                ->description('Total pendapatan dari biaya sewa')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),
            Stat::make('Total Denda (Keterlambatan)', 'Rp ' . number_format($totalDenda, 0, ',', '.'))
                ->description('Total denda yang dibayar penyewa')
                ->descriptionIcon('heroicon-m-clock')
                ->color('danger'),
            Stat::make('Total Transaksi Selesai', $totalTransaksi)
                ->description('Jumlah transaksi yang sukses')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('info'),
            Stat::make('Pendapatan Bersih', 'Rp ' . number_format($pendapatanBersih, 0, ',', '.'))
                ->description('Total pendapatan keseluruhan')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}

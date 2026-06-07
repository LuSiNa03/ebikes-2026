<?php

namespace App\Filament\Owner\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Bike;
use App\Models\Rental;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OwnerStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $userId = Auth::id();
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $thisYear = Carbon::now()->startOfYear();

        // Base query for my rentals
        $myRentalsQuery = Rental::whereHas('bike', function($query) use ($userId) {
            $query->where('bikes.user_id', $userId);
        });

        // Rental stats
        $rentalsToday = (clone $myRentalsQuery)->whereDate('created_at', $today)->count();
        $rentalsThisMonth = (clone $myRentalsQuery)->where('created_at', '>=', $thisMonth)->count();
        $rentalsThisYear = (clone $myRentalsQuery)->where('created_at', '>=', $thisYear)->count();

        // Customer baru bulan ini (user unik yang baru pertama kali sewa di rental owner ini)
        $newCustomersThisMonth = DB::table('rentals')
            ->join('bikes', 'rentals.bike_id', '=', 'bikes.id')
            ->where('bikes.user_id', $userId)
            ->where('rentals.created_at', '>=', $thisMonth)
            ->whereNotIn('rentals.user_id', function ($query) use ($userId, $thisMonth) {
                // User yang sudah pernah nyewa sebelum bulan ini
                $query->select('rentals.user_id')
                    ->from('rentals')
                    ->join('bikes', 'rentals.bike_id', '=', 'bikes.id')
                    ->where('bikes.user_id', $userId)
                    ->where('rentals.created_at', '<', $thisMonth);
            })
            ->distinct('rentals.user_id')
            ->count('rentals.user_id');

        // Sepeda terpopuler
        $popularBike = Bike::where('user_id', $userId)
            ->withCount('rentals')
            ->orderByDesc('rentals_count')
            ->first();

        $activeRentals = (clone $myRentalsQuery)->where('status', 'active')->count();

        return [
            Stat::make('Rental Hari Ini', $rentalsToday)
                ->description('Penyewaan baru hari ini')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),
            Stat::make('Rental Bulan Ini', $rentalsThisMonth)
                ->description('Total sewa bulan ini')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            Stat::make('Rental Tahun Ini', $rentalsThisYear)
                ->description('Total sewa tahun ini')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('gray'),
            Stat::make('Customer Baru Bulan Ini', $newCustomersThisMonth)
                ->description('Pelanggan perdana')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            Stat::make('Sedang Disewa', $activeRentals)
                ->description('Sedang berjalan saat ini')
                ->descriptionIcon('heroicon-m-bolt')
                ->color('warning'),
            Stat::make('Sepeda Terpopuler', $popularBike ? $popularBike->name : '-')
                ->description($popularBike ? $popularBike->rentals_count . ' kali disewa' : 'Belum ada data')
                ->descriptionIcon('heroicon-m-star')
                ->color('success'),
        ];
    }
}

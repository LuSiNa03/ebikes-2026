<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Bike;
use App\Models\Rental;
use App\Models\Review;
use App\Models\User;

class Home extends Component
{
    public array $selectedBrands = [];
    public bool $showAvailable = true;
    public bool $showRented = false;

    public function render()
    {
        $statuses = [];
        if ($this->showAvailable) {
            $statuses[] = 'available';
        }
        if ($this->showRented) {
            $statuses[] = 'rented';
        }

        $bikesQuery = Bike::query()
            ->whereHas('owner', function ($query) {
                $query->where('is_approved', true)
                    ->where('is_banned', false)
                    ->where(function ($q) {
                        $q->whereNull('suspended_until')
                            ->orWhere('suspended_until', '<=', now());
                    });
            })
            ->withAvg('reviews', 'rating')
            ->when($statuses, fn ($query) => $query->whereIn('status', $statuses), fn ($query) => $query->whereRaw('1 = 0'))
            ->when($this->selectedBrands, fn ($query) => $query->whereIn('brand', $this->selectedBrands));

        $bikes = $bikesQuery->latest()->get();
        $brands = Bike::whereHas('owner', function ($query) {
                $query->where('is_approved', true)
                    ->where('is_banned', false)
                    ->where(function ($q) {
                        $q->whereNull('suspended_until')
                            ->orWhere('suspended_until', '<=', now());
                    });
            })
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        // Stats dinamis dari DB
        $totalBikes   = Bike::count();
        // Hitung semua user yang bukan super_admin dan bukan pemilik_rental
        $adminRoles   = ['super_admin', 'pemilik_rental'];
        $totalUsers   = User::whereDoesntHave('roles', function ($q) use ($adminRoles) {
            $q->whereIn('name', $adminRoles);
        })->count();
        $totalRentals = Rental::where('status', 'completed')->count();
        $avgRating    = Review::where('reviewable_type', 'bike')->avg('rating') ?? 4.9;
        $testimonials = Review::with(['user', 'reviewable'])
            ->where('reviewable_type', 'bike')
            ->where('rating', '>=', 4)
            ->whereNotNull('comment')
            ->latest()
            ->take(6)
            ->get();

        return view('livewire.home', [
            'bikes'        => $bikes,
            'brands'       => $brands,
            'totalBikes'   => $totalBikes,
            'totalUsers'   => $totalUsers,
            'totalRentals' => $totalRentals,
            'avgRating'    => number_format($avgRating, 1),
            'testimonials' => $testimonials,
        ])->layout('components.layouts.app');
    }
}

<?php

namespace App\Filament\Owner\Resources\RentalResource\Pages;

use App\Filament\Owner\Resources\RentalResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRentals extends ListRecords
{
    protected static string $resource = RentalResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

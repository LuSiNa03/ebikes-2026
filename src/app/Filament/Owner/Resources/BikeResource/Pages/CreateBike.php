<?php

namespace App\Filament\Owner\Resources\BikeResource\Pages;

use App\Filament\Owner\Resources\BikeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBike extends CreateRecord
{
    protected static string $resource = BikeResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

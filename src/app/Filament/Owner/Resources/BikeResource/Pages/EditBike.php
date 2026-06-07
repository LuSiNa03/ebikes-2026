<?php

namespace App\Filament\Owner\Resources\BikeResource\Pages;

use App\Filament\Owner\Resources\BikeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBike extends EditRecord
{
    protected static string $resource = BikeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

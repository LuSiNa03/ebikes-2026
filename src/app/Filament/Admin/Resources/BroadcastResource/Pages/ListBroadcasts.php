<?php

namespace App\Filament\Admin\Resources\BroadcastResource\Pages;

use App\Filament\Admin\Resources\BroadcastResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBroadcasts extends ListRecords
{
    protected static string $resource = BroadcastResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Buat Broadcast'),
        ];
    }
}

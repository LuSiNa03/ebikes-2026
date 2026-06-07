<?php

namespace App\Filament\Admin\Resources\OwnerResource\Pages;

use App\Filament\Admin\Resources\OwnerResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOwner extends CreateRecord
{
    protected static string $resource = OwnerResource::class;

    protected function afterCreate(): void
    {
        $user = $this->record;
        $user->assignRole('pemilik_rental');
        $user->generateRoleCode();
        
        // Auto approve owners created by admin
        $user->update(['is_approved' => true]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

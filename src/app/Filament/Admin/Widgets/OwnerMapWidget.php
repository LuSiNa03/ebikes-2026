<?php

namespace App\Filament\Admin\Widgets;

use App\Models\User;
use Filament\Widgets\Widget;

class OwnerMapWidget extends Widget
{
    protected static string $view = 'filament.admin.widgets.owner-map-widget';
    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $owners = User::whereHas('roles', function ($q) {
                $q->where('name', 'pemilik_rental');
            })
            ->withCount('bikes')
            ->latest()
            ->limit(8)
            ->get(['id', 'name', 'owner_code', 'address', 'phone', 'profile_photo', 'avatar_url']);

        return [
            'owners' => $owners->map(function ($owner) {
                return [
                    'name' => $owner->name,
                    'owner_code' => $owner->owner_code,
                    'address' => $owner->address,
                    'phone' => $owner->phone,
                    'bikes_count' => $owner->bikes_count,
                    'photo' => $owner->profile_photo ? \Illuminate\Support\Facades\Storage::url($owner->profile_photo) : $owner->getFilamentAvatarUrl(),
                ];
            })->toArray(),
        ];
    }
}

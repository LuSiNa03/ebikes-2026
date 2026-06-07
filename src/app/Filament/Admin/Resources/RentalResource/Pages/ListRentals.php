<?php

namespace App\Filament\Admin\Resources\RentalResource\Pages;

use App\Filament\Admin\Resources\RentalResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRentals extends ListRecords
{
    protected static string $resource = RentalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export')
                ->label('Export Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->form([
                    \Filament\Forms\Components\DatePicker::make('start_date')
                        ->label('Tanggal Mulai'),
                    \Filament\Forms\Components\DatePicker::make('end_date')
                        ->label('Tanggal Selesai'),
                ])
                ->action(function (array $data) {
                    return \Maatwebsite\Excel\Facades\Excel::download(
                        new \App\Exports\RentalExport($data['start_date'], $data['end_date']),
                        'laporan-penyewaan-' . now()->format('Y-m-d') . '.xlsx'
                    );
                }),
            Actions\CreateAction::make(),
        ];
    }
}

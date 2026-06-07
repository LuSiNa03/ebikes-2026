<?php

namespace App\Filament\Admin\Resources\PaymentResource\Pages;

use App\Filament\Admin\Resources\PaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPayments extends ListRecords
{
    protected static string $resource = PaymentResource::class;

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
                        new \App\Exports\PaymentExport($data['start_date'], $data['end_date']),
                        'laporan-pembayaran-' . now()->format('Y-m-d') . '.xlsx'
                    );
                }),
            Actions\CreateAction::make(),
        ];
    }
}

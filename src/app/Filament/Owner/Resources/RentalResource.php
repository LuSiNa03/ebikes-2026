<?php

namespace App\Filament\Owner\Resources;

use App\Filament\Owner\Resources\RentalResource\Pages;
use App\Models\Rental;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RentalResource extends Resource
{
    protected static ?string $model = Rental::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Riwayat Penyewaan';
    protected static ?string $modelLabel = 'Penyewaan';
    protected static ?string $pluralModelLabel = 'Semua Penyewaan';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Penyewa')
                    ->relationship('user', 'name')
                    ->required(),
                Forms\Components\Select::make('bike_id')
                    ->label('Sepeda')
                    ->relationship('bike', 'name', fn (Builder $query) => $query->where('user_id', auth()->id()))
                    ->required(),
                Forms\Components\DateTimePicker::make('start_time')
                    ->label('Waktu Mulai')
                    ->required(),
                Forms\Components\DateTimePicker::make('end_time')
                    ->label('Waktu Selesai')
                    ->required(),
                Forms\Components\TextInput::make('duration')
                    ->label('Durasi (Menit)')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('total_price')
                    ->label('Total Harga (Rp)')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('penalty_price')
                    ->label('Denda (Rp)')
                    ->required()
                    ->numeric()
                    ->default(0.00),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending'   => 'Menunggu Pembayaran',
                        'active'    => 'Aktif / Sedang Disewa',
                        'completed' => 'Selesai / Sudah Kembali',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.id')
                    ->label('ID User')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('user.user_code')
                    ->label('Kode Penyewa')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.rating')
                    ->label('Rating Penyewa')
                    ->formatStateUsing(fn ($state) => $state ? number_format((float) $state, 1) . '/5' : '-')
                    ->sortable(),
                Tables\Columns\TextColumn::make('bike.name')
                    ->label('Sepeda')
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_time')
                    ->label('Mulai Sewa')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_time')
                    ->label('Batas Kembali')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->label('Durasi (Menit)')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Sewa')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('late_fee')
                    ->label('Denda')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('platform_fee')
                    ->label('Fee')
                    ->money('IDR')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending'   => 'gray',
                        'active'    => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'pending'   => 'Menunggu Pembayaran',
                        'active'    => 'Aktif',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default     => $state,
                    }),
                Tables\Columns\ImageColumn::make('return_proof_image')
                    ->label('Bukti Pengembalian'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'pending'   => 'Menunggu Pembayaran',
                        'active'    => 'Aktif / Sedang Disewa',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('complete')
                    ->label('Tandai Selesai')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pengembalian Sepeda')
                    ->modalDescription('Unggah foto kondisi sepeda saat dikembalikan sebagai bukti.')
                    ->form([
                        Forms\Components\FileUpload::make('return_proof_image')
                            ->label('Foto Bukti Pengembalian')
                            ->image()
                            ->required(),
                    ])
                    ->action(function (Rental $record, array $data): void {
                        $record->update([
                            'status'             => 'completed',
                            'return_proof_image' => $data['return_proof_image'],
                        ]);
                        $record->bike->update(['status' => 'available']);
                        // Payment akan otomatis diupdate oleh RentalObserver
                    })
                    ->visible(fn (Rental $record): bool => $record->status === 'active'),
                Tables\Actions\Action::make('cancel')
                    ->label('Batalkan')
                    ->icon('heroicon-m-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Batalkan Penyewaan')
                    ->modalDescription('Apakah Anda yakin ingin membatalkan penyewaan ini? Sepeda akan dikembalikan ke status tersedia.')
                    ->action(function (Rental $record): void {
                        $record->update(['status' => 'cancelled']);
                        $record->bike->update(['status' => 'available']);
                        // Payment akan otomatis diupdate oleh RentalObserver
                    })
                    ->visible(fn (Rental $record): bool => in_array($record->status, ['active', 'pending'])),
                Tables\Actions\Action::make('rate_user')
                    ->label('Beri Rating')
                    ->icon('heroicon-m-star')
                    ->color('warning')
                    ->form([
                        Forms\Components\Select::make('rating')
                            ->label('Rating (1-5)')
                            ->options([1=>1, 2=>2, 3=>3, 4=>4, 5=>5])
                            ->required(),
                        Forms\Components\Textarea::make('comment')
                            ->label('Komentar')
                            ->maxLength(255),
                    ])
                    ->action(function (Rental $record, array $data): void {
                        \App\Models\Review::create([
                            'user_id' => auth()->id(),
                            'rental_id' => $record->id,
                            'reviewable_type' => 'user',
                            'reviewable_id' => $record->user_id,
                            'rating' => $data['rating'],
                            'comment' => $data['comment'] ?? null,
                        ]);
                    })
                    ->visible(fn (Rental $record): bool => 
                        $record->status === 'completed' &&
                        !\App\Models\Review::where('rental_id', $record->id)
                            ->where('reviewable_type', 'user')
                            ->where('user_id', auth()->id())
                            ->exists()
                    ),
                Tables\Actions\Action::make('whatsapp_customer')
                    ->label('Hubungi via WA')
                    ->icon('heroicon-m-chat-bubble-left-right')
                    ->color('success')
                    ->url(function (Rental $record) {
                        $phone = preg_replace('/[^0-9]/', '', $record->user->phone ?? '');
                        if (!$phone) return null;
                        
                        $text = "Halo {$record->user->name}, saya pemilik rental sepeda {$record->bike->name} dari Volt Ride. Terkait penyewaan dengan ID #{$record->id}...";
                        return "https://wa.me/{$phone}?text=" . urlencode($text);
                    })
                    ->openUrlInNewTab()
                    ->visible(fn (Rental $record): bool => !empty($record->user->phone)),
                Tables\Actions\Action::make('receipt')
                    ->label('Cetak Struk')
                    ->icon('heroicon-m-printer')
                    ->color('gray')
                    ->url(fn (Rental $record): string => route('rental.receipt', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (Rental $record): bool => in_array($record->status, ['active', 'completed'])),
                Tables\Actions\EditAction::make()
                    ->label('Ubah'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListRentals::route('/'),
            'edit'   => Pages\EditRental::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('bike', function (Builder $query) {
            $query->where('user_id', auth()->id());
        });
    }
}

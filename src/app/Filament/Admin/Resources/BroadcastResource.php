<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BroadcastResource\Pages;
use App\Models\Broadcast;
use App\Jobs\SendBroadcastJob;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BroadcastResource extends Resource
{
    protected static ?string $model = Broadcast::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationLabel = 'Broadcast Notifikasi';
    protected static ?string $navigationGroup = 'Manajemen Pengguna';
    protected static ?string $slug = 'broadcasts';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Broadcast')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Pengumuman')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('target')
                            ->label('Target Penerima')
                            ->options([
                                'all' => 'Semua Pengguna',
                                'users' => 'Hanya Penyewa (User)',
                                'owners' => 'Hanya Pemilik (Owner)',
                            ])
                            ->required(),
                        Forms\Components\Select::make('channel')
                            ->label('Saluran Pengiriman')
                            ->options([
                                'email' => 'Email Saja',
                                'whatsapp' => 'WhatsApp Saja',
                                'both' => 'Email & WhatsApp',
                            ])
                            ->required(),
                        Forms\Components\Textarea::make('message')
                            ->label('Isi Pesan')
                            ->required()
                            ->rows(6)
                            ->columnSpanFull(),
                    ])->columns(3),
                Forms\Components\Section::make('Status Pengiriman')
                    ->schema([
                        Forms\Components\DateTimePicker::make('sent_at')
                            ->label('Waktu Pengiriman')
                            ->disabled(),
                        Forms\Components\TextInput::make('recipient_count')
                            ->label('Jumlah Penerima')
                            ->disabled()
                            ->integer(),
                    ])->columns(2)->visible(fn ($record) => $record !== null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('target')
                    ->label('Target')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'all' => 'info',
                        'users' => 'success',
                        'owners' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('channel')
                    ->label('Saluran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'email' => 'info',
                        'whatsapp' => 'success',
                        'both' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('recipient_count')
                    ->label('Jumlah Penerima')
                    ->default(0)
                    ->sortable(),
                Tables\Columns\TextColumn::make('sent_at')
                    ->label('Terkirim Pada')
                    ->dateTime('d M Y H:i')
                    ->placeholder('Belum Dikirim')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('target')
                    ->options([
                        'all' => 'Semua Pengguna',
                        'users' => 'Hanya Penyewa (User)',
                        'owners' => 'Hanya Pemilik (Owner)',
                    ]),
                Tables\Filters\SelectFilter::make('channel')
                    ->options([
                        'email' => 'Email Saja',
                        'whatsapp' => 'WhatsApp Saja',
                        'both' => 'Email & WhatsApp',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('send')
                    ->label('Kirim')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Kirim Broadcast Ini?')
                    ->modalDescription('Pesan akan dikirimkan ke target penerima melalui saluran yang dipilih secara background process.')
                    ->action(function ($record) {
                        $record->update(['sent_at' => now()]);
                        SendBroadcastJob::dispatch($record);
                        Notification::make()
                            ->title('Broadcast pengiriman dimulai.')
                            ->success()
                            ->send();
                    })
                    ->visible(fn ($record) => $record->sent_at === null),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBroadcasts::route('/'),
            'create' => Pages\CreateBroadcast::route('/create'),
            'edit' => Pages\EditBroadcast::route('/{record}/edit'),
        ];
    }
}

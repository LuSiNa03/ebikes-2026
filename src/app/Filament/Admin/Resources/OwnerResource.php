<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OwnerResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OwnerResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon  = 'heroicon-o-building-storefront';
    protected static ?string $navigationLabel = 'Pemilik Rental (Owner)';
    protected static ?string $navigationGroup = 'Manajemen Pengguna';
    protected static ?string $slug            = 'owners';
    protected static ?int    $navigationSort  = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Owner')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->label('No. HP / WhatsApp')
                            ->maxLength(20),
                        Forms\Components\TextInput::make('password')
                            ->label('Password Baru (kosongkan jika tidak diubah)')
                            ->password()
                            ->maxLength(255)
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord),
                        Forms\Components\Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('profile_photo')
                            ->label('Foto Usaha / Tempat Rental')
                            ->directory('profile_photos')
                            ->image()
                            ->columnSpanFull(),
                    ])->columns(2),
                Forms\Components\Section::make('Status Akun')
                    ->schema([
                        Forms\Components\Toggle::make('is_approved')
                            ->label('Disetujui (Boleh Akses Panel Owner)')
                            ->helperText('Jika dimatikan, owner tidak bisa login ke panel.'),
                        Forms\Components\Toggle::make('is_banned')
                            ->label('Blokir Akun Ini')
                            ->helperText('Akun yang diblokir tidak bisa login sama sekali.'),
                        Forms\Components\DateTimePicker::make('suspended_until')
                            ->label('Bekukan Sementara Sampai')
                            ->seconds(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('owner_code')
                    ->label('Kode Owner')
                    ->badge()
                    ->color('warning')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->description(fn ($record) => $record->email),
                Tables\Columns\TextColumn::make('phone')
                    ->label('No. HP')
                    ->default('-'),
                Tables\Columns\TextColumn::make('bikes_count')
                    ->label('Jumlah Sepeda')
                    ->counts('bikes')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                Tables\Columns\TextColumn::make('bikes_sum_rentals_total_price')
                    ->label('Total Pendapatan')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((float)$state, 0, ',', '.'))
                    ->default('Rp 0'),
                Tables\Columns\IconColumn::make('is_approved')
                    ->label('Disetujui')
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-clock')
                    ->trueColor('success')
                    ->falseColor('warning'),
                Tables\Columns\IconColumn::make('is_banned')
                    ->label('Status Akun')
                    ->trueIcon('heroicon-o-lock-closed')
                    ->falseIcon('heroicon-o-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success'),
                Tables\Columns\TextColumn::make('suspended_until')
                    ->label('Dibekukan Sampai')
                    ->dateTime('d M Y H:i')
                    ->placeholder('-')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Bergabung')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('Status Approval')
                    ->trueLabel('Disetujui')
                    ->falseLabel('Menunggu Approval')
                    ->placeholder('Semua'),
                Tables\Filters\TernaryFilter::make('is_banned')
                    ->label('Status Akun')
                    ->trueLabel('Diblokir')
                    ->falseLabel('Aktif')
                    ->placeholder('Semua'),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Setujui Owner Ini?')
                    ->modalDescription(fn ($record) => "Owner \"{$record->name}\" akan diizinkan akses panel Owner dan menambah sepeda.")
                    ->action(function ($record) {
                        $record->update(['is_approved' => true]);
                        activity()
                            ->performedOn($record)
                            ->causedBy(auth()->user())
                            ->log('Owner disetujui');
                        Notification::make()
                            ->title("Owner {$record->name} telah disetujui.")
                            ->success()
                            ->send();
                    })
                    ->visible(fn ($record) => !$record->is_approved),
                Tables\Actions\Action::make('reject')
                    ->label('Cabut Akses')
                    ->icon('heroicon-o-x-circle')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['is_approved' => false]);
                        activity()
                            ->performedOn($record)
                            ->causedBy(auth()->user())
                            ->log('Akses owner dicabut');
                        Notification::make()
                            ->title("Akses owner {$record->name} telah dicabut.")
                            ->warning()
                            ->send();
                    })
                    ->visible(fn ($record) => $record->is_approved),
                Tables\Actions\Action::make('ban')
                    ->label('Blokir')
                    ->icon('heroicon-o-lock-closed')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['is_banned' => true, 'is_approved' => false]);
                        activity()
                            ->performedOn($record)
                            ->causedBy(auth()->user())
                            ->log('Akun owner diblokir');
                        Notification::make()
                            ->title("Akun {$record->name} telah diblokir.")
                            ->danger()
                            ->send();
                    })
                    ->visible(fn ($record) => !$record->is_banned),
                Tables\Actions\Action::make('unban')
                    ->label('Buka Blokir')
                    ->icon('heroicon-o-lock-open')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['is_banned' => false, 'suspended_until' => null]);
                        activity()
                            ->performedOn($record)
                            ->causedBy(auth()->user())
                            ->log('Blokir akun owner dibuka');
                    })
                    ->visible(fn ($record) => $record->is_banned),
                Tables\Actions\Action::make('suspend_7_days')
                    ->label('Bekukan 7 Hari')
                    ->icon('heroicon-o-clock')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['suspended_until' => now()->addDays(7), 'is_approved' => false]))
                    ->visible(fn ($record) => !$record->is_banned),
                Tables\Actions\EditAction::make()->label('Edit'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('bulk_approve')
                        ->label('Setujui Terpilih')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['is_approved' => true])),
                    Tables\Actions\BulkAction::make('bulk_ban')
                        ->label('Blokir Terpilih')
                        ->icon('heroicon-o-lock-closed')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['is_banned' => true, 'is_approved' => false])),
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
            'index'  => Pages\ListOwners::route('/'),
            'create' => Pages\CreateOwner::route('/create'),
            'edit'   => Pages\EditOwner::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('roles', fn (Builder $q) => $q->where('name', 'pemilik_rental'));
    }
}

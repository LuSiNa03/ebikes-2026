<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Filament\Admin\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Penyewa (User)';

    public static function form(Form $form): Form
    {
        return $form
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
                Forms\Components\TextInput::make('password')
                    ->label('Password Baru (kosongkan jika tidak diubah)')
                    ->password()
                    ->maxLength(255)
                    ->dehydrated(fn ($state) => filled($state)),
                Forms\Components\Textarea::make('address')
                    ->label('Alamat Lengkap')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('rating')
                    ->label('Rating (Diberikan oleh Admin)')
                    ->numeric()
                    ->step(0.1)
                    ->minValue(0)
                    ->maxValue(5)
                    ->default(5.0),
                Forms\Components\Toggle::make('is_banned')
                    ->label('Blokir/Bekukan Akun Ini'),
                Forms\Components\DateTimePicker::make('suspended_until')
                    ->label('Bekukan Sementara Sampai')
                    ->seconds(false)
                    ->helperText('Kosongkan jika akun tidak sedang dibekukan sementara.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('user_code')
                    ->label('Kode User')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->description(fn ($record) => $record->email),
                Tables\Columns\TextColumn::make('roles.name')
                    ->label('Role')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match($state) {
                        'pemilik_rental' => 'Pemilik Rental',
                        'user'           => 'Customer',
                        default          => ucfirst($state),
                    })
                    ->color(fn ($state) => match($state) {
                        'pemilik_rental' => 'success',
                        'user'           => 'info',
                        default          => 'gray',
                    }),
                Tables\Columns\TextColumn::make('address')
                    ->label('Alamat')
                    ->limit(25)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('rating')
                    ->label('⭐ Rating')
                    ->numeric(decimalPlaces: 1)
                    ->sortable(),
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
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Bergabung')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('roles')
                    ->label('Filter Role')
                    ->relationship('roles', 'name')
                    ->options([
                        'pemilik_rental' => 'Pemilik Rental',
                        'user'           => 'Customer',
                    ])
                    ->placeholder('Semua Role'),
                Tables\Filters\TernaryFilter::make('is_banned')
                    ->label('Status Akun')
                    ->trueLabel('Diblokir')
                    ->falseLabel('Aktif')
                    ->placeholder('Semua Status'),
            ])
             ->actions([
                Tables\Actions\Action::make('ban')
                    ->label('Blokir')
                    ->icon('heroicon-o-lock-closed')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Blokir Akun Ini?')
                    ->modalDescription(fn ($record) => "Akun \"{$record->name}\" akan diblokir dan tidak bisa login.")
                    ->action(function ($record) {
                        $record->update(['is_banned' => true]);
                        activity()
                            ->performedOn($record)
                            ->causedBy(auth()->user())
                            ->log('Akun pengguna diblokir');
                    })
                    ->visible(fn ($record) => !$record->is_banned),
                Tables\Actions\Action::make('unban')
                    ->label('Buka Blokir')
                    ->icon('heroicon-o-lock-open')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Buka Blokir Akun Ini?')
                    ->modalDescription(fn ($record) => "Akun \"{$record->name}\" akan diaktifkan kembali.")
                    ->action(function ($record) {
                        $record->update(['is_banned' => false, 'suspended_until' => null]);
                        activity()
                            ->performedOn($record)
                            ->causedBy(auth()->user())
                            ->log('Blokir akun pengguna dibuka');
                    })
                    ->visible(fn ($record) => $record->is_banned),
                Tables\Actions\Action::make('suspend_7_days')
                    ->label('Bekukan 7 Hari')
                    ->icon('heroicon-o-clock')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['suspended_until' => now()->addDays(7)]))
                    ->visible(fn ($record) => !$record->is_banned),
                Tables\Actions\EditAction::make()
                    ->label('Edit'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('bulk_ban')
                        ->label('Blokir Terpilih')
                        ->icon('heroicon-o-lock-closed')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['is_banned' => true])),
                    Tables\Actions\BulkAction::make('bulk_unban')
                        ->label('Buka Blokir Terpilih')
                        ->icon('heroicon-o-lock-open')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['is_banned' => false])),
                    Tables\Actions\DeleteBulkAction::make()->label('Hapus'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('roles', function (Builder $query) {
            $query->where('name', 'user');
        });
    }
}

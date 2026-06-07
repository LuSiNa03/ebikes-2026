<?php

namespace App\Filament\Admin\Resources;

use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Filament\Tables\Columns\TextColumn;
use Spatie\Activitylog\ActivitylogServiceProvider;
use Z3d0X\FilamentLogger\Resources\ActivityResource as BaseActivityResource;

class ActivityResource extends BaseActivityResource
{
    protected static ?string $navigationLabel = 'Log Aktivitas';
    protected static ?string $navigationIcon  = 'heroicon-o-clipboard-document-list';
    protected static ?int    $navigationSort  = 99;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('log_name')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn ($state) => ucwords($state))
                    ->color(fn ($state) => match(strtolower((string)$state)) {
                        'access'   => 'danger',
                        'resource' => 'success',
                        'model'    => 'warning',
                        default    => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('event')
                    ->label('Kegiatan')
                    ->formatStateUsing(fn ($state) => match($state) {
                        'created' => 'Dibuat',
                        'updated' => 'Diperbarui',
                        'deleted' => 'Dihapus',
                        'login'   => 'Login',
                        'logout'  => 'Logout',
                        default   => ucfirst((string)$state),
                    })
                    ->sortable(),

                TextColumn::make('subject_type')
                    ->label('Subjek')
                    ->formatStateUsing(function ($state, Model $record) {
                        if (!$state) return '-';
                        return Str::of($state)->afterLast('\\')->headline() . ' #' . $record->subject_id;
                    }),

                TextColumn::make('causer.name')
                    ->label('Pengguna')
                    ->default('-'),

                TextColumn::make('created_at')
                    ->label('Tercatat pada')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])

            ->filters([

                // ── Filter Jenis ──
                SelectFilter::make('log_name')
                    ->label('Jenis Aktivitas')
                    ->options([
                        'resource' => '📁 Resource (CRUD Data)',
                        'access'   => '🔐 Access (Login/Logout)',
                        'model'    => '🗃️ Model',
                    ])
                    ->placeholder('Semua Jenis'),

                // ── Filter Kegiatan ──
                SelectFilter::make('event')
                    ->label('Kegiatan')
                    ->options([
                        'created' => '✅ Dibuat',
                        'updated' => '✏️ Diperbarui',
                        'deleted' => '🗑️ Dihapus',
                        'login'   => '🔓 Login',
                        'logout'  => '🔒 Logout',
                    ])
                    ->placeholder('Semua Kegiatan'),

                // ── Filter Role Pengguna ──
                Filter::make('role_pengguna')
                    ->label('Role Pengguna')
                    ->form([
                        Select::make('role')
                            ->label('Filter berdasarkan Role')
                            ->options([
                                'super_admin'    => '👑 Super Admin',
                                'pemilik_rental' => '🏪 Pemilik Rental',
                                'user'           => '👤 Customer',
                            ])
                            ->placeholder('Semua Role')
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (empty($data['role'])) return $query;
                        return $query->whereHas('causer', function ($q) use ($data) {
                            $q->whereHas('roles', fn ($r) => $r->where('name', $data['role']));
                        });
                    })
                    ->indicateUsing(function (array $data): ?string {
                        return match($data['role'] ?? null) {
                            'super_admin'    => 'Role: Super Admin',
                            'pemilik_rental' => 'Role: Pemilik Rental',
                            'user'           => 'Role: Customer',
                            default          => null,
                        };
                    }),

                // ── Filter Pengguna (nama) ──
                Filter::make('pengguna')
                    ->label('Nama Pengguna')
                    ->form([
                        TextInput::make('nama')
                            ->label('Cari nama pengguna')
                            ->placeholder('Ketik nama...'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['nama'] ?? null,
                            fn ($q, $v) => $q->whereHas('causer', fn ($q2) => $q2->where('name', 'like', "%$v%"))
                        );
                    }),

                // ── Filter Tanggal ──
                Filter::make('tanggal')
                    ->label('Rentang Tanggal')
                    ->form([
                        DatePicker::make('dari')
                            ->label('Dari Tanggal')
                            ->displayFormat('d/m/Y'),
                        DatePicker::make('sampai')
                            ->label('Sampai Tanggal')
                            ->displayFormat('d/m/Y'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['dari'] ?? null,   fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                            ->when($data['sampai'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d));
                    })
                    ->indicateUsing(function (array $data): array {
                        $out = [];
                        if (!empty($data['dari']))   $out[] = 'Dari: ' . $data['dari'];
                        if (!empty($data['sampai'])) $out[] = 'Sampai: ' . $data['sampai'];
                        return $out;
                    }),

            ])
            ->filtersFormColumns(2)
            ->filtersFormWidth(\Filament\Support\Enums\MaxWidth::TwoExtraLarge)
            ->defaultSort('created_at', 'desc')
            ->bulkActions([]);
    }

    public static function getModel(): string
    {
        return ActivitylogServiceProvider::determineActivityModel();
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Admin\Resources\ActivityResource\Pages\ListActivities::route('/'),
            'view'  => \App\Filament\Admin\Resources\ActivityResource\Pages\ViewActivity::route('/{record}'),
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Monitoring';
    }

    public static function canCreate(): bool
    {
        return false;
    }
}

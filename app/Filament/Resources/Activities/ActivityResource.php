<?php

namespace App\Filament\Resources\Activities;

use App\Filament\Resources\Activities\Pages;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Log Aktivitas';

    protected static string | \UnitEnum | null $navigationGroup = 'Administrasi';

    protected static ?string $modelLabel = 'Log Aktivitas';

    protected static ?string $pluralModelLabel = 'Log Aktivitas';

    protected static ?int $navigationSort = 7;

    // Activity log bersifat global, bukan milik satu unit (tidak punya relasi "unit").
    protected static bool $isScopedToTenant = false;

    // Hanya Pengurus Yayasan yang bisa melihat log global
    public static function canViewAny(): bool
    {
        return Auth::user()?->role === 'yayasan';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i:s')
                    ->sortable(),

                TextColumn::make('causer.name')
                    ->label('Oleh')
                    ->default('Sistem')
                    ->searchable(),

                TextColumn::make('subject_type')
                    ->label('Modul')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'App\\Models\\Barang' => 'Data Barang',
                        'App\\Models\\User' => 'Pengguna',
                        'App\\Models\\Kategori' => 'Kategori',
                        'App\\Models\\Lokasi' => 'Lokasi',
                        default => $state ? class_basename($state) : '-',
                    }),

                TextColumn::make('description')
                    ->label('Aksi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'created' => 'Ditambahkan',
                        'updated' => 'Diubah',
                        'deleted' => 'Dihapus',
                        default => $state,
                    }),

                TextColumn::make('properties')
                    ->label('Detail Perubahan')
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->description === 'updated' && isset($state['old']) && isset($state['attributes'])) {
                            $changes = [];
                            foreach ($state['attributes'] as $key => $newValue) {
                                $oldValue = $state['old'][$key] ?? 'Kosong';
                                $newValue = $newValue ?? 'Kosong';
                                $changes[] = "<strong>" . ucfirst(str_replace('_', ' ', $key)) . "</strong>: " . e($oldValue) . " &rarr; " . e($newValue);
                            }
                            return new HtmlString(implode('<br>', $changes));
                        }
                        if ($record->description === 'created') {
                            return 'Data baru berhasil dibuat.';
                        }
                        if ($record->description === 'deleted') {
                            return 'Data telah dihapus.';
                        }
                        return '-';
                    })
                    ->wrap(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->actions([])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivities::route('/'),
        ];
    }
}

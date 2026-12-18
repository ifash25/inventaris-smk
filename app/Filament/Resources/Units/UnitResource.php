<?php

namespace App\Filament\Resources\Units;

use App\Filament\Resources\Units\Pages\CreateUnit;
use App\Filament\Resources\Units\Pages\EditUnit;
use App\Filament\Resources\Units\Pages\ListUnits;
use App\Filament\Resources\Units\Schemas\UnitForm;
use App\Filament\Resources\Units\Tables\UnitsTable;
use App\Models\Unit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class UnitResource extends Resource
{
    protected static ?string $model = Unit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Unit Sekolah / Lembaga';

    protected static string | \UnitEnum | null $navigationGroup = 'Administrasi';

    protected static ?string $modelLabel = 'Unit';

    protected static ?string $pluralModelLabel = 'Unit Sekolah / Lembaga';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'nama_unit';

    // Unit adalah tenant, jadi resource ini tidak boleh di-scope ke tenant.
    protected static bool $isScopedToTenant = false;

    public static function canViewAny(): bool
    {
        return Auth::user()?->role === 'yayasan';
    }

    public static function canDelete($record): bool
    {
        // Jangan izinkan hapus unit yang masih memiliki barang atau user.
        return ! $record->barangs()->exists() && ! $record->users()->exists();
    }

    public static function form(Schema $schema): Schema
    {
        return UnitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UnitsTable::configure($table);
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
            'index' => ListUnits::route('/'),
            'create' => CreateUnit::route('/create'),
            'edit' => EditUnit::route('/{record}/edit'),
        ];
    }
}

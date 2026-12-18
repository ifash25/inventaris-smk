<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Kelola Pengguna';

    protected static string | \UnitEnum | null $navigationGroup = 'Administrasi';

    protected static ?string $modelLabel = 'Pengguna';

    protected static ?string $pluralModelLabel = 'Pengguna';

    protected static ?int $navigationSort = 5;

    // Agar Pengurus Yayasan bisa mengelola pengguna secara global
    protected static bool $isScopedToTenant = false;

    public static function canViewAny(): bool
    {
        return Auth::user()?->role === 'yayasan';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Lengkap Petugas')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Alamat Email (Login)')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('password')
                    ->label('Kata Sandi')
                    ->password()
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                    ->required(fn (string $context): bool => $context === 'create')
                    ->maxLength(255),

                Select::make('role')
                    ->label('Peran / Hak Akses')
                    ->options([
                        'yayasan' => 'Pengurus Yayasan (Akses Semua Unit)',
                        'admin_unit' => 'Petugas Sarpras Unit Sekolah',
                    ])
                    ->default('admin_unit')
                    ->required()
                    ->live(),

                Select::make('unit_id')
                    ->label('Penempatan Unit Sekolah')
                    ->relationship('unit', 'nama_unit')
                    ->searchable()
                    ->preload()
                    ->required(fn ($get) => $get('role') === 'admin_unit')
                    ->visible(fn ($get) => $get('role') === 'admin_unit'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Petugas')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                TextColumn::make('role')
                    ->label('Peran')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'yayasan' => 'success',
                        'admin_unit' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'yayasan' => 'Pengurus Yayasan',
                        'admin_unit' => 'Admin Unit',
                        default => $state ?? '-',
                    }),

                TextColumn::make('unit.nama_unit')
                    ->label('Unit Sekolah')
                    ->placeholder('Semua Unit (Yayasan)')
                    ->sortable(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}

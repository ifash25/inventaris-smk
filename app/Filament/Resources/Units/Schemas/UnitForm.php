<?php

namespace App\Filament\Resources\Units\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_unit')
                    ->label('Kode Unit')
                    ->helperText('Singkatan unik, contoh: SD, SMP, SMK, RQ, MTs')
                    ->required()
                    ->maxLength(20)
                    ->unique(ignoreRecord: true),

                TextInput::make('nama_unit')
                    ->label('Nama Unit / Lembaga')
                    ->helperText('Nama lengkap, contoh: SD Al-Irsyad, Lembaga Tahfidz')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}

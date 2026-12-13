<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['kode_unit' => 'SD', 'nama_unit' => 'SD Al-Irsyad'],
            ['kode_unit' => 'SMP', 'nama_unit' => 'SMP Al-Irsyad'],
            ['kode_unit' => 'SMK', 'nama_unit' => 'SMK Informatika Al-Irsyad'],
            ['kode_unit' => 'RQ', 'nama_unit' => 'Rumah Quran (RQ)'],
        ];

        foreach ($units as $unit) {
            Unit::firstOrCreate(['kode_unit' => $unit['kode_unit']], $unit);
        }
    }
}

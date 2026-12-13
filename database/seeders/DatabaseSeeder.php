<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UnitSeeder::class,
        ]);

        // Akun pengurus yayasan (akses seluruh unit)
        User::firstOrCreate(
            ['email' => 'yayasan@example.com'],
            [
                'name' => 'Pengurus Yayasan',
                'password' => 'password',
                'role' => 'yayasan',
                'unit_id' => null,
            ],
        );

        // Akun admin unit (mis. SMK)
        $smk = Unit::where('kode_unit', 'SMK')->first();

        User::firstOrCreate(
            ['email' => 'smk@example.com'],
            [
                'name' => 'Admin SMK',
                'password' => 'password',
                'role' => 'admin_unit',
                'unit_id' => $smk?->id,
            ],
        );
    }
}

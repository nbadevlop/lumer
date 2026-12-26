<?php

namespace Database\Seeders;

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
            UserSeeder::class,
            RuangKuliahSeeder::class,
            DosenSeeder::class,
            FakultasProdiSeeder::class,
            GedungRuangKuliahSeeder::class,
            KelasSeeder::class,
            PerwalianSeeder::class,
            MataKuliahSeeder::class,
            JadwalKuliahSeeder::class,
        ]);
            }
}

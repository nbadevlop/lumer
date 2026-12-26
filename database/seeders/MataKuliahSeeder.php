<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel mata_kuliah terlebih dahulu dengan aman
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('mata_kuliah')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
}
}
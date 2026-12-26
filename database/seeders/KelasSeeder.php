<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel kelas terlebih dahulu dengan aman
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('kelas')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $now = Carbon::now();

        // Ambil semua data program studi untuk relasi (foreign key `prodi_id` dan `kode_prodi`)
        $listProdi = DB::table('program_studi')->get();

        if ($listProdi->isEmpty()) {
            $this->command->info('Data program studi masih kosong! Harap jalankan Seeding Program Studi terlebih dahulu.');
            return;
        }

        // Tentukan 4 tahun angkatan (misalnya dari 2023 sampai 2026)
        $angkatanList = [2023, 2024, 2025, 2026];
        
        // 5 Pilihan kelas sesuai permintaan
        $namaKelasList = ['A', 'B', 'C', 'D', 'E'];

        $dataKelas = [];

        foreach ($listProdi as $prodi) {
            foreach ($angkatanList as $angkatan) {
                // Ambil 2 digit terakhir dari tahun angkatan (contoh: 2026 menjadi "26")
                $tahunDuaDigit = substr((string)$angkatan, -2);

                foreach ($namaKelasList as $namaKelas) {
                    // Format singkatan: [kode_prodi][2 digit tahun][nama_kelas] -> Contoh: AK26A, IF25B
                    $singkatan = strtoupper($prodi->kode_prodi) . $tahunDuaDigit . $namaKelas;

                    $dataKelas[] = [
                        'prodi_id'   => $prodi->id,
                        'angkatan'   => $angkatan,
                        'nama_kelas' => $namaKelas,
                        'singkatan'  => $singkatan,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }

        // Masukkan data ke database secara batching (Total: 21 prodi x 4 angkatan x 5 kelas = 420 data kelas)
        foreach (array_chunk($dataKelas, 150) as $chunk) {
            DB::table('kelas')->insert($chunk);
        }
    }
}

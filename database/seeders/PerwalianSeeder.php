<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PerwalianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel kelas_perwalian terlebih dahulu dengan aman
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('kelas_perwalian')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $now = Carbon::now();

        // Ambil ID dosen yang tersedia (1 sampai 700)
        $dosenIds = DB::table('dosen')->pluck('id')->toArray();
        
        if (empty($dosenIds)) {
            $this->command->info('Data dosen masih kosong! Harap jalankan Seeder Dosen terlebih dahulu.');
            return;
        }

        // Acak urutan ID dosen agar distribusi dosen wali bervariasi
        shuffle($dosenIds);

        $dataPerwalian = [];
        $dosenIndex = 0;
        $totalDosen = count($dosenIds);

        // Petakan kelas dari ID 1 sampai 420
        for ($kelasId = 1; $kelasId <= 420; $kelasId++) {
            // Pastikan kelas tersebut benar-benar ada di database untuk mencegah error foreign key
            $cekKelas = DB::table('kelas')->where('id', $kelasId)->exists();
            
            if (!$cekKelas) {
                continue; // Lewati jika ID kelas tidak ditemukan
            }

            // Ambil ID dosen secara berurutan dari array yang sudah di-acak
            $dosenWaliId = $dosenIds[$dosenIndex];

            $dataPerwalian[] = [
                'kelas_id'     => $kelasId,
                'dosen_wali_id'=> $dosenWaliId,
                'created_at'   => $now,
                'updated_at'   => $now,
            ];

            // Geser index dosen untuk kelas berikutnya
            $dosenIndex++;
            
            // Jika dosen sudah habis terpakai tapi kelas masih ada, acak ulang (shuffle) agar bisa digunakan kembali
            if ($dosenIndex >= $totalDosen) {
                shuffle($dosenIds);
                $dosenIndex = 0;
            }
        }

        // Masukkan data ke database secara batching
        foreach (array_chunk($dataPerwalian, 150) as $chunk) {
            DB::table('kelas_perwalian')->insert($chunk);
        }
    }
}
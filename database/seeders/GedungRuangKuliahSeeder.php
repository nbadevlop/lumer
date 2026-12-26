<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GedungRuangKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel terkait dengan aman (matikan foreign key check sementara)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('ruang_kuliah')->truncate();
        DB::table('gedung')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $now = Carbon::now();

        // 1. Data 14 Gedung Kuliah Terpadu / Fakultas
        $gedungList = [
            ['kode_gedung' => 'GA', 'nama_gedung' => 'Gedung Kuliah Bersama A (GKB A)'],
            ['kode_gedung' => 'GB', 'nama_gedung' => 'Gedung Kuliah Bersama B (GKB B)'],
            ['kode_gedung' => 'GC', 'nama_gedung' => 'Gedung Kuliah Bersama C (GKB C)'],
            ['kode_gedung' => 'GD', 'nama_gedung' => 'Gedung Kuliah Bersama D (GKB D)'],
            ['kode_gedung' => 'GE', 'nama_gedung' => 'Gedung Kuliah Bersama E (GKB E)'],
            ['kode_gedung' => 'GF', 'nama_gedung' => 'Gedung Kuliah Bersama F (GKB F)'],
            ['kode_gedung' => 'FT', 'nama_gedung' => 'Gedung Fakultas Teknik'],
            ['kode_gedung' => 'FEB', 'nama_gedung' => 'Gedung Fakultas Ekonomi & Bisnis'],
            ['kode_gedung' => 'FIK', 'nama_gedung' => 'Gedung Fakultas Ilmu Komputer'],
            ['kode_gedung' => 'FK', 'nama_gedung' => 'Gedung Fakultas Kedokteran'],
            ['kode_gedung' => 'FH', 'nama_gedung' => 'Gedung Fakultas Hukum'],
            ['kode_gedung' => 'FISIP', 'nama_gedung' => 'Gedung Fakultas Ilmu Sosial & Politik'],
            ['kode_gedung' => 'FKIP', 'nama_gedung' => 'Gedung Fakultas Keguruan & Ilmu Pendidikan'],
            ['kode_gedung' => 'FP', 'nama_gedung' => 'Gedung Fakultas Pertanian'],
        ];

        $dataRuang = [];

        // 2. Insert Gedung dan Generate Ruang Kuliah Berdasarkan Relasinya
        foreach ($gedungList as $gedung) {
            // Insert data gedung dan ambil id yang baru digenerate (sebagai FK)
            $gedungId = DB::table('gedung')->insertGetId([
                'kode_gedung' => $gedung['kode_gedung'],
                'nama_gedung' => $gedung['nama_gedung'],
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);

            // Ketentuan: 1 Gedung memiliki 4 Lantai
            for ($lantai = 1; $lantai <= 4; $lantai++) {
                
                // Ketentuan: Setiap Lantai memiliki 8 Ruang
                for ($r = 1; $r <= 8; $r++) {
                    $noRuangFormatted = str_pad($r, 2, '0', STR_PAD_LEFT);
                    
                    // Kode ruang unik (Contoh: GA-L1-01, FT-L2-05)
                    $kodeRuang = strtoupper($gedung['kode_gedung']) . "-L{$lantai}-{$noRuangFormatted}";
                    
                    // Nama Ruang bernuansa dunia kampus
                    $namaRuang = "Ruang Kuliah " . $lantai . $noRuangFormatted ;

                    $dataRuang[] = [
                        'gedung_id'       => $gedungId,
                        'kode_ruang'      => $kodeRuang,
                        'nama_ruang'      => $namaRuang,
                        'lantai'          => $lantai,
                        'kapasitas_kursi' => 30, // Disesuaikan dengan kapasitas ideal per kelas (25-30)
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ];
                }
            }
        }

        // Insert data ruang kuliah secara batching untuk efisiensi performa (Total: 14 gedung x 4 lantai x 8 ruang = 448 ruangan)
        foreach (array_chunk($dataRuang, 200) as $chunk) {
            DB::table('ruang_kuliah')->insert($chunk);
        }
    }
}

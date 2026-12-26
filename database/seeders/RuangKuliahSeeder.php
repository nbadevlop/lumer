<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RuangKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel ruang_kuliah terlebih dahulu
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('ruang_kuliah')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Ambil seluruh data gedung (id dan kode_gedung) dari tabel gedung
        $gedungs = DB::table('gedung')->select('id', 'kode_gedung')->get();

        $dataRuang = [];
        $now = Carbon::now();

        // Loop untuk setiap gedung
        foreach ($gedungs as $gedung) {
            
            // Loop untuk 10 Lantai
            for ($lantai = 1; $lantai <= 5; $lantai++) {
                
                // Nama lantai sesuai dunia perkuliahan
                $namaLantai = "Lantai " . $lantai;

                // Loop untuk 16 Ruangan di setiap lantai
                for ($r = 1; $r <= 8; $r++) {
                    $noRuangFormatted = str_pad($r, 2, '0', STR_PAD_LEFT);
                    
                    // Kode ruang dibuat unik dengan menyertakan kode gedung, lantai, dan nomor ruang
                    // Contoh: GDL1-L1-01, GDL1-L1-02, dst., sehingga antar gedung tidak akan pernah sama
                    $kodeRuang = strtoupper($gedung->kode_gedung) . "-L{$lantai}-{$noRuangFormatted}";
                    
                    // Nama Ruang
                    $namaRuang = "Ruang Kuliah " . $lantai . $noRuangFormatted . " (" . $namaLantai . ")";

                    $dataRuang[] = [
                        'gedung_id'       => $gedung->id,
                        'kode_ruang'      => $kodeRuang,
                        'nama_ruang'      => $namaRuang,
                        'lantai'          => $lantai,
                        'kapasitas_kursi' => 40,
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ];
                }
            }
        }

        // Insert data ke database secara bertahap (chunking)
        // Total data: 26 Gedung x 10 Lantai x 16 Ruang = 4.160 Ruangan unik
        foreach (array_chunk($dataRuang, 500) as $chunk) {
            DB::table('ruang_kuliah')->insert($chunk);
        }
    }
}
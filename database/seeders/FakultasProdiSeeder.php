<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FakultasProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel program_studi dan fakultas terlebih dahulu dengan aman
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('program_studi')->truncate();
        DB::table('fakultas')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $now = Carbon::now();

        // 1. Data 6 Fakultas
        $fakultasData = [
            ['kode_fakultas' => 'FT', 'nama_fakultas' => 'Fakultas Teknik'],
            ['kode_fakultas' => 'FEB', 'nama_fakultas' => 'Fakultas Ekonomi dan Bisnis'],
            ['kode_fakultas' => 'FILKOM', 'nama_fakultas' => 'Fakultas Ilmu Komputer'],
            ['kode_fakultas' => 'FK', 'nama_fakultas' => 'Fakultas Kedokteran'],
            ['kode_fakultas' => 'FH', 'nama_fakultas' => 'Fakultas Hukum'],
            ['kode_fakultas' => 'FISIP', 'nama_fakultas' => 'Fakultas Ilmu Sosial dan Ilmu Politik'],
        ];

        foreach ($fakultasData as $fak) {
            // Insert fakultas dan ambil ID-nya untuk relasi ke program studi
            $fakultasId = DB::table('fakultas')->insertGetId([
                'kode_fakultas' => $fak['kode_fakultas'],
                'nama_fakultas' => $fak['nama_fakultas'],
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);

            // 2. Mendefinisikan Program Studi (3 - 5 prodi per fakultas, jenjang S1)
            $prodiList = [];

            switch ($fak['kode_fakultas']) {
                case 'FT': // 4 Prodi
                    $prodiList = [
                        ['kode_prodi' => 'TS', 'nama_prodi' => 'Teknik Sipil'],
                        ['kode_prodi' => 'TM', 'nama_prodi' => 'Teknik Mesin'],
                        ['kode_prodi' => 'TE', 'nama_prodi' => 'Teknik Elektro'],
                        ['kode_prodi' => 'TI', 'nama_prodi' => 'Teknik Industri'],
                    ];
                    break;
                case 'FEB': // 4 Prodi
                    $prodiList = [
                        ['kode_prodi' => 'AKT', 'nama_prodi' => 'Akuntansi'],
                        ['kode_prodi' => 'MNJ', 'nama_prodi' => 'Manajemen'],
                        ['kode_prodi' => 'EP', 'nama_prodi' => 'Ekonomi Pembangunan'],
                        ['kode_prodi' => 'ES', 'nama_prodi' => 'Ekonomi Syariah'],
                    ];
                    break;
                case 'FILKOM': // 3 Prodi
                    $prodiList = [
                        ['kode_prodi' => 'IF', 'nama_prodi' => 'Teknik Informatika'],
                        ['kode_prodi' => 'SI', 'nama_prodi' => 'Sistem Informasi'],
                        ['kode_prodi' => 'TIK', 'nama_prodi' => 'Teknologi Informasi'],
                    ];
                    break;
                case 'FK': // 3 Prodi
                    $prodiList = [
                        ['kode_prodi' => 'PD', 'nama_prodi' => 'Pendidikan Dokter'],
                        ['kode_prodi' => 'IK', 'nama_prodi' => 'Ilmu Keperawatan'],
                        ['kode_prodi' => 'IG', 'nama_prodi' => 'Ilmu Gizi'],
                    ];
                    break;
                case 'FH': // 3 Prodi
                    $prodiList = [
                        ['kode_prodi' => 'IH', 'nama_prodi' => 'Ilmu Hukum'],
                        ['kode_prodi' => 'HBS', 'nama_prodi' => 'Hukum Bisnis'],
                        ['kode_prodi' => 'HIU', 'nama_prodi' => 'Hukum Internasional'],
                    ];
                    break;
                case 'FISIP': // 4 Prodi
                    $prodiList = [
                        ['kode_prodi' => 'Ikom', 'nama_prodi' => 'Ilmu Komunikasi'],
                        ['kode_prodi' => 'HI', 'nama_prodi' => 'Hubungan Internasional'],
                        ['kode_prodi' => 'SOS', 'nama_prodi' => 'Sosiologi'],
                        ['kode_prodi' => 'AP', 'nama_prodi' => 'Administrasi Publik'],
                    ];
                    break;
            }

            // Masukkan data program studi ke database dengan foreign key `fakultas_id` dan jenjang 'S1'
            foreach ($prodiList as $prodi) {
                DB::table('program_studi')->insert([
                    'fakultas_id' => $fakultasId,
                    'kode_prodi'  => $prodi['kode_prodi'],
                    'nama_prodi'  => $prodi['nama_prodi'],
                    'jenjang'     => 'S1',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Kosongkan tabel terkait dengan aman (matikan foreign key check sementara)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('dosen')->truncate();
        // Jika ingin menghapus user khusus dosen saja, atau truncate total:
        DB::table('users')->where('role', 'Dosen')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $now = Carbon::now();
        
        // Daftar nama depan dan belakang acak untuk variasi nama dosen
        $depan = ['Dr. ', 'Prof. Dr. ', 'Ir. ', 'Drs. ', 'M.Si., ', 'H. ', 'Dr. H. ', ''];
        $namaAwal = ['Agus', 'Budi', 'Siti', 'Dewi', 'Ahmad', 'Slamet', 'Eko', 'Rina', 'Joko', 'Sri', 'Hendra', 'Nur', 'Maya', 'Dedi', 'Fitri', 'Rahmat', 'Wahyudi', 'Indah', 'Yudi', 'Fajar'];
        $namaTengah = ['Sufyan', 'Santoso', 'Wijaya', 'Kusuma', 'Pratama', 'Hidayat', 'Saputra', 'Nugroho', 'Setiawan', 'Ramadhan', 'Firmansyah', 'Gunawan', 'Permana', 'Santana'];
        $namaBelakang = ['M.Kom.', 'M.T.', 'M.Pd.', 'M.E.', 'Ph.D.', 'M.Sc.', 'M.Ak.', 'M.M.', 'S.T., M.T.', 'S.Kom., M.Kom.'];

        $batchUsers = [];
        $batchDosen = [];
        
        // Target: 700 Dosen
        for ($i = 1; $i <= 700; $i++) {
            // Generate NIDN unik 8 digit (contoh: 0001012601 hingga seterusnya)
            $nidn = '00' . str_pad($i, 6, '0', STR_PAD_LEFT);
            
            // Random kombinasi nama
            $gelarDepan = $depan[array_rand($depan)];
            $nawal = $namaAwal[array_rand($namaAwal)];
            $ntengah = $namaTengah[array_rand($namaTengah)];
            $gbelakang = $namaBelakang[array_rand($namaBelakang)];
            
            $namaDosen = trim($gelarDepan . $nawal . ' ' . $ntengah . ', ' . $gbelakang);
            $email = 'dosen.' . $i . '@kampus.ac.id';

            // Masukkan ke array batch users
            $userId = DB::table('users')->insertGetId([
                'email'               => $email,
                'password'            => Hash::make('dosen123'),
                'role'                => 'Dosen',
                'is_default_password' => true,
                'created_at'          => $now,
                'updated_at'          => $now,
            ]);

            // Masukkan ke array batch dosen yang berelasi dengan user_id
            $batchDosen[] = [
                'user_id'       => $userId,
                'nidn'          => $nidn,
                'nama_dosen'    => $namaDosen,
                'gelar_depan'   => null, // Sesuaikan jika ingin diisi terpisah
                'gelar_belakang'=> null, // Sesuaikan jika ingin diisi terpisah
                'created_at'    => $now,
                'updated_at'    => $now,
            ];

            // Insert per 500 data agar memori tidak overload
            if (count($batchDosen) >= 500) {
                DB::table('dosen')->insert($batchDosen);
                $batchDosen = [];
            }
        }

        // Sisa insert terakhir jika ada
        if (!empty($batchDosen)) {
            DB::table('dosen')->insert($batchDosen);
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JadwalKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel jadwal kuliah terlebih dahulu dengan aman
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('jadwal_kuliah')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $now = Carbon::now();

        // Ambil periode akademik aktif atau default (jika ada, ambil id pertama, jika tidak isi 1)
        $periodeAkademikId = DB::table('periode_akademik')->value('id') ?? 1;

        // Ambil data mata kuliah ID 1 - 49 yang berelasi atau milik prodi_id = 5 (atau ambil range id 1-49)
        $mataKuliahs = DB::table('mata_kuliah')
            ->whereBetween('id', [1, 49])
            ->get();

        if ($mataKuliahs->isEmpty()) {
            $this->command->info('Data mata kuliah ID 1-49 tidak ditemukan! Harap pastikan Seeder Mata Kuliah sudah dijalankan.');
            return;
        }

        // Daftar kelas ID 81 sampai 100
        $kelasIds = range(81, 100);
        
        // Slot jam kuliah harian (Format 24 Jam)
        // Slot 1: 08:00, Slot 2: 10:00, Slot 3: 13:00, Slot 4: 15:00
        $slotWaktuMulai = ['08:00:00', '10:00:00', '13:00:00', '15:00:00'];
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        $jadwalData = [];

        // Melacak bentrok (tracking bentrok in-memory selama seeding)
        $ruangTerpakai = [];  // Format: [hari][ruang_id][jam_mulai] = true
        $dosenTerpakai = [];  // Format: [hari][dosen_id][jam_mulai] = true
        $kelasTerpakai = [];  // Format: [hari][kelas_id][jam_mulai] = true

        // Kita buatkan jadwal untuk setiap kelas (81 - 100)
        foreach ($kelasIds as $kelasId) {
            // Setiap kelas mengambil beberapa mata kuliah (misal 5-7 matkul per kelas)
            $sampleMatkul = $mataKuliahs->random(rand(5, 7));

            foreach ($sampleMatkul as $matkul) {
                $dosenId = rand(1, 700); // Dosen pengajar 1-700
                $ruangId = rand(1, 448); // Ruang kuliah 1-448
                
                $sks = $matkul->sks > 0 ? $matkul->sks : 2; // Default 2 SKS jika kosong
                $durasiMenit = $sks * 50; // 1 SKS = 50 menit

                $berhasilJadwal = false;
                $maksimalPercobaan = 30; // Mencegah infinite loop
                $percobaan = 0;

                while (!$berhasilJadwal && $percobaan < $maksimalPercobaan) {
                    $percobaan++;

                    $hari = $hariList[array_rand($hariList)];
                    $jamMulaiStr = $slotWaktuMulai[array_rand($slotWaktuMulai)];

                    // Hitung jam selesai berdasarkan durasi (50 menit per SKS)
                    $carbonMulai = Carbon::createFromFormat('H:i:s', $jamMulaiStr);
                    $carbonSelesai = (clone $carbonMulai)->addMinutes($durasiMenit);
                    $jamSelesaiStr = $carbonSelesai->format('H:i:s');

                    // Cek aturan jam operasional kampus (maksimal jam 17:30 selesai)
                    if ($carbonSelesai->format('H:i') > '17:30') {
                        continue;
                    }

                    // Validasi Bentrok (Ruangan, Dosen, Kelas pada hari yang sama di jam tersebut)
                    $isRuangBentrok = isset($ruangTerpakai[$hari][$ruangId][$jamMulaiStr]);
                    $isDosenBentrok = isset($dosenTerpakai[$hari][$dosenId][$jamMulaiStr]);
                    $isKelasBentrok = isset($kelasTerpakai[$hari][$kelasId][$jamMulaiStr]);

                    if (!$isRuangBentrok && !$isDosenBentrok && !$isKelasBentrok) {
                        // Tandai slot sebagai terpakai
                        $ruangTerpakai[$hari][$ruangId][$jamMulaiStr] = true;
                        $dosenTerpakai[$hari][$dosenId][$jamMulaiStr] = true;
                        $kelasTerpakai[$hari][$kelasId][$jamMulaiStr] = true;

                        // Simpan data ke array batch
                        $jadwalData[] = [
                            'periode_akademik_id' => 2,
                            'prodi_id'            => 5, // Sesuai permintaan
                            'matkul_id'           => $matkul->id,
                            'dosen_pengajar_id'   => $dosenId,
                            'kelas_id'            => $kelasId,
                            'ruang_id'            => $ruangId,
                            'hari'                => $hari,
                            'jam_mulai'           => $jamMulaiStr,
                            'jam_selesai'         => $jamSelesaiStr,
                            'kuota_kelas'         => 30,
                            'created_at'          => $now,
                            'updated_at'          => $now,
                        ];

                        $berhasilJadwal = true;
                    }
                }
            }
        }

        // Insert ke database secara batching
        if (!empty($jadwalData)) {
            foreach (array_chunk($jadwalData, 150) as $chunk) {
                DB::table('jadwal_kuliah')->insert($chunk);
            }
        }
    }
}
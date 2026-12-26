<?php

namespace App\Livewire\Mahasiswa\Krs;

use Livewire\Component;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use App\Models\JadwalKuliah;
use App\Models\Krs;
use App\Models\KrsKhsDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    public $mahasiswa;
    public $periodeAktif;
    public $krs;
    public $totalSks = 0;
    public $maxSks = 24; // Batas maksimal SKS standar

  public function mount()
    {
        $this->mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        $this->periodeAktif = TahunAkademik::where('is_aktif', true)->first();

        if (!$this->mahasiswa || !$this->periodeAktif) return;

        if ($this->mahasiswa->jalur_masuk === 'Transfer' && $this->mahasiswa->status_konversi === 'Belum') {
            return; 
        }

        // 1. Buat atau Panggil Wadah KRS Semester Ini
        $this->krs = Krs::firstOrCreate(
            [
                'nim' => $this->mahasiswa->nim,
                'periode_akademik_id' => $this->periodeAktif->id,
            ],
            [
                'semester_ke' => $this->mahasiswa->semester_berjalan,
                'status_approval' => 'Pending',
                'tgl_pengajuan' => null, 
            ]
        );

        // =========================================================
        // KODE NO 4: GEMBOK KRS BERBASIS SKALA SKS (IPS SEBELUMNYA)
        // =========================================================
        $nim = $this->mahasiswa->nim;
        $periodeSekarang = $this->periodeAktif->id;

        // Cari KHS dari semester-semester sebelumnya (Abaikan periode saat ini)
        $khsSebelumnya = \App\Models\Khs::whereHas('krs', function($q) use ($nim, $periodeSekarang) {
            $q->where('nim', $nim)
              ->where('periode_akademik_id', '<', $periodeSekarang)
              ->orderBy('periode_akademik_id', 'desc');
        })->first();

        // Jika ada KHS sebelumnya, pakai IPS-nya. Jika mahasiswa baru, beri nilai sempurna (4.00) agar dapat SKS penuh
        $ipsTerakhir = $khsSebelumnya ? $khsSebelumnya->ips_semester : 4.00; 

        // Cocokkan IPS dengan Master Tabel Skala SKS
        $skalaSks = \App\Models\SkalaSks::where('ips_min', '<=', $ipsTerakhir)
                                        ->where('ips_max', '>=', $ipsTerakhir)
                                        ->first();

        // Timpa nilai default maxSks (24) dengan angka dari tabel master
        $this->maxSks = $skalaSks ? $skalaSks->max_sks : 18; // 18 adalah nilai aman jika tabel master kosong
    }

    // FUNGSI BARU: Untuk Mengajukan KRS ke Dosen Wali
    public function ajukanKrs()
    {
        if ($this->totalSks == 0) {
            return session()->flash('error', 'Anda harus memilih minimal 1 mata kuliah sebelum mengajukan KRS.');
        }

        $this->krs->update([
            'status_approval' => 'Pending',
            'tgl_pengajuan' => now(), // Catat waktu pengajuan (Mode Mengunci)
        ]);

        session()->flash('success', 'KRS berhasil diajukan! Silakan tunggu verifikasi dari Dosen Wali Anda.');
    }

    public function ambilJadwal($jadwal_id)
    {
        // KUNCI KEAMANAN: Blokir jika sedang diverifikasi atau sudah disetujui
        if ($this->krs->tgl_pengajuan !== null && $this->krs->status_approval === 'Pending') {
            return session()->flash('error', 'KRS sedang diverifikasi. Anda tidak bisa merubah jadwal.');
        }
        if ($this->krs->status_approval === 'Disetujui') {
            return session()->flash('error', 'KRS sudah disetujui. Data telah terkunci.');
        }

        $jadwalBaru = JadwalKuliah::with('matkul')->findOrFail($jadwal_id);

        if (($this->totalSks + $jadwalBaru->matkul->sks) > $this->maxSks) {
            return session()->flash('error', 'SKS melebihi batas maksimal (' . $this->maxSks . ' SKS).');
        }

        $jumlahTerisi = KrsKhsDetail::where('jadwal_kuliah_id', $jadwal_id)->count();
        if ($jumlahTerisi >= $jadwalBaru->kuota_kelas) {
            return session()->flash('error', 'Mohon maaf, kuota kelas ini sudah penuh.');
        }

        $jadwalDiambil = KrsKhsDetail::with('jadwal')->where('krs_id', $this->krs->id)->get();
        foreach ($jadwalDiambil as $diambil) {
            $jLama = $diambil->jadwal;
            if ($jLama->hari === $jadwalBaru->hari) {
                if ($jadwalBaru->jam_mulai < $jLama->jam_selesai && $jadwalBaru->jam_selesai > $jLama->jam_mulai) {
                    return session()->flash('error', 'BENTROK WAKTU! Anda sudah mengambil matkul ' . $jLama->matkul->nama_matkul . ' di jam tersebut.');
                }
            }
        }

        KrsKhsDetail::create([
            'krs_id' => $this->krs->id,
            'jadwal_kuliah_id' => $jadwal_id,
        ]);
        
        session()->flash('success', 'Mata kuliah ditambahkan.');
    }

    public function hapusJadwal($detail_id)
    {
        // KUNCI KEAMANAN
        if ($this->krs->tgl_pengajuan !== null && $this->krs->status_approval === 'Pending') {
            return session()->flash('error', 'KRS sedang diverifikasi. Anda tidak bisa menghapus jadwal.');
        }
        if ($this->krs->status_approval === 'Disetujui') {
            return session()->flash('error', 'KRS sudah disetujui. Data telah terkunci.');
        }

        KrsKhsDetail::findOrFail($detail_id)->delete();
    }

    public function render()
    {
        $jadwalTersedia = collect();
        $jadwalDiambil = collect();

        if ($this->mahasiswa && $this->periodeAktif && $this->krs) {
            // 1. Ambil data KRS detail (Keranjang)
            $jadwalDiambil = KrsKhsDetail::with('jadwal.matkul', 'jadwal.dosenPengajar', 'jadwal.ruang')
                ->where('krs_id', $this->krs->id)
                ->get();

            // Hitung total SKS yang sudah diambil
            $this->totalSks = $jadwalDiambil->sum(function($detail) {
                return $detail->jadwal->matkul->sks ?? 0;
            });

            $idJadwalDiambil = $jadwalDiambil->pluck('jadwal_kuliah_id')->toArray();
            
            $idMatkulKonversi = [];
            if ($this->mahasiswa->jalur_masuk === 'Transfer' && $this->mahasiswa->status_konversi === 'Selesai') {
                $idMatkulKonversi = \App\Models\NilaiKonversi::where('nim', $this->mahasiswa->nim)
                                        ->pluck('matkul_id')
                                        ->toArray();
            }
            // =========================================================================
            // LOGIKA SUPER: FILTER MATKUL BERDASARKAN SEMESTER & GANJIL/GENAP
            // =========================================================================
            
            // Cek apakah periode saat ini Ganjil atau Genap berdasarkan digit terakhir kode_tahun (misal: 20261 = Ganjil)
            $isGanjil = substr($this->periodeAktif->kode_tahun, -1) === '1';
            
            $allowedSemesters = [];
            $semesterMhs = $this->krs->semester_ke;

            // Looping dari semester 1 sampai semester mahasiswa saat ini
            for ($i = 1; $i <= $semesterMhs; $i++) {
                if ($isGanjil && $i % 2 !== 0) {
                    // Jika periode aktif GANJIL, hanya masukkan angka ganjil (1, 3, 5, 7)
                    $allowedSemesters[] = $i;
                } elseif (!$isGanjil && $i % 2 === 0) {
                    // Jika periode aktif GENAP, hanya masukkan angka genap (2, 4, 6, 8)
                    $allowedSemesters[] = $i;
                }
            }
            // Hasilnya misal Sem 3 (Ganjil) = array(1, 3) | Sem 4 (Genap) = array(2, 4)
            // =========================================================================

            // 2. Ambil Jadwal Tersedia yang lolos filter
            $jadwal = JadwalKuliah::with(['matkul', 'dosenPengajar', 'ruang', 'kelas'])
                ->where('periode_akademik_id', $this->periodeAktif->id)
                ->where('prodi_id', $this->mahasiswa->prodi_id)
                ->whereNotIn('id', $idJadwalDiambil)
                ->whereNotIn('matkul_id', $idMatkulKonversi) // <--- INI KUNCI PENCEGAHANNYA
                ->whereHas('matkul', function($query) use ($allowedSemesters) {
                    // Filter matkul hanya yang semesternya ada di $allowedSemesters
                    $query->whereIn('semester_paket', $allowedSemesters);
                })
                ->get();

            // 3. Urutkan rapi dari semester terkecil (agar matkul ngulang tampil di atas) -> lalu hari -> jam
          $jadwalTersedia = $jadwal->sortBy([
                ['matkul.semester_paket', 'dsc'],  // 2. Semester
                ['matkul.nama_matkul', 'asc'],     // 1. Abjad Mata Kuliah
                ['matkul.sks', 'asc'],             // 3. Jumlah SKS
                ['kelas.singkatan', 'asc'],        // 4. Nama Kelas (A, B, C)
                ['hari', 'asc'],                   // 5. Hari
                ['jam_mulai', 'asc'],              // 6. Waktu Mulai
                ['ruang.nama_ruang', 'asc'],       // 7. Nama Ruang
                ['kuota_kelas', 'asc'],            // 8. Kapasitas Kuota
            ]);
        }

        return view('livewire.mahasiswa.krs.index', compact('jadwalTersedia', 'jadwalDiambil'))
            ->layout('components.layouts.dashboard')
            ->title('Pengisian KRS | SIAKAD LUMINAR');
    }

 

 
}
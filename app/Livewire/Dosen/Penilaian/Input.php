<?php

namespace App\Livewire\Dosen\Penilaian;

use Livewire\Component;
use App\Models\JadwalKuliah;
use App\Models\KrsKhsDetail;
use App\Models\SkalaNilai;

class Input extends Component
{
    public $jadwal;
    public $mahasiswaList = [];
    public $skalaNilai = [];
    public $nilai = [];
    public $isLocked = false; // Tambahkan variabel ini

    public function mount($id)
    {
        $this->jadwal = JadwalKuliah::with(['matkul', 'kelas'])->findOrFail($id);
        $this->skalaNilai = SkalaNilai::where('status', true)->orderBy('batas_bawah', 'desc')->get();

        $this->mahasiswaList = KrsKhsDetail::with('krs.mahasiswa')
            ->where('jadwal_kuliah_id', $this->jadwal->id)
            ->whereHas('krs', function($q) {
                $q->where('status_approval', 'Disetujui');
            })->get();

        // Cek apakah nilai sudah pernah diinput (Jika ada yang tidak null, maka kunci!)
        if ($this->mahasiswaList->whereNotNull('nilai_angka')->count() > 0) {
            $this->isLocked = true;
        }

        foreach ($this->mahasiswaList as $mhs) {
            $this->nilai[$mhs->id] = [
                'angka' => $mhs->nilai_angka,
                'huruf' => $mhs->nilai_huruf ?? '-',
                'bobot' => $mhs->bobot_nilai ?? 0
            ];
        }
    }

    public function updatedNilai($value, $key)
    {
        if ($this->isLocked) return; // Cegah bypass via console

        $parts = explode('.', $key);
        if (count($parts) == 2 && $parts[1] == 'angka') {
            $detail_id = $parts[0];
            $angka = floatval($value);
            $ditemukan = false;

            foreach ($this->skalaNilai as $skala) {
                if ($angka >= $skala->batas_bawah && $angka <= $skala->batas_atas) {
                    $this->nilai[$detail_id]['huruf'] = $skala->nilai_huruf;
                    $this->nilai[$detail_id]['bobot'] = $skala->bobot;
                    $ditemukan = true;
                    break;
                }
            }

            if (!$ditemukan) {
                $this->nilai[$detail_id]['huruf'] = '-';
                $this->nilai[$detail_id]['bobot'] = 0;
            }
        }
    }

    public function simpanPermanen()
    {
        if ($this->isLocked) return; // Proteksi ganda di server

        // 1. Simpan Nilai ke krs_khs_detail
        foreach ($this->nilai as $detail_id => $data) {
            if ($data['angka'] !== null && $data['angka'] !== '') {
                $skalaAsli = SkalaNilai::where('batas_bawah', '<=', $data['angka'])
                                       ->where('batas_atas', '>=', $data['angka'])
                                       ->where('status', true)
                                       ->first();

                KrsKhsDetail::where('id', $detail_id)->update([
                    'nilai_angka' => $data['angka'],
                    'nilai_huruf' => $skalaAsli ? $skalaAsli->nilai_huruf : '-',
                    'bobot_nilai' => $skalaAsli ? $skalaAsli->bobot : 0
                ]);
            }
        }

        // --- TAHAP 4: MESIN KALKULASI IPS & IPK ---
        
        // Ambil daftar krs_id unik dari mahasiswa yang ada di kelas ini
        $krsIds = $this->mahasiswaList->pluck('krs_id')->unique();

        foreach ($krsIds as $krs_id) {
            // ========================================================
            // A. KALKULASI IPS (SEMESTER BERJALAN) - Tetap Dipertahankan
            // ========================================================
            $detailsSemesterIni = KrsKhsDetail::with('jadwal.matkul')->where('krs_id', $krs_id)->get();
            
            $totalSksSemester = 0;
            $totalSksLulusSemester = 0;
            $totalMutuSemester = 0;

            foreach ($detailsSemesterIni as $dtl) {
                $sks = $dtl->jadwal->matkul->sks;
                $totalSksSemester += $sks;
                
                // Anggap lulus jika nilai sudah keluar dan bukan E
                if ($dtl->nilai_huruf && $dtl->nilai_huruf !== 'E' && $dtl->nilai_huruf !== '-') {
                    $totalSksLulusSemester += $sks;
                }
                
                $bobot = $dtl->bobot_nilai ?? 0;
                $totalMutuSemester += ($bobot * $sks);
            }

            $ips = $totalSksSemester > 0 ? ($totalMutuSemester / $totalSksSemester) : 0;

            // Update ke tabel khs
            $khs = \App\Models\Khs::updateOrCreate(
                ['krs_id' => $krs_id],
                [
                    'total_sks_diambil' => $totalSksSemester,
                    'total_sks_lulus' => $totalSksLulusSemester,
                    'ips_semester' => round($ips, 2)
                ]
            );

            // ========================================================
            // B. KALKULASI IPK 3 LAPIS (LOKAL & GABUNGAN)
            // ========================================================
            $krs = \App\Models\Krs::find($krs_id);
            $nim = $krs->nim;
            $mhs = \App\Models\Mahasiswa::where('nim', $nim)->first();

            // 1. Tarik Data LOKAL (Murni dari perkuliahan di Kampus Baru)
            $semuaRiwayatDetail = KrsKhsDetail::with('jadwal.matkul')
                ->whereHas('krs', function($q) use ($nim) {
                    $q->where('nim', $nim);
                })->get();

            $sksLokal = 0;
            $sksLokalLulus = 0;
            $mutuLokal = 0;

            foreach($semuaRiwayatDetail as $riwayat) {
                $sksRiwayat = $riwayat->jadwal->matkul->sks;
                $sksLokal += $sksRiwayat;
                
                if ($riwayat->nilai_huruf && $riwayat->nilai_huruf !== 'E' && $riwayat->nilai_huruf !== '-') {
                    $sksLokalLulus += $sksRiwayat;
                }
                
                $mutuLokal += (($riwayat->bobot_nilai ?? 0) * $sksRiwayat);
            }

            // Layer 2: IPK Kampus Baru (Lokal)
            $ipkLokal = $sksLokal > 0 ? ($mutuLokal / $sksLokal) : 0;

            // 2. Tarik Data KONVERSI (Tabungan dari Kampus Lama)
            // Nilai ini aman, jika mahasiswa Reguler maka otomatis isinya 0
            $sksKonversi = $mhs->sks_konversi ?? 0;
            $mutuKonversi = $mhs->mutu_konversi ?? 0;
            
            // 3. Kalkulasi GABUNGAN (Global)
            // Layer 3: Penentu Kelulusan Akhir
            $totalSksLulus = $sksLokalLulus + $sksKonversi; 
            $totalSksDiambilGabungan = $sksLokal + $sksKonversi; 
            $totalMutuGabungan = $mutuLokal + $mutuKonversi;
            
            $ipkGabungan = $totalSksDiambilGabungan > 0 ? ($totalMutuGabungan / $totalSksDiambilGabungan) : 0;

            // 4. Injeksi Hasil ke Database Mahasiswa (Update Master Profil)
            $mhs->update([
                'sks_lokal' => $sksLokal,
                'mutu_lokal' => $mutuLokal,
                'ipk_lokal' => round($ipkLokal, 2),
                
                'total_sks_lulus' => $totalSksLulus,
                'total_mutu_gabungan' => $totalMutuGabungan,
                'ipk_terakhir' => round($ipkGabungan, 2) // IPK Gabungan yang jadi IPK Utama
            ]);
            
            // Simpan juga IPK Snapshot Global di KHS semester ini
            $khs->update(['ipk_kumulatif' => round($ipkGabungan, 2)]);
        }

        $this->isLocked = true;
        session()->flash('success', 'Nilai akhir divalidasi. IPS dan IPK Gabungan seluruh mahasiswa berhasil dihitung otomatis!');
    }

    public function render()
    {
        return view('livewire.dosen.penilaian.input')
            ->layout('components.layouts.dashboard')
            ->title('Input Nilai Akhir | SIAKAD LUMINAR');
    }
}
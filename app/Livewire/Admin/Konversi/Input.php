<?php

namespace App\Livewire\Admin\Konversi;

use Livewire\Component;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\NilaiKonversi;
use App\Models\SkalaNilai;
use Illuminate\Support\Facades\Auth;

class Input extends Component
{
    public $mahasiswa;
    public $matkulTersedia = [];
    public $skalaTersedia = [];
    
    // Form Input
    public $kode_mk_asal, $nama_mk_asal;
    public $matkul_id, $nilai_huruf;

    public function mount($nim)
    {
        $this->mahasiswa = Mahasiswa::where('nim', $nim)->where('jalur_masuk', 'Transfer')->firstOrFail();
        $this->matkulTersedia = MataKuliah::where('prodi_id', $this->mahasiswa->prodi_id)->get();
        $this->skalaTersedia = SkalaNilai::where('status', true)->get();
    }

    public function simpanMatkul()
    {
        if ($this->mahasiswa->status_konversi === 'Selesai') return;

        $this->validate([
            'kode_mk_asal' => 'required',
            'nama_mk_asal' => 'required',
            'matkul_id' => 'required',
            'nilai_huruf' => 'required'
        ]);

        $matkulDiakui = MataKuliah::find($this->matkul_id);
        $skala = SkalaNilai::where('nilai_huruf', $this->nilai_huruf)->first();

        $sks = $matkulDiakui->sks;
        $bobot = $skala ? $skala->bobot : 0;
        $totalMutu = $sks * $bobot;

        NilaiKonversi::create([
            'nim' => $this->mahasiswa->nim,
            'matkul_id' => $this->matkul_id,
            'kode_mk_asal' => $this->kode_mk_asal,
            'nama_mk_asal' => $this->nama_mk_asal,
            'sks_diakui' => $sks,
            'nilai_huruf' => $this->nilai_huruf,
            'bobot' => $bobot,
            'total_mutu' => $totalMutu
        ]);

        $this->reset(['kode_mk_asal', 'nama_mk_asal', 'matkul_id', 'nilai_huruf']);
        session()->flash('success', 'Mata kuliah berhasil dipetakan.');
    }

    public function hapusMatkul($id)
    {
        if ($this->mahasiswa->status_konversi === 'Selesai') return;
        NilaiKonversi::find($id)->delete();
    }

    public function validasiKonversi()
    {
        $riwayat = NilaiKonversi::where('nim', $this->mahasiswa->nim)->get();
        if ($riwayat->isEmpty()) {
            return session()->flash('error', 'Belum ada mata kuliah yang dipetakan.');
        }

        // 1. Kalkulasi Konversi
        $sksKonversi = $riwayat->sum('sks_diakui');
        $mutuKonversi = $riwayat->sum('total_mutu');
        $ipkKonversi = $sksKonversi > 0 ? ($mutuKonversi / $sksKonversi) : 0;

        // 2. Kalkulasi Gabungan (Aman jika mahasiswa sudah ambil kelas lokal lalu divalidasi ulang)
        $sksLokal = $this->mahasiswa->sks_lokal ?? 0;
        $mutuLokal = $this->mahasiswa->mutu_lokal ?? 0;

        $totalSksLulus = $sksKonversi + $sksLokal;
        $totalMutuGabungan = $mutuKonversi + $mutuLokal;
        $ipkTerakhir = $totalSksLulus > 0 ? ($totalMutuGabungan / $totalSksLulus) : 0;

        // 3. Eksekusi ke Database
        $this->mahasiswa->update([
            'sks_konversi' => $sksKonversi,
            'mutu_konversi' => $mutuKonversi,
            'ipk_konversi' => round($ipkKonversi, 2),
            'total_sks_lulus' => $totalSksLulus,
            'total_mutu_gabungan' => $totalMutuGabungan,
            'ipk_terakhir' => round($ipkTerakhir, 2),
            'status_konversi' => 'Selesai'
        ]);

        NilaiKonversi::where('nim', $this->mahasiswa->nim)->update(['admin_id' => Auth::id()]);
        session()->flash('success_validasi', 'Data konversi divalidasi. Gembok KRS mahasiswa telah dibuka.');
    }

    public function batalValidasi()
    {
        $this->mahasiswa->update([
            'status_konversi' => 'Belum',
            // Kosongkan tabungan masa lalu, sistem akan menghitung ulang berdasar nilai lokal saja jika ada
            'sks_konversi' => 0,
            'mutu_konversi' => 0,
            'ipk_konversi' => 0,
            'total_sks_lulus' => $this->mahasiswa->sks_lokal,
            'total_mutu_gabungan' => $this->mahasiswa->mutu_lokal,
            'ipk_terakhir' => $this->mahasiswa->ipk_lokal
        ]);
        
        NilaiKonversi::where('nim', $this->mahasiswa->nim)->update(['admin_id' => null]);
    }

    public function render()
    {
        $dataKonversi = NilaiKonversi::with('matkul', 'adminValidator')
            ->where('nim', $this->mahasiswa->nim)->get();

        return view('livewire.admin.konversi.input', compact('dataKonversi'))
            ->layout('components.layouts.dashboard')
            ->title('Input Konversi | SIAKAD LUMINAR');
    }
}
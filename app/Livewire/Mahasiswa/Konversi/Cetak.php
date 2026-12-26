<?php

namespace App\Livewire\Mahasiswa\Konversi;

use Livewire\Component;
use App\Models\Mahasiswa;
use App\Models\NilaiKonversi;
use App\Models\ProfilKampus;
use App\Models\JabatanStruktural;
use Illuminate\Support\Facades\Auth;

class Cetak extends Component
{
    public $mahasiswa, $kampus, $dataKonversi;
    public $kaprodi, $dekan;

    public function mount()
    {
        $this->mahasiswa = Mahasiswa::with('prodi.fakultas')->where('user_id', Auth::id())->firstOrFail();

        // Keamanan: Tolak jika bukan mahasiswa transfer atau belum di-ACC
        if ($this->mahasiswa->jalur_masuk !== 'Transfer' || $this->mahasiswa->status_konversi !== 'Selesai') {
            abort(403, 'Dokumen konversi belum tersedia atau belum divalidasi.');
        }

        $this->dataKonversi = NilaiKonversi::with('matkul')
            ->where('nim', $this->mahasiswa->nim)
            ->get();

        $this->kampus = ProfilKampus::first();

        // Pejabat Struktural
        $this->kaprodi = JabatanStruktural::with('dosen')
            ->where('nama_jabatan', 'Kaprodi')->where('prodi_id', $this->mahasiswa->prodi_id)
            ->where('status_aktif', true)->first();
            
        $this->dekan = JabatanStruktural::with('dosen')
            ->where('nama_jabatan', 'Dekan')->where('fakultas_id', $this->mahasiswa->prodi->fakultas_id ?? null)
            ->where('status_aktif', true)->first();
    }

    public function render()
    {
        return view('livewire.mahasiswa.konversi.cetak')
            ->layout('components.layouts.print')
            ->title('Hasil Konversi Nilai | SIAKAD LUMINAR');
    }
}
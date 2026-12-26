<?php

namespace App\Livewire\Mahasiswa\Krs;

use Livewire\Component;
use App\Models\Krs;
use App\Models\JabatanStruktural;
use App\Models\ProfilKampus;
use Illuminate\Support\Facades\Auth;

class Cetak extends Component
{
    public $krs, $kaprodi, $kampus;

    public function mount($id)
    {
        // Tarik data KRS beserta relasi lengkapnya
        $this->krs = Krs::with([
            'mahasiswa.prodi.fakultas', 
            'mahasiswa.perwalian.dosenWali', 
            'periode', 
            'details.jadwal.matkul', 
            'details.jadwal.kelas'
        ])
        ->where('id', $id)
        ->whereHas('mahasiswa', function($q) {
            $q->where('user_id', Auth::id());
        })->firstOrFail();

        // Keamanan: Hanya KRS yang sudah ACC yang bisa dicetak
        if ($this->krs->status_approval !== 'Disetujui') {
            abort(403, 'KRS belum disetujui, tidak dapat dicetak.');
        }

        // Tarik profil kampus untuk KOP Surat
        $this->kampus = ProfilKampus::first();

        // Cari Kaprodi Aktif untuk Prodi Mahasiswa ini
        $this->kaprodi = JabatanStruktural::with('dosen')
            ->where('nama_jabatan', 'Kaprodi')
            ->where('prodi_id', $this->krs->mahasiswa->prodi_id)
            ->where('status_aktif', true)
            ->first();
    }

    public function render()
    {
        return view('livewire.mahasiswa.krs.cetak')
            ->layout('components.layouts.print')
            ->title('Cetak KRS - ' . $this->krs->mahasiswa->nama_lengkap);
    }
}
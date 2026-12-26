<?php

namespace App\Livewire\Mahasiswa\Khs;

use Livewire\Component;
use App\Models\Khs;
use App\Models\JabatanStruktural;
use App\Models\ProfilKampus;
use Illuminate\Support\Facades\Auth;

class Cetak extends Component
{
    public $khs, $kampus;
    public $doswal, $kaprodi, $dekan;

    public function mount($id)
    {
        // Tarik KHS beserta relasi KRS, Mahasiswa, dan Detail Nilai
        $this->khs = Khs::with([
            'krs.mahasiswa.prodi.fakultas', 
            'krs.mahasiswa.perwalian.dosenWali', 
            'krs.periode',
            'krs.details.jadwal.matkul'
        ])->findOrFail($id);

        $mahasiswa = $this->khs->krs->mahasiswa;
        
        // Keamanan: Pastikan milik mahasiswa login
        if ($mahasiswa->user_id !== Auth::id()) abort(403);

        $this->kampus = ProfilKampus::first();
        
        // 1. Dosen Wali
        $this->doswal = $mahasiswa->perwalian->dosenWali;
        
        // 2. Kaprodi
        $this->kaprodi = JabatanStruktural::with('dosen')
            ->where('nama_jabatan', 'Kaprodi')->where('prodi_id', $mahasiswa->prodi_id)
            ->where('status_aktif', true)->first();
            
        // 3. Dekan
        $this->dekan = JabatanStruktural::with('dosen')
            ->where('nama_jabatan', 'Dekan')->where('fakultas_id', $mahasiswa->prodi->fakultas_id ?? null)
            ->where('status_aktif', true)->first();
    }

    public function render()
    {
        return view('livewire.mahasiswa.khs.cetak')
            ->layout('components.layouts.print')
            ->title('Cetak KHS | SIAKAD LUMINAR');
    }
}
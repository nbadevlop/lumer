<?php

namespace App\Livewire\Kaprodi\Audit;

use Livewire\Component;
use App\Models\Mahasiswa;
use App\Models\KonversiNilai; // Pastikan Model KonversiNilai disiapkan

class KonversiIndex extends Component
{
    public $mahasiswa;

    public function mount($id)
    {
        $this->mahasiswa = Mahasiswa::with(['prodi'])->where('nim', $id)->firstOrFail();
    }

   public function render()
    {
        // Ganti mahasiswa_id menjadi nim
        $konversiList = \App\Models\NilaiKonversi::with(['matkul', 'adminValidator', 'mahasiswa'])
            ->where('nim', $this->mahasiswa->nim)
            ->get();

        // Asumsi ada kolom sks_diakui di tabel konversi
        $totalSksDiakui = $konversiList->sum('sks_diakui'); 

        return view('livewire.kaprodi.audit.konversi', compact('konversiList', 'totalSksDiakui'))
            ->layout('components.layouts.dashboard')
            ->title('Audit Konversi Nilai Matra | SIAKAD LUMINAR');
    }
}
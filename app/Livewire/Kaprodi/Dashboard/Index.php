<?php

namespace App\Livewire\Kaprodi\Dashboard;

use Livewire\Component;
use App\Models\JabatanStruktural;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $pejabat;

    public function mount()
    {
        $this->pejabat = JabatanStruktural::with('prodi')
            ->where('user_id_jabatan', Auth::id())
            ->where('nama_jabatan', 'Kaprodi')
            ->where('status_aktif', true)->firstOrFail();
    }

    public function render()
    {
        // Hitungan Kasar Dummy (Akan disesuaikan dengan relasi asli nantinya)
        $totalMahasiswa = Mahasiswa::where('prodi_id', $this->pejabat->prodi_id)->count();

        return view('livewire.kaprodi.dashboard.index', compact('totalMahasiswa'))
            ->layout('components.layouts.dashboard')
            ->title('Dashboard Kaprodi | SIAKAD LUMINAR');
    }
}
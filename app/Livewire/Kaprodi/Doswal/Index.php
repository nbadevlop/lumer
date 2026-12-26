<?php

namespace App\Livewire\Kaprodi\Doswal;

use Livewire\Component;
use App\Models\JabatanStruktural;
use App\Model\KelasPerwalian;
use App\Models\Kelas; // Pastikan model ini sesuai dengan nama tabel kelas/rombel Anda
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $pejabat;
    public $kelasPerwalian = [];
    public $detailMahasiswa = [];
    public $kelasTerpilih;
    
    // Switcher tampilan: 'table' atau 'detail'
    public $viewMode = 'table'; 

    public function mount()
    {
        // 1. Ambil data Kaprodi yang sedang login
        $this->pejabat = JabatanStruktural::with('prodi')
            ->where('user_id_jabatan', Auth::id())
            ->where('nama_jabatan', 'Kaprodi')
            ->where('status_aktif', true)
            ->firstOrFail();

        $this->loadDataKelas();
    }

    public function loadDataKelas()
    {
        $this->kelasPerwalian = Kelas::with(['dosenWali', 'perwalian'])
            ->withCount('mahasiswa')
            ->where('prodi_id', $this->pejabat->prodi_id)
            ->get();
    }

    public function lihatMahbim($kelasId)
    {
        $this->kelasTerpilih = Kelas::with('dosenWali')->find($kelasId);
        
        // Ambil mahasiswa berdasarkan perwalian_id yang terhubung ke kelas ini
        $perwalianId = $this->kelasTerpilih->perwalian->id ?? null;
        
        $this->detailMahasiswa = $perwalianId 
            ? Mahasiswa::where('perwalian_id', $perwalianId)->orderBy('nim', 'asc')->get() 
            : collect();
            
        $this->viewMode = 'detail';
    }

    public function kembali()
    {
        // 4. Kembali ke tabel utama
        $this->viewMode = 'table';
        $this->detailMahasiswa = [];
        $this->kelasTerpilih = null;
    }

    public function render()
    {
        return view('livewire.kaprodi.doswal.index')
            ->layout('components.layouts.dashboard')
            ->title('Plotting Dosen Wali | SIAKAD LUMINAR');
    }
}
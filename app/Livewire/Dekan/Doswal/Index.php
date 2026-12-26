<?php

namespace App\Livewire\Dekan\Doswal;

use Livewire\Component;
use App\Models\JabatanStruktural;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $pejabat;
    public $prodiFilter = ''; // Filter spesifik prodi untuk Dekan
    public $daftarProdi = [];
    public $kelasPerwalian = [];
    public $detailMahasiswa = [];
    public $kelasTerpilih;
    public $viewMode = 'table'; // 'table' atau 'detail'

    public function mount()
    {
        // 1. Ambil data Dekan yang sedang login
        $this->pejabat = JabatanStruktural::with('fakultas')
            ->where('user_id_jabatan', Auth::id())
            ->where('nama_jabatan', 'Dekan')
            ->where('status_aktif', true)
            ->firstOrFail();

        // 2. Ambil daftar Prodi di bawah Fakultas ini untuk opsi filter
        $this->daftarProdi = ProgramStudi::where('fakultas_id', $this->pejabat->fakultas_id)->get();

        $this->loadDataKelas();
    }

    public function updatedProdiFilter()
    {
        $this->loadDataKelas();
    }

    public function loadDataKelas()
    {
        // 3. Query kelas perwalian yang berada di bawah Fakultas Dekan ini
        $query = Kelas::with(['prodi', 'dosenWali', 'perwalian'])
            ->withCount('mahasiswa')
            ->whereHas('prodi', function ($q) {
                $q->where('fakultas_id', $this->pejabat->fakultas_id);
            });

        // Terapkan filter prodi jika Dekan memilih prodi tertentu
        if (!empty($this->prodiFilter)) {
            $query->where('prodi_id', $this->prodiFilter);
        }

        $this->kelasPerwalian = $query->get();
    }

    public function lihatMahbim($kelasId)
    {
        $this->kelasTerpilih = Kelas::with(['prodi', 'dosenWali'])->find($kelasId);
        $perwalianId = $this->kelasTerpilih->perwalian->id ?? null;

        $this->detailMahasiswa = $perwalianId 
            ? Mahasiswa::where('perwalian_id', $perwalianId)->orderBy('nim', 'asc')->get() 
            : collect();

        $this->viewMode = 'detail';
    }

    public function kembali()
    {
        $this->viewMode = 'table';
        $this->detailMahasiswa = [];
        $this->kelasTerpilih = null;
    }

    public function render()
    {
        return view('livewire.dekan.doswal.index')
            ->layout('components.layouts.dashboard')
            ->title('Monitoring Perwalian Fakultas | SIAKAD LUMINAR');
    }
}
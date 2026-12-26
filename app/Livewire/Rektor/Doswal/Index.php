<?php

namespace App\Livewire\Rektor\Doswal;

use Livewire\Component;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\Fakultas;
use App\Models\ProgramStudi;

class Index extends Component
{
    public $fakultasFilter = '';
    public $prodiFilter = '';
    public $daftarFakultas = [];
    public $daftarProdi = [];
    
    public $kelasPerwalian = [];
    public $detailMahasiswa = [];
    public $kelasTerpilih;
    public $viewMode = 'table'; // 'table' atau 'detail'

    public function mount()
    {
        // Ambil seluruh data fakultas dan prodi untuk opsi filter universal
        $this->daftarFakultas = Fakultas::all();
        $this->daftarProdi = ProgramStudi::all();
        
        $this->loadDataKelas();
    }

    public function updatedFakultasFilter($value)
    {
        // Reset filter prodi saat fakultas diubah, lalu filter opsi prodi berdasarkan fakultas
        $this->prodiFilter = '';
        if (!empty($value)) {
            $this->daftarProdi = ProgramStudi::where('fakultas_id', $value)->get();
        } else {
            $this->daftarProdi = ProgramStudi::all();
        }
        $this->loadDataKelas();
    }

    public function updatedProdiFilter()
    {
        $this->loadDataKelas();
    }

    public function loadDataKelas()
    {
        // Query universal mencakup relasi ke prodi, fakultas, dan dosen wali
        $query = Kelas::with(['prodi.fakultas', 'dosenWali', 'perwalian'])
            ->withCount('mahasiswa');

        // Filter berdasarkan Fakultas jika dipilih
        if (!empty($this->fakultasFilter)) {
            $query->whereHas('prodi', function ($q) {
                $q->where('fakultas_id', $this->fakultasFilter);
            });
        }

        // Filter berdasarkan Prodi jika dipilih
        if (!empty($this->prodiFilter)) {
            $query->where('prodi_id', $this->prodiFilter);
        }

        $this->kelasPerwalian = $query->get();
    }

    public function lihatMahbim($kelasId)
    {
        $this->kelasTerpilih = Kelas::with(['prodi.fakultas', 'dosenWali'])->find($kelasId);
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
        return view('livewire.rektor.doswal.index')
            ->layout('components.layouts.dashboard')
            ->title('Monitoring Plotting Dosen Wali Universitas | SIAKAD LUMINAR');
    }
}
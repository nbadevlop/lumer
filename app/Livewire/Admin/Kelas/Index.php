<?php

namespace App\Livewire\Admin\Kelas;

use Livewire\Component;
use App\Models\Kelas;
use App\Models\ProgramStudi;

class Index extends Component
{
    // 1. Tambahkan variabel $singkatan
    public $kelas_id, $prodi_id, $angkatan, $nama_kelas, $singkatan;
    public $isFormOpen = false;

    public function render()
    {
        $dataKelas = Kelas::with('prodi')->orderBy('angkatan', 'desc')->orderBy('nama_kelas', 'asc')->get();
        $dataProdi = ProgramStudi::orderBy('nama_prodi', 'asc')->get();

        return view('livewire.admin.kelas.index', compact('dataKelas', 'dataProdi'))
            ->layout('components.layouts.dashboard')
            ->title('Master Kelas | SIAKAD LUMINAR');
    }

    public function create()
    {
        $this->resetFields();
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $this->kelas_id = $kelas->id;
        $this->prodi_id = $kelas->prodi_id;
        $this->angkatan = $kelas->angkatan;
        $this->nama_kelas = $kelas->nama_kelas;
        $this->singkatan = $kelas->singkatan; // 2. Ambil data singkatan
        
        $this->isFormOpen = true;
    }

    public function store()
    {
        $this->validate([
            'prodi_id'   => 'required',
            'angkatan'   => 'required|numeric|digits:4',
            'nama_kelas' => 'required',
            'singkatan'  => 'required|unique:kelas,singkatan,' . $this->kelas_id, // 3. Validasi unik
        ], [
            'singkatan.unique' => 'Kode/Singkatan kelas ini sudah digunakan.'
        ]);

        Kelas::updateOrCreate(
            ['id' => $this->kelas_id],
            [
                'prodi_id'   => $this->prodi_id,
                'angkatan'   => $this->angkatan,
                'nama_kelas' => $this->nama_kelas,
                'singkatan'  => $this->singkatan, // 4. Simpan singkatan
            ]
        );

        $this->isFormOpen = false;
        $this->resetFields();
    }

    public function delete($id)
    {
        Kelas::findOrFail($id)->delete();
    }

    public function resetFields()
    {
        $this->kelas_id = null;
        $this->prodi_id = '';
        $this->angkatan = '';
        $this->nama_kelas = '';
        $this->singkatan = ''; // 5. Reset form singkatan
    }
}
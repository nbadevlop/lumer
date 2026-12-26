<?php

namespace App\Livewire\Admin\Prodi;

use Livewire\Component;
use App\Models\ProgramStudi;
use App\Models\Fakultas;

class Index extends Component
{
    // Variabel Form
    public $prodi_id, $fakultas_id, $kode_prodi, $nama_prodi, $jenjang;
    public $isFormOpen = false;

    public function render()
    {
        // Memanggil data Prodi beserta relasi Fakultasnya (Eager Loading)
        $dataProdi = ProgramStudi::with('fakultas')->orderBy('created_at', 'desc')->get();
        
        // Memanggil data Fakultas untuk mengisi pilihan di Dropdown (Select)
        $dataFakultas = Fakultas::orderBy('nama_fakultas', 'asc')->get();

        return view('livewire.admin.prodi.index', compact('dataProdi', 'dataFakultas'))
            ->layout('components.layouts.dashboard')
            ->title('Master Program Studi | SIAKAD LUMINAR');
    }

    public function create()
    {
        $this->resetFields();
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $prodi = ProgramStudi::findOrFail($id);
        $this->prodi_id = $prodi->id;
        $this->fakultas_id = $prodi->fakultas_id;
        $this->kode_prodi = $prodi->kode_prodi;
        $this->nama_prodi = $prodi->nama_prodi;
        $this->jenjang = $prodi->jenjang;
        
        $this->isFormOpen = true;
    }

    public function store()
    {
        $this->validate([
            'fakultas_id' => 'required',
            'kode_prodi'  => 'required|unique:program_studi,kode_prodi,' . $this->prodi_id,
            'nama_prodi'  => 'required',
            'jenjang'     => 'required',
        ], [
            'fakultas_id.required' => 'Pilih fakultas terlebih dahulu.',
            'kode_prodi.unique' => 'Kode prodi ini sudah digunakan.'
        ]);

        ProgramStudi::updateOrCreate(
            ['id' => $this->prodi_id],
            [
                'fakultas_id' => $this->fakultas_id,
                'kode_prodi'  => $this->kode_prodi,
                'nama_prodi'  => $this->nama_prodi,
                'jenjang'     => $this->jenjang,
            ]
        );

        $this->isFormOpen = false;
        $this->resetFields();
    }

    public function delete($id)
    {
        ProgramStudi::findOrFail($id)->delete();
    }

    public function resetFields()
    {
        $this->prodi_id = null;
        $this->fakultas_id = '';
        $this->kode_prodi = '';
        $this->nama_prodi = '';
        $this->jenjang = '';
    }
}
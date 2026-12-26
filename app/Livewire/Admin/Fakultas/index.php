<?php

namespace App\Livewire\Admin\Fakultas;

use Livewire\Component;
use App\Models\Fakultas;

class Index extends Component
{
    // Variabel untuk Form
    public $fakultas_id, $kode_fakultas, $nama_fakultas;
    public $isFormOpen = false; // Saklar untuk memunculkan form

    public function render()
    {
        $dataFakultas = Fakultas::orderBy('created_at', 'desc')->get();
        return view('livewire.admin.fakultas.index', compact('dataFakultas'))
            ->layout('components.layouts.dashboard')
            ->title('Master Fakultas | SIAKAD LUMINAR');
    }

    public function create()
    {
        $this->resetFields();
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $fakultas = Fakultas::findOrFail($id);
        $this->fakultas_id = $fakultas->id;
        $this->kode_fakultas = $fakultas->kode_fakultas;
        $this->nama_fakultas = $fakultas->nama_fakultas;
        $this->isFormOpen = true;
    }

    public function store()
    {
        // Validasi
        $this->validate([
            'kode_fakultas' => 'required|unique:fakultas,kode_fakultas,' . $this->fakultas_id,
            'nama_fakultas' => 'required',
        ]);

        // Simpan Data (Insert atau Update)
        Fakultas::updateOrCreate(
            ['id' => $this->fakultas_id],
            [
                'kode_fakultas' => $this->kode_fakultas,
                'nama_fakultas' => $this->nama_fakultas,
            ]
        );

        $this->isFormOpen = false;
        $this->resetFields();
    }

    public function delete($id)
    {
        Fakultas::findOrFail($id)->delete();
    }

    public function resetFields()
    {
        $this->fakultas_id = null;
        $this->kode_fakultas = '';
        $this->nama_fakultas = '';
    }
}
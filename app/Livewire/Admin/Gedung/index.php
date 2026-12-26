<?php

namespace App\Livewire\Admin\Gedung;

use Livewire\Component;
use App\Models\Gedung;

class Index extends Component
{
    public $gedung_id, $kode_gedung, $nama_gedung;
    public $isFormOpen = false;

    public function render()
    {
        $dataGedung = Gedung::orderBy('kode_gedung', 'asc')->get();
        return view('livewire.admin.gedung.index', compact('dataGedung'))
            ->layout('components.layouts.dashboard')
            ->title('Master Gedung | SIAKAD LUMINAR');
    }

    public function create()
    {
        $this->resetFields();
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $gedung = Gedung::findOrFail($id);
        $this->gedung_id = $gedung->id;
        $this->kode_gedung = $gedung->kode_gedung;
        $this->nama_gedung = $gedung->nama_gedung;
        $this->isFormOpen = true;
    }

    public function store()
    {
        $this->validate([
            'kode_gedung' => 'required|unique:gedung,kode_gedung,' . $this->gedung_id,
            'nama_gedung' => 'required',
        ]);

        Gedung::updateOrCreate(
            ['id' => $this->gedung_id],
            [
                'kode_gedung' => $this->kode_gedung,
                'nama_gedung' => $this->nama_gedung,
            ]
        );

        $this->isFormOpen = false;
        $this->resetFields();
    }

    public function delete($id)
    {
        Gedung::findOrFail($id)->delete();
    }

    public function resetFields()
    {
        $this->gedung_id = null;
        $this->kode_gedung = '';
        $this->nama_gedung = '';
    }
}
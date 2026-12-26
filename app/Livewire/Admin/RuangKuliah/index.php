<?php

namespace App\Livewire\Admin\RuangKuliah;

use Livewire\Component;
use App\Models\RuangKuliah;
use App\Models\Gedung;

class Index extends Component
{
    // 1. Tambahkan variabel $lantai
    public $ruang_id, $gedung_id, $kode_ruang, $nama_ruang, $lantai, $kapasitas_kursi;
    public $isFormOpen = false;

    public function render()
    {
        $dataRuang = RuangKuliah::with('gedung')->orderBy('kode_ruang', 'asc')->get();
        $dataGedung = Gedung::orderBy('nama_gedung', 'asc')->get();

        return view('livewire.admin.ruang-kuliah.index', compact('dataRuang', 'dataGedung'))
            ->layout('components.layouts.dashboard')
            ->title('Master Ruang Kuliah | SIAKAD LUMINAR');
    }

    public function create()
    {
        $this->resetFields();
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $ruang = RuangKuliah::findOrFail($id);
        $this->ruang_id = $ruang->id;
        $this->gedung_id = $ruang->gedung_id;
        $this->kode_ruang = $ruang->kode_ruang;
        $this->nama_ruang = $ruang->nama_ruang;
        $this->lantai = $ruang->lantai; // 2. Ambil data lantai
        $this->kapasitas_kursi = $ruang->kapasitas_kursi;
        
        $this->isFormOpen = true;
    }

    public function store()
    {
        $this->validate([
            'gedung_id'  => 'required',
            'kode_ruang' => 'required|unique:ruang_kuliah,kode_ruang,' . $this->ruang_id,
            'nama_ruang' => 'required',
            'lantai'     => 'required|numeric|min:1', // 3. Validasi Lantai
            'kapasitas_kursi'  => 'required|numeric|min:10',
        ]);

        RuangKuliah::updateOrCreate(
            ['id' => $this->ruang_id],
            [
                'gedung_id'  => $this->gedung_id,
                'kode_ruang' => $this->kode_ruang,
                'nama_ruang' => $this->nama_ruang,
                'lantai'     => $this->lantai, // 4. Simpan Lantai
                'kapasitas_kursi'  => $this->kapasitas_kursi,
            ]
        );

        $this->isFormOpen = false;
        $this->resetFields();
    }

    public function delete($id)
    {
        RuangKuliah::findOrFail($id)->delete();
    }

    public function resetFields()
    {
        $this->ruang_id = null;
        $this->gedung_id = '';
        $this->kode_ruang = '';
        $this->nama_ruang = '';
        $this->lantai = ''; // 5. Reset form lantai
        $this->kapasitas_kursi = '';
    }
}
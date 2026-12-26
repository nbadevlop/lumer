<?php

namespace App\Livewire\Admin\MataKuliah;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    
    public $matkul_id, $prodi_id, $matkul_prasyarat_id, $kode_matkul, $nama_matkul, $sks, $semester_paket;
    public $isFormOpen = false;

    public function updatingSearch() { $this->resetPage(); }
    public function updatingPerPage() { $this->resetPage(); }

    public function render()
    {
        // Panggil data dengan relasi dan pencarian
        $dataMatkul = MataKuliah::with(['prodi', 'prasyarat'])
            ->where('kode_matkul', 'like', '%' . $this->search . '%')
            ->orWhere('nama_matkul', 'like', '%' . $this->search . '%')
            ->orWhereHas('prodi', function($query) {
                $query->where('nama_prodi', 'like', '%' . $this->search . '%');
            })
            ->orderBy('prodi_id', 'asc')
            ->orderBy('semester_paket', 'asc')
            ->paginate($this->perPage);

        $dataProdi = ProgramStudi::orderBy('nama_prodi', 'asc')->get();
        
        // Data Prasyarat: Hanya matkul dari prodi yang sama, dan bukan dirinya sendiri
        $dataPrasyarat = collect();
        if ($this->prodi_id) {
            $dataPrasyarat = MataKuliah::where('prodi_id', $this->prodi_id)
                ->where('id', '!=', $this->matkul_id ?? 0)
                ->orderBy('nama_matkul', 'asc')
                ->get();
        }

        return view('livewire.admin.mata-kuliah.index', compact('dataMatkul', 'dataProdi', 'dataPrasyarat'))
            ->layout('components.layouts.dashboard')
            ->title('Master Mata Kuliah | SIAKAD LUMINAR');
    }

    public function create()
    {
        $this->resetFields();
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $matkul = MataKuliah::findOrFail($id);
        $this->matkul_id = $matkul->id;
        $this->prodi_id = $matkul->prodi_id;
        $this->matkul_prasyarat_id = $matkul->matkul_prasyarat_id;
        $this->kode_matkul = $matkul->kode_matkul;
        $this->nama_matkul = $matkul->nama_matkul;
        $this->sks = $matkul->sks;
        $this->semester_paket = $matkul->semester_paket;
        
        $this->isFormOpen = true;
    }

    public function store()
    {
        $this->validate([
            'prodi_id'       => 'required',
            'kode_matkul'    => 'required|unique:mata_kuliah,kode_matkul,' . $this->matkul_id,
            'nama_matkul'    => 'required',
            'sks'            => 'required|numeric|min:1|max:8',
            'semester_paket' => 'required|numeric|min:1|max:8',
        ]);

        MataKuliah::updateOrCreate(
            ['id' => $this->matkul_id],
            [
                'prodi_id'            => $this->prodi_id,
                'matkul_prasyarat_id' => $this->matkul_prasyarat_id ?: null, // Ubah string kosong jadi null
                'kode_matkul'         => $this->kode_matkul,
                'nama_matkul'         => $this->nama_matkul,
                'sks'                 => $this->sks,
                'semester_paket'      => $this->semester_paket,
            ]
        );

        $this->isFormOpen = false;
        $this->resetFields();
    }

    public function delete($id)
    {
        MataKuliah::findOrFail($id)->delete();
    }

    public function resetFields()
    {
        $this->matkul_id = null;
        $this->prodi_id = '';
        $this->matkul_prasyarat_id = null;
        $this->kode_matkul = '';
        $this->nama_matkul = '';
        $this->sks = '';
        $this->semester_paket = '';
    }
}
<?php

namespace App\Livewire\Admin\KelasPerwalian;

use Livewire\Component;
use Livewire\WithPagination; // 1. Import Pagination
use App\Models\KelasPerwalian;
use App\Models\Kelas;
use App\Models\Dosen;

class Index extends Component
{
    use WithPagination; // 2. Gunakan trait

    public $search = ''; // 3. Variabel pencarian
    public $perPage = 10; // Tambahkan variabel Per Page (Default 10)
    public $perwalian_id, $kelas_id, $dosen_wali_id;
    public $isFormOpen = false;

    // Reset ke halaman 1 saat mengetik pencarian
    public function updatingSearch()
    {
        $this->resetPage();
    }

 public function render()
    {
        $dataPerwalian = KelasPerwalian::with(['kelas', 'dosenWali'])
            ->whereHas('kelas', function($query) {
                $query->where('singkatan', 'like', '%' . $this->search . '%')
                      ->orWhere('angkatan', 'like', '%' . $this->search . '%');
            })
            ->orWhereHas('dosenWali', function($query) {
                $query->where('nama_dosen', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate($this->perPage); // Gunakan variabel dinamis $perPage
        
        $dataKelas = Kelas::orderBy('singkatan', 'asc')->get();
        $dataDosen = Dosen::orderBy('nama_dosen', 'asc')->get();

        return view('livewire.admin.kelas-perwalian.index', compact('dataPerwalian', 'dataKelas', 'dataDosen'))
            ->layout('components.layouts.dashboard')
            ->title('Penugasan Dosen Wali | SIAKAD LUMINAR');
    }

    public function create()
    {
        $this->resetFields();
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $perwalian = KelasPerwalian::findOrFail($id);
        $this->perwalian_id = $perwalian->id;
        $this->kelas_id = $perwalian->kelas_id;
        $this->dosen_wali_id = $perwalian->dosen_wali_id;
        
        $this->isFormOpen = true;
    }

    public function store()
    {
        $this->validate([
            'kelas_id'      => 'required|unique:kelas_perwalian,kelas_id,' . $this->perwalian_id,
            'dosen_wali_id' => 'required',
        ], [
            'kelas_id.unique' => 'Kelas ini sudah memiliki Dosen Wali.'
        ]);

        KelasPerwalian::updateOrCreate(
            ['id' => $this->perwalian_id],
            [
                'kelas_id'      => $this->kelas_id,
                'dosen_wali_id' => $this->dosen_wali_id,
            ]
        );

        $this->isFormOpen = false;
        $this->resetFields();
    }

    public function delete($id)
    {
        KelasPerwalian::findOrFail($id)->delete();
    }

    public function resetFields()
    {
        $this->perwalian_id = null;
        $this->kelas_id = '';
        $this->dosen_wali_id = '';
    }
}
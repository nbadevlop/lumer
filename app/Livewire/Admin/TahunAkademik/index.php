<?php

namespace App\Livewire\Admin\TahunAkademik;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\TahunAkademik;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    
    public $tahun_id, $kode_tahun, $nama_tahun;
    public $is_aktif = false; // Checkbox status aktif
    public $isFormOpen = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $dataTahun = TahunAkademik::where('kode_tahun', 'like', '%' . $this->search . '%')
            ->orWhere('nama_tahun', 'like', '%' . $this->search . '%')
            ->orderBy('kode_tahun', 'desc') // Urutkan dari tahun terbaru
            ->paginate($this->perPage);

        return view('livewire.admin.tahun-akademik.index', compact('dataTahun'))
            ->layout('components.layouts.dashboard')
            ->title('Master Tahun Akademik | SIAKAD LUMINAR');
    }

    public function create()
    {
        $this->resetFields();
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $tahun = TahunAkademik::findOrFail($id);
        $this->tahun_id = $tahun->id;
        $this->kode_tahun = $tahun->kode_tahun;
        $this->nama_tahun = $tahun->nama_tahun;
        $this->is_aktif = $tahun->is_aktif == 1 ? true : false;
        
        $this->isFormOpen = true;
    }

    public function store()
    {
        $this->validate([
            'kode_tahun' => 'required|unique:tahun_akademik,kode_tahun,' . $this->tahun_id,
            'nama_tahun' => 'required',
        ]);

        DB::beginTransaction();
        try {
            // LOGIKA EMAS: Jika form ini di-set "Aktif", maka Nonaktifkan semua tahun yang lain!
            if ($this->is_aktif) {
                TahunAkademik::where('id', '!=', $this->tahun_id)->update(['is_aktif' => false]);
            }

            TahunAkademik::updateOrCreate(
                ['id' => $this->tahun_id],
                [
                    'kode_tahun' => $this->kode_tahun,
                    'nama_tahun' => $this->nama_tahun,
                    'is_aktif'   => $this->is_aktif ? true : false,
                ]
            );

            DB::commit();
            $this->isFormOpen = false;
            $this->resetFields();
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    // Fungsi cepat (Shortcut) untuk mengaktifkan semester langsung dari tabel
    public function setAktif($id)
    {
        DB::beginTransaction();
        try {
            // Matikan semua dulu
            TahunAkademik::query()->update(['is_aktif' => false]);
            // Aktifkan yang dipilih
            TahunAkademik::findOrFail($id)->update(['is_aktif' => true]);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }

    public function delete($id)
    {
        TahunAkademik::findOrFail($id)->delete();
    }

    public function resetFields()
    {
        $this->tahun_id = null;
        $this->kode_tahun = '';
        $this->nama_tahun = '';
        $this->is_aktif = false;
    }
}
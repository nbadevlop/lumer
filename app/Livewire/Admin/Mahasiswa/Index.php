<?php

namespace App\Livewire\Admin\Mahasiswa;

use Livewire\Component;
use Livewire\WithPagination; // 1. Import Pagination
use App\Models\Mahasiswa;
use App\Models\User;
use App\Models\ProgramStudi;
use App\Models\KelasPerwalian;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Index extends Component
{
    use WithPagination; // 2. Gunakan trait ini

    public $search = ''; // 3. Variabel pencarian

    public $isEditMode = false;
    public $nim, $user_id, $prodi_id, $perwalian_id, $nama_lengkap, $email;
    
    // Variabel Status Pendaftaran (Dinamis)
    public $jalur_masuk = 'Reguler';
    public $semester_berjalan = 1;
    public $kampus_asal, $prodi_asal;
    
    public $isFormOpen = false;
    // Reset ke halaman 1 setiap kali mengetik di kotak pencarian
    public function updatingSearch()
    {
        $this->resetPage();
    }
    // Fungsi otomatis berjalan saat dropdown Jalur Masuk diubah (Livewire 3)
    public function updatedJalurMasuk($value)
    {
        if ($value === 'Reguler') {
            $this->semester_berjalan = 1;
            $this->kampus_asal = null;
            $this->prodi_asal = null;
        }
    }

 public function render()
    {
        // 4. Ubah query untuk menambahkan fitur Search dan Paginate(10)
        $dataMahasiswa = Mahasiswa::with(['user', 'prodi.fakultas', 'perwalian.kelas', 'perwalian.dosenWali'])
            ->where(function($query) {
                $query->where('nama_lengkap', 'like', '%' . $this->search . '%')
                      ->orWhere('nim', 'like', '%' . $this->search . '%');
            })
            ->orderBy('nim', 'desc')
            ->paginate(10); // AMBIL HANYA 10 DATA DARI DATABASE
        
        $dataProdi = ProgramStudi::orderBy('nama_prodi', 'asc')->get();
        $dataPerwalian = KelasPerwalian::with('kelas')->get(); 

        return view('livewire.admin.mahasiswa.index', compact('dataMahasiswa', 'dataProdi', 'dataPerwalian'))
            ->layout('components.layouts.dashboard')
            ->title('Master Data Mahasiswa | SIAKAD LUMINAR');
    }

    public function create()
    {
        $this->resetFields();
        $this->isEditMode = false;
        $this->isFormOpen = true;
    }

    public function edit($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        $this->isEditMode = true;
        $this->nim = $mahasiswa->nim;
        $this->user_id = $mahasiswa->user_id;
        $this->prodi_id = $mahasiswa->prodi_id;
        $this->perwalian_id = $mahasiswa->perwalian_id;
        $this->nama_lengkap = $mahasiswa->nama_lengkap;
        $this->email = $mahasiswa->user->email ?? '';
        
        $this->jalur_masuk = $mahasiswa->jalur_masuk;
        $this->semester_berjalan = $mahasiswa->semester_berjalan;
        $this->kampus_asal = $mahasiswa->kampus_asal;
        $this->prodi_asal = $mahasiswa->prodi_asal;
        
        $this->isFormOpen = true;
    }

    public function store()
    {
        $nimRule = $this->isEditMode ? 'required' : 'required|unique:mahasiswa,nim';

        // Validasi Dinamis
        $rules = [
            'nim'               => $nimRule,
            'prodi_id'          => 'required',
            'perwalian_id'      => 'required',
            'nama_lengkap'      => 'required',
            'jalur_masuk'       => 'required',
            'email'             => 'required|email|unique:users,email,' . $this->user_id,
            'semester_berjalan' => 'required|numeric|min:1',
        ];

        // Jika Transfer, Kampus dan Prodi Asal Wajib Diisi
        if ($this->jalur_masuk === 'Transfer') {
            $rules['kampus_asal'] = 'required';
            $rules['prodi_asal'] = 'required';
        }

        $this->validate($rules);

        DB::beginTransaction();
        try {
            $statusKonversi = ($this->jalur_masuk === 'Transfer') ? 'Belum' : 'Selesai';

            if ($this->isEditMode) {
                if ($this->user_id) {
                    User::findOrFail($this->user_id)->update(['email' => $this->email]);
                }

                Mahasiswa::findOrFail($this->nim)->update([
                    'prodi_id'          => $this->prodi_id,
                    'perwalian_id'      => $this->perwalian_id,
                    'nama_lengkap'      => $this->nama_lengkap,
                    'jalur_masuk'       => $this->jalur_masuk,
                    'semester_berjalan' => $this->semester_berjalan,
                    'kampus_asal'       => $this->jalur_masuk === 'Reguler' ? null : $this->kampus_asal,
                    'prodi_asal'        => $this->jalur_masuk === 'Reguler' ? null : $this->prodi_asal,
                    'status_konversi'   => $statusKonversi,
                ]);
            } else {
                $user = User::create([
                    'email' => $this->email,
                    'password' => Hash::make('mhs123'),
                    'role' => 'Mahasiswa',
                    'is_default_password' => true,
                ]);

                Mahasiswa::create([
                    'nim'               => $this->nim,
                    'user_id'           => $user->id,
                    'prodi_id'          => $this->prodi_id,
                    'perwalian_id'      => $this->perwalian_id,
                    'kode_unik'         => Str::uuid()->toString(),
                    'nama_lengkap'      => $this->nama_lengkap,
                    'jalur_masuk'       => $this->jalur_masuk,
                    'semester_berjalan' => $this->semester_berjalan,
                    'kampus_asal'       => $this->kampus_asal,
                    'prodi_asal'        => $this->prodi_asal,
                    'status_konversi'   => $statusKonversi,
                    'ipk_terakhir'      => 0,
                    'total_sks_lulus'   => 0,
                ]);
            }

            DB::commit();
            $this->isFormOpen = false;
            $this->resetFields();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function delete($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        $user_id = $mahasiswa->user_id;
        
        DB::beginTransaction();
        try {
            $mahasiswa->delete(); 
            if ($user_id) User::findOrFail($user_id)->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }

    public function resetFields()
    {
        $this->isEditMode = false;
        $this->nim = '';
        $this->user_id = null;
        $this->prodi_id = '';
        $this->perwalian_id = '';
        $this->nama_lengkap = '';
        $this->email = '';
        $this->jalur_masuk = 'Reguler';
        $this->semester_berjalan = 1;
        $this->kampus_asal = '';
        $this->prodi_asal = '';
    }
}
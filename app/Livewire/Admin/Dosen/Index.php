<?php

namespace App\Livewire\Admin\Dosen;

use Livewire\Component;
use Livewire\WithPagination; // 1. Import Pagination
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination; // 2. Gunakan trait pagination

    public $search = ''; // 3. Variabel pencarian
    public $perPage = 10; // 4. Variabel jumlah data per halaman

    public $dosen_id, $user_id, $nidn, $nama_dosen, $email;
    public $isFormOpen = false;

    // Reset ke halaman 1 saat mengetik pencarian
    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Reset ke halaman 1 saat mengubah jumlah show entries
    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        // 5. Query dengan fitur Search (NIDN, Nama, atau Email) dan Pagination dinamis
        $dataDosen = Dosen::with('user')
            ->where('nama_dosen', 'like', '%' . $this->search . '%')
            ->orWhere('nidn', 'like', '%' . $this->search . '%')
            ->orWhereHas('user', function($query) {
                $query->where('email', 'like', '%' . $this->search . '%');
            })
            ->orderBy('nama_dosen', 'asc')
            ->paginate($this->perPage);
        
        return view('livewire.admin.dosen.index', compact('dataDosen'))
            ->layout('components.layouts.dashboard')
            ->title('Master Data Dosen | SIAKAD LUMINAR');
    }

    public function create()
    {
        $this->resetFields();
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $dosen = Dosen::findOrFail($id);
        $this->dosen_id = $dosen->id;
        $this->user_id = $dosen->user_id;
        $this->nidn = $dosen->nidn;
        $this->nama_dosen = $dosen->nama_dosen;
        $this->email = $dosen->user->email ?? ''; 
        
        $this->isFormOpen = true;
    }

    public function store()
    {
        $this->validate([
            'nidn'       => 'required|unique:dosen,nidn,' . $this->dosen_id,
            'nama_dosen' => 'required',
            'email'      => 'required|email|unique:users,email,' . $this->user_id,
        ]);

        DB::beginTransaction();
        try {
            if ($this->dosen_id) {
                $user = User::findOrFail($this->user_id);
                $user->update(['email' => $this->email]);

                $dosen = Dosen::findOrFail($this->dosen_id);
                $dosen->update([
                    'nidn' => $this->nidn,
                    'nama_dosen' => $this->nama_dosen,
                ]);
            } else {
                $user = User::create([
                    'email' => $this->email,
                    'password' => Hash::make('dosen123'),
                    'role' => 'Dosen',
                    'is_default_password' => true,
                ]);

                Dosen::create([
                    'user_id' => $user->id,
                    'nidn' => $this->nidn,
                    'nama_dosen' => $this->nama_dosen,
                ]);
            }

            DB::commit();
            $this->isFormOpen = false;
            $this->resetFields();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $dosen = Dosen::findOrFail($id);
        $user_id = $dosen->user_id;
        
        DB::beginTransaction();
        try {
            $dosen->delete();
            if ($user_id) User::findOrFail($user_id)->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }

    public function resetFields()
    {
        $this->dosen_id = null;
        $this->user_id = null;
        $this->nidn = '';
        $this->nama_dosen = '';
        $this->email = '';
    }
}
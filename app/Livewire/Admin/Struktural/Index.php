<?php

namespace App\Livewire\Admin\Struktural;

use Livewire\Component;
use App\Models\User;
use App\Models\TuFakultas;
use App\Models\JabatanStruktural;
use App\Models\Fakultas;
use App\Models\ProgramStudi;
use App\Models\Dosen;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    // Form TU Fakultas
    public $tu_nama, $tu_nip, $tu_fakultas_id, $tu_email, $tu_password;

    // Form Jabatan Struktural (Dekan/Kaprodi)
    public $jabatan, $dosen_id, $jab_fakultas_id, $jab_prodi_id;
    public $isEditTu = false;
    public $tu_id;

    public function editTu($id)
    {
        $tu = TuFakultas::with('user')->findOrFail($id);
        
        $this->isEditTu = true;
        $this->tu_id = $tu->id;
        
        $this->tu_nama = $tu->nama_lengkap;
        $this->tu_nip = $tu->nip;
        $this->tu_fakultas_id = $tu->fakultas_id;
        $this->tu_email = $tu->user->email ?? '';
        $this->tu_password = ''; // Sengaja dikosongkan untuk keamanan
    }

    public function batalEditTu()
    {
        $this->reset(['isEditTu', 'tu_id', 'tu_nama', 'tu_nip', 'tu_fakultas_id', 'tu_email', 'tu_password']);
    }

    public function simpanTu()
    {
        $tu = $this->isEditTu ? TuFakultas::findOrFail($this->tu_id) : null;
        $userId = $tu ? $tu->user_id : null;

        $this->validate([
            'tu_nama' => 'required',
            'tu_fakultas_id' => 'required',
            'tu_email' => 'required|email|unique:users,email,' . $userId,
            // Jika mode edit, password boleh kosong. Jika buat baru, wajib isi.
            'tu_password' => $this->isEditTu ? 'nullable|min:6' : 'required|min:6', 
        ]);

        DB::transaction(function () use ($tu, $userId) {
            if ($this->isEditTu) {
                // 1. UPDATE MODE (Perubahan Profil & Mutasi Fakultas)
                $userData = ['email' => $this->tu_email];
                if (!empty($this->tu_password)) {
                    $userData['password'] = Hash::make($this->tu_password);
                }
                User::where('id', $userId)->update($userData);

                $tu->update([
                    'fakultas_id' => $this->tu_fakultas_id,
                    'nama_lengkap' => $this->tu_nama,
                    'nip' => $this->tu_nip,
                ]);
            } else {
                // 2. CREATE MODE (Buat Akun Baru)
                $user = User::create([
                    'email' => $this->tu_email,
                    'password' => Hash::make($this->tu_password),
                    'role' => 'Admin Fak', 
                    'is_default_password' => true
                ]);

                TuFakultas::create([
                    'user_id' => $user->id,
                    'fakultas_id' => $this->tu_fakultas_id,
                    'nama_lengkap' => $this->tu_nama,
                    'nip' => $this->tu_nip,
                ]);
            }
        });

        $pesan = $this->isEditTu ? 'Data TU Fakultas berhasil diperbarui!' : 'Akun TU Fakultas berhasil dibuat!';
        $this->batalEditTu();
        session()->flash('success_tu', $pesan);
    }

    // Tambahkan properti ini di bagian atas class
    public $jab_email, $jab_password;
    public $isEdit = false;
    public $jabatan_lama_id;
    public $dosen_lama_user_id;

    public function editJabatan($id)
    {
        $pejabat = JabatanStruktural::with('dosen.user')->findOrFail($id);
        
        $this->isEdit = true;
        $this->jabatan_lama_id = $pejabat->id;
        $this->dosen_lama_user_id = $pejabat->dosen->user_id ?? null;
        
        $this->jabatan = $pejabat->nama_jabatan;
        $this->jab_fakultas_id = $pejabat->fakultas_id;
        $this->jab_prodi_id = $pejabat->prodi_id;
        
        // Kosongkan dosen agar admin memilih dosen pengganti
        $this->dosen_id = '';
        $this->jab_email = '';
        $this->jab_password = '';
    }

    public function batalEdit()
    {
        $this->reset(['isEdit', 'jabatan_lama_id', 'dosen_lama_user_id', 'jabatan', 'dosen_id', 'jab_fakultas_id', 'jab_prodi_id', 'jab_email', 'jab_password']);
    }
    public function simpanJabatan()
    {
        $dosenBaru = Dosen::find($this->dosen_id);
        $userIdBaru = $dosenBaru ? $dosenBaru->user_id : null;

        // 1. Validasi Dinamis (Email & PW tidak wajib saat pergantian pejabat)
        $rules = [
            'jabatan' => 'required|in:Dekan,Kaprodi',
            'dosen_id' => 'required',
        ];

        if (!$this->isEdit) {
            $rules['jab_email'] = 'required|email|unique:users,email,' . $userIdBaru;
            $rules['jab_password'] = 'required|min:6';
        }

        $this->validate($rules);

        DB::transaction(function () use ($dosenBaru, $userIdBaru) {
            // 2. Eksekusi Pencabutan Hak Akses Pejabat Lama
            if ($this->isEdit) {
                JabatanStruktural::where('id', $this->jabatan_lama_id)->update(['status_aktif' => false]);
                if ($this->dosen_lama_user_id) {
                    User::where('id', $this->dosen_lama_user_id)->update(['role' => 'Dosen']);
                }
            } else {
                if ($this->jabatan === 'Dekan' && $this->jab_fakultas_id) {
                    JabatanStruktural::where('nama_jabatan', 'Dekan')->where('fakultas_id', $this->jab_fakultas_id)->update(['status_aktif' => false]);
                } elseif ($this->jabatan === 'Kaprodi' && $this->jab_prodi_id) {
                    JabatanStruktural::where('nama_jabatan', 'Kaprodi')->where('prodi_id', $this->jab_prodi_id)->update(['status_aktif' => false]);
                }
            }

            // 3. Logika Akun (Beda antara Baru vs Pergantian)
            $finalUserId = null;
            if ($this->isEdit) {
                // Saat Pergantian: Cukup ubah role akun Dosen pengganti tanpa sentuh email/pw
                if ($userIdBaru) {
                    User::where('id', $userIdBaru)->update(['role' => $this->jabatan]);
                    $finalUserId = $userIdBaru;
                }
            } else {
                // Saat Penunjukan Baru: Set Email & PW
                if ($userIdBaru) {
                    User::where('id', $userIdBaru)->update([
                        'email' => $this->jab_email,
                        'password' => Hash::make($this->jab_password),
                        'role' => $this->jabatan
                    ]);
                    $finalUserId = $userIdBaru;
                } else {
                    $user = User::create([
                        'email' => $this->jab_email,
                        'password' => Hash::make($this->jab_password),
                        'role' => $this->jabatan,
                        'is_default_password' => true
                    ]);
                    $dosenBaru->update(['user_id' => $user->id]);
                    $finalUserId = $user->id;
                }
            }

            // 4. Rekam Jejak Jabatan Baru
            JabatanStruktural::create([
                'nama_jabatan' => $this->jabatan,
                'fakultas_id' => $this->jabatan === 'Dekan' ? $this->jab_fakultas_id : null,
                'prodi_id' => $this->jabatan === 'Kaprodi' ? $this->jab_prodi_id : null,
                'dosen_id' => $this->dosen_id,
                'user_id_jabatan' => $finalUserId,
                'status_aktif' => true,
            ]);
        });

        $this->batalEdit();
        session()->flash('success_jabatan', 'Pejabat Struktural berhasil diproses!');
    }
    public function render()
    {
        $fakultas = Fakultas::all();
        $prodi = ProgramStudi::with('fakultas')->get();
        $dosen = Dosen::all();

        $daftarTu = TuFakultas::with('fakultas', 'user')->get();
        $daftarPejabat = JabatanStruktural::with('dosen.user', 'fakultas', 'prodi')
                            ->where('status_aktif', true)->get();

        return view('livewire.admin.struktural.index', compact('fakultas', 'prodi', 'dosen', 'daftarTu', 'daftarPejabat'))
            ->layout('components.layouts.dashboard')
            ->title('Manajemen Struktural | SIAKAD LUMINAR');
    }
}
<?php

namespace App\Livewire\Admin\PenetapanRektor;

use Livewire\Component;
use App\Models\JabatanStruktural;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    public $dosen_id, $email_jabatan;

    public function render()
    {
        $dataDosen = Dosen::orderBy('nama_dosen', 'asc')->get();
        $rektorAktif = JabatanStruktural::with(['dosen', 'userJabatan'])->where('nama_jabatan', 'Rektor')->where('status_aktif', true)->first();
        $riwayatRektor = JabatanStruktural::with('dosen')->where('nama_jabatan', 'Rektor')->orderBy('created_at', 'desc')->get();

        return view('livewire.admin.penetapan-rektor.index', compact('dataDosen', 'rektorAktif', 'riwayatRektor'))
            ->layout('components.layouts.dashboard')
            ->title('Penetapan Rektor | SIAKAD LUMINAR');
    }

    public function tetapkanRektor()
    {
        // Validasi awal (Unik email dihapus dari sini, kita cek manual di bawah agar lebih fleksibel)
        $this->validate([
            'dosen_id' => 'required',
            'email_jabatan' => 'required|email',
        ]);

        DB::beginTransaction();
        try {
            $rektorLama = JabatanStruktural::where('nama_jabatan', 'Rektor')->where('status_aktif', true)->first();
            $userRektorId = null;

            if ($rektorLama && $rektorLama->user_id_jabatan) {
                // LOGIKA 1: RECYCLE AKUN LAMA
                $userRektor = User::find($rektorLama->user_id_jabatan);
                
                // Cek jika Admin mengganti email, pastikan email baru belum dipakai orang lain
                if ($this->email_jabatan !== $userRektor->email) {
                    $emailTerpakai = User::where('email', $this->email_jabatan)->exists();
                    if ($emailTerpakai) {
                        $this->addError('email_jabatan', 'Email ini sudah dipakai oleh akun lain.');
                        return;
                    }
                }

                // Update email dan RESET Password untuk Rektor Baru
                $userRektor->update([
                    'email' => $this->email_jabatan,
                    'password' => Hash::make('rektor123')
                ]);
                $userRektorId = $userRektor->id;

                // Lengserkan riwayat jabatan Rektor Lama
                $rektorLama->update(['status_aktif' => false]);
                
            } else {
                // LOGIKA 2: BUAT AKUN BARU (Jika ini adalah Rektor Pertama Kali)
                $emailTerpakai = User::where('email', $this->email_jabatan)->exists();
                if ($emailTerpakai) {
                    $this->addError('email_jabatan', 'Email ini sudah dipakai oleh akun lain.');
                    return;
                }

                $userBaru = User::create([
                    'email' => $this->email_jabatan,
                    'password' => Hash::make('rektor123'),
                    'role' => 'Rektor',
                ]);
                $userRektorId = $userBaru->id;
            }

            // Catat Sejarah Jabatan Baru
            JabatanStruktural::create([
                'dosen_id' => $this->dosen_id,
                'nama_jabatan' => 'Rektor',
                'user_id_jabatan' => $userRektorId,
                'status_aktif' => true,
            ]);

            DB::commit();
            $this->reset(['dosen_id', 'email_jabatan']);
            session()->flash('success', 'Rektor baru berhasil ditetapkan! Sandi telah di-reset ke: rektor123');
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
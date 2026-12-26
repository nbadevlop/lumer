<?php

namespace App\Livewire\Mahasiswa\Dashboard;

use Livewire\Component;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public function render()
    {
        // 1. Ambil data mahasiswa berdasarkan User ID yang sedang login
        $mahasiswa = Mahasiswa::with(['prodi.fakultas', 'perwalian.dosenWali', 'perwalian.kelas'])
            ->where('user_id', Auth::id())
            ->first();

        // 2. Ambil periode akademik yang sedang aktif
        $periodeAktif = TahunAkademik::where('is_aktif', true)->first();

        // Jika user bukan mahasiswa, cegah akses (Opsional jika sudah pakai Middleware)
        if (!$mahasiswa) {
            abort(403, 'Akses Ditolak. Anda bukan Mahasiswa.');
        }

        return view('livewire.mahasiswa.dashboard.index', compact('mahasiswa', 'periodeAktif'))
            ->layout('components.layouts.dashboard') // Kita pakai layout yang sama
            ->title('Dashboard Mahasiswa | SIAKAD LUMINAR');
    }
}
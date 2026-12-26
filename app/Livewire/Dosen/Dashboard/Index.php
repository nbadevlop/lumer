<?php

namespace App\Livewire\Dosen\Dashboard;

use Livewire\Component;
use App\Models\Dosen;
use App\Models\Krs;
use App\Models\JadwalKuliah;
use App\Models\TahunAkademik;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Index extends Component
{
   public function render()
    {
        $dosen = Dosen::where('user_id', Auth::id())->first();
        $periodeAktif = TahunAkademik::where('is_aktif', true)->first();

        if (!$dosen) abort(403, 'Akses Ditolak. Anda bukan Dosen.');

        $krsPending = 0;
        $jadwalHariIni = [];
        
        Carbon::setLocale('id');
        $hariIni = Carbon::now()->isoFormat('dddd'); 

        if ($periodeAktif) {
            // 1. Hitung jumlah antrean KRS
            $krsPending = Krs::where('periode_akademik_id', $periodeAktif->id)
                ->where('status_approval', 'Pending')
                ->whereNotNull('tgl_pengajuan') 
                ->whereHas('mahasiswa.perwalian', function($query) use ($dosen) {
                    // PERBAIKAN 1: Gunakan dosen_wali_id
                    $query->where('dosen_wali_id', $dosen->id);
                })->count();

            // 2. Tarik jadwal mengajar hari ini
            $jadwalHariIni = JadwalKuliah::with(['matkul', 'ruang', 'kelas'])
                ->where('periode_akademik_id', $periodeAktif->id)
                // PERBAIKAN 2: Gunakan dosen_pengajar_id
                ->where('dosen_pengajar_id', $dosen->id)
                ->where('hari', $hariIni)
                ->orderBy('jam_mulai', 'asc')
                ->get();
        }

        return view('livewire.dosen.dashboard.index', compact('dosen', 'periodeAktif', 'krsPending', 'jadwalHariIni', 'hariIni'))
            ->layout('components.layouts.dashboard')
            ->title('Dashboard Dosen | SIAKAD LUMINAR');
    }
}
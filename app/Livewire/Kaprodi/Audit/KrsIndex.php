<?php

namespace App\Livewire\Kaprodi\Audit;

use Livewire\Component;
use App\Models\Mahasiswa;
use App\Models\Krs;

class KrsIndex extends Component
{
    public $mahasiswa;
public $daftarSemester = []; // Variabel baru untuk menampung semester riil
    public $semester = 1;

    public function mount($id)
    {
        // 1. Ambil profil mahasiswa
        $this->mahasiswa = \App\Models\Mahasiswa::with(['prodi', 'perwalian.kelas'])
            ->where('nim', $id)
            ->firstOrFail();

        // 2. Ambil daftar semester dari tabel krs berdasarkan riwayat mahasiswa ini
        $this->daftarSemester = \App\Models\Krs::where('nim', $this->mahasiswa->nim)
            ->whereNotNull('semester_ke')
            ->orderBy('semester_ke', 'asc')
            ->pluck('semester_ke')
            ->unique()
            ->toArray();

        // 3. Set default pilihan ke semester paling akhir (terbaru)
        if (empty($this->semester) && !empty($this->daftarSemester)) {
            $this->semester = end($this->daftarSemester);
        } elseif (empty($this->daftarSemester)) {
            $this->semester = 1; // Fallback jika mhs baru belum punya KRS sama sekali
        }
    }
    public function render()
    {
        // Mengambil data KRS asli berdasarkan Mahasiswa ID dan Semester
        $krsData = \App\Models\Krs::with(['details.jadwal.matkul', 'details.jadwal.ruang']) // Asumsi JadwalKuliah punya relasi 'matkul'
            ->where('nim', $this->mahasiswa->nim) 
            ->where('semester_ke', $this->semester) // atau disesuaikan jika pakai periode_akademik_id
            ->first();
        
        return view('livewire.kaprodi.audit.krs', compact('krsData'))
            ->layout('components.layouts.dashboard')
            ->title('Audit KRS Mahasiswa | SIAKAD LUMINAR');
    }
}
<?php

namespace App\Livewire\Kaprodi\Audit;

use Livewire\Component;
use App\Models\Mahasiswa;
use App\Models\Krs;
use App\Models\DetailKrs;

class KhsIndex extends Component
{
    public $mahasiswa;
    public $semester = 1;
    public $daftarSemester = []; // Variabel baru untuk menampung semester riil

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
        // 1. Data KHS & Detail Semester Terpilih
        $khsSemester = \App\Models\Krs::with(['details.jadwal.matkul', 'khs'])
            ->where('nim', $this->mahasiswa->nim)
            ->where('semester_ke', $this->semester)
            ->first();

        // 2. Ambil IPS langsung dari tabel KHS (Jika KHS sudah diterbitkan/ada)
        $ips = $khsSemester->khs->ips_semester ?? 0.00;
        $totalSksSemester = $khsSemester->khs->total_sks_lulus ?? 0; 
        // Note: Sesuaikan 'ips' dan 'sks_semester' dengan nama kolom asli di tabel `khs` Anda.

        // 3. Ambil IPK Kumulatif langsung dari profil Mahasiswa
        $ipk = $this->mahasiswa->ipk_terakhir ?? 0.00; 
        $totalSksKumulatif = $this->mahasiswa->total_sks_lulus ?? 0;
        // Note: Sesuaikan 'ipk' dan 'total_sks' dengan nama kolom asli di tabel `mahasiswa` Anda.

        return view('livewire.kaprodi.audit.khs', compact(
            'khsSemester', 
            'ips', 
            'ipk', 
            'totalSksSemester', 
            'totalSksKumulatif'
        ))
        ->layout('components.layouts.dashboard')
        ->title('Audit KHS Mahasiswa | SIAKAD LUMINAR');
    }
}
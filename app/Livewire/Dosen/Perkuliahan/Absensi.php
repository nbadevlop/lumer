<?php

namespace App\Livewire\Dosen\Perkuliahan;

use Livewire\Component;
use App\Models\PertemuanKuliah;
use App\Models\KrsKhsDetail;
use App\Models\AbsensiMahasiswa;
use Illuminate\Support\Facades\Auth;

class Absensi extends Component
{
    public $pertemuan;
    public $mahasiswaList = [];
    public $kehadiran = []; // Array untuk menyimpan status tiap NIM
    public $fileSuketList = []; // Tambahkan variabel ini


    public function mount($id)
    {
        // Tarik data Sesi Pertemuan beserta relasi Jadwal
        $this->pertemuan = PertemuanKuliah::with(['jadwal.matkul', 'jadwal.kelas'])->findOrFail($id);

        // Tarik mahasiswa yang berhak duduk di kelas ini (KRS sudah ACC)
        $peserta = KrsKhsDetail::with('krs.mahasiswa')
            ->where('jadwal_kuliah_id', $this->pertemuan->jadwal_kuliah_id)
            ->whereHas('krs', function($q) {
                $q->where('status_approval', 'Disetujui');
            })
            ->get();
        
        $this->mahasiswaList = $peserta->pluck('krs.mahasiswa')->sortBy('nama_lengkap');

        // Tarik data absen jika sudah pernah disimpan sebelumnya
        $absensiExisting = AbsensiMahasiswa::where('pertemuan_kuliah_id', $this->pertemuan->id)->get()->keyBy('nim');

        // Petakan ke array model (Default: 'H' / Hadir jika belum ada data)
        foreach ($this->mahasiswaList as $mhs) {
            $this->kehadiran[$mhs->nim] = $absensiExisting->has($mhs->nim) 
                ? $absensiExisting[$mhs->nim]->status_kehadiran 
                : 'H'; 
        // Simpan path file suket ke array agar bisa dipanggil di View
            $this->fileSuketList[$mhs->nim] = $absensiExisting->has($mhs->nim) 
                ? $absensiExisting[$mhs->nim]->file_suket 
                : null;
        }
    }

    public function simpanDraft()
    {
        if ($this->pertemuan->status_absen === 'Divalidasi') {
            return session()->flash('error', 'Sesi sudah divalidasi (Terkunci).');
        }

        foreach ($this->kehadiran as $nim => $status) {
            AbsensiMahasiswa::updateOrCreate(
                ['pertemuan_kuliah_id' => $this->pertemuan->id, 'nim' => $nim],
                ['status_kehadiran' => $status, 'waktu_absen' => now(), 'is_validated' => false]
            );
        }

        session()->flash('success', 'Draft absensi berhasil disimpan!');
    }

    public function tutupSesi()
    {
        if ($this->pertemuan->status_absen === 'Divalidasi') return;

        // Simpan data terakhir lalu kunci
        foreach ($this->kehadiran as $nim => $status) {
            AbsensiMahasiswa::updateOrCreate(
                ['pertemuan_kuliah_id' => $this->pertemuan->id, 'nim' => $nim],
                ['status_kehadiran' => $status, 'waktu_absen' => now(), 'is_validated' => true]
            );
        }

        $this->pertemuan->update(['status_absen' => 'Divalidasi']);
        session()->flash('success', 'Sesi Kelas ditutup. Absensi telah divalidasi dan dikunci permanen.');
    }

    public function render()
    {
        return view('livewire.dosen.perkuliahan.absensi')
            ->layout('components.layouts.dashboard')
            ->title('Form Presensi | SIAKAD LUMINAR');
    }
}
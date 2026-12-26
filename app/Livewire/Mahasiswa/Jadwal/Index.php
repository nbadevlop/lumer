<?php

namespace App\Livewire\Mahasiswa\Jadwal;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use App\Models\Krs;
use App\Models\KrsKhsDetail;
use App\Models\PertemuanKuliah;
use App\Models\AbsensiMahasiswa;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithFileUploads;

    public $mahasiswa, $periodeAktif, $krsAktif;
    public $jadwalDetail = null;
    public $pertemuanList = [];
    public $absensiList = [];

    // Variabel Form Absensi Mandiri
    public $formAbsenSesiId = null;
    public $statusKehadiran = 'H';
    public $fileSuket = null;

    public function mount()
    {
        $this->mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        $this->periodeAktif = TahunAkademik::where('is_aktif', true)->first();
        if (!$this->mahasiswa) abort(403);
    }

    public function bukaDetail($jadwal_id)
    {
        $this->jadwalDetail = KrsKhsDetail::with(['jadwal.matkul', 'jadwal.kelas', 'jadwal.ruang', 'jadwal.dosenPengajar'])
            ->where('jadwal_kuliah_id', $jadwal_id)
            ->where('krs_id', $this->krsAktif->id)
            ->first();

        $this->loadPertemuan();
    }

    public function loadPertemuan()
    {
        $this->pertemuanList = PertemuanKuliah::with('materi')
            ->where('jadwal_kuliah_id', $this->jadwalDetail->jadwal_kuliah_id)
            ->get()
            ->keyBy('pertemuan_ke');

        $pertemuanIds = $this->pertemuanList->pluck('id');
        $this->absensiList = AbsensiMahasiswa::whereIn('pertemuan_kuliah_id', $pertemuanIds)
            ->where('nim', $this->mahasiswa->nim)
            ->get()
            ->keyBy('pertemuan_kuliah_id');
    }

    public function tutupDetail()
    {
        $this->jadwalDetail = null;
        $this->batalAbsen();
    }

    public function bukaFormAbsen($pertemuan_id)
    {
        $this->formAbsenSesiId = $pertemuan_id;
        $this->statusKehadiran = 'H';
        $this->fileSuket = null;
    }

    public function batalAbsen()
    {
        $this->formAbsenSesiId = null;
        $this->statusKehadiran = 'H';
        $this->fileSuket = null;
    }

    public function simpanAbsen()
    {
        $sesi = PertemuanKuliah::find($this->formAbsenSesiId);
        
        if (!$sesi || $sesi->status_absen !== 'Dibuka') {
            session()->flash('error', 'Sesi ini sudah ditutup. Anda tidak bisa absen mandiri.');
            $this->batalAbsen();
            return;
        }

        // Validasi wajib upload file jika Izin (I) atau Sakit (S)
        if (in_array($this->statusKehadiran, ['I', 'S'])) {
            $this->validate([
                'fileSuket' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048'
            ], [
                'fileSuket.required' => 'Surat Keterangan wajib diunggah untuk status Izin atau Sakit.'
            ]);
        }

        $pathSuket = null;
        if ($this->fileSuket && in_array($this->statusKehadiran, ['I', 'S'])) {
            $pathSuket = $this->fileSuket->store('surat_keterangan', 'public');
        }

        AbsensiMahasiswa::updateOrCreate(
            ['pertemuan_kuliah_id' => $this->formAbsenSesiId, 'nim' => $this->mahasiswa->nim],
            [
                'status_kehadiran' => $this->statusKehadiran,
                'file_suket' => $pathSuket,
                'waktu_absen' => now(),
                'is_validated' => false
            ]
        );

        session()->flash('success', 'Presensi berhasil disimpan.');
        $this->batalAbsen();
        $this->loadPertemuan();
    }

    public function render()
    {
        $jadwalMahasiswa = collect();

        if ($this->periodeAktif && !$this->jadwalDetail) {
            $this->krsAktif = Krs::where('nim', $this->mahasiswa->nim)
                ->where('periode_akademik_id', $this->periodeAktif->id)
                ->where('status_approval', 'Disetujui')
                ->first();

            if ($this->krsAktif) {
                $jadwalMahasiswa = KrsKhsDetail::with(['jadwal.matkul', 'jadwal.kelas', 'jadwal.ruang', 'jadwal.dosenPengajar'])
                    ->where('krs_id', $this->krsAktif->id)
                    ->get();
            }
        }

        return view('livewire.mahasiswa.jadwal.index', compact('jadwalMahasiswa'))
            ->layout('components.layouts.dashboard')
            ->title('Jadwal & Absensi | SIAKAD LUMINAR');
    }
}
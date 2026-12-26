<?php

namespace App\Livewire\Dosen\Perkuliahan;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Dosen;
use App\Models\JadwalKuliah;
use App\Models\TahunAkademik;
use App\Models\PertemuanKuliah;
use App\Models\MateriKuliah;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithFileUploads;

    public $dosen, $periodeAktif, $jadwalAktif = null;
    public $pertemuanList = [];

    // Form Buka Sesi
    public $formPertemuanKe = null;
    public $tanggal_pertemuan, $materi_pembahasan;

    // Form Upload Materi
    public $formUploadId = null;
    public $judul_materi, $file_materi;

    public function mount()
    {
        $this->dosen = Dosen::where('user_id', Auth::id())->first();
        $this->periodeAktif = TahunAkademik::where('is_aktif', true)->first();
        if (!$this->dosen) abort(403);
    }

    public function bukaJadwal($id)
    {
        $this->jadwalAktif = JadwalKuliah::with(['matkul', 'kelas', 'ruang'])->find($id);
        $this->loadPertemuan();
    }

    public function loadPertemuan()
    {
        // Ambil data pertemuan yang sudah dibuka dan jadikan array dengan key pertemuan_ke
        $this->pertemuanList = PertemuanKuliah::with('materi')
            ->where('jadwal_kuliah_id', $this->jadwalAktif->id)
            ->get()
            ->keyBy('pertemuan_ke');
    }

    public function tutupJadwal()
    {
        $this->jadwalAktif = null;
        $this->formPertemuanKe = null;
        $this->formUploadId = null;
    }

    public function toggleFormSesi($ke)
    {
        $this->formPertemuanKe = $ke;
        $this->tanggal_pertemuan = now()->format('Y-m-d');
        $this->materi_pembahasan = '';
        $this->formUploadId = null; // Tutup form upload jika terbuka
    }

    public function simpanSesi()
    {
        $this->validate([
            'tanggal_pertemuan' => 'required|date',
            'materi_pembahasan' => 'required|min:5'
        ]);

        PertemuanKuliah::create([
            'jadwal_kuliah_id' => $this->jadwalAktif->id,
            'pertemuan_ke' => $this->formPertemuanKe,
            'tanggal_pertemuan' => $this->tanggal_pertemuan,
            'materi_pembahasan' => $this->materi_pembahasan,
            'status_absen' => 'Dibuka'
        ]);

        session()->flash('success', 'Sesi pertemuan ke-' . $this->formPertemuanKe . ' berhasil dibuka!');
        $this->formPertemuanKe = null;
        $this->loadPertemuan();
    }

    public function toggleFormUpload($pertemuan_id)
    {
        $this->formUploadId = $pertemuan_id;
        $this->judul_materi = '';
        $this->file_materi = null;
        $this->formPertemuanKe = null; 
    }

    public function simpanMateri()
    {
        $this->validate([
            'judul_materi' => 'required',
            'file_materi' => 'required|file|mimes:pdf,ppt,pptx,doc,docx|max:5120' // Max 5MB
        ]);

        $path = $this->file_materi->store('materi_kuliah', 'public');

        MateriKuliah::create([
            'pertemuan_kuliah_id' => $this->formUploadId,
            'judul_materi' => $this->judul_materi,
            'file_path' => $path,
            'waktu_upload' => now()
        ]);

        session()->flash('success', 'Materi berhasil diunggah!');
        $this->formUploadId = null;
        $this->loadPertemuan();
    }

    public function tutupSesi($pertemuan_id)
    {
        $sesi = PertemuanKuliah::find($pertemuan_id);
        if ($sesi && $sesi->status_absen === 'Dibuka') {
            $sesi->update(['status_absen' => 'Ditutup']);
            $this->loadPertemuan();
            session()->flash('success', 'Sesi pertemuan ke-' . $sesi->pertemuan_ke . ' ditutup. Silakan validasi absensi.');
        }
    }

    public function validasiSesi($pertemuan_id)
    {
        $sesi = PertemuanKuliah::find($pertemuan_id);
        if ($sesi && $sesi->status_absen === 'Ditutup') {
            $sesi->update(['status_absen' => 'Divalidasi']);
            
            // Kunci juga di tabel absensi_mahasiswa
            \App\Models\AbsensiMahasiswa::where('pertemuan_kuliah_id', $pertemuan_id)
                ->update(['is_validated' => true]);

            $this->loadPertemuan();
            session()->flash('success', 'Absensi pertemuan ke-' . $sesi->pertemuan_ke . ' telah divalidasi permanen.');
        }
    }

    public function render()
    {
        $jadwalMengajar = collect();
        if ($this->periodeAktif && !$this->jadwalAktif) {
            $jadwalMengajar = JadwalKuliah::with(['matkul', 'kelas', 'ruang'])
                ->where('dosen_pengajar_id', $this->dosen->id)
                ->where('periode_akademik_id', $this->periodeAktif->id)
                ->orderBy('hari', 'asc')
                ->get();
        }

        return view('livewire.dosen.perkuliahan.index', compact('jadwalMengajar'))
            ->layout('components.layouts.dashboard')
            ->title('Jurnal Perkuliahan | SIAKAD LUMINAR');
    }
}
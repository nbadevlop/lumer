<?php

namespace App\Livewire\Akademik\Jadwal;

use Livewire\Component;
use App\Models\JabatanStruktural;
use App\Models\JadwalKuliah;
use App\Models\KrsKhsDetail;
use App\Models\PertemuanKuliah;
use App\Models\TahunAkademik;
use App\Models\Fakultas;
use App\Models\ProgramStudi;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $role;
    public $pejabat;
    public $jadwalList = [];
    public $periodeAktif;
    
    // Properti Filter
    public $fakultasFilter = '';
    public $prodiFilter = '';
    public $daftarFakultas = [];
    public $daftarProdi = [];
    
    // Properti Mode Detail
    public $viewMode = 'table'; 
    public $jadwalTerpilih;
    public $pesertaKelas = [];
    public $pertemuanKelas = [];

    public function mount()
    {
        $this->role = Auth::user()->role;
        $this->periodeAktif = TahunAkademik::where('is_aktif', 1)->first();

        if ($this->role === 'Kaprodi') {
            $this->pejabat = JabatanStruktural::where('user_id_jabatan', Auth::id())
                ->where('nama_jabatan', 'Kaprodi')->where('status_aktif', true)->firstOrFail();
        } elseif ($this->role === 'Dekan') {
            $this->pejabat = JabatanStruktural::where('user_id_jabatan', Auth::id())
                ->where('nama_jabatan', 'Dekan')->where('status_aktif', true)->firstOrFail();
            $this->daftarProdi = ProgramStudi::where('fakultas_id', $this->pejabat->fakultas_id)->get();
        } elseif ($this->role === 'Rektor') {
            $this->daftarFakultas = Fakultas::all();
            $this->daftarProdi = ProgramStudi::all();
        }

        $this->loadJadwal();
    }

    public function updatedFakultasFilter($value)
    {
        $this->prodiFilter = '';
        if ($this->role === 'Rektor') {
            $this->daftarProdi = !empty($value) ? ProgramStudi::where('fakultas_id', $value)->get() : ProgramStudi::all();
        }
        $this->loadJadwal();
    }

    public function updatedProdiFilter()
    {
        $this->loadJadwal();
    }

    public function loadJadwal()
    {
        if (!$this->periodeAktif) return;

        $query = JadwalKuliah::with(['matkul', 'kelas.prodi.fakultas', 'ruang.gedung', 'dosenPengajar'])
            ->where('periode_akademik_id', $this->periodeAktif->id);

        if ($this->role === 'Kaprodi') {
            $query->where('prodi_id', $this->pejabat->prodi_id);
        } elseif ($this->role === 'Dekan') {
            $query->whereHas('kelas.prodi', function($q) {
                $q->where('fakultas_id', $this->pejabat->fakultas_id);
            });
            if (!empty($this->prodiFilter)) {
                $query->where('prodi_id', $this->prodiFilter);
            }
        } elseif ($this->role === 'Rektor') {
            if (!empty($this->fakultasFilter)) {
                $query->whereHas('kelas.prodi', function($q) {
                    $q->where('fakultas_id', $this->fakultasFilter);
                });
            }
            if (!empty($this->prodiFilter)) {
                $query->where('prodi_id', $this->prodiFilter);
            }
        }
        $this->jadwalList = $query->get()->sortBy([
            ['matkul.nama_matkul', 'asc'],
            ['matkul.sks', 'asc'],
            ['matkul.semester_paket', 'asc'],
            ['kelas.prodi.nama_prodi', 'asc'],
            ['kelas.nama_kelas', 'asc'],
            ['kelas.angkatan', 'asc'],
            ['hari', 'asc'],
            ['jam_mulai', 'asc'],
            ['ruang.nama_ruang', 'asc'],
            ['ruang.gedung.nama_gedung', 'asc'],
            ['ruang.lantai', 'asc'],
        ])->values();
    }

    public function lihatDetail($jadwalId)
    {
        $this->jadwalTerpilih = JadwalKuliah::with(['matkul', 'kelas.prodi', 'ruang.gedung', 'dosenPengajar'])
            ->findOrFail($jadwalId);

        // Ambil mahasiswa yang KRS-nya disetujui
        $this->pesertaKelas = KrsKhsDetail::with('krs.mahasiswa')
            ->where('jadwal_kuliah_id', $jadwalId)
            ->whereHas('krs', function($q) {
                $q->where('status_approval', 'Disetujui');
            })->get();

        // Ambil pertemuan dan data absensi
        $this->pertemuanKelas = PertemuanKuliah::with('absensi')
            ->where('jadwal_kuliah_id', $jadwalId)
            ->orderBy('pertemuan_ke', 'asc')
            ->get();

        $this->viewMode = 'detail';
    }

    public function kembali()
    {
        $this->viewMode = 'table';
        $this->jadwalTerpilih = null;
        $this->pesertaKelas = [];
        $this->pertemuanKelas = [];
    }

    public function render()
    {
        return view('livewire.akademik.jadwal.index')
            ->layout('components.layouts.dashboard')
            ->title('Audit Jadwal Kuliah | SIAKAD LUMINAR');
    }
}
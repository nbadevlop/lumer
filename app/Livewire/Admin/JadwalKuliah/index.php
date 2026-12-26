<?php

namespace App\Livewire\Admin\JadwalKuliah;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\JadwalKuliah;
use App\Models\TahunAkademik;
use App\Models\ProgramStudi;
use App\Models\Kelas;
use App\Models\MataKuliah;
use App\Models\Dosen;
use App\Models\RuangKuliah;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    
    // Variabel Baru
    public $jadwal_id, $periode_akademik_id, $prodi_id, $kelas_id, $matkul_id;
    public $dosen_pengajar_id, $ruang_id, $hari, $jam_mulai, $jam_selesai, $kuota_kelas;
    
    public $isFormOpen = false;

    public function updatingSearch() { $this->resetPage(); }
    public function updatingPerPage() { $this->resetPage(); }

    // Fitur Dinamis: Reset kelas & matkul jika prodi diganti
    public function updatedProdiId() 
    {
        $this->kelas_id = '';
        $this->matkul_id = '';
    }

    public function render()
    {
        $dataJadwal = JadwalKuliah::with(['periode', 'prodi', 'kelas', 'matkul', 'dosenPengajar', 'ruang'])
            ->where('hari', 'like', '%' . $this->search . '%')
            ->orWhereHas('matkul', function($query) {
                $query->where('nama_matkul', 'like', '%' . $this->search . '%');
            })
            ->orWhereHas('kelas', function($query) {
                $query->where('singkatan', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate($this->perPage);

        // Hanya tarik Periode yang sedang Aktif
        $periodeAktif = TahunAkademik::where('is_aktif', true)->first();
        if ($periodeAktif && empty($this->periode_akademik_id)) {
            $this->periode_akademik_id = $periodeAktif->id;
        }

        $dataProdi = ProgramStudi::orderBy('nama_prodi', 'asc')->get();
        $dataDosen = Dosen::orderBy('nama_dosen', 'asc')->get();
        $dataRuang = RuangKuliah::orderBy('nama_ruang', 'asc')->get();

        // Data Dinamis: Muncul berdasarkan Prodi yang dipilih
        $dataKelas = collect();
        $dataMatkul = collect();
        if ($this->prodi_id) {
            $dataKelas = Kelas::where('prodi_id', $this->prodi_id)->orderBy('singkatan', 'asc')->get();
            $dataMatkul = MataKuliah::where('prodi_id', $this->prodi_id)
                            ->orderBy('semester_paket', 'asc') // 1. Urutkan dari Semester terendah
                            ->orderBy('nama_matkul', 'asc')    // 2. Lalu urutkan abjad namanya
                            ->get();
          }

        return view('livewire.admin.jadwal-kuliah.index', compact('dataJadwal', 'periodeAktif', 'dataProdi', 'dataKelas', 'dataMatkul', 'dataDosen', 'dataRuang'))
            ->layout('components.layouts.dashboard')
            ->title('Penjadwalan Kuliah | SIAKAD LUMINAR');
    }

    public function create()
    {
        $this->resetFields();
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $jadwal = JadwalKuliah::findOrFail($id);
        $this->jadwal_id = $jadwal->id;
        $this->periode_akademik_id = $jadwal->periode_akademik_id;
        $this->prodi_id = $jadwal->prodi_id;
        $this->kelas_id = $jadwal->kelas_id;
        $this->matkul_id = $jadwal->matkul_id;
        $this->dosen_pengajar_id = $jadwal->dosen_pengajar_id;
        $this->ruang_id = $jadwal->ruang_id;
        $this->hari = $jadwal->hari;
        $this->jam_mulai = $jadwal->jam_mulai;
        $this->jam_selesai = $jadwal->jam_selesai;
        $this->kuota_kelas = $jadwal->kuota_kelas;
        
        $this->isFormOpen = true;
    }

    public function store()
    {
        $this->validate([
            'periode_akademik_id' => 'required',
            'prodi_id'            => 'required',
            'kelas_id'            => 'required',
            'matkul_id'           => 'required',
            'dosen_pengajar_id'   => 'required',
            'ruang_id'            => 'required',
            'hari'                => 'required',
            'jam_mulai'           => 'required',
            'jam_selesai'         => 'required|after:jam_mulai',
            'kuota_kelas'         => 'required|numeric|min:1',
        ]);

        // LOGIKA 1: VALIDASI KAPASITAS RUANGAN
        $ruang = RuangKuliah::findOrFail($this->ruang_id);
        if ($this->kuota_kelas > $ruang->kapasitas_kursi) {
            $this->addError('kuota_kelas', 'Kapasitas maksimal ' . $ruang->nama_ruang . ' hanya ' . $ruang->kapasitas_kursi . ' kursi.');
            return;
        }

        // Variabel penentu irisan waktu
        $cekBentrok = function($query) {
            $query->where('jam_mulai', '<', $this->jam_selesai)
                  ->where('jam_selesai', '>', $this->jam_mulai);
        };

        // LOGIKA 2: BENTROK RUANGAN
        $ruangBentrok = JadwalKuliah::where('ruang_id', $this->ruang_id)
            ->where('periode_akademik_id', $this->periode_akademik_id)
            ->where('hari', $this->hari)->where('id', '!=', $this->jadwal_id ?? 0)
            ->where($cekBentrok)->first();
        if ($ruangBentrok) return session()->flash('error', '⚠️ BENTROK RUANGAN! Ruang sudah dipakai.');

        // LOGIKA 3: BENTROK DOSEN
        $dosenBentrok = JadwalKuliah::where('dosen_pengajar_id', $this->dosen_pengajar_id)
            ->where('periode_akademik_id', $this->periode_akademik_id)
            ->where('hari', $this->hari)->where('id', '!=', $this->jadwal_id ?? 0)
            ->where($cekBentrok)->first();
        if ($dosenBentrok) return session()->flash('error', '⚠️ BENTROK DOSEN! Dosen mengajar kelas lain jam tersebut.');

        // LOGIKA 4: BENTROK KELAS (Baru!)
        $kelasBentrok = JadwalKuliah::where('kelas_id', $this->kelas_id)
            ->where('periode_akademik_id', $this->periode_akademik_id)
            ->where('hari', $this->hari)->where('id', '!=', $this->jadwal_id ?? 0)
            ->where($cekBentrok)->first();
        if ($kelasBentrok) return session()->flash('error', '⚠️ BENTROK KELAS! Kelas ini sedang ikut mata kuliah lain di jam tersebut.');

        // Simpan Data
        JadwalKuliah::updateOrCreate(
            ['id' => $this->jadwal_id],
            [
                'periode_akademik_id' => $this->periode_akademik_id,
                'prodi_id'            => $this->prodi_id,
                'kelas_id'            => $this->kelas_id,
                'matkul_id'           => $this->matkul_id,
                'dosen_pengajar_id'   => $this->dosen_pengajar_id,
                'ruang_id'            => $this->ruang_id,
                'hari'                => $this->hari,
                'jam_mulai'           => $this->jam_mulai,
                'jam_selesai'         => $this->jam_selesai,
                'kuota_kelas'         => $this->kuota_kelas,
            ]
        );

        $this->isFormOpen = false;
        $this->resetFields();
    }

    public function delete($id) { JadwalKuliah::findOrFail($id)->delete(); }

    public function resetFields()
    {
        $this->jadwal_id = null;
        $this->prodi_id = '';
        $this->kelas_id = '';
        $this->matkul_id = '';
        $this->dosen_pengajar_id = '';
        $this->ruang_id = '';
        $this->hari = '';
        $this->jam_mulai = '';
        $this->jam_selesai = '';
        $this->kuota_kelas = '';
        
        $periodeAktif = TahunAkademik::where('is_aktif', true)->first();
        if($periodeAktif) $this->periode_akademik_id = $periodeAktif->id;
    }
}
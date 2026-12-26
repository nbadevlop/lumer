<?php

namespace App\Livewire\Dosen\Perwalian;

use Livewire\Component;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\KelasPerwalian;
use App\Models\Krs;
use App\Models\Khs;
use App\Models\TahunAkademik;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    public $periodeAktif, $dosen;
    public $detailMode = false;
    public $krsAktif, $catatan_revisi;

    public function mount()
    {
        $this->dosen = Dosen::where('user_id', Auth::id())->first();
        $this->periodeAktif = TahunAkademik::where('is_aktif', true)->first();
        if (!$this->dosen) abort(403);
    }

    public function bukaDetail($krs_id)
    {
        $this->krsAktif = Krs::with(['mahasiswa.prodi', 'details.jadwal.matkul', 'details.jadwal.ruang'])->find($krs_id);
        $this->catatan_revisi = $this->krsAktif->catatan_revisi;
        $this->detailMode = true;
    }

    public function tutupDetail()
    {
        $this->detailMode = false;
        $this->krsAktif = null;
    }

    public function setujuiKrs()
    {
        DB::beginTransaction();
        try {
            $this->krsAktif->update([
                'status_approval' => 'Disetujui',
                'catatan_revisi' => null
            ]);

            // AUTOMASI KHS: Buat wadah nilai untuk akhir semester
            Khs::firstOrCreate([
                'krs_id' => $this->krsAktif->id
            ]);

            DB::commit();
            session()->flash('success', 'KRS disetujui! Wadah KHS mahasiswa berhasil dibuat otomatis.');
            $this->tutupDetail();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan sistem.');
        }
    }

    public function tolakKrs()
    {
        $this->validate(['catatan_revisi' => 'required|min:5'], [
            'catatan_revisi.required' => 'Catatan revisi wajib diisi agar mahasiswa tahu apa yang salah.'
        ]);

        $this->krsAktif->update([
            'status_approval' => 'Ditolak',
            'catatan_revisi' => $this->catatan_revisi,
            'tgl_pengajuan' => null // Mengembalikan status KRS mahasiswa menjadi Draft
        ]);

        session()->flash('success', 'KRS dikembalikan ke mahasiswa untuk direvisi.');
        $this->tutupDetail();
    }

    public function render()
    {
        $mahasiswaBinaan = collect();

        if ($this->periodeAktif && !$this->detailMode) {
            $kelasIds = KelasPerwalian::where('dosen_wali_id', $this->dosen->id)->pluck('id');
            
            // Tarik mahasiswa beserta KRS-nya di periode aktif saat ini
            $mahasiswaBinaan = Mahasiswa::with(['krs' => function($q) {
                $q->where('periode_akademik_id', $this->periodeAktif->id);
            }])
            ->whereIn('perwalian_id', $kelasIds)
            ->orderBy('nama_lengkap', 'asc')
            ->get();
        }

        return view('livewire.dosen.perwalian.index', compact('mahasiswaBinaan'))
            ->layout('components.layouts.dashboard')
            ->title('Validasi KRS | SIAKAD LUMINAR');
    }
}
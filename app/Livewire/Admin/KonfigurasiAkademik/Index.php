<?php

namespace App\Livewire\Admin\KonfigurasiAkademik;

use Livewire\Component;
use App\Models\SkalaNilai;
use App\Models\SkalaSks;

class Index extends Component
{
    // Skala Nilai
    public $nilai_id, $nilai_huruf, $bobot, $batas_bawah, $batas_atas;
    
    // Skala SKS
    public $sks_id, $ips_min, $ips_max, $max_sks;

    // --- LOGIKA SKALA NILAI ---
    public function simpanNilai()
    {
        $this->validate([
            'nilai_huruf' => 'required|max:2',
            'bobot' => 'required|numeric',
            'batas_bawah' => 'required|numeric',
            'batas_atas' => 'required|numeric',
        ]);

        SkalaNilai::updateOrCreate(
            ['id' => $this->nilai_id],
            ['nilai_huruf' => $this->nilai_huruf, 'bobot' => $this->bobot, 'batas_bawah' => $this->batas_bawah, 'batas_atas' => $this->batas_atas]
        );

        $this->reset(['nilai_id', 'nilai_huruf', 'bobot', 'batas_bawah', 'batas_atas']);
        session()->flash('success_nilai', 'Skala Nilai berhasil disimpan!');
    }

    public function editNilai($id)
    {
        $data = SkalaNilai::find($id);
        $this->nilai_id = $data->id; $this->nilai_huruf = $data->nilai_huruf; 
        $this->bobot = $data->bobot; $this->batas_bawah = $data->batas_bawah; $this->batas_atas = $data->batas_atas;
    }

    public function hapusNilai($id) { SkalaNilai::find($id)->delete(); }

    // --- LOGIKA SKALA SKS ---
    public function simpanSks()
    {
        $this->validate([
            'ips_min' => 'required|numeric',
            'ips_max' => 'required|numeric',
            'max_sks' => 'required|numeric|integer',
        ]);

        SkalaSks::updateOrCreate(
            ['id' => $this->sks_id],
            ['ips_min' => $this->ips_min, 'ips_max' => $this->ips_max, 'max_sks' => $this->max_sks]
        );

        $this->reset(['sks_id', 'ips_min', 'ips_max', 'max_sks']);
        session()->flash('success_sks', 'Aturan Batas SKS berhasil disimpan!');
    }

    public function editSks($id)
    {
        $data = SkalaSks::find($id);
        $this->sks_id = $data->id; $this->ips_min = $data->ips_min; 
        $this->ips_max = $data->ips_max; $this->max_sks = $data->max_sks;
    }

    public function hapusSks($id) { SkalaSks::find($id)->delete(); }

    public function render()
    {
        return view('livewire.admin.konfigurasi-akademik.index', [
            'dataNilai' => SkalaNilai::orderBy('batas_atas', 'desc')->get(),
            'dataSks' => SkalaSks::orderBy('ips_max', 'desc')->get()
        ])->layout('components.layouts.dashboard')->title('Master Akademik | SIAKAD LUMINAR');
    }
}
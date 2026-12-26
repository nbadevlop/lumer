<?php

namespace App\Livewire\Mahasiswa\Ktm;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Mahasiswa;
use App\Models\ProfilKampus;
use App\Models\TemplateKtm;
use App\Models\JabatanStruktural;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithFileUploads;

    public $mahasiswa, $kampus, $template, $rektor, $foto;

    public function mount()
    {
        $this->mahasiswa = Mahasiswa::with('prodi.fakultas')->where('user_id', Auth::id())->first();
        $this->kampus = ProfilKampus::first();
        
        // Ambil template aktif
        $this->template = TemplateKtm::where('is_active', true)->latest()->first();
        
        // Ambil rektor aktif dan ttd-nya
        $this->rektor = JabatanStruktural::with('dosen')->where('nama_jabatan', 'Rektor')->where('status_aktif', true)->first();
    }

    public function simpanFoto()
    {
        $this->validate(['foto' => 'required|image|mimes:jpg,jpeg,png|max:2048']);
        if ($this->mahasiswa->foto_profil) Storage::disk('public')->delete($this->mahasiswa->foto_profil);
        
        $path = $this->foto->store('foto_mahasiswa', 'public');
        $this->mahasiswa->update(['foto_profil' => $path]);
        session()->flash('success', 'Foto profil berhasil disimpan. Anda kini dapat mencetak KTM.');
    }

    public function render()
    {
        return view('livewire.mahasiswa.ktm.index')
            ->layout('components.layouts.dashboard')
            ->title('Cetak KTM Digital | SIAKAD LUMINAR');
    }
}
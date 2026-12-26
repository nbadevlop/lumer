<?php

namespace App\Livewire\Admin\ProfilKampus;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\ProfilKampus;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithFileUploads;

    public $kampus_id, $nama_kampus, $alamat, $kota_kampus, $website, $email_kampus, $sk_pendirian;
    public $logo, $logo_lama;

    public function mount()
    {
        $kampus = ProfilKampus::first();
        if ($kampus) {
            $this->kampus_id = $kampus->id;
            $this->nama_kampus = $kampus->nama_kampus;
            $this->alamat = $kampus->alamat;
            $this->kota_kampus = $kampus->kota_kampus;
            $this->website = $kampus->website;
            $this->email_kampus = $kampus->email_kampus;
            $this->sk_pendirian = $kampus->sk_pendirian;
            $this->logo_lama = $kampus->logo_path;
        }
    }

    public function render()
    {
        return view('livewire.admin.profil-kampus.index')
            ->layout('components.layouts.dashboard')
            ->title('Profil Kampus | SIAKAD LUMINAR');
    }

    public function simpan()
    {
        $this->validate([
            'nama_kampus' => 'required',
            'kota_kampus' => 'required',
            'logo' => 'nullable|image|max:2048', // Max 2MB
        ]);

        $logoPath = $this->logo_lama;
        if ($this->logo) {
            if ($this->logo_lama) Storage::disk('public')->delete($this->logo_lama);
            $logoPath = $this->logo->store('profil_kampus', 'public');
        }

        ProfilKampus::updateOrCreate(
            ['id' => $this->kampus_id ?? 1],
            [
                'nama_kampus' => $this->nama_kampus,
                'alamat' => $this->alamat,
                'kota_kampus' => $this->kota_kampus,
                'website' => $this->website,
                'email_kampus' => $this->email_kampus,
                'sk_pendirian' => $this->sk_pendirian,
                'logo_path' => $logoPath,
            ]
        );

        session()->flash('success', 'Profil Kampus berhasil diperbarui!');
    }
}
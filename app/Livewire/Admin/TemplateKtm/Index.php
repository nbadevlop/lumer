<?php

namespace App\Livewire\Admin\TemplateKtm;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\TemplateKtm;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithFileUploads;

    public $tahun_angkatan, $blanko_depan, $blanko_belakang;

    public function render()
    {
        $templates = TemplateKtm::orderBy('tahun_angkatan', 'desc')->get();
        
        return view('livewire.admin.template-ktm.index', compact('templates'))
            ->layout('components.layouts.dashboard')
            ->title('Master Template KTM | SIAKAD LUMINAR');
    }

    public function simpan()
    {
        $this->validate([
            'tahun_angkatan' => 'required|digits:4',
            'blanko_depan' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'blanko_belakang' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Cek jika tahun angkatan sudah ada, set non-aktif (atau bisa ditolak)
        TemplateKtm::where('tahun_angkatan', $this->tahun_angkatan)->update(['is_active' => false]);

        $pathDepan = $this->blanko_depan->store('template_ktm/depan', 'public');
        $pathBelakang = $this->blanko_belakang->store('template_ktm/belakang', 'public');

        TemplateKtm::create([
            'tahun_angkatan' => $this->tahun_angkatan,
            'blanko_depan_path' => $pathDepan,
            'blanko_belakang_path' => $pathBelakang,
            'is_active' => true,
        ]);

        $this->reset(['tahun_angkatan', 'blanko_depan', 'blanko_belakang']);
        session()->flash('success', 'Template KTM berhasil diunggah!');
    }
}
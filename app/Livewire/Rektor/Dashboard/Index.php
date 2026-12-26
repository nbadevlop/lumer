<?php

namespace App\Livewire\Rektor\Dashboard;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\JabatanStruktural;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithFileUploads;

    public $jabatan, $ttd;

    public function mount()
    {
        $this->jabatan = JabatanStruktural::with('dosen')
            ->where('user_id_jabatan', Auth::id())
            ->where('status_aktif', true)
            ->first();

        if (!$this->jabatan) abort(403, 'Akses ditolak. Anda bukan Rektor aktif.');
    }

    public function simpanTtd()
    {
        $this->validate(['ttd' => 'required|image|mimes:png|max:1024']); // Wajib PNG transparan

        if ($this->jabatan->ttd_path) Storage::disk('public')->delete($this->jabatan->ttd_path);
        
        $path = $this->ttd->store('ttd_pejabat', 'public');
        $this->jabatan->update(['ttd_path' => $path]);

        session()->flash('success', 'Tanda tangan berhasil diunggah.');
    }

    public function render()
    {
        return view('livewire.rektor.dashboard.index')
            ->layout('components.layouts.dashboard')
            ->title('Dashboard Rektor | SIAKAD LUMINAR');
    }
}
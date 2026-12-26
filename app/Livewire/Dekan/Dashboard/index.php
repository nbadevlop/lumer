<?php

namespace App\Livewire\Dekan\Dashboard;

use Livewire\Component;
use App\Models\JabatanStruktural;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $pejabat;

    public function mount()
    {
        $this->pejabat = JabatanStruktural::with('fakultas')
            ->where('user_id_jabatan', Auth::id())
            ->where('nama_jabatan', 'Dekan')
            ->where('status_aktif', true)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.dekan.dashboard.index')
            ->layout('components.layouts.dashboard')
            ->title('Dashboard Dekan | SIAKAD LUMINAR');
    }
}
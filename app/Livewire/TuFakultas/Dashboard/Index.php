<?php

namespace App\Livewire\TuFakultas\Dashboard;

use Livewire\Component;
use App\Models\TuFakultas;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $profil;

    public function mount()
    {
        $this->profil = TuFakultas::with('fakultas')->where('user_id', Auth::id())->firstOrFail();
    }

    public function render()
    {
        return view('livewire.tu-fakultas.dashboard.index')
            ->layout('components.layouts.dashboard')
            ->title('Dashboard TU Fakultas | SIAKAD LUMINAR');
    }
}
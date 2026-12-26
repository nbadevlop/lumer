<?php

namespace App\Livewire\Admin\Konversi;

use Livewire\Component;
use App\Models\Mahasiswa;

class Index extends Component
{
    public $search = '';
    public $filterStatus = '';

    public function render()
    {
        $mahasiswa = Mahasiswa::with('prodi')
            ->where('jalur_masuk', 'Transfer')
            ->when($this->search, function($q) {
                $q->where('nama_lengkap', 'like', '%'.$this->search.'%')
                  ->orWhere('nim', 'like', '%'.$this->search.'%');
            })
            ->when($this->filterStatus, function($q) {
                $q->where('status_konversi', $this->filterStatus);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.admin.konversi.index', compact('mahasiswa'))
            ->layout('components.layouts.dashboard')
            ->title('Manajemen Konversi | SIAKAD LUMINAR');
    }
}
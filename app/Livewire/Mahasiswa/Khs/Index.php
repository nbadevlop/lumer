<?php

namespace App\Livewire\Mahasiswa\Khs;

use Livewire\Component;
use App\Models\Khs;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public function render()
    {
        // Tarik semua KHS milik mahasiswa yang sedang login, urutkan dari yang terbaru
        $riwayatKhs = Khs::with(['krs.periode'])
            ->whereHas('krs.mahasiswa', function($q) {
                $q->where('user_id', Auth::id());
            })
            ->get()
            ->sortByDesc(function($khs) {
                return $khs->krs->periode_akademik_id;
            });

        return view('livewire.mahasiswa.khs.index', compact('riwayatKhs'))
            ->layout('components.layouts.dashboard')
            ->title('Kartu Hasil Studi (KHS) | SIAKAD LUMINAR');
    }
}
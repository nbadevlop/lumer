<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class GantiPassword extends Component
{
    public $password;
    public $password_confirmation;

    // Aturan validasi keamanan password
    protected $rules = [
        'password' => 'required|min:8|confirmed',
    ];

    protected $messages = [
        'password.required' => 'Password baru wajib diisi.',
        'password.min' => 'Password minimal harus 8 karakter demi keamanan.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.'
    ];

    public function updatePassword()
    {
        $this->validate();

        // Cari user yang sedang login
        $user = User::find(Auth::id());
        
        // Update password yang sudah di-hash
        $user->password = Hash::make($this->password);
        
        // KUNCI PENTING: Cabut status default agar satpam mengizinkan masuk dashboard
        $user->is_default_password = false; 
        
        $user->save();

        // Redirect ke dashboard menggunakan navigasi SPA Livewire
        return $this->redirect('/dashboard', navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.ganti-password')
            ->layout('components.layouts.app') // Menggunakan layout induk yang sama dengan Login
            ->title('Ganti Password Wajib | SIAKAD LUMINAR');
    }
}
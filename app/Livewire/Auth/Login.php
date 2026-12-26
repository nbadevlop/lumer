<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email;
    public $password;

    // Aturan validasi
    protected $rules = [
        'email' => 'required|email',
        'password' => 'required'
    ];

    protected $messages = [
        'email.required' => 'Email kampus wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'password.required' => 'Password wajib diisi.'
    ];

    public function authenticate()
    {
        $this->validate();

        // Mencoba login
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            
            // Generate session untuk keamanan (mencegah session fixation)
            session()->regenerate();

            // Cek apakah user masih menggunakan password default
            if (Auth::user()->is_default_password) {
                // Tendang ke halaman ganti password (akan kita buat nanti)
                return $this->redirect('/ganti-password', navigate: true);
            }

            // Jika sudah ganti password, arahkan ke dashboard
            return $this->redirect('/dashboard', navigate: true);
        }

        // Jika email/password salah
        $this->addError('email', 'Kredensial yang Anda masukkan salah.');
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('components.layouts.app') // <-- Tambahkan baris penunjuk arah ini
            ->title('Login | SIAKAD LUMINAR');
    }
}
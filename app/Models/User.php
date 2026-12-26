<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // KUNCI ANTI-ERROR: Mengizinkan mass assignment (pengisian data otomatis)
    protected $guarded = ['id'];

    public function signature() {
        return $this->hasOne(UserSignature::class);
    }
    public function dosen() {
        return $this->hasOne(Dosen::class);
    }
    public function mahasiswa() {
        return $this->hasOne(Mahasiswa::class);
    }
    public function profilTu()
    {
        return $this->hasOne(TuFakultas::class, 'user_id', 'id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiKonversi extends Model
{
    protected $table = 'nilai_konversi';
    protected $guarded = ['id'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function matkul()
    {
        return $this->belongsTo(MataKuliah::class, 'matkul_id', 'id');
    }

    public function adminValidator()
    {
        return $this->belongsTo(User::class, 'admin_id', 'id');
    }
}
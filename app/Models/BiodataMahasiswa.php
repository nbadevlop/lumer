<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiodataMahasiswa extends Model
{
    protected $table = 'biodata_mahasiswa';
    protected $guarded = ['id'];

    // Biodata ini milik 1 Mahasiswa (Berdasarkan NIM)
    public function mahasiswa() {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
}

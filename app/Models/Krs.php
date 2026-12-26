<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Krs extends Model {
    protected $table = 'krs';
    protected $guarded = ['id'];

    public function mahasiswa() {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
    public function periode() {
        return $this->belongsTo(TahunAkademik::class, 'periode_akademik_id');
    }
    public function khs() {
        return $this->hasOne(Khs::class);
    }
    public function details() {
        return $this->hasMany(KrsKhsDetail::class, 'krs_id');
    }
}
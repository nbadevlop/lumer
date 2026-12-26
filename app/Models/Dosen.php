<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model {
    protected $table = 'dosen';
    protected $guarded = ['id'];

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function riwayatStudi() {
        return $this->hasMany(RiwayatStudiDosen::class);
    }
    public function jabatanStruktural() {
        return $this->hasOne(JabatanStruktural::class);
    }
    public function kelasPerwalian() {
        return $this->hasMany(KelasPerwalian::class, 'dosen_wali_id');
    }
}

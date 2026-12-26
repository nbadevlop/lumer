<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KrsKhsDetail extends Model {
    protected $table = 'krs_khs_detail';
    protected $guarded = ['id'];

    public function krs() {
        return $this->belongsTo(Krs::class);
    }
    public function jadwal() {
        return $this->belongsTo(JadwalKuliah::class, 'jadwal_kuliah_id');
    }
}

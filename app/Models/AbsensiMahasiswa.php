<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiMahasiswa extends Model {
    protected $table = 'absensi_mahasiswa';
    protected $guarded = ['id'];

    public function pertemuan() {
        return $this->belongsTo(PertemuanKuliah::class, 'pertemuan_kuliah_id');
    }
    public function mahasiswa() {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
}

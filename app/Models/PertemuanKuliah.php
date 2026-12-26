<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PertemuanKuliah extends Model
{
    protected $table = 'pertemuan_kuliah';
    protected $guarded = ['id'];

    // Pertemuan ini milik 1 Jadwal Kuliah
    public function jadwal() {
        return $this->belongsTo(JadwalKuliah::class, 'jadwal_kuliah_id');
    }

    // 1 Pertemuan bisa punya banyak Materi (PDF/Modul)
    public function materi() {
        return $this->hasMany(MateriKuliah::class, 'pertemuan_kuliah_id');
    }

    // 1 Pertemuan punya banyak data Absensi Mahasiswa
    public function absensi() {
        return $this->hasMany(AbsensiMahasiswa::class, 'pertemuan_kuliah_id');
    }
}

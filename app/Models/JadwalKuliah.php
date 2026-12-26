<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalKuliah extends Model {
    use HasFactory;
    
    protected $table = 'jadwal_kuliah';
    protected $guarded = ['id'];

 public function periode() {
        return $this->belongsTo(TahunAkademik::class, 'periode_akademik_id');
    }
    
    // 1. Relasi baru ke Program Studi
    public function prodi() {
        return $this->belongsTo(ProgramStudi::class, 'prodi_id');
    }

    public function matkul() {
        return $this->belongsTo(MataKuliah::class, 'matkul_id');
    }
    
    public function dosenPengajar() {
        return $this->belongsTo(Dosen::class, 'dosen_pengajar_id');
    }

    // 2. Relasi baru ke Kelas (TI-23-A, dst)
    public function kelas() {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
    
    // 3. Nama foreign key disesuaikan menjadi 'ruang_id'
    public function ruang() {
        return $this->belongsTo(RuangKuliah::class, 'ruang_id');
    }
}
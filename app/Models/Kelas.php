<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    protected $guarded = ['id'];

    public function prodi()
    {
        return $this->belongsTo(ProgramStudi::class, 'prodi_id');
    }

    // Hubungan kelas ke tabel perwalian (yang memuat dosen wali)
    public function perwalian()
    {
        return $this->hasOne(KelasPerwalian::class, 'kelas_id');
    }

    // Helper untuk langsung memanggil data Dosen Wali
    public function dosenWali()
    {
        return $this->hasOneThrough(
            Dosen::class,
            KelasPerwalian::class,
            'kelas_id',     // Foreign key di tabel kelas_perwalian
            'id',           // Foreign key di tabel dosen
            'id',           // Local key di tabel kelas
            'dosen_wali_id' // Local key di tabel kelas_perwalian
        );
    }

    // Mahasiswa terhubung ke kelas melalui perwalian_id di tabel mahasiswa
    public function mahasiswa()
    {
        return $this->hasManyThrough(
            Mahasiswa::class,
            KelasPerwalian::class,
            'kelas_id',     // Foreign key di kelas_perwalian
            'perwalian_id', // Foreign key di mahasiswa
            'id',           // Local key di kelas
            'id'            // Local key di kelas_perwalian
        );
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model {
    protected $table = 'mahasiswa';
    protected $guarded = []; // Dikosongkan karena PK bukan ID

    // Setup Primary Key Custom
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function prodi() {
        return $this->belongsTo(ProgramStudi::class);
    }
    public function perwalian() {
        return $this->belongsTo(KelasPerwalian::class, 'perwalian_id');
    }
    public function biodata() {
        return $this->hasOne(BiodataMahasiswa::class, 'nim', 'nim');
    }
    // Tambahkan relasi ini di dalam class Mahasiswa
    public function nilaiKonversi()
    {
        // Karena foreign key-nya menggunakan 'nim', bukan 'mahasiswa_id'
        return $this->hasMany(NilaiKonversi::class, 'nim', 'nim');
    }
    public function krs() {
        return $this->hasMany(Krs::class, 'nim', 'nim');
    }
}

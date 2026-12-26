<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JabatanStruktural extends Model
{
    protected $table = 'jabatan_struktural';
    protected $guarded = ['id'];

    public function dosen() {
        return $this->belongsTo(Dosen::class);
    }
    
    // Fakultas dan Prodi bersifat Nullable (tergantung jabatan)
    public function fakultas() {
        return $this->belongsTo(Fakultas::class);
    }
    
    public function prodi() {
        return $this->belongsTo(ProgramStudi::class, 'prodi_id');
    }
    // Relasi baru untuk akun login jabatan (terpisah dari akun Dosen)
    public function userJabatan() {
        return $this->belongsTo(User::class, 'user_id_jabatan');
    }
}

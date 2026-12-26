<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStudiDosen extends Model
{
    protected $table = 'riwayat_studi_dosen';
    protected $guarded = ['id'];

    // Riwayat ini milik 1 Dosen
    public function dosen() {
        return $this->belongsTo(Dosen::class);
    }
}

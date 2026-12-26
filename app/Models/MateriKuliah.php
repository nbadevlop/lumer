<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriKuliah extends Model
{
    protected $table = 'materi_kuliah';
    protected $guarded = ['id'];

    public function pertemuan() {
        return $this->belongsTo(PertemuanKuliah::class, 'pertemuan_kuliah_id');
    }
}

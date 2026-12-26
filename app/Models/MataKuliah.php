<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';
    protected $guarded = ['id'];

    public function prodi() {
        return $this->belongsTo(ProgramStudi::class);
    }
    public function prasyarat() {
        return $this->belongsTo(MataKuliah::class, 'matkul_prasyarat_id');
    }
}

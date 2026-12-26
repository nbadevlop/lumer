<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RuangKuliah extends Model
{
    protected $table = 'ruang_kuliah';
    protected $guarded = ['id'];

    public function gedung() {
        return $this->belongsTo(Gedung::class);
    }
}

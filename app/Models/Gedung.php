<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gedung extends Model
{
    protected $table = 'gedung';
    protected $guarded = ['id'];

    public function ruangKuliah() {
        return $this->hasMany(RuangKuliah::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Khs extends Model
{
    protected $table = 'khs';
    protected $guarded = ['id'];

    // KHS ini berasal dari 1 pengajuan KRS
    public function krs() {
        return $this->belongsTo(Krs::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TuFakultas extends Model
{
    protected $table = 'tu_fakultas';
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'fakultas_id', 'id');
    }
}
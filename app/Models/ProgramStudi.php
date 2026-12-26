<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
protected $table = 'program_studi';
    protected $guarded = ['id'];

    public function fakultas() {
        return $this->belongsTo(Fakultas::class);
    }
    public function kelasPerwalian() {
        return $this->hasMany(KelasPerwalian::class, 'prodi_id');
    }
    }

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSignature extends Model
{
    protected $table = 'user_signatures';
    protected $guarded = ['id'];

    // TTD ini milik 1 User
    public function user() {
        return $this->belongsTo(User::class);
    }
}

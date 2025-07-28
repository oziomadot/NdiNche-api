<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PushToken extends Model
{

    protected $fillable = ['token'];
    public function user() {
        return $this->belongsTo(User::class);

}

}

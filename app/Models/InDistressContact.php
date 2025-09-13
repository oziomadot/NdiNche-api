<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InDistressContact extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

     public function relation()
    {
        return $this->morphTo();
    }
}

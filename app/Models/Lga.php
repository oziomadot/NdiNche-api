<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lga extends Model
{
     protected $guarded = []; // Add your fields

    public function state(){
        return $this->belongsTo(State::class);
    }
}

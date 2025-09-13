<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parents extends Model
{
     protected $guarded = [];


     public function user()
     {
        return $this->belongsTo(User::class);
     }

     public function inDistressContacts()
{
    return $this->morphMany(InDistressContact::class, 'relation');
}
}

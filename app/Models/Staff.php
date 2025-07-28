<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Staff extends Authenticatable
{


     use HasApiTokens, Notifiable;

    protected $table = 'staff'; // this is optional if Laravel can infer it
    protected $primaryKey = 'id'; // if userid is your primary key
    public $incrementing = false; // if userid is not auto-incrementing

   protected $guarded = []; // Add your fields
    protected $hidden = ['password'];
     protected $guard = 'staff';


    public function getAuthIdentifierName()
    {
        return 'userid'; // tells Laravel what to use as the "username"
    }
}

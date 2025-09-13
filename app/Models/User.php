<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
     protected $guarded = []; // Add your fields
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function locations()
{
    return $this->hasMany(Location::class);
}

public function pushTokens()
{
    return $this->hasMany(\App\Models\PushToken::class);
}


// In app/Models/User.php

public function distressAlerts()
{
    return $this->hasMany(DistressAlert::class);
}

public function inDistressContacts()
{
    return $this->hasMany(InDistressContact::class);
}


public function state()
{

}



public function smsOtp()
    {
        return $this->hasMany(SmsOtp::class);
    }

    public function personalDetails()
    {
        return $this->hasOne(PersonalDetails::class);
    }


    public function homes()
    {
        return $this->hasOne(Homes::class);
    }

    public function partners()
    {
        return $this->hasMany(Partner::class);
    }

    public function parents()
    {
        return $this->hasMany(Parents::class);
    }

    public function children()
    {
        return $this->hasMany(Children::class);
    }

    public function siblings()
    {
        return $this->hasMany(Siblings::class);
    }



}

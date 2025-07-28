<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailOtp extends Model
{
    /** @use HasFactory<\Database\Factories\EmailOtpFactory> */
    use HasFactory;

    protected $guarded = [];
}

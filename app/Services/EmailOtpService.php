<?php

namespace App\Services;

use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class EmailOtpService
{
public function sendOtp($user)
{


    $otp = rand(100000, 999999);

    EmailOtp::updateOrCreate(
        ['user_id' => $user->id],
        [
            'otp' => $otp,
            'expires_at' => Carbon::now()->addMinutes(10),
        ]
    );

    // You can customize this Mailable or send plain text
    Mail::raw("Your OTP is: $otp", function ($message) use ($user) {
        $message->to($user->email)->subject('Your OTP Verification Code');
    });

    return response()->json(['message' => 'OTP sent']);
}
}

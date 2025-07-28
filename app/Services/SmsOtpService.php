<?php

namespace App\Services;

use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SmsOtpService
{

    public function sendSmsToken($phoneNumber)
{




    $token = rand(100000, 999999);
$phone = '+234' .ltrim($phoneNumber, '0');

$user = User::where('phonenumber', $phoneNumber)->first();
$smsOtp = $user->smsOtp;
if ($smsOtp) {

     $user->smsOtp()->updateOrCreate(
        ['user_id' => $user->id],
       [ 'token' => $token,
        'expires_at' => now()->addMinutes(10),
        ]
    );

}

     \Log::info('SMS TOKEN:' . $token);
    // Save the token somewhere (e.g., DB, Redis) for later verification

    $message = "Your verification code is {$token}. It expires in 10 minutes.";
    $result = SmsService::send($phone, $message);

    if (!empty($result['message_id'])) {
        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false, 'error' => 'SMS not sent']);
}

}

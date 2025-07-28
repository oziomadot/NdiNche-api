<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use App\Services\SmsService;

class SendSmsTokenAfterEmailVerification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Verified $event): void
    {


    $user = $event->user;

    $token = rand(100000, 999999);
    Cache::put("sms_verification_{$user->id}", $token, now()->addMinutes(10));

    $message = "Your NdiNche verification code is: {$token}";

    // Send SMS using a service like Twilio or your custom SMS provider
     SmsService::send($user->phonenumber, $message);




}

}

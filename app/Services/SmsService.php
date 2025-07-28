<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class SmsService
{
    public static function send($to, $message)
    {
        $apiKey = config('services.termii.api_key');
        $senderId = config('services.termii.sender_id');

        $response = Http::post('https://api.ng.termii.com/api/sms/send', [
            'api_key' => $apiKey,
            'to' => $to,
            'from' => $senderId,
            'sms' => $message,
            'type' => 'plain',
            'channel' => 'generic'
        ]);

        if ($response->failed()) {
            \Log::error('Termii SMS failed: ' . $response->body());
        }

        return $response->json();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\EmailOtp;
use App\Http\Requests\StoreEmailOtpRequest;
use App\Http\Requests\UpdateEmailOtpRequest;
 use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Services\SmsOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class EmailOtpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmailOtpRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(EmailOtp $emailOtp)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmailOtp $emailOtp)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEmailOtpRequest $request, EmailOtp $emailOtp)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailOtp $emailOtp)
    {
        //
    }






public function verifyOtp(Request $request, SmsOtpService $sendSmsOtp)
{
    $request->validate([
        'email' => 'required|email',
        'emailOtp' => 'required|string|max:6',
    ]);

    $user = User::where('email', $request->email)->firstOrFail();
 $phoneNumber = $user->phonenumber;

\Log::info('phone number ' . $phoneNumber);

    $record = EmailOtp::where('user_id', $user->id)
        ->where('otp', $request->emailOtp)
        ->where('expires_at', '>', now())
        ->first();

    if (!$record) {
        return response()->json(['message' => 'Invalid or expired OTP'], 422);
    }

    $user->email_verified_at = now();
    $user->save();

    $record->delete(); // Optional cleanup




    $sendSmsOtp->sendSmsToken($phoneNumber);



     return response()->json([
            'success' => true,
            'message' => 'Email verified successfully. ',
            'userId' => $user->id,
            'next' => '/verify-phone',
            'registrationComplete' => false,
            'userEmail' => $user->email,
            'userPhonenumber' => $user->phonenumber
        ], 201);
}


public function resendSmsToken(Request $request, SmsOtpService $sendSmsOtp){

     $request->validate([
        'phonenumber' => 'required|string',
        'userId' => 'required|exists:users,id',
    ]);

    $user = User::find($request->userId);
    $phoneNumber = $user->phonenumber;

    try {
        $sendSmsOtp->sendSmsToken($phoneNumber);
        return response()->json(['success' => true, 'message' => 'OTP sent']);
    } catch (\Exception $e) {
        \Log::error('Resend OTP error: ' . $e->getMessage());
        return response()->json(['error' => 'Server error'], 500);
    }
}

}

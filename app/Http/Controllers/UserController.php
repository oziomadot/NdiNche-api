<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;
use Illuminate\Auth\Events\Verified;
use Laravel\Pail\ValueObjects\Origin\Console;
use App\Http\Controllers\EmailOtpController;
use App\Models\SmsOtp;
use App\Services\EmailOtpService;
use App\Services\SmsOtpService;
use App\Services\SmsService;
use Illuminate\Database\QueryException;

class UserController extends Controller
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
    public function store(Request $request, EmailOtpService $OtpSending)
    {

        \Log::info('Received registration data:', $request->all());

        // your validation rules
        $validated = $request->validate([
            'surname' => 'required|string',
            'firstname' => 'required|string',

            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'dob' => 'required|date',

            'phonenumber' => 'required|string',
            'whatsappnumber' => 'nullable|string',

        ]);

         try {
        $userid =  $this->generateUniqueUserCode();
        // Assuming you're creating a User:
        $user = User::create([
            'userid'=> $userid,
            'surname' => $request->surname,
            'firstname' => $request->firstname,
            'othername' => $request->othername,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'dob' => Carbon::parse($request->dob)->format('Y-m-d'),
            'phonenumber' => $request->phonenumber,
            'whatsapp' => $request->whatsappnumber,

        ]);





// event(new Registered($user)); // T

//  // Send email verification link
//         $user->sendEmailVerificationNotification();
        $OtpSending->sendOtp($user);



        return response()->json([
            'success' => true,
            'message' => 'Registration successful. Please verify your email.',
            'userId' => $user->id,
            'next' => '/verify-email',
            'registrationComplete' => false,
            'userEmail' => $user->email,
            'userPhonenumber' => $user->phonenumber
        ], 201);
    } catch (QueryException $e) {
        if ($e->getCode() == 23000) { // MySQL duplicate entry
            return response()->json([
                'message' => 'The phone number or email already exists.'
            ], 409); // Conflict HTTP status
        }
        return response()->json([
            'message' => 'Something went wrong. Please try again.'
        ], 500);
    }
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

     private function generateUniqueUserCode()
{
    do {
        // Generate a 10-character alphanumeric string
        $code = Str::upper(Str::random(10)); // e.g., 'A9D2F1ZKQX'

        // Check if it already exists in the `users` table
        $exists = User::where('userid', $code)->exists();
    } while ($exists);

    return $code;
}


public function updateEmail(Request $request,  $id, EmailOtpService $OtpSending)
{
    try{

       \Log::info($id);
     $request->validate([
        'email' => 'required|email|unique:users,email,' . $id,
    ]);

    $user = User::find($id);

    if (!$user) {
        return response()->json(['success' => false, 'message' => 'User not found'], 404);
    }

    $user->email = $request->email;
    $user->email_verified_at = null; // Reset verification if needed
    $user->save();

    // Optionally send a verification email
    $user->sendEmailVerificationNotification();
     $OtpSending->sendOtp($user);

    return response()->json(['success' => true, 'message' => 'Email updated']);
    } catch (\Exception $e) {
    \Log::error('Update email error: ' . $e->getMessage());
    return response()->json(['error' => 'Server error'], 500);
}
}

public function updatePhoneNumber(Request $request, SmsOtpService $sendSmsOtp)
{
      $request->validate([
        'phonenumber' => 'required|string|unique:users,phonenumber,' . $request->userId,
        'userId' => 'required|exists:users,id',

    ]);

    $user = User::where('id', $request->userId)->firstOrFail();

    $phoneNumber = $request->phonenumber;
    $user->phonenumber = $phoneNumber;
    $user->save();

     $sendSmsOtp->sendSmsToken($phoneNumber);

    return response()->json(['success' => true, 'message' => 'Phone number updated and verification code sent']);
}



public function verifyPhoneToken(Request $request)
{

    \Log::info('Incoming token verification', $request->all());




     $request->validate([
        'userId' => 'required|exists:users,id',
        'token' => 'required|string|max:6',
    ]);

    // $user = User::where('id', $request->userId)->firstOrFail();


try{

    $record = SmsOtp::where('user_id', $request->userId)
        ->where('token', $request->token)
        ->where('expires_at', '>', now())
        ->first();

//  \Log::info('Record', $record);

    if (!$record) {
        return response()->json(['message' => 'Invalid or expired OTP. Click resend to get a new OTP'], 422);
    }


$record->phone_verified_at = now();
$record->used = true;
$record->save();


    return response()->json([
        'success' => true,
        'message' => 'Phone number verified successfully',
        'userId' => $request->userId,
        'next' => '/personal-details',
        'registrationComplete' => false,


    ]);
}catch (\Exception $e){



        return response()->json(['success' => false, 'message' => 'Token verification failed. Try again'], 400);

}

}



public function resendOtp(Request $request, EmailOtpService $OtpSending)
{

     $request->validate([
        'email' => 'required|email',
        'userId' => 'required|exists:users,id',
    ]);

    $user = User::find($request->userId);

    try {
        $OtpSending->sendOtp($user);
        return response()->json(['success' => true, 'message' => 'OTP sent']);
    } catch (\Exception $e) {
        \Log::error('Resend OTP error: ' . $e->getMessage());
        return response()->json(['error' => 'Server error'], 500);
    }


}







}

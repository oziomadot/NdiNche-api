<?php

use App\Http\Controllers\ChildrenController;
use App\Http\Controllers\DistressAlertController;
use App\Http\Controllers\EmailOtpController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\IdCardController;
use App\Http\Controllers\InDistressContactController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ParentsController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PersonalDetailsController;
use App\Http\Controllers\PushTokenController;
use App\Http\Controllers\SiblingsController;
use App\Http\Controllers\StaffAuthController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Livewire\Client\MaritalStatus;
use App\Livewire\DistressAlert;
use App\Models\InDistressContact;
use App\Models\Partner;
use App\Models\PersonalDetails;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Foundation\Auth\EmailVerificationRequest;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/relationship', [GeneralController::class, 'getMaritalStatus']);
Route::get('/age-brackets', [GeneralController::class, 'getAgeBracket']);
Route::get('/relationships/{type}', [GeneralController::class, 'getRelationships']);

// Get all state

Route::get('/states', [GeneralController::class, 'getStates']);
Route::get('/states/{id}/lgas', [GeneralController::class, 'getLgas']);

// get email for email verification pages


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/send-location', [LocationController::class, 'store']);
    Route::post('/distress-alert', [DistressAlertController::class, 'store']);
    Route::post('/expo-token', [PushTokenController::class, 'store']);
     Route::post('/alerts/{alert}/tracking-status', [LocationController::class, 'updateTrackingStatus']);
    Route::get('/alerts/status/{userId}',[LocationController::class, 'updateTrackingStatus']);
});
// Route::post('/send-location', [LocationController::class,'sendLocation']);

// For NdiNche (users)
Route::post('/login', [UserAuthController::class, 'userLogin']);
Route::post('/register', [UserController::class, 'store']);
Route::post('/personal-details', [PersonalDetailsController::class, 'store']);
Route::post('/registerchildren', [ChildrenController::class, 'store']);
Route::post('/siblings', [SiblingsController::class, 'store']);
Route::post('/parents', [ParentsController::class, 'store']);
Route::post('/partners', [PartnerController::class, 'store']);
Route::post('/distress-contacts', [InDistressContactController::class, 'store']);
Route::post('/upload-id', [IdCardController::class, 'store']);
Route::post('/verify-face-video', [IdCardController::class, 'verifyFaceVideo']);

Route::post('/user/{id}', [UserController::class, 'updateEmail']);
Route::post('/practice-complete/{userId}', [IdCardController::class, 'practiceComplete']);


Route::get('/id-cards/{userId}', [IdCardController::class, 'show']);
Route::post('/update-id/{userId}', [IdCardController::class, 'update']);

// Route::post('/next-step', [GeneralController::class, 'nextStep']);
// For NdiNcheRescueTeam (staff)
Route::post('/staff-login', [StaffAuthController::class, 'staffLogin']);

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user-profile', fn () => auth()->user());
});


Route::middleware('auth:sanctum')->get('/auth/status', function (Request $request) {
    return response()->json([
        'id' => $request->user()->id,
        'email' => $request->user()->email,
        'email_verified' => $request->user()->hasVerifiedEmail(),
        'phonenumber' => $request->user()->phonenumber,
        'phone_verified' => !is_null($request->user()->phone_verified_at),
    ]);
});

Route::middleware('auth:staff')->group(function () {
    Route::get('/staff-profile', fn () => auth()->user());
});





Route::post('/update-phoneNumber', [UserController::class, 'updatePhoneNumber']);

Route::post('/verify-phoneNumber', [UserController::class, 'verifyPhoneToken']);


// Route::middleware('auth:sanctum')->group(function () {
//     Route::post('/user/{user}/update-phoneNumber', [UserController::class, 'updatePhoneNumber']);
//     Route::post('/user/{user}/verify-phoneNumber', [UserController::class, 'verifyPhoneToken']);
// });


// verify email

// Route::get('/email/verify', [VerificationController::class, 'verify']);
Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');


// Send verification link
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return response()->json(['status' => 'verification-link-sent']);
})->middleware(['auth:sanctum']);

// // Verify email
// Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
//     $request->fulfill();

//     return response()->json(['status' => 'email-verified',
//     'message' => 'Email successfully verified',
//     'next' => '/verify-phone',
//     'registrationComplete' => false
// ]);
// })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');


Route::get('/api/deeplink-payload/{token}', function ($token) {
    $payload = Cache::get("deeplink_payload_{$token}");

    if (!$payload) {
        return response()->json(['error' => 'Invalid or expired token'], 410);
    }

    return response()->json($payload);
});



Route::post('/verify-otp', [EmailOtpController::class, 'verifyOtp']);
Route::post('/resend-otp', [UserController::class, 'resendOtp']);
Route::post('/resend-smsotp', [EmailOtpController::class, 'resendSmsToken']);


// Route::middleware('auth:sanctum')->group(function () {
//     // Email verification
//     Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
//         $request->fulfill();

//         return response()->json([
//             'message' => 'Email successfully verified',
//             'next' => '/verify-phone',
//             'registrationComplete' => false
//         ]);
//     })->middleware(['signed'])->name('verification.verify');

//     Route::post('/email/verification-notification', function (Request $request) {
//         $request->user()->sendEmailVerificationNotification();

//         return response()->json(['message' => 'Verification link sent!']);
//     })->name('verification.send');
// });



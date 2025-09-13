<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\OnDutyOfficersController;
use App\Http\Controllers\StaffAuthController;
use App\Livewire\NdiNche\Dashboard;
use App\Livewire\NdiNche\Login;
use App\Models\OnDutyOfficers;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
// use App\Livewire\StaffLogin;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use App\Livewire\NdiNche\welcome;


// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', Welcome::class);
// Route::middleware('auth:staff')->group(function () {
// Route::get('/dashboard', Dashboard::class)->name("dashboard");
// });

// Route::middleware('auth:staff')->group(function () {
    Route::get('/dashboard', [GeneralController::class, 'dashboard'])->name('dashboard');
    Route::post('/assign-officer', [OnDutyOfficersController::class, 'assign']);
// });


Route::get('/login', Login::class)->name('login'); // <- this name is important!
Route::post('/login', [StaffAuthController::class, 'StaffLogin']);

// Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
//     return view('dashboard');
// });

// Route::get('/email/verify/{id}/{hash}', 'VerificationController@verify')
//     ->middleware(['signed', 'throttle:6,1'])
//     ->name('verification.verify');

// Verify email
// Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
//     $request->fulfill();

// $user = $request->user();

//     // Prepare payload to pass into Expo app
//     $payload = base64_encode(json_encode([
//         'next' => '/verify-phone',
//         'registrationComplete' => false,
//         'userId' => $user->id,
//         'userEmail' => $user->email,
//         'userPhonenumber' => $user->phonenumber,
//     ]));

//      $token = Str::random(32);
//     Cache::put("deeplink_payload_{$token}", $payload, now()->addMinutes(10));

//     // Redirect to your Expo app with embedded payload
//     return redirect()->away("ndinche://verify?payload={$payload}");
// })->middleware(['auth:sanctum', 'signed'])->name('verification.verify');


URL::defaults([
    'redirect' => '/api-verified', // Dummy path to avoid Laravel's default view
]);




// Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
//     // Prevent Laravel from rendering Blade view
//     if (! $request->hasValidSignature()) {
//         abort(401);
//     }

//     // Only mark email as verified if not already verified
//     if (! $request->user()->hasVerifiedEmail()) {
//         $request->fulfill(); // Marks as verified
//     }

//     $user = $request->user();

//     // Build payload for Expo app
//     $payload = base64_encode(json_encode([
//         'next' => '/verify-phone',
//         'registrationComplete' => false,
//         'userId' => $user->id,
//         'userEmail' => $user->email,
//         'userPhonenumber' => $user->phonenumber,
//     ]));

//     // Temporary cache (10 minutes)
//     $token = Str::random(32);
//     Cache::put("deeplink_payload_{$token}", $payload, now()->addMinutes(10));

//     // Redirect to deep link
//     return redirect()->away("ndinche://verify?payload={$payload}");
// })->middleware(['signed'])->name('verification.verify');



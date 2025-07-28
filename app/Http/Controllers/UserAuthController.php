<?php

namespace App\Http\Controllers;

use App\Models\Children;
use App\Models\Resident;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;


class UserAuthController extends Controller
{
     // Login for users (NdiNche)
    public function userLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('user_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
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

    public function store(Request $request)
    {

     try {
        \Log::info('Received registration data:', $request->all());

        // your validation rules
        $validated = $request->validate([
            'surname' => 'required|string',
            'firstname' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'dob' => 'required|date',
            'bvn' => 'nullable|string',
            'phonenumber' => 'required|string',
            'whatsappnumber' => 'nullable|string',
            'maritalstatus' => 'required|integer',
            'homeaddress' => 'nullable|string',
            'residentaddress' => 'nullable|string',
            'stateOrigin' => 'required|integer',
            'lgaOrigin' => 'required|integer',
            'stateResident' => 'required|integer',
            'lgaResident' => 'required|integer',
            'children' => 'boolean',
            'siblings' => 'boolean',
            'parents' => 'boolean',
        ]);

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
            'bvn' => $request->bvn,
            'phonenumber' => $request->phonenumber,
            'whatsapp' => $request->whatsappnumber,
            'marital_status_id' => $request->maritalstatus,
            'home_address' => $request->homeaddress,
            'state_id' => $request->stateOrigin,
            'lga_id' => $request->lgaOrigin,
            'children' => $request->children,
            'siblings' => $request->siblings,
            'parents' => $request->parents,
        ]);

        Resident::create([
            'user_id'=> $user->id,
            'resident_address' => $request->residentaddress,
           'state_id' => $request->stateResident,
            'lga_id' => $request->lgaResident,
        ]);



        $nextStep = [];
if(in_array($user->marital_status_id, [2,3] )){
     $nextStep[] = 'partner';
}
if ($user->children) {
    $nextStep[] = 'children';
}
if ($user->siblings) {
    $nextStep[] = 'siblings';
}
if ($user->parents) {
    $nextStep[] = 'parents';
}


return response()->json([
    'message' => 'Registration successful',
    'user' => $user,
    'userId' => $user->id,
    'next' => $nextStep, // return the next screen hint
], 201);



    } catch (\Exception $e) {
        \Log::error('Registration error: ' . $e->getMessage());
        return response()->json(['error' => 'Registration failed', 'details' => $e->getMessage()], 500);
    }
    }






    public function parentsRegister(Request $request){
        Log::info('Received registration data:', $request->all());

    }




}

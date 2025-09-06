<?php

namespace App\Http\Controllers;

use App\Models\DistressAlert;
use App\Models\OnDutyOfficers;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class StaffAuthController extends Controller
{
    public function index()
    {
        //
    }

    // Register for staff (NdiNcheRescueTeam)
    public function create()
    {
        //
    }

    public function store(Request $request)
    {
         // Generate unique staffid before validation
    $staffid = $this->generateUniqueStaffId();

    $validated=$request->validate([
            'firstname'    => 'required|string|max:255',
    'middlename'   => 'required|string|max:255',
    'surname'      => 'required|string|max:255',
    'email'        => 'required|email|max:255|unique:staff,email', // or users
    'password'     => 'required|string|min:8|confirmed', // expects password_confirmation
    'address'      => 'required|string|max:255',
    'phonenumber'  => 'required|string|max:20',

    'status'       => 'required|boolean',
    'role'         => 'required|string|max:255',
        ]);


        $staff = new \App\Models\Staff();
    $staff->firstname    = $validated['firstname'];
    $staff->middlename   = $validated['middlename'];
    $staff->surname      = $validated['surname'];
    $staff->email        = $validated['email'];
    $staff->password     = bcrypt($validated['password']);
    $staff->address      = $validated['address'];
    $staff->phonenumber  = $validated['phonenumber'];
    $staff->status       = $validated['status'];
    $staff->role         = $validated['role'];
    $staff->staffid      = $staffid;
    $staff->save();

    return redirect()->route('dashboard')->with('success', 'Staff registered successfully.');

    }
     // Login for staff (NdiNcheRescueTeam)
    public function staffLogin(Request $request)
    {


        $request->validate([
            'staffid' => 'required|string',
            'password' => 'required',
        ]);

        $staff = Staff::where('staffid', $request->staffid)->first();

        // if (!$staff || !Hash::check($request->password, $staff->password)) {
        //     return response()->json(['message' => 'Invalid credentials'], 401);
        // }

        // $token = $staff->createToken('staff_token')->plainTextToken;

        // return response()->json([
        //     'staff' => $staff,
        //     // 'token' => $token,
        // ]);

    if (!$staff) {
        $this->addError('staffid', 'Invalid staff ID.');
        return;
    }



 Auth::guard('staff')->login($staff);

//  dd(Auth::guard('staff')->check(), Auth::guard('staff')->user());


    session()->regenerate();
    session()->flash('login_message', 'Logged in without password.');
Log::info('Staff Login Attempt: '. $staff);

        // Auth::login($staff);
        return redirect()->route('dashboard');
        // return redirect()->intended('home');

        // return redirect('/dashboard')->with('status', 'Logged in successfully');
    }

    private function generateUniqueStaffId()
{
    do {
        $staffid = 'NNS' . strtoupper(Str::random(6));
    } while (\App\Models\Staff::where('staffid', $staffid)->exists());

    return $staffid;
}
}

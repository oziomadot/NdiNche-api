<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffAuthController extends Controller
{
     // Login for staff (NdiNcheRescueTeam)
    public function staffLogin(Request $request)
    {
        $request->validate([
            'userid' => 'required|string',
            'password' => 'required',
        ]);

        $staff = Staff::where('userid', $request->userid)->first();

        if (!$staff || !Hash::check($request->password, $staff->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $staff->createToken('staff_token')->plainTextToken;

        return response()->json([
            'staff' => $staff,
            'token' => $token,
        ]);
    }
}

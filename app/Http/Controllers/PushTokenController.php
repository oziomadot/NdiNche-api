<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PushTokenController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'token' => 'required',
        ]);

        $request->user()->pushTokens()->create([
            'token' => $request->token,
        ]);

        return response()->json(['message' => 'Token stored']);
    }
}

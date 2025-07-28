<?php


// app/Http/Controllers/LocationController.php

namespace App\Http\Controllers;

use App\Models\Lga;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LocationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'timestamp' => 'nullable|date',
        ]);

        // Store or process location (you can save to DB or forward to security office)
         $request->user()->locations()->create([
            'user_id' => $request->user()->id,
            'lat' => $request->latitude,
            'lng' => $request->longitude,
            'timestamp' => $request->timestamp ?? now()
        ]);

        // $request->validate(['token' => 'required']);
        // $request->user()->pushTokens()->create(['token' => $request->token]);
        // return response()->json(['message' => 'Token stored']);

        return response()->json(['message' => 'Location saved']);
    }


    public function getState()
    {
         return response()->json(State::all());
    }

    public function getLgas($id)
    {

         $lgas = Lga::where('state_id', $id)->get();

         return response()->json($lgas);

    }


}

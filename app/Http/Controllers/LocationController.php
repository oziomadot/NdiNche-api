<?php


// app/Http/Controllers/LocationController.php

namespace App\Http\Controllers;

use App\Models\Lga;
use App\Models\Location;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LocationController extends Controller
{
    public function store(Request $request)
    {
        Log::info('Location data received:', $request->all());

       $request->validate([
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'timestamp' => 'nullable|date',
    ]);

    // Get the authenticated user
    $user = $request->userId;

    // Check if the user already has an active distress alert
    $alert = Location::updateOrCreate(
        [
            'user_id' => $user,
            'tracking_status' => 1, // Only update if still active
        ],
        [
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'timestamp' => $request->timestamp ?? now(),
        ]
    );

    return response()->json([
        'message' => $alert->wasRecentlyCreated ? 'Distress alert created' : 'Distress alert updated',
        'alert' => $alert,
    ]);
    }

    public function updateTrackingStatus()
    {
        //Update that client has be rescued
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

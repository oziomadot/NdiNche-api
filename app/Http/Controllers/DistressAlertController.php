<?php

namespace App\Http\Controllers;

use App\Models\DistressAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DistressAlertController extends Controller
{


public function store(Request $request)
{

    Log::info('Received distress alert from user: ' . $request);

     $request->validate([
            'userId' => 'required|exists:users,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $alert = DistressAlert::create([
            'user_id' => $request->userId,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return response()->json(['message' => 'Distress alert sent', 'alert' => $alert], 201);
}

public function updateTrackingStatus(Request $request, DistressAlert $alert)
{
    $request->validate(['tracking_status' => 'required|boolean']);
    $alert->tracking_status = $request->tracking_status;
    $alert->save();

    return response()->json(['message' => 'Tracking status updated.']);
}


}

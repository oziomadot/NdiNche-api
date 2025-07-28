<?php

namespace App\Http\Controllers;

use App\Models\DistressAlert;
use Illuminate\Http\Request;

class DistressAlertController extends Controller
{


public function index()
{
    $user = auth()->user();

    // Get alerts relevant to this user
    $alerts = DistressAlert::where('user_id', $user->id)->latest()->get();

    return response()->json($alerts);
}

}

<?php

namespace App\Http\Controllers;

use App\Models\AgeBracket;
use App\Models\Children;
use App\Models\Lga;
use App\Models\MaritalStatus;
use App\Models\Parents;
use App\Models\Partner;
use App\Models\Siblings;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GeneralController extends Controller
{
     public function getStates()
    {
         return response()->json(State::all());
    }

    public function getLgas($id)
    {

         $lgas = Lga::where('state_id', $id)->get();

         return response()->json($lgas);

    }

    public function getMaritalStatus()
    {
          return response()->json(MaritalStatus::all());
    }

    public function getAgeBracket()
    {
         return response()->json(AgeBracket::all());
    }



    public function getRelationships($type, Request $request)
{

    Log::info('Received registration data:', $request->all());
    $userId = $request->query('user_id');

    $model = match($type) {
        'parents' => Parents::class,
        'children' => Children::class,
        'siblings' => Siblings::class,
        'partner' => Partner::class,
        default => null,
    };

    if (!$model) return response()->json([], 400);

    $data = $model::where('user_id', $userId)->get();

    return response()->json($data);
}




}

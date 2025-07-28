<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        Log::info('Received registration data:', $request->all());

        $validator = Validator::make($request->all(), [
           'user_id' => 'required|integer|exists:users,id',
            'partners' => 'required|array|min:1',
            'partners.*.firstname' => 'required|string|max:255',
            'partners.*.othername' => 'nullable|string|max:255',
            'partners.*.phonenumber' => 'required|string|regex:/^0\d{10}$/',
            'partners.*.age_bracket_id' => 'required|integer|exists:age_brackets,id',

        ]);


        if ($validator->fails()) {
            return response()->json([
        'message' => $validator->errors()->first('image'),
    'errors' => $validator->errors()->toArray()], 422);
            // return response()->json([
            //     'status' => 'error',
            //     'errors' => $validator->errors(),
            // ], 422);
        }


  try {

        // Or however you get the user ID

Log::info('we want to store');

        foreach ($request->partners as $partner) {
            Partner::create([
                'user_id' => $request->user_id,
                'firstname' => $partner['firstname'],
                'othernames' => $partner['othername'],
                'phonenumber' => $partner['phonenumber'],
                'age_bracket_id' => $partner['age_bracket_id'],
            ]);
        }


        // Get remaining steps
        $remaining = $request->input('remainingSteps', []);
// $remaining = ['/partner', '/children','/siblings','/parents'];
         // Remove current route (/partner) and get next


        $next = null;
if (is_array($remaining)) {
    $index = array_search('/partner', $remaining);
    if ($index !== false) {
        unset($remaining[$index]); // remove current
        $remaining = array_values($remaining); // reset keys
           $next = $remaining[0] ?? '/distress-contacts';
    }else{
         $next = '/distress-contacts';
    }
}



        return response()->json([
            'success' => true,
            'userId' => $request->user_id,
            'message' => 'partners registered successfully',
            'next' => $next, // Or another route
            'registrationComplete' => false,
            'remainingSteps' => $remaining,
        ], 201);
    } catch (\Exception $e) {
        Log::error('Error registering partners: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'An unexpected error occurred.',
        ], 500);
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(Partner $partner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Partner $partner)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Partner $partner)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partner $partner)
    {
        //
    }
}

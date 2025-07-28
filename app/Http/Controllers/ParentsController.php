<?php

namespace App\Http\Controllers;

use App\Models\Parents;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ParentsController extends Controller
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
            'parents' => 'required|array|min:1',
            'parents.*.firstname' => 'required|string|max:255',
            'parents.*.othername' => 'nullable|string|max:255',
            'parents.*.phonenumber' => 'required|string|regex:/^0\d{10}$/',
            'parents.*.age_bracket_id' => 'required|integer|exists:age_brackets,id',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }



try {
        // Or however you get the user ID

        foreach ($request->parents as $parent) {
            Parents::create([
                'user_id' => $request->user_id,
                'firstname' => $parent['firstname'],
                'othernames' => $parent['othername'],
                'phonenumber' => $parent['phonenumber'],
                'age_bracket_id' => $parent['age_bracket_id'],
            ]);
        }

         // Get remaining steps
        // $remaining = $request->input('remainingSteps', []);
        $remaining = ['/parents'];

        $next = null;
if (is_array($remaining)) {
    $index = array_search('/parents', $remaining);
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
            'message' => 'Parents registered successfully',
            'next' => $next, // Or another route
        ], 201);
    } catch (\Exception $e) {
        Log::error('Error registering parents: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'An unexpected error occurred.',
        ], 500);
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(Parents $parents)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Parents $parents)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Parents $parents)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Parents $parents)
    {
        //
    }
}

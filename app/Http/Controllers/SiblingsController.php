<?php

namespace App\Http\Controllers;

use App\Models\Siblings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class SiblingsController extends Controller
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
            'siblings' => 'required|array|min:1',
            'siblings.*.firstname' => 'required|string|max:255',
            'siblings.*.othername' => 'nullable|string|max:255',
            'siblings.*.phonenumber' => 'required|string|regex:/^0\d{10}$/',
            'siblings.*.age_bracket_id' => 'required|integer|exists:age_brackets,id',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }



       try {

        // Or however you get the user ID

        foreach ($request->siblings as $sibling) {
            Siblings::create([
                'user_id' => $request->user_id,
                'firstname' => $sibling['firstname'],
                'othernames' => $sibling['othername'],
                'phonenumber' => $sibling['phonenumber'],
                'age_bracket_id' => $sibling['age_bracket_id'],
            ]);
        }


         // Get remaining steps
        // $remaining = $request->input('remainingSteps', []);
        $remaining = ['/siblings','/parents'];

        $next = null;
if (is_array($remaining)) {
    $index = array_search('/siblings', $remaining);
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
            'message' => 'Siblings registered successfully',
            'next' => $next, // Or another route
            'registrationComplete' => false,
            'remainingSteps' => $remaining,
        ], 201);
    } catch (\Exception $e) {
        Log::error('Error registering siblings: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'An unexpected error occurred.',
        ], 500);
    }

    }

    /**
     * Display the specified resource.
     */
    public function show(Siblings $siblings)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siblings $siblings)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siblings $siblings)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siblings $siblings)
    {
        //
    }
}

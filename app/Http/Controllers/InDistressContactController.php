<?php

namespace App\Http\Controllers;

use App\Models\InDistressContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class InDistressContactController extends Controller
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
      // Log request data (optional)
    Log::info('Received registration data: ', $request->all());

    // Step 1: Validate structure
    $validator = Validator::make($request->all(), [
        'contacts' => 'required|array|size:3', // Must be exactly 3
        'contacts.*.user_id' => 'required|integer|exists:users,id',
        'contacts.*.relation_type' => 'required|string|in:partner,siblings,children,parents',
        'contacts.*.relation_id' => 'required|integer',
        'contacts.*.contact_index' => 'required|integer|in:1,2,3',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors(),
        ], 422);
    }

    $contacts = $request->contacts;
    $userId = $contacts[0]['user_id'];

    // Step 2: Check all contacts have the same user_id
    foreach ($contacts as $contact) {
        if ($contact['user_id'] !== $userId) {
            return response()->json([
                'message' => 'All contacts must belong to the same user.',
            ], 422);
        }
    }

    // Step 3: Ensure contact_index values are unique
    $indexes = array_column($contacts, 'contact_index');
    if (count(array_unique($indexes)) < 3) {
        return response()->json([
            'message' => 'Each contact must have a unique contact_index (1, 2, 3).',
        ], 422);
    }

    try{
    // Step 4: Replace any existing contacts for this user
    DB::transaction(function () use ($userId, $contacts) {
        InDistressContact::where('user_id', $userId)->delete();

        foreach ($contacts as $contact) {
            InDistressContact::create($contact);
        }
    });


    $next = '/id-card';
    return response()->json([
         'success' => true,
            'userId' => $userId,

            'next' => $next, // Or another route
        'message' => '3 emergency contacts successfully saved.',
    ], 201);

    } catch (\Exception $e) {
        Log::error('Error registering in distress contact: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'An unexpected error occurred.',
        ], 500);
    }
}

    /**
     * Display the specified resource.
     */
    public function show(InDistressContact $inDistressContact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InDistressContact $inDistressContact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InDistressContact $inDistressContact)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InDistressContact $inDistressContact)
    {
        //
    }
}

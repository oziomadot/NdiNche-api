<?php

namespace App\Http\Controllers;

use App\Models\Children;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ChildrenController extends Controller
{
    public function store(Request $request){

        Log::info('Received registration data:', $request->all());

        $validator = Validator::make($request->all(), [
            'children' => 'required|array|min:1',
            'children.*.firstname' => 'required|string|max:255',
            'children.*.othername' => 'nullable|string|max:255',
            'children.*.phonenumber' => 'nullable|string|regex:/^0\d{10}$/',
            'children.*.age_bracket_id' => 'required|integer|exists:age_brackets,id',

        ]);

        Log::info('validated');

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }


 try {

        // Or however you get the user ID

        foreach ($request->children as $child) {
            Children::create([
                'user_id' => $request->user_id,
                'firstname' => $child['firstname'],
                'othernames' => $child['othername'],
                'phonenumber' => $child['phonenumber'],
                'age_bracket_id' => $child['age_bracket_id'],
            ]);
        }

        // Get remaining steps
        // $remaining = $request->input('remainingSteps', []);
        $remaining = ['/children','/siblings','/parents'];

        $next = null;
if (is_array($remaining)) {
    $index = array_search('/children', $remaining);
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
            'message' => 'Children registered successfully',
            'next' => $next, // Or another route
            'registrationComplete' => false,
            'remainingSteps' => $remaining,
        ], 201);

    } catch (\Exception $e) {
        Log::error('Error registering children: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'An unexpected error occurred.',
        ], 500);
    }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Homes;
use App\Models\PersonalDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PersonalDetailsController extends Controller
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





\Log::info('Received Personal details data: ', $request->all());

$fullData = $request->all(); // Just use the whole body
$userId = $fullData['userId'] ?? null;


// Convert string booleans to actual booleans
$booleanFields = ['children', 'siblings', 'parents'];
foreach ($booleanFields as $field) {
    if (isset($fullData[$field])) {
        $fullData[$field] = filter_var($fullData[$field], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    }
}

// validate non-file fields
$validator = Validator::make($fullData, [
    'homeaddress'      => 'required|string|max:255',
    'residentaddress'  => 'required|string|max:255',
    'stateOrigin'      => 'required|integer|exists:states,id',
    'lgaOrigin'        => 'required|integer|exists:lgas,id',
    'stateResident'    => 'required|integer|exists:states,id',
    'lgaResident'      => 'required|integer|exists:lgas,id',
    'children'         => 'required|boolean',
    'siblings'         => 'required|boolean',
    'parents'          => 'required|boolean',
    'maritalStatus'    => 'required|integer|exists:marital_statuses,id',
]);

if ($validator->fails()) {
    \Log::error('Validation failed:', $validator->errors()->toArray());
    return response()->json(['errors' => $validator->errors()], 422);
}

// validate the image separately
$imageValidator = Validator::make($request->all(), [
    'image' => 'required|file|image|mimes:jpg,jpeg,png|max:2048',
]);

if ($imageValidator->fails()) {

    \Log::error('Image validation failed:', $imageValidator->errors()->toArray());
    return response()->json([
        'message' => $imageValidator->errors()->first('image'),
    'errors' => $imageValidator->errors()->toArray()], 422);
}

$validated = $validator->validated();
$imagePath = $request->file('image')->store('profile_images', 'public');
\Log::info('Stored profile image: ', ['path' => $imagePath]);

try {
    $personal = new PersonalDetails();
    $personal->user_id = $userId;
    $personal->resident_address = $validated['residentaddress'];
    $personal->state_id = $validated['stateResident'];
    $personal->lga_id = $validated['lgaResident'];
    $personal->children = $validated['children'];
    $personal->siblings = $validated['siblings'];
    $personal->parents = $validated['parents'];
    $personal->marital_status_id = $validated['maritalStatus'];
    $personal->pix = $imagePath;
    $personal->save();

    Homes::create([
        'user_id' => $userId,
        'home_address' => $validated['homeaddress'],
        'state_id' => $validated['stateOrigin'],
        'lga_id' => $validated['lgaOrigin'],
    ]);

    $nextSteps = [];

if (in_array($validated['maritalStatus'], [2, 3])) {
    $nextSteps[] = '/partner';
}
if ($validated['children']) {
    $nextSteps[] = '/children';
}
if ($validated['siblings']) {
    $nextSteps[] = '/siblings';
}
if ($validated['parents']) {
    $nextSteps[] = '/parents';
}

$nextL = $nextSteps[0] ?? null; // or send all steps if needed


    return response()->json([
        'success' => true,
        'message' => 'Personal details saved successfully',
        'next' => $nextL,
        'userId' => $userId,
        'remainingSteps' => $nextSteps,
        'registrationComplete' => false,
    ], 201);
} catch (\Exception $e) {
    \Log::error('Registration error: ' . $e->getMessage());
    return response()->json(['error' => 'Registration failed', 'details' => $e->getMessage()], 500);
}

    }

    /**
     * Display the specified resource.
     */
    public function show($userId)
    {
    //     $personalDetails = PersonalDetails::where('user_id', $userId)->first();

    // if (!$personalDetails) {
    //     return response()->json(['message' => 'Personal details not found'], 404);
    // }
    // $pix = $personalDetails->pix;

    // \Log::info('Personal Details:', $personalDetails->toArray());

    // \Log::info('Personal Details:', ['pix' => $pix]);
    // return response()->json([
    //     'success' => true,
    //          'registrationComplete' => false,
    //          'pix' => $pix
    // ]
    //    );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PersonalDetails $personalDetails)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PersonalDetails $personalDetails)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PersonalDetails $personalDetails)
    {
        //
    }
}

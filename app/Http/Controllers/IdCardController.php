<?php

namespace App\Http\Controllers;

use App\Mail\PracticeCompleteMail;
use App\Models\IdCard;
use App\Models\PersonalDetails;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class IdCardController extends Controller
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

     $validated = $request->validate([
        'id_type' => 'required|string',
        'id_front' => 'required|image|max:5120',
        'id_back' => 'nullable|image|max:5120',
    ]);

     Log::info('Received registration data: ');
    $frontPath = $request->file('id_front')->store('id_images', 'public');
    $backPath = $request->hasFile('id_back') ? $request->file('id_back')->store('id_images', 'public') : null;


    // Save paths in DB or continue to face verification

    try{

        IdCard::create([
            'user_id' => $request->userId,
            'id_type' => $validated['id_type'],
            'id_front' =>$frontPath,
            'id_back' => $backPath,

        ]);

         Log::info('created ');
$next = '/face-scan';
    return response()->json([
        'success' => true,
        'message' => 'ID uploaded successfully',
        'paths' => [
            'front' => $frontPath,
            'back' => $backPath,
        ],
        'userId' => $request->userId,

            'next' => $next, // Or another route
    ]);

}catch(\Exception $e) {
        Log::error('Error ID card upload failed ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'An unexpected error occurred.',
        ], 500);
    }


    }

    /**
     * Display the specified resource.
     */
    public function show($userId)
    {
        $idCard = IdCard::where('user_id', $userId)->first();

    if (!$idCard) {
        return response()->json(['message' => 'Personal details not found'], 404);
    }
    $pix = $idCard->id_front;

    \Log::info('Personal Details:', $idCard->toArray());

    \Log::info('Personal Details:', ['pix' => $pix]);
    return response()->json([
        'success' => true,
             'registrationComplete' => false,
             'pix' => $pix
    ]
       );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IdCard $idCard)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $userId)
    {
        Log::info('Received update data video: ', $request->all());

         $idCard = IdCard::where('user_id', $userId)->first();

         if ($idCard) {
        $idCard->verified = true;
        $idCard->save();

        Log::info('ID verified ');
 try {
        $validated = $request->validate([
            'result' => 'required|file|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime|max:10240'
        ]);
    } catch (ValidationException $e) {
        Log::error('Video validation failed', [
            'errors' => $e->errors()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
    }

    $videoPath = $request->file('result')->store('videos', 'public');

    Log::info('Uploaded video to: ' . $videoPath);

    PersonalDetails::where('user_id', $userId)->update([
        'video' => $videoPath,
    ]);

          $next = '/how-it-works';

        return response()->json([
            'success' => true,
            'userId' => $request->userId,
            'next' =>$next,
             'registrationComplete' => true,
             'Iunderstood' => false,
            'message' => 'ID verification status updated successfully.'], 200);

}

    return response()->json(['message' => 'ID not found.'], 404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IdCard $idCard)
    {
        //
    }


    public function verifyFaceVideo(Request $r)
{
    $r->validate([
        'user_id' => 'required|integer|exists:users,id',
        'face_video' => 'required|file|mimetypes:video/mp4|max:10240',
    ]);

    $user = User::find($r->user_id);
    $video = $r->file('face_video')->store('temp_videos', 'public');
    $videoPath = storage_path("app/public/{$video}");
    $framePath = storage_path("app/public/temp_frames/{$user->id}_frame.jpg");

    exec("ffmpeg -y -i {$videoPath} -ss 00:00:01.000 -vframes 1 {$framePath}");

    $client = new \GuzzleHttp\Client();
    $resp = $client->request('POST', 'https://api-us.faceplusplus.com/facepp/v3/detect', [
        'multipart' => [
            ['name'=>'api_key','contents'=>env('FACEPP_KEY')],
            ['name'=>'api_secret','contents'=>env('FACEPP_SECRET')],
            ['name'=>'image_file', 'contents'=>fopen($framePath,'r')],
            ['name'=>'return_landmark','contents'=>'0'],
            ['name'=>'return_attributes','contents'=>'facequality,blur,headpose'],
        ],
    ]);

    $resArr = json_decode($resp->getBody()->getContents(), true);
    $face = $resArr['faces'][0] ?? null;
    if (!$face || $face['attributes']['facequality']['value'] < 70) {
        return response()->json(['success' => false, 'message' => 'Liveness/spoof check failed']);
    }

    $idPath = storage_path("app/public/{$user->id_front_path}");
    $resp2 = $client->request('POST', 'https://api-us.faceplusplus.com/facepp/v3/compare', [
        'multipart' => [
            ['name'=>'api_key','contents'=>env('FACEPP_KEY')],
            ['name'=>'api_secret','contents'=>env('FACEPP_SECRET')],
            ['name'=>'image_file1','contents'=>fopen($framePath,'r')],
            ['name'=>'image_file2','contents'=>fopen($idPath,'r')],
        ],
    ]);

    $compare = json_decode($resp2->getBody()->getContents(), true);
    $confidence = $compare['confidence'] ?? 0;

    if ($confidence < 80) {
        return response()->json(['success' => false, 'message' => 'Face did not match ID']);
    }

    $user->face_verified_at = now();
    $user->save();

    // Clean temp files
    @unlink($videoPath);
    @unlink($framePath);

    return response()->json(['success' => true, 'next' => '/next-step']);
}


public function practiceComplete($userId){

     $user = User::find($userId);
    if (!$user) return response()->json(['success' => false], 404);
      $token = $user->createToken('auth_token')->plainTextToken;

    Mail::to($user->email)->send(new PracticeCompleteMail($user));

    return response()->json([
        'success' => true,
    'token' => $token,
     'message' => 'Your practice has been completed. You will receive an email with further instructions.',
     ]);

}

}

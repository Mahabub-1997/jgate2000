<?php

namespace App\Http\Controllers\API\CMS\ThirdTutorial;

use App\Http\Controllers\Controller;
use App\Models\ThirdTutorial;
use Illuminate\Http\Request;

class ThirdTutorialController extends Controller
{
    /**
     * Display a listing of tutorials.
     */
    public function index()
    {
        $tutorials = ThirdTutorial::all();

        // Optionally, convert video paths to full URLs
        $tutorials->transform(function ($tutorial) {
            $tutorial->video_url = $tutorial->video ? asset('storage/' . $tutorial->video) : null;
            return $tutorial;
        });

        return response()->json([
            'status' => true,
            'message' => 'First-Tutorial list retrieved successfully',
            'data' => $tutorials,
        ], 200);
    }

    /**
     * Store a newly created tutorial.
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'video' => 'required|file|mimes:mp4,mov,avi,wmv|max:51200', // max 50MB
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $videoPath = null;

        // Handle video upload
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $filename = time() . '_' . $file->getClientOriginalName();
            $videoPath = $file->storeAs('uploads/videos', $filename, 'public');
        }

        // Create tutorial
        $tutorial = ThirdTutorial::create([
            'video' => $videoPath,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        // Add full video URL to response
        $tutorial->video_url = $videoPath ? asset('storage/' . $videoPath) : null;

        return response()->json($tutorial, 201);
    }
}

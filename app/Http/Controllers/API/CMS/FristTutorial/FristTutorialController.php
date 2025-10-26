<?php

namespace App\Http\Controllers\API\CMS\FristTutorial;

use App\Http\Controllers\Controller;
use App\Models\FirstTutorial;
use Illuminate\Http\Request;

class FristTutorialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tutorials = FirstTutorial::latest()->get();
        return response()->json([
            'success' => true,
            'data' => $tutorials,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        $imageUrl = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads/first_tutorials', 'public');
            $imageUrl = asset('storage/' . $imagePath); // <-- full URL
        }

        $tutorial = FirstTutorial::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tutorial created successfully',
            'data' => [
                'id' => $tutorial->id,
                'title' => $tutorial->title,
                'description' => $tutorial->description,
                'image' => $imageUrl, // <-- return full URL
            ],
        ]);
    }

}

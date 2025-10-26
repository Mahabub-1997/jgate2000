<?php

namespace App\Http\Controllers\API\CMS\FourthTutorial;

use App\Http\Controllers\Controller;
use App\Models\FourthTutorial;
use Illuminate\Http\Request;

class FourthTutorialController extends Controller

{
    /**
     * Display a listing of tutorials.
     */
    public function index()
    {
        $tutorials = FourthTutorial::all();

        // Convert icon path to full URL
        $tutorials->transform(function ($tutorial) {
            $tutorial->icon_url = $tutorial->icon ? asset('storage/' . $tutorial->icon) : null;
            return $tutorial;
        });

        return response()->json($tutorials);
    }

    /**
     * Store a newly created tutorial.
     */
    public function store(Request $request)
    {
        $request->validate([
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // max 5MB
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $iconPath = null;

        // Handle icon upload
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $filename = time() . '_' . $file->getClientOriginalName();
            $iconPath = $file->storeAs('uploads/icons', $filename, 'public');
        }

        $tutorial = FourthTutorial::create([
            'icon' => $iconPath,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        // Add public icon URL
        $tutorial->icon_url = $iconPath ? asset('storage/' . $iconPath) : null;

        return response()->json($tutorial, 201);
    }
}

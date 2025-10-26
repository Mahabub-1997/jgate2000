<?php

namespace App\Http\Controllers\API\CMS\SecoundTutorial;

use App\Http\Controllers\Controller;
use App\Models\SecoundTutorial;
use Illuminate\Http\Request;

class SecoundTutorialController extends Controller

{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tutorials = SecoundTutorial::latest()->get();

        // Add full URL for icons
        $tutorials->transform(function ($tutorial) {
            if ($tutorial->icon) {
                $tutorial->icon_url = asset('storage/' . $tutorial->icon);
            } else {
                $tutorial->icon_url = null;
            }
            return $tutorial;
        });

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
            'icon' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
        ]);

        $iconPath = null;
        if ($request->hasFile('icon')) {
            $iconPath = $request->file('icon')->store('uploads/secound_tutorials', 'public');
        }

        $tutorial = SecoundTutorial::create([
            'title' => $request->title,
            'description' => $request->description,
            'icon' => $iconPath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Secound Tutorial created successfully',
            'data' => [
                'id' => $tutorial->id,
                'title' => $tutorial->title,
                'description' => $tutorial->description,
                'icon' => $iconPath ? asset('storage/' . $iconPath) : null,
            ],
        ]);
    }
}

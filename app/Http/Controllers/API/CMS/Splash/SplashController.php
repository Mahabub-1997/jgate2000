<?php

namespace App\Http\Controllers\API\CMS\Splash;

use App\Http\Controllers\Controller;
use App\Models\Splash;
use Illuminate\Http\Request;

class SplashController extends Controller
{
    /**
     * Display a listing of all splashes.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $splashes = Splash::all();

        // Optionally append full logo URL
        $splashes->transform(function ($splash) {
            if ($splash->logo) {
                $splash->logo = asset('storage/' . $splash->logo);
            }
            return $splash;
        });

        return response()->json([
            'status' => true,
            'message' => 'Splash list retrieved successfully',
            'data' => $splashes,
        ], 200);
    }

    /**
     * Store a newly created splash.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle logo upload (if any)
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('uploads/splash', 'public');
        }

        // Create Splash record
        $splash = Splash::create([
            'title' => $request->title,
            'description' => $request->description,
            'logo' => $logoPath,
        ]);

        // Return formatted response
        return response()->json([
            'status' => true,
            'message' => 'Splash created successfully',
            'data' => [
                'id' => $splash->id,
                'title' => $splash->title,
                'description' => $splash->description,
                'logo' => $splash->logo ? asset('storage/' . $splash->logo) : null,
                'created_at' => $splash->created_at,
            ],
        ], 201);
    }
}

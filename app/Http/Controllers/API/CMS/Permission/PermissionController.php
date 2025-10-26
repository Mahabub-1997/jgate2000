<?php

namespace App\Http\Controllers\API\CMS\Permission;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    // List all permissions
    public function index()
    {
        $permissions = Permission::all();
        return response()->json($permissions);
    }

    // Store a new permission
    public function store(Request $request)
    {
        $request->validate([
            'audio_access' => 'required|boolean',
            'camera_access' => 'required|boolean',
            'push_notification' => 'required|boolean',
        ]);

        $permission = Permission::create([
            'audio_access' => $request->audio_access,
            'camera_access' => $request->camera_access,
            'push_notification' => $request->push_notification,
        ]);

        return response()->json([
            'message' => 'Permission created successfully',
            'data' => $permission
        ], 201);
    }
}

<?php

namespace App\Http\Controllers\Web\UserManagement;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    // সকল ইউজার দেখাবে
    public function index()
    {
        $users = User::with('role')->orderBy('created_at', 'desc')->get();
        return view('backend.layouts.user-management.list', compact('users'));
    }

    // Status update
    public function updateStatus(Request $request, User $user)
    {
        // Validate only the existing enum values
        $request->validate([
            'approval_status' => 'required|in:active,inactive',
        ]);

        // Update user status
        $user->approval_status = $request->approval_status;
        $user->save();

        return redirect()
            ->back()
            ->with('success', 'User status updated successfully.');
    }
}

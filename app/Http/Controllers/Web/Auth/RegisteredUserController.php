<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;


class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate incoming request
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role_id' => 'required|integer',
            'gender' => ['nullable', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date'],
            'language_spoken' => ['nullable', 'string', 'max:100'],
            'acting_skills' => ['nullable', 'string', 'max:255'],
            'experience_level' => ['nullable', 'in:beginner,intermediate,advanced'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        $profilePhotoPath = null;

        // Handle profile photo upload
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $profilePhotoPath = $file->storeAs('profile_photos', $filename, 'public');
        }

        // Create user
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone'=> $request->phone,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'status_id' => 1, // default status, e.g., active
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'language_spoken' => $request->language_spoken,
            'acting_skills' => $request->acting_skills,
            'experience_level' => $request->experience_level,
            'bio' => $request->bio,
            'profile_picture' => $profilePhotoPath,
            'approval_status' => 'pending',
        ]);

        // Fire registered event
        event(new Registered($user));

        // Log the user in
        Auth::login($user);

        // Redirect to dashboard
        return redirect(route('dashboard'));
    }
}

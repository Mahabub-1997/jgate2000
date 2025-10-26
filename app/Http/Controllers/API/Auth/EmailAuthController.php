<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class EmailAuthController extends Controller
{
    public function sendEmailVerification(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // যদি user থাকে তাহলে fetch করো, না থাকলে create করো
        $user = User::firstOrCreate(
            ['email' => $request->email],
            [
                'username' => 'user'.rand(1000,9999),      // temporary username
                'phone' => '017'.rand(10000000,99999999), // temporary phone
                'name' => 'New User',
                'role_id' => 2,
                'status_id' => 1,
                'password' => bcrypt('temporary123'), // mandatory
            ]
        );

        // OTP generate
        $user->otp_code = rand(100000, 999999); // 6-digit OTP
        $user->is_verified= false;
        $user->save();

        // Email পাঠানোর logic
        // Mail::to($user->email)->send(new VerifyEmailMail($user->otp_code));

        return response()->json([
            'message' => 'Email verification code পাঠানো হয়েছে।',
            'otp' => $user->otp_code // dev/testing purpose
        ]);
    }
    public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'এই ইমেইলের কোন ব্যবহারকারী নেই।'
            ], 404);
        }

        if ($user->otp_code != $request->otp) {
            return response()->json([
                'message' => 'OTP ভুল হয়েছে।'
            ], 400);
        }

        // Email verified successfully
        $user->is_verified = true;
        $user->otp_code = null; // OTP clear করা হলো
        $user->save();

        return response()->json([
            'message' => 'Email verified successfully',
            'user' => $user
        ]);
    }
    public function setPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',          // email validate
            'password' => 'required|min:6|confirmed', // password_confirmation প্রয়োজন
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if (!$user->is_verified) { // Email verification
            return response()->json(['message' => 'Email not verified'], 403);
        }

        // Set password
        $user->password = Hash::make($request->password);
        $user->save();

        // Generate JWT token
        $token = JWTAuth::fromUser($user);

        return response()->json([
            'message' => 'Password set successfully',
            'token' => $token,
            'user' => $user
        ]);
    }
}

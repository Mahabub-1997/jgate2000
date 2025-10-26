<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PhoneVerification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class PhoneAuthController extends Controller
{
    // Step 1: ফোনে OTP পাঠানো
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required',
        ]);

        // যদি user থাকে তাহলে fetch করো, না থাকলে create করো
        $user = User::firstOrCreate(
            ['phone' => $request->phone],
            [
                'username' => 'user'.rand(1000,9999),
                'email' => 'user'.rand(1000,9999).'@example.com',
                'name' => 'New User',
                'role_id' => 2,
                'status_id' => 1,
                'password' => bcrypt('temporary123') // <-- mandatory
            ]
        );

        $user->otp_code = rand(100000, 999999);
        $user->otp_expires_at = Carbon::now()->addMinutes(10);
        $user->phone_verified = false; // ensure not verified yet
        $user->save();

        // SMS API call করতে পারো
        // sendSms($user->phone, $user->otp_code);

        return response()->json([
            'message' => 'OTP পাঠানো হয়েছে।',
            'otp' => $user->otp_code // dev/testing purpose
        ]);
    }

    // Step ২: OTP verify করা
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'otp' => 'required|digits:6',
        ]);

        $user = User::where('phone', $request->phone)->first();
        if (!$user) return response()->json(['message' => 'User not found'], 404);

        if ($user->otp_code !== $request->otp) {
            return response()->json(['message' => 'OTP ভুল'], 400);
        }

        if (Carbon::now()->gt($user->otp_expires_at)) {
            return response()->json(['message' => 'OTP মেয়াদ শেষ'], 400);
        }

        $user->phone_verified = true;
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();

        return response()->json(['message' => 'Phone verified successfully']);
    }

    // Step ৩: Password set করা
    public function setPassword(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'password' => 'required|min:6|confirmed', // password_confirmation প্রয়োজন
        ]);

        $user = User::where('phone', $request->phone)->first();
        if (!$user) return response()->json(['message' => 'User not found'], 404);

        if (!$user->phone_verified) {
            return response()->json(['message' => 'Phone number not verified'], 403);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // JWT token generate
        $token = JWTAuth::fromUser($user);

        return response()->json([
            'message' => 'Password set successfully',
            'token' => $token,
            'user' => $user,
        ]);
    }
}


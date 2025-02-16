<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OTPService;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use App\Mail\SendOTP;
use Illuminate\Support\Facades\Mail;


class OTPController extends Controller
{
    protected $otpService;

    public function __construct(OTPService $otpService)
    {
        $this->otpService = $otpService;
    }

    // Step 1: Send OTP
    public function sendOTP(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10',
        ]);

        $otp = rand(100000, 999999);
        Cache::put('otp_' . $request->mobile, $otp, now()->addMinutes(10));

        // $this->otpService->sendOTP($request->mobile, $otp);

        return response()->json(['message' => 'OTP sent successfully']);
    }

    // Step 2: Verify OTP
    public function verifyOTP(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10',
            'otp' => 'required|digits:6',
        ]);

        $storedOTP = Cache::get('otp_' . $request->mobile);

        if (!$storedOTP || $storedOTP != $request->otp) {
            return response()->json(['error' => 'Invalid OTP'], 400);
        }

        Cache::forget('otp_' . $request->mobile);

        return response()->json(['message' => 'OTP verified successfully']);
    }

    public function sendOTPEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $otp = rand(100000, 999999);
        Cache::put('otp_' . $request->email, $otp, now()->addMinutes(10));

        // Send OTP via email
        Mail::to($request->email)->send(new SendOTP($otp));

        return response()->json(['message' => 'OTP sent successfully to email']);
    }

    // ✅ Step 4: Verify OTP for Email
    public function verifyOTPEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $storedOTP = Cache::get('otp_' . $request->email);

        if (!$storedOTP || $storedOTP != $request->otp) {
            return response()->json(['error' => 'Invalid OTP'], 400);
        }

        Cache::forget('otp_' . $request->email);

        return response()->json(['message' => 'OTP verified successfully for email']);
    }
}

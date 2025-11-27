<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetOtp;
use App\Models\PasswordOtp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    // STEP 1: SEND OTP
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->input('email'))->first();

        if (!$user) {
            return response()->json(['message' => 'Email not found'], 404);
        }

        // create 6 digit otp
        $otp = rand(100000, 999999);

        // delete previous OTP
        PasswordOtp::where('email', $request->input('email'))->delete();

        PasswordOtp::create([
            'email'      => $request->input('email'),
            'otp'        => Hash::make($otp),
            'expires_at' => Carbon::now()->addMinutes(5)
        ]);

        // sending email/SMS here
        Mail::to($request->input('email'))->send(new PasswordResetOtp($otp));

        // For testing:
        return response()->json([
            'status'  => 'success',
            'message' => '6 digits OTP sent successfully!',
            // 'otp_for_testing' => $otp  // remove in production
        ]);
    }


    // STEP 2: VERIFY OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required'
        ]);

        $record = PasswordOtp::where('email', $request->email)->first();

        if (!$record) {
            return response()->json(['message' => 'OTP not found'], 404);
        }

        if ($record->expires_at < now()) {
            return response()->json(['message' => 'OTP expired'], 400);
        }

        if (!Hash::check($request->otp, $record->otp)) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        $record->verified = true;
        $record->save();

        return response()->json(['message' => 'OTP verified successfully']);
    }


    // STEP 3: RESET PASSWORD
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'       => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $record = PasswordOtp::where('email', $request->input('email'))->first();

        if (!$record || !$record->verified) {
            return response()->json(['message' => 'OTP not verified'], 400);
        }

        // Update user password
        User::where('email', $request->email)->update([
            'password' => Hash::make($request->input('password'))
        ]);

        // remove otp after use
        $record->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Password reset successfully'
        ]);
    }
}

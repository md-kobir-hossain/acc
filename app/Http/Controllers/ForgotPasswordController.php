<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Mail; 

class ForgotPasswordController extends Controller
{
    public function forgotpassword()
    {
        return view('forgot-password-form');
    }

    public function forgotpasswordpost(Request $request)
    {
        // Validate if email exists in the users table
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'This email address does not exist in our records.'
        ]);

        // Generate token
        $token = Str::random(65);

        // Insert into password reset table
        DB::table("forgotpassword")->insert([ 
            "email" => $request->email,
            "token" => $token,
            "created_at" => now(),
            "updated_at" => now()
        ]);

        // Send mail
        Mail::send("forgotpassword", ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject("Forgot Password");
        });

        return redirect()->route('log-in')->with('success', 'We have sent you a verification link!');
    }

    public function showlinkform($token)
    {
        return view('reset-password-form', compact("token"));
    }

    public function resetPassword(Request $request)
    {
        // Validate form input
        $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|confirmed',
            'token'    => 'required'
        ]);

        // Check if token and email match
        $record = DB::table('forgotpassword')
            ->where("email", $request->email)
            ->where("token", $request->token)
            ->first();

        if (!$record) {
            return back()->withErrors(['email' => 'Invalid token or email.']);
        }

        // Update the password
        DB::table('users')
            ->where('email', $request->email)
            ->update([
                'password' => bcrypt($request->password)
            ]);

        // Delete the reset record
        DB::table('forgotpassword')
            ->where('email', $request->email)
            ->delete();

        return redirect()->route('log-in')->with('success', 'Your password has been reset successfully.');
    }
}

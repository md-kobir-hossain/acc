<?php

namespace App\Http\Controllers;

use App\Models\AdminMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function loginMatch(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
    
        $email = $request->email;
        $password = $request->password;
    
        $user = DB::table('users')->where('email', $email)->first();
    
        // Check if user exists and password matches hash
        if ($user && Hash::check($password, $user->password)) {
            Auth::loginUsingId($user->id);
            return redirect()->route('admin-house');
        }
    
        return back()->withErrors(['email' => 'Invalid Credentials.']);
    }

    public function adminHousePage()
    {
            $latestTimePeriod = AdminMember::orderBy('timeperiod', 'desc')
                                   ->value('timeperiod'); // single latest timeperiod

        return view('admin-house', compact('latestTimePeriod'));
    }
    

    // In your logout controller
public function logout(Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    
    // Prevent caching
    return redirect('/log-in')->withHeaders([
        'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
        'Pragma' => 'no-cache',
        'Expires' => 'Sat, 01 Jan 1990 00:00:00 GMT'
    ]);
}

}

<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AuthController extends Controller
{ 
   // Signup Form View
    public function signup_create()
    {
        return view('auth.signup');
    }

    // Signup Form Submit
    public function signup_store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'bio' => 'required|string|max:200',
            'role' => 'required|in:contributor,owner', // sirf ye 2 roles
        ]);

        $otp = rand(10000, 99999);

        $userimage = null;
        if ($request->hasFile('image')) {
            $userimage = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $userimage);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role, // contributor ya owner
            'bio' => $request->bio,
            'skill' => $request->skill,
            'experience_level' => $request->experience_level,
            'github_link' => $request->github_link,
            'linkedin_link' => $request->linkedin_link,
            'project_type' => $request->project_type,
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
            'image' => $userimage,
        ]);

        Mail::send('auth.otp_mail', ['otp' => $otp, 'email' => $request->email], function ($message) use ($request) {
            $message->to($request->email)->subject('Your OTP for Registration');
        });

        session(['email' => $request->email]);

        return redirect('/user/otp/create')->with('success', 'OTP sent to your email.');
    }

    // OTP Form
    public function showOtp()
    {
        return view('auth.otp', ['email' => session('email')]);
    }

    // OTP Verify
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:5'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        if (now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'OTP has expired. Request a new one.']);
        }

        if ($user->otp != $request->otp) {
            return back()->withErrors(['otp' => 'Incorrect OTP.']);
        }

        $user->update([
            'otp' => null,
            'otp_expires_at' => null,
            'email_verified_at' => now(),
        ]);

        return redirect('/user/login')->with('status', 'OTP verified successfully. You can now login.');
    }

    // Resend OTP
    public function resendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        $newOtp = rand(10000, 99999);
        $user->update([
            'otp' => $newOtp,
            'otp_expires_at' => now()->addMinutes(5)
        ]);

        Mail::send('auth.otp_mail', ['otp' => $newOtp, 'email' => $request->email], function ($message) use ($request) {
            $message->to($request->email)->subject('Your New OTP for Registration');
        });

        return back()->with('message', 'A new OTP has been sent to your email!');
    }

    // Signin Form View
    public function signin_create()
    {
        return view('auth.signin');
    }

    // Signin Submit
    public function signin_store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|max:20',
        ]);

        $remember = $request->has('remember');

        // Normal login
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'status' => true], $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'contributor') {
                return redirect('/developer/dashboard')->with('success', 'Welcome Contributor!');
            } elseif ($user->role === 'owner') {
                return redirect('/owner/dashboard')->with('success', 'Welcome Owner!');
            } elseif ($user->role === 'admin') {
                return redirect('/admin/dashboard')->with('success', 'Welcome admin!');
            }else {
                Auth::logout();
                return redirect('/user/login')->with('error', 'Invalid Role Assigned.');
            }
        }

        return redirect()->back()->with('error', 'Invalid Credentials');
    }
    
    // Logout
    public function logout_create(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/user/login')->with('success', 'You have been logged out successfully.');
    }

    //Forgot Password Form View
    public function forgotpassword_create()
    {
        return view('auth.forgot_password');
    }

    //Forgot Password Form Submit
    public function forgotpassword_store(Request $request)
    {
        // Validate email input
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $token = Str::random(64);

        // Delete old token if exists (optional but good practice)
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Insert new token
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => Hash::make($token),
            'created_at' => Carbon::now(),
        ]);

        // Send reset email
        Mail::send('auth.reset_password_mail', ['token' => $token, 'email' => $request->email], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Reset your password');
        });

        return redirect()->back()->with('status', 'Password reset link has been sent to your email.');
    }

    // Reset Password Form View
    public function resetpassword_create($token)
    {
        return view('auth.reset_password', compact('token'));
    }

    // Reset Password Form Submit
    public function resetpassword_store(Request $request)
    {
        // Validate input including password confirmation
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|max:20|confirmed',
        ]);

        $token = Hash::check($request->token, DB::table('password_reset_tokens')->
            where('email', $request->email)->value('token'));
        if ($token) {
            User::where('email', $request->email)->update([
                'password' => Hash::make($request->password),
            ]);
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return redirect('/user/login')->with('success', 'Password reset successfully');
        } else {
            return redirect()->back()->with('error', 'Invalid token');
        }
    }
}

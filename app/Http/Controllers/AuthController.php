<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Cartalyst\Sentinel\Laravel\Facades\Reminder;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Carbon;
use Laravel\Socialite\Facades\Socialite;
use App\Notifications\EmailOtpNotification; 
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
{
    $customMessages = [
        'email.unique' => 'Email address already registered',
        'phone.unique' => 'Phone number already registered',
        'password.min' => 'Password must be at least 6 characters',
        'password.mixed' => 'Password must include uppercase and lowercase letters',
        'password.numbers' => 'Password must include at least one number',
        'password.symbols' => 'Password must include at least one special character',
    ];

    $validator = Validator::make($request->all(), [
        'firstname' => 'required|string|max:50',
        'lastname' => 'required|string|max:50',
        'email' => 'required|email|unique:users',
        'phonecode' => 'required|string|max:5',
        'phone' => [
            'required', 
            'unique:users'
        ],
        'password' => [
            'required',
            Password::min(6)
                ->mixedCase()
                ->numbers()
                ->symbols()
        ]
    ], $customMessages);

    if ($validator->fails()) {
        $errors = $validator->errors();
        $firstError = $errors->first(); 
        
        return response()->json([
            'success' => false,
            'message' => $firstError
        ]);
    }

    try {
        DB::beginTransaction();

        $seed = random_int(10000, 9999999); 
        $image = "https://api.dicebear.com/9.x/dylan/svg?seed=".$seed."&backgroundColor=619eff,ffa6e6&facialHairProbability=0";

        $user = Sentinel::registerAndActivate([
            'image' => $image,
            'email' => $request->email,
            'phone_code' => $request->phonecode,
            'phone' => $request->phone,
            'password' => $request->password,
            'first_name' => $request->firstname,
            'last_name' => $request->lastname,
        ]);

        $role = Sentinel::findRoleBySlug('user');
        if ($role) {
            $role->users()->attach($user);
        }

        $emailOtp = random_int(100000, 999999);
        $phoneOtp = random_int(100000, 999999);
        
        DB::table('otp')->insert([
            'users_id' => $user->id, 
            'email_otp' => $emailOtp,
            'phone_otp' => $phoneOtp,
            'created_at' => Carbon::now()
        ]);
        

      $user->notify(new EmailOtpNotification($emailOtp));
         
        $minutes = 20;  
        Cookie::queue('verification_pending', true, $minutes);
        Cookie::queue('user_id_for_verification', $user->id, $minutes); 

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Registration successful! Please verify your email.'
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Registration Error: ' . $e->getMessage()); 
        
        if (strpos($e->getMessage(), 'users_email_unique') !== false) {
            return response()->json([
                'success' => false,
                'message' => 'Email address already registered'
            ]);
        } elseif (strpos($e->getMessage(), 'users_phone_unique') !== false) {
            return response()->json([
                'success' => false,
                'message' => 'Phone number already registered'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Registration failed. Please try again.',
             'error' => $e->getMessage()
        ]);
    }
}

public function verifyOtp(Request $request)
{
    
    $validated = $request->validate([
        'email_otp' => 'required|digits:6',
        //'phone_otp' => 'required|digits:6'
    ]);

    $verification = DB::table('otp')
        ->where('email_otp', $validated['email_otp'])
     //   ->where('phone_otp', $validated['phone_otp'])
        ->where('created_at', '>', Carbon::now()->subMinutes(10)->toDateTimeString()) 
        ->first();

    if (!$verification) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid or expired OTP codes'
        ]);
    }

    return DB::transaction(function () use ($verification) {
      
        DB::table('users')
            ->where('id', $verification->users_id)
            ->update([
                'email_verified' => true,
                'phone_verified' => true,
                'updated_at' => now()
            ]);
 
        
        DB::table('otp')
            ->where('id', $verification->id)
            ->delete();

        Cookie::queue(Cookie::forget('verification_pending'));
        Cookie::queue(Cookie::forget('user_id_for_verification'));
 
        $user = Sentinel::findById($verification->users_id);
        Sentinel::login($user,true);

        
            $url = route('dashboard');
          
        return response()->json([
            'success' => true,
            'redirect' => $url,
            'message' => 'Account verified successfully!'
        ]);
    });
}

public function showLogin()
{
    return view('auth.login');
}

public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $remember = $request->has('remember');
    
    try { 
        $user = Sentinel::findByCredentials(['email' => $credentials['email']]);
         
        if (!$user || !Sentinel::validateCredentials($user, $credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Credentials'
            ]);
        }
         
        if ($user->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Account is inactive'
            ]);
        }
         
        if ($user->email_verified !== 'yes') {
            return response()->json([
                'success' => false,
                'message' => 'Email is not verified'
            ]);
        }
         
        if ($user->phone_verified !== 'yes') {
            return response()->json([
                'success' => false,
                'message' => 'Phone number is not verified'
            ]);
        }
         
        Sentinel::authenticate($credentials, $remember);
        $request->session()->regenerate();
       
            $url = route('dashboard');
        
        
        return response()->json([
            'success' => true,
            'redirect' => $url,
            'message' => 'Successfully Logged In'
        ]);
        
    } catch (\Cartalyst\Sentinel\Checkpoints\ThrottlingException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Too many login attempts'
        ]);
    }
}


public function logout(Request $request)
{
    
    
   $path =  (Sentinel::getUser()->roles()->first()->slug === 'admin' 
        ? 'adminlogin' 
        : 'login');
 
    Sentinel::logout(); 
    return redirect()->route($path);

}
public function redirectToGoogle()
{
        return Socialite::driver('google')->redirect();
}

  public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        
            $user = Sentinel::findByCredentials(['login' => $googleUser->email]);
            
            if ($user) { 
                Sentinel::login($user, true);  
                return redirect()->route('dashboard');
            } else {
                 
                 

                 $user = Sentinel::registerAndActivate([
                'image' => $googleUser->avatar,
                'email' => $googleUser->email,
                'phone_code' => '91', 
                'password' => "Demo",
                'first_name' =>  $googleUser->user['given_name'] ?? $googleUser->name,
                'last_name' => $googleUser->user['family_name'] ?? '', 
            ]);
            $role = Sentinel::findRoleBySlug('user');
            if ($role) {
                $role->users()->attach($user);
            }  
              DB::table('users')
                 ->where('id', $user->id)
                 ->update([
                 'email_verified' => 'yes',
                 'phone_verified' => 'yes',
                 ]);
 

                Sentinel::login($user, true); 

              
                   return redirect()->route('dashboard');
               
            }
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Google login failed');
        }
    }



     public function showForgotPasswordForm()
    {
        return view('auth.forgotpassword');
    }
 
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        try {
           $user = Sentinel::findByCredentials(['email' => $request->email]);

        if (!$user) {
            return back()->withErrors(['email' => 'User not found']);
        }
 
        $reminderExists = Reminder::exists($user);
         
        $reminder = $reminderExists ? Reminder::where('user_id', $user->id)->first() : Reminder::create($user);
 
        
             Mail::send('emails.auth.passwordreset', ['user' => $user, 'code' =>  $reminder->code],
               function ($message) use ($user) {
                $message->to($user->email,$user->first_name . ' ' . $user->last_name)
                    ->subject('Reset Your Password - Goridez');
            });

             
        return response()->json([
            'success' => true,
            'message' => 'Password reset link has been sent to your email'
        ]);
            
        } catch (\Exception $e) {
         
            return response()->json([
            'success' => false,
            'message' => $e->getMessage()
            ]);
        }
    }

     
public function reset(Request $request)
{
    $request->validate([
        'password' => 'required|confirmed|min:8',
    ]);

    try {
        if (empty($request->code)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid reset link'
            ]);
        }
 
        $reminder = DB::table('reminders')
            ->where('code', $request->code) 
            ->first();

        if (!$reminder) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired reset code'
            ]);
        }
 
        $user = Sentinel::findById($reminder->user_id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ]);
        }
 
        if (Reminder::complete($user, $request->code, $request->password)) {
            return response()->json([
                'success' => true,
                'message' => 'Password has been reset successfully'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unable to reset password'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}


public function showResetForm(Request $request, $code) 
{
    try {
        if (empty($code)) {
            abort(404);
        }

          $reminderExists = DB::table('reminders')
            ->where('code', $code)
            ->where('completed', false)
            ->where('created_at', '>', now()->subHours(24))  
            ->exists();
            
        if (!$reminderExists) {
            abort(404, 'Invalid or expired reset link');
        }
       
 
        return view('auth.resetpassword', ['code' => $code]);

    } catch (\Exception $e) {
        abort(404);
    }
}

}

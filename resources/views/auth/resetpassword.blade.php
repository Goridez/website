<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="title" content="Reset Password - Go Ridez">
    <meta name="description" content="">
    <title>Reset Password</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@300..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">
      @vite('resources/css/app.css')
        @routes
    <link href="{{ asset('css/all.css') }}" rel="stylesheet">
    <style>
        body {
            background: #ffffff;
            min-height: 100vh;
            font-family: 'Be Vietnam Pro', sans-serif;
        }
        
        .background-bubbles {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            height: 600px;
            pointer-events: none;
            z-index: -1;
        }
        
        .bubble {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.6;
        }
        
        .bubble-rose {
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, #fda4af, #f43f5e);
            top: 20%;
            left: 10%;
        }
        
        .bubble-amber {
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, #fcd34d, #f59e0b);
            top: 40%;
            right: 15%;
        }
        
        .bubble-cyan {
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, #67e8f9, #06b6d4);
            bottom: 25%;
            left: 30%;
        }
        
        .card-shadow {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08), 
                        0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }
        
        .logo-gradient {
            background: linear-gradient(135deg, #f43f5e, #f59e0b, #06b6d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .input-focus:focus {
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }
        
        .btn-gradient {
            background-size: 200% 200%;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            background-position: right center;
            transform: translateY(-1px);
            box-shadow: 0 10px 25px -5px rgba(244, 63, 94, 0.25);
        }

        .font-Funnel {
            font-family: 'Funnel Display', sans-serif;
        }

        .font-VietanamPro {
            font-family: 'Be Vietnam Pro', sans-serif;
        }

        .password-strength {
            height: 4px;
            border-radius: 2px;
            background: #e5e7eb;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .strength-bar {
            height: 100%;
            transition: all 0.3s ease;
        }

        .strength-weak {
            width: 33%;
            background: #ef4444;
        }

        .strength-medium {
            width: 66%;
            background: #f59e0b;
        }

        .strength-strong {
            width: 100%;
            background: #10b981;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <!-- Background bubbles behind card -->
    <div class="background-bubbles">
        <div class="bubble bubble-rose"></div>
        <div class="bubble bubble-amber"></div>
        <div class="bubble bubble-cyan"></div>
    </div>

    <!-- Main Container -->
    <div class="w-full max-w-md relative z-10">
        <!-- Main Card -->
        <div class="bg-white rounded-2xl card-shadow border border-gray-100/50 overflow-hidden">
            <div class="p-8 sm:p-10">
                <!-- Logo and Brand -->
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-xl bg-gradient-to-br from-rose-50 to-cyan-50 border border-gray-100 mb-6">
                        <svg class="w-8 h-8 text-transparent bg-gradient-to-r from-rose-500 via-amber-500 to-cyan-500 bg-clip-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <defs>
                                <linearGradient id="lockGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#f43f5e"/>
                                    <stop offset="50%" style="stop-color:#f59e0b"/>
                                    <stop offset="100%" style="stop-color:#06b6d4"/>
                                </linearGradient>
                            </defs>
                            <path stroke="url(#lockGradient)" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-semibold font-Funnel text-gray-900 mb-2">Reset Password</h1>
                    <p class="text-gray-500 font-VietanamPro text-sm">
                        Enter your new password below.
                    </p>
                </div>

                <!-- Form -->
               <form id="resetForm" class="space-y-6 font-VietanamPro">
    <!-- Hidden fields -->
    <input type="hidden" name="code" value="{{ $code }}"> 
     
    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
            New Password
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <input 
                type="password" 
                id="password" 
                name="password" 
                class="input-focus block w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all duration-200 sm:text-sm"
                placeholder="Enter new password"
                required
                data-parsley-required-message="Password is required"
                data-parsley-minlength="8"
                data-parsley-minlength-message="Password must be at least 8 characters"
                data-parsley-pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$"
                data-parsley-pattern-message="Password must contain at least one uppercase letter, one lowercase letter, and one number"
            >
            <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <svg id="eye-password" class="h-5 w-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </button>
        </div>
        <!-- Password Strength Indicator -->
        <div class="mt-2">
            <div class="password-strength">
                <div id="strength-bar" class="strength-bar"></div>
            </div>
            <p id="strength-text" class="text-xs text-gray-500 mt-1">Password strength</p>
        </div>
    </div>

    <!-- Confirm Password Input -->
    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
            Confirm Password
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <input 
                type="password" 
                id="password_confirmation" 
                name="password_confirmation" 
                class="input-focus block w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all duration-200 sm:text-sm"
                placeholder="Confirm new password"
                required
                data-parsley-required-message="Password confirmation is required"
                data-parsley-equalto="#password"
                data-parsley-equalto-message="Passwords do not match"
            >
            <button type="button" onclick="togglePassword('password_confirmation')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <svg id="eye-password_confirmation" class="h-5 w-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Password Requirements -->
    <div class="bg-gray-50 rounded-lg p-4">
        <p class="text-sm font-medium text-gray-700 mb-2">Password must contain:</p>
        <ul class="text-xs text-gray-600 space-y-1">
            <li id="req-length" class="flex items-center">
                <svg class="w-3 h-3 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                </svg>
                At least 8 characters
            </li>
            <li id="req-upper" class="flex items-center">
                <svg class="w-3 h-3 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                </svg>
                One uppercase letter
            </li>
            <li id="req-lower" class="flex items-center">
                <svg class="w-3 h-3 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                </svg>
                One lowercase letter
            </li>
            <li id="req-number" class="flex items-center">
                <svg class="w-3 h-3 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                </svg>
                One number
            </li>
        </ul>
    </div>

    <!-- Submit Button -->
    <button 
        type="submit" 
        class="btn-gradient bg-[#ec3323] w-full py-3 px-4 text-white font-semibold rounded-lg shadow-lg focus:outline-none focus:ring-4 focus:ring-cyan-500/20 transition-all duration-200"
    >
        Update Password
    </button>
</form>

                <!-- Back to Login -->
                <div class="mt-6 text-center font-VietanamPro">
                    <p class="text-sm text-gray-600">
                        Remember your password?
                        <a href="#" class="font-medium bg-rose-600 bg-clip-text text-transparent hover:from-rose-700 hover:via-amber-700 hover:to-cyan-700 transition-all duration-200">
                            Sign in here
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Additional Help -->
        {{-- <div class="mt-6 text-center">
            <div class="inline-flex font-VietanamPro items-center space-x-2 text-emerald-500 bg-emerald-50 backdrop-blur-sm rounded-full px-4 py-2 border border-white/60">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span class="text-xs font-medium">Secure & Encrypted</span>
            </div>
        </div> --}}

        <!-- Success State (Hidden) -->
        <div id="success-card" class="hidden  bg-white rounded-2xl card-shadow border border-gray-100/50 p-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 mb-6">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-xl font-semibold font-Funnel text-gray-900 mb-2">Password Updated</h3>
            <p class="text-gray-600 mb-6 font-VietanamPro text-sm">
                 
            </p>
            <a href="#" class="text-sm font-medium bg-rose-600 bg-clip-text text-transparent hover:from-rose-700 hover:via-amber-700 hover:to-cyan-700">
                → Continue to sign in
            </a>
        </div>
    </div>

    
 @vite('resources/js/app.js')
</body>
</html>
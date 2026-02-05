<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
     <meta name="title" content="Forgot Password - Go Ridez">
    <meta name="description" content="">
    <title>Forgot Password</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@300..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    @routes
    <link href="{{ asset('css/all.css') }}" rel="stylesheet">

 
 
    <style>
       
     
        
         
        
        
        
        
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
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
 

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
                            <path stroke="url(#lockGradient)" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-semibold font-Funnel text-gray-900 mb-2">Forgot Password?</h1>
                    <p class="text-gray-500 font-VietanamPro text-sm">
                        No worries, we'll send you reset instructions.
                    </p>
                </div>

                <!-- Form -->
                <form id="request-password-form" class="space-y-6 font-VietanamPro" data-parsley-errors-messages-disabled>
                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="input-focus block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all duration-200 sm:text-sm"
                                placeholder="Enter your email"
                                required
                            >
                        </div>
                        <p class="hidden text-xs text-red-600 mt-2" id="email-error">
                            Please include a valid email address so we can get back to you
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <button 
                    id="save"
                        type="submit" 
                        class="btn-gradient bg-[#ec3323]  w-full py-3 px-4 text-white font-semibold rounded-lg shadow-lg focus:outline-none focus:ring-4 focus:ring-cyan-500/20 transition-all duration-200"
                    >
                        Reset password
                    </button>
                </form>

                <!-- Back to Login -->
                <div class="mt-6 text-center font-VietanamPro">
                    <p class="text-sm text-gray-600">
                        Remember your password?
                        <a href="{{route('login')}}" class="font-medium bg-rose-600 bg-clip-text text-transparent hover:from-rose-700 hover:via-amber-700 hover:to-cyan-700 transition-all duration-200">
                            Sign in here
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Additional Help -->
        <div class="mt-6 text-center">
            <div class="inline-flex font-VietanamPro items-center space-x-2 text-emerald-500 bg-emerald-50 backdrop-blur-sm rounded-full px-4 py-2 border border-white/60">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span class="text-xs font-medium">Secure & Encrypted</span>
            </div>
        </div>

        <!-- Success State (Hidden) -->
        <div id="success-card" class="hidden  bg-white rounded-2xl card-shadow border border-gray-100/50 p-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 mb-6">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-xl font-semibold font-Poppins text-gray-900 mb-2">Check your email</h3>
            <p class="text-gray-600 mb-6 font-VietanamPro text-sm">
                We sent a password reset link to your email.<br>
                <span class="font-medium text-gray-900" id="sent-email"></span>
            </p>
            <a  class="text-sm font-medium bg-rose-600 bg-clip-text text-transparent hover:from-rose-700 hover:via-amber-700 hover:to-cyan-700">
                ← Back to login
            </a>
        </div>
    </div> 

     
 @vite('resources/js/app.js')
</body>
</html>
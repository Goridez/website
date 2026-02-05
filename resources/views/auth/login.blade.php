<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
     <meta name="title" content="Login - Go Ridez">
    <meta name="description" content="Log in to your GoRidez account to manage bookings, view trips, and enjoy a seamless self-drive car rental experience anytime, anywhere.">
    <title>Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@300..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    @routes
    <link href="{{ asset('css/all.css') }}" rel="stylesheet">
</head>
<body id="loginContainer">
 
 
  <div class="  bg-white font-Mona">
   <div class="fixed top-6 right-6 z-50">
  <a href="{{route('index')}}" class="flex items-center group group-hover:shadow-lg transition-all duration-300">
    <div class="absolute -inset-1 rounded-full bg-gradient-to-r from-gray-100 to-gray-200 opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
     
    <div class="relative flex items-center bg-white/90 backdrop-blur-md rounded-full px-3 py-1.5 shadow-md border border-gray-100 transition-all duration-300 group-hover:bg-white group-hover:shadow-lg group-hover:-translate-y-0.5">
      
      <div class="relative mr-3">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <i class="fa-solid fa-angle-left text-gray-600 group-hover:text-purple-600 relative z-10 transition-colors duration-300"></i>
      </div>
       
      <span class="text-xs font-medium text-gray-700 group-hover:text-gray-900 font-VietanamPro tracking-wide transition-colors duration-300">
        Go Back
      </span> 
      <div class="ml-3 w-1.5 h-1.5 bg-purple-400 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100"></div>
    </div>
  </a>
</div>

    <div class="grid md:grid-cols-1 lg:grid-cols-3 items-center lg:gap-10 gap-4 mt-20 lg:mt-0">
      <div class="max-md:order-1 h-screen min-h-full hidden lg:block">
        <img src="{{asset('images/authbackground.jpg')}}" class="w-full h-full object-cover" alt="login-image" />
      </div>

      <form id="login" class="lg:col-span-2 max-w-lg w-full p-6 mx-auto" data-parsley-errors-messages-disabled>
     
        <div class="mb-12">
          <h3 class="text-gray-800 text-3xl font-bold font-Poppins mt-10 lg:mt-0 flex"><img src="{{asset('images/logo.svg')}}" class="object-cover h-9 w-9 mr-2" > <span>Sign In</span></h3>
          <p class="text-gray-800 text-sm mt-6">Don't have an account? <a href="{{route('register')}}" class="text-black underline font-semibold hover:underline ml-1 whitespace-nowrap">Register here</a></p>
        </div>

        <div class="mb-6">
          <label class="text-gray-800 text-sm block mb-2 font-bold">Email</label>
          <div class="relative flex items-center">
            <input required name="email" type="email" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Enter email" />
            <i class="fa-light fa-envelope-dot w-[18px] h-[18px] absolute right-3"></i>
          </div>
        </div>
  

        <div class="mt-8">
          <label class="text-gray-800 text-sm block mb-2 font-bold">Password</label>
          <div class="relative flex items-center">
            <input required id="hs-toggle-password" name="password" type="password" required class="py-3 pl-4 pr-9 block w-full border-gray-200 rounded-xl text-sm focus:border-gray-700 focus:ring-0 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900" placeholder="Enter password" />
            <button type="button" data-hs-toggle-password='{
              "target": "#hs-toggle-password"
            }' class="absolute inset-y-0 end-0 flex items-center z-20 px-3 cursor-pointer text-gray-400 rounded-e-md focus:outline-none focus:text-blue-600 dark:text-neutral-600 dark:focus:text-blue-500">
            <svg class="shrink-0 size-5" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
              <path class="hs-password-active:hidden" d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
              <path class="hs-password-active:hidden" d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
              <line class="hs-password-active:hidden" x1="2" x2="22" y1="2" y2="22"></line>
              <path class="hidden hs-password-active:block" d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
              <circle class="hidden hs-password-active:block" cx="12" cy="12" r="3"></circle>
            </svg>
          </button>

           
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 mt-6 ">
          <div class="flex items-center  ">
            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 shrink-0 text-black focus:ring-black border-gray-300 rounded cursor-pointer" />
            <label for="remember" class="text-gray-800 ml-3 block text-sm cursor-pointer">
              Remember me
            </label>
          </div>
          <div>
            <a href="{{route('password.request')}}" class="text-gray-800 text-xs underline font-semibold hover:underline ml-1 whitespace-nowrap">
              Forgot Password?
            </a>
          </div>
        </div>

        <div class="mt-8">
          <button  id="save" class="cursor-pointer font-semibold w-full py-4 px-5 text-sm tracking-wide rounded-full text-white bg-GoridezRed focus:outline-none">
            Sign in
          </button>
        </div>

        <div class="my-4 flex items-center gap-4">
          <hr class="w-full border-gray-300" />
          <p class="text-sm text-gray-800 text-center">OR</p>
          <hr class="w-full border-gray-300" />
        </div>

        <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center gap-4 py-2.5 px-5 text-sm tracking-wide text-gray-800 border border-gray-300 rounded-full bg-gray-50 hover:bg-gray-100 focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" width="20px" class="inline" viewBox="0 0 512 512">
            <path fill="#fbbd00"
              d="M120 256c0-25.367 6.989-49.13 19.131-69.477v-86.308H52.823C18.568 144.703 0 198.922 0 256s18.568 111.297 52.823 155.785h86.308v-86.308C126.989 305.13 120 281.367 120 256z"
              data-original="#fbbd00" />
            <path fill="#0f9d58"
              d="m256 392-60 60 60 60c57.079 0 111.297-18.568 155.785-52.823v-86.216h-86.216C305.044 385.147 281.181 392 256 392z"
              data-original="#0f9d58" />
            <path fill="#31aa52"
              d="m139.131 325.477-86.308 86.308a260.085 260.085 0 0 0 22.158 25.235C123.333 485.371 187.62 512 256 512V392c-49.624 0-93.117-26.72-116.869-66.523z"
              data-original="#31aa52" />
            <path fill="#3c79e6"
              d="M512 256a258.24 258.24 0 0 0-4.192-46.377l-2.251-12.299H256v120h121.452a135.385 135.385 0 0 1-51.884 55.638l86.216 86.216a260.085 260.085 0 0 0 25.235-22.158C485.371 388.667 512 324.38 512 256z"
              data-original="#3c79e6" />
            <path fill="#cf2d48"
              d="m352.167 159.833 10.606 10.606 84.853-84.852-10.606-10.606C388.668 26.629 324.381 0 256 0l-60 60 60 60c36.326 0 70.479 14.146 96.167 39.833z"
              data-original="#cf2d48" />
            <path fill="#eb4132"
              d="M256 120V0C187.62 0 123.333 26.629 74.98 74.98a259.849 259.849 0 0 0-22.158 25.235l86.308 86.308C162.883 146.72 206.376 120 256 120z"
              data-original="#eb4132" />
          </svg>
          Continue with google
        </a> 
        
        
        
      </form>
      
    </div>
    
   
  </div>
 
 
 @vite('resources/js/app.js')
</body>
</html>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Goridez Admin')</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css') 
    @routes
   <link href="{{ asset('css/all.css') }}" rel="stylesheet">


   <body>
    <div class="flex min-h-screen bg-white font-VietanamPro">
      <!-- Left side - Gradient Background -->
      <div class="hidden lg:flex lg:w-1/2 bg-GoridezRed p-12 flex-col justify-between">
        <div class="flex items-cente ">
          
          <div class="text-white ">
            <img src="{{asset('images/logowhite.png')}}" class="w-50">
          </div>
        </div>
  
        <div class="space-y-8">
          <h1 class="text-3xl lg:text-5xl font-bold text-white">
            Goridez Admin.
          </h1>
          
          <div class="flex space-x-4">
            <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 w-1/3">
              <div class="text-white text-3xl font-bold">99.9%</div>
              <div class="text-white/70 text-sm">Uptime Guarenteed</div>
            </div>
            <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 w-1/3">
              <div class="text-white text-3xl font-bold">24/7</div>
              <div class="text-white/70 text-sm">Technical support</div>
            </div>
             
          </div>
        </div>
  
        <div class="text-white/70 text-sm">
          © 2025 Goridez. All rights reserved.
        </div>
      </div>
  
      <!-- Right side - Login Form -->
      <div class="w-full lg:w-1/2 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md px-8">
          <div class="text-center mb-8">
            <h1 class="text-3xl font-bold mb-2 text-gray-900">Welcome Back</h1>
            <p class="text-gray-600">Log in to your admin account</p>
          </div>
  
          <form id="adminlogin" method="POST" class="space-y-6" data-parsley-errors-messages-disabled>
            @csrf
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                  <circle cx="12" cy="7" r="4"></circle>
                </svg>
              </div>
              <input
                type="email"
                name="email"
                placeholder="Email Address"
                class="pl-10 h-12 w-full rounded-md   bg-background px-3 py-2 text-base  file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none  focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                required
              />
            </div>
  
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
              </div>
              <input
                type="password"
                name="password"
                id="password"
                placeholder="Password"
                class="pl-10 pr-10 h-12 w-full rounded-md   bg-background px-3 py-2 text-base  file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none  focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                required
              />
              <button type="button" data-hs-toggle-password='{
                  "target": "#password"
                }' class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer">
                  <svg class="shrink-0 size-[1.1rem]" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                  <path class="hs-password-active:hidden" d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                  <path class="hs-password-active:hidden" d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                  <line class="hs-password-active:hidden" x1="2" x2="22" y1="2" y2="22"></line>
                  <path class="hidden hs-password-active:block" d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                  <circle class="hidden hs-password-active:block" cx="12" cy="12" r="3"></circle>
                </svg>
              </button>
            </div>
  
            <div class="flex items-center justify-between">
              <div class="flex items-center space-x-2">
                <input
                  type="checkbox"
                  id="rememberMe"
                  name="remember"
                  class="h-4 w-4 rounded-sm   focus-visible:outline-none focus-visible:ring-0   disabled:cursor-not-allowed disabled:opacity-50 data-[state=checked]:bg-primary data-[state=checked]:text-primary-foreground"
                />
                <label
                
                  for="rememberMe"
                  class="text-sm font-medium text-gray-600 cursor-pointer"
                >
                  Remember me
                </label>
              </div>
              
            </div>
  
            <button 
            id="save"
              type="submit" 
              class="w-full h-12 cursor-pointer bg-GoridezRed inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-white px-4 py-2"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                <polyline points="10 17 15 12 10 7"></polyline>
                <line x1="15" x2="3" y1="12" y2="12"></line>
              </svg>
              <span>Sign in</span>
            </button>
  
            
            
          </form>
        </div>
      </div>
    </div>
   
  </body>


   <script src="https://preline.co/assets/js/hs-apexcharts-helpers.js"></script>
   @vite('resources/js/app.js')
  </body>
  </html>
 <!-- ========== HEADER ========== -->
@php
$user = Sentinel::check(); 
@endphp 
 <header class="sticky top-0 inset-x-0 flex flex-wrap md:justify-start md:flex-nowrap z-[48] w-full bg-white border-b border-gray-200 text-sm py-2.5 lg:ps-[260px] dark:bg-neutral-800 dark:border-neutral-700">
  
    <nav class="px-4 sm:px-6 flex basis-full items-center w-full mx-auto">
      <div class="me-5 lg:me-0 lg:hidden">
        <!-- Logo -->
        <a class="flex font-Funnel rounded-md text-xl   font-bold focus:outline-none focus:opacity-80" href="#" aria-label="Goridez">
         <img src="{{asset('images/logo.svg')}}" class="object-contain h-7 mr-1"> Goridez
        </a>
        <!-- End Logo -->
  
        <div class="lg:hidden ms-1">
  
        </div>
      </div>
  
      <div class="w-full flex items-center justify-end ms-auto md:justify-between gap-x-1 md:gap-x-3">
  
        <div class="hidden md:block">
          <!-- Search Input -->
          <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-3.5">
              <svg class="shrink-0 size-4 text-gray-400 dark:text-white/60" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
            <input type="text" id="admin-search-input" class="py-2 ps-10 pe-16 block w-full bg-white border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder:text-neutral-400 dark:focus:ring-neutral-600" placeholder="Search">
            <div class="hidden absolute inset-y-0 end-0   items-center pointer-events-none z-20 pe-1">
              <button type="button" class="inline-flex shrink-0 justify-center items-center size-6 rounded-full text-gray-500 hover:text-blue-600 focus:outline-none focus:text-blue-600 dark:text-neutral-500 dark:hover:text-blue-500 dark:focus:text-blue-500" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
              </button>
            </div>
            <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none z-20 pe-3 text-gray-400">
              <svg class="shrink-0 size-3 text-gray-400 dark:text-white/60" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6v12a3 3 0 1 0 3-3H6a3 3 0 1 0 3 3V6a3 3 0 1 0-3 3h12a3 3 0 1 0-3-3"/></svg>
              <span class="mx-1">
                <svg class="shrink-0 size-3 text-gray-400 dark:text-white/60" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
              </span>
              <span class="text-xs">/</span>
            </div>
          </div>
          <!-- End Search Input -->
        </div>
  
        <div class="flex flex-row items-center justify-end gap-1">
          <button type="button" class="md:hidden size-[38px] relative inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-full border border-transparent text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700">
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <span class="sr-only">Search</span>
          </button>
  


          <div class="hs-dropdown relative inline-flex [--placement:bottom-right] mr-4" id="notification-dropdown" >
            <button id="hs-notification-dropdown" type="button" class="hs-dropdown-toggle size-[38px]   items-center justify-center relative py-3 px-4 inline-flex  gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 dark:bg-neutral-900 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">
              <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
              </svg>
              <span class="sr-only">Notifications</span>

              
              <!-- Notification indicator -->
              <span class="flex absolute top-0 end-0 -mt-2 -me-2 " >
                <span class="animate-ping absolute inline-flex size-full rounded-full bg-rose-400 opacity-75 dark:bg-rose-600"></span>
                @php
                $unreadCount = Sentinel::getUser()->unreadNotifications()->count();
               @endphp

               @if($unreadCount > 0)
               <span class="relative  text-[10px] bg-red-500 text-white rounded-full py-0.5 px-1.5" id="countBadge">
                  {{$unreadCount}}
                </span>

               @else 
               <span class="relative  text-[10px] bg-red-500 text-white rounded-full py-0.5 px-1.5 hidden" id="countBadge">
                  0
                </span>
               @endif
                
              </span>
             


            </button>
          
            <!-- Dropdown menu -->
            <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] p-1 rounded-xl mt-2 dark:bg-neutral-800 dark:border dark:border-neutral-700 dark:divide-neutral-700 after:h-4 after:absolute after:-bottom-4 after:start-0 after:w-full before:h-4 before:absolute before:-top-4 before:start-0 before:w-full font-VietanamPro" aria-labelledby="hs-notification-dropdown">
              <div class="p-4 border-b border-gray-200 border-dashed">
                <div class="flex justify-between items-center font-VietanamPro ">
                  <h3 class="font-semibold text-gray-800 dark:text-neutral-200"><i class="fa-regular fa-envelope-dot mr-1"></i> Notifications</h3>
                  <span class="text-xs text-gray-500 dark:text-neutral-400 "></span>
                </div>
              </div>
              
              <div class="overflow-y-auto max-h-[300px]">
                <!-- Notification items -->
                <div class="hs-dropdown-notifications  divide-y divide-gray-200 dark:divide-neutral-700" id="notificationPanel">
                  <!-- Single notification -->



                   @foreach(Sentinel::getUser()->notifications as $notification)
                   
                   @if($notification['data']['type'] == 'userdoc_uploaded')
                   <div class="notification-item flex gap-x-3 p-4 hover:bg-gray-50 dark:hover:bg-neutral-700">
                <div class="shrink-0">
                    <span class="inline-flex items-center justify-center size-10 rounded-full bg-amber-50 text-amber-600 dark:bg-amber-500 dark:text-amber-100">
                     <i class="fa-light fa-file-zipper fa-lg"></i>
                    </span>
                </div>
                <div class="grow">
                    <p class="text-sm text-gray-800 dark:text-neutral-200">
                       Documents Uploaded By <span class="font-semibold">{{ $notification['data']['user_data']['first_name'] }} {{ $notification['data']['user_data']['last_name'] }}</span>
                    </p>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 my-1.5">
                        Email - <span class="font-semibold"> {{ $notification['data']['user_data']['email'] }}</span>
                    </p>
                    <p class="text-[10px] text-gray-500 dark:text-neutral-400 mt-1">
                        <span class="text-orange-500 font-semibold">{{ $notification['data']['created_at'] }}</span>
                    </p>
                </div>
                <div class="shrink-0 self-start">
                    <span class="size-2 bg-orange-500 rounded-full"></span>
                </div>
            </div>

                   @elseif($notification['data']['type'] == 'booking_cancelled')

  <a href="{{route('admin.singlebooking',$notification['data']['booking_data']['pnr'] )}}">
                    <div class="notification-item flex gap-x-3 p-4 hover:bg-gray-50 dark:hover:bg-neutral-700">
                <div class="shrink-0">
                    <span class="inline-flex items-center justify-center size-10 rounded-full bg-red-50 text-red-600 dark:bg-red-500 dark:text-red-100">
                       <i class="fa-light fa-calendar-xmark fa-lg"></i>
                    </span>
                </div>
                <div class="grow">
                    <p class="text-sm text-gray-800 dark:text-neutral-200">
                       {{ $notification['data']['title'] }}  <span class="font-semibold">{{ $notification['data']['user_data']['first_name'] }} {{ $notification['data']['user_data']['last_name'] }}</span>
                    </p>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 my-1.5">
                        Booking ID - <span class="font-semibold"> {{ $notification['data']['booking_data']['pnr'] }} </span>
                    </p>
                    <p class="text-[10px] text-gray-500 dark:text-neutral-400 mt-1">
                        <span class="text-rose-500 font-semibold">{{ $notification['data']['created_at'] }}</span>
                    </p>
                </div>
                <div class="shrink-0 self-start">
                    <span class="size-2 bg-rose-500 rounded-full"></span>
                </div>
            </div>
          </a>


                   @elseif($notification['data']['type'] == 'payment_captured')
                     <a href="{{route('admin.singlebooking',$notification['data']['booking_data']['pnr'] )}}">
                       <div class="notification-item flex gap-x-3 p-4 hover:bg-gray-50 dark:hover:bg-neutral-700">
                <div class="shrink-0">
                    <span class="inline-flex items-center justify-center size-10 rounded-full bg-blue-50 text-blue-600 dark:bg-blue-500 dark:text-blue-100">
                       <i class="fa-regular fa-credit-card fa-lg"></i>
                    </span>
                </div>
                <div class="grow">
                    <p class="text-sm text-gray-800 dark:text-neutral-200">
                      <i class="fa-regular fa-indian-rupee-sign"></i> <span class="font-semibold inline-block mr-0.5">{{ $notification['data']['booking_data']['amount'] }}</span>  {{ $notification['data']['title'] }} <span class="font-semibold">{{ $notification['data']['user_data']['first_name'] }} {{ $notification['data']['user_data']['last_name'] }}</span>
                    </p>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 my-1.5">
                        Booking ID - <span class="font-semibold"> {{ $notification['data']['booking_data']['pnr'] }} </span>
                    </p>
                    <p class="text-[10px] text-gray-500 dark:text-neutral-400 mt-1">
                        <span class="text-cyan-500 font-semibold">{{ $notification['data']['created_at'] }}</span>
                    </p>
                </div>
                <div class="shrink-0 self-start">
                    <span class="size-2 bg-cyan-500 rounded-full"></span>
                </div>
            </div>

                     </a> 
                   @elseif($notification['data']['type'] == 'refund_processed')

                   <a href="{{route('admin.singlebooking',$notification['data']['booking_data']['pnr'] )}}">
                     <div class="notification-item flex gap-x-3 p-4 hover:bg-gray-50 dark:hover:bg-neutral-700">
                <div class="shrink-0">
                    <span class="inline-flex items-center justify-center size-10 rounded-full bg-violet-50 text-violet-600 dark:bg-violet-500 dark:text-violet-100">
                       <i class="fa-regular fa-circle-check fa-lg"></i>
                    </span>
                </div>
                <div class="grow">
                    <p class="text-sm text-gray-800 dark:text-neutral-200">
                       {{ $notification['data']['title'] }} <span class="font-semibold">{{ $notification['data']['user_data']['first_name'] }} {{ $notification['data']['user_data']['last_name'] }}</span>
                    </p>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 my-1.5">
                        Booking ID - <span class="font-semibold"> {{ $notification['data']['booking_data']['pnr'] }} </span>
                    </p>
                    <p class="text-[10px] text-gray-500 dark:text-neutral-400 mt-1">
                        <span class="text-violet-500 font-semibold">{{ $notification['data']['created_at'] }}</span>
                    </p>
                </div>
                <div class="shrink-0 self-start">
                    <span class="size-2 bg-violet-500 rounded-full"></span>
                </div>
            </div>

                   </a> 

                   @else
                   <a href="{{route('admin.singlebooking',$notification['data']['booking_data']['pnr'] )}}">
                   <div class="notification-item   flex gap-x-3 p-4 hover:bg-gray-50  ">
                   <div class="shrink-0">
                    <span class="inline-flex items-center justify-center size-10 rounded-full bg-green-50 text-green-600 dark:bg-green-500 dark:text-green-100">
                        <i class="fa-light fa-calendar-days fa-lg"></i>
                    </span>
                </div>
                <div class="grow">
                    <p class="text-sm text-gray-800 dark:text-neutral-200">
                        {{ $notification['data']['title'] }} <span class="font-semibold">{{ $notification['data']['user_data']['first_name'] }} {{ $notification['data']['user_data']['last_name'] }}</span>
                    </p>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 mt-1">
                        Booking ID - <span class="font-semibold">{{ $notification['data']['booking_data']['pnr'] }}</span>
                    </p>
                    <p class="text-[10px] text-gray-500 dark:text-neutral-400 mt-1">
                        <span class="text-blue-600 font-semibold">   {{ $notification['data']['created_at'] }}</span>
                    </p>
                </div>
                <div class="shrink-0 self-start">
                    <span class="size-2 bg-blue-500 rounded-full"></span>
                </div>
            </div>
          </a>
          @endif 
        @endforeach
                  
          
                  <!-- Add more notifications here -->
                  <!-- ... -->
                </div>
              </div> 
            </div>
          </div>

          {{-- <button type="button" class="hs-dark-mode-active:hidden block hs-dark-mode font-medium text-gray-800 rounded-full hover:bg-gray-200 focus:outline-none focus:bg-gray-200 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800" data-hs-theme-click-value="dark">
            <span class="group inline-flex shrink-0 justify-center items-center size-9">
              <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
              </svg>
            </span>
          </button> --}}
          <button type="button" class="hs-dark-mode-active:block hidden hs-dark-mode font-medium text-gray-800 rounded-full hover:bg-gray-200   focus:outline-none focus:bg-gray-200 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800" data-hs-theme-click-value="light">
            <span class="group inline-flex shrink-0 justify-center items-center size-9">
              <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="4"></circle>
                <path d="M12 2v2"></path>
                <path d="M12 20v2"></path>
                <path d="m4.93 4.93 1.41 1.41"></path>
                <path d="m17.66 17.66 1.41 1.41"></path>
                <path d="M2 12h2"></path>
                <path d="M20 12h2"></path>
                <path d="m6.34 17.66-1.41 1.41"></path>
                <path d="m19.07 4.93-1.41 1.41"></path>
              </svg>
            </span>
          </button>
  
           
  
          <!-- Dropdown -->
          <div class="hs-dropdown [--placement:bottom-right] relative inline-flex">
            <button id="hs-dropdown-account" type="button" class="size-[38px] inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-full border border-transparent text-gray-800 focus:outline-none disabled:opacity-50 disabled:pointer-events-none dark:text-white cursor-pointer" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown"> 
               @if($user->image)
               @if(Str::startsWith($user->image, ['http://', 'https://']))
               <img src="{{ $user->image }}" class="shrink-0 size-9 rounded-full">
               @else
               <img src="{{ Storage::url($user->image) }}" class="shrink-0 size-9 rounded-full">
               @endif
               @endif  
            </button>
  
            <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-80 bg-white shadow-lg p-1 rounded-lg mt-2 dark:bg-neutral-800 dark:border dark:border-neutral-700 dark:divide-neutral-700 after:h-4 after:absolute after:-bottom-4 after:start-0 after:w-full before:h-4 before:absolute before:-top-4 before:start-0 before:w-full font-VietanamPro" role="menu" aria-orientation="vertical" aria-labelledby="hs-dropdown-account">
              <div class="py-3 px-5 bg-gray-100 rounded-t-lg dark:bg-neutral-700">
                <p class="text-xs text-gray-500 dark:text-neutral-500">Signed in as</p>
                <p class="text-sm font-medium text-gray-800 dark:text-neutral-200 my-2">
                  
                {{$user->email}}  
                </p>
              </div>
              <div class="p-1.5 space-y-0.5">
                
                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300 dark:focus:bg-neutral-700 dark:focus:text-neutral-300" href="#"> 
                  <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-out-icon lucide-log-out"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                  Logout
                </a> 
              </div>
            </div>
          </div>
          <!-- End Dropdown -->
        </div>
      </div>
    </nav>
  </header>
  <!-- ========== END HEADER ========== -->
  
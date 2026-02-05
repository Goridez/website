<!-- Mobile Toggle Button (add this outside your sidebar, probably in your header/navbar) -->

<!-- Sidebar -->
@php
$user = Sentinel::check(); 
 @endphp
<div id="hs-sidebar-footer" class="hs-overlay [--auto-close:lg] lg:block lg:translate-x-0 lg:end-auto lg:bottom-0 w-64
hs-overlay-open:translate-x-0
-translate-x-full transition-all duration-300 transform
h-full
hidden
fixed top-0 start-0 bottom-0 z-60
bg-[#202b46] shadow-lg font-VietanamPro" role="dialog" tabindex="-1" aria-label="Sidebar" >
  <div class="relative flex flex-col h-full max-h-full ">
      <!-- Header -->
      <header class="py-4.5 px-6 flex justify-between items-center gap-x-2 border-b border-dashed  border-b-[#33446C] ">
        <a class="flex-none font-bold text-xl text-white focus:outline-hidden focus:opacity-80" href="{{route('index')}}"  aria-label="Brand">
          <img src="{{asset('images/logowhite.png')}}" class="w-40">
        </a>

        <div class="lg:hidden -me-2">
          <!-- Close Button -->
          <button type="button" class="flex justify-center items-center gap-x-3 size-7 bg-[#26355b] border border-[#26355b] text-sm text-white hover:bg-slate-700 rounded-full disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-slate-800" data-hs-overlay="#hs-sidebar-footer">
           <i class="fal fa-angle-left fa-lg"></i>
            <span class="sr-only">Close</span>
          </button>
          <!-- End Close Button -->
        </div>
      </header>
      <!-- End Header -->

      <!-- Body -->
      <nav class="h-full overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 mt-5 font-VietanamPro">
        <div class="hs-accordion-group pb-0 px-2  w-full flex flex-col flex-wrap" data-hs-accordion-always-open>
          <ul class="space-y-1">
            <li>
              <a class="flex items-center gap-x-3.5 py-2 px-2.5  text-sm text-white rounded-lg  focus:outline-hidden hover:bg-slate-800" href="{{route('dashboard')}}">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" ><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Dashboard
              </a>
            </li>

            

                  
 
            <li class="hs-accordion" id="booking-accordion">
              <button type="button" class="hs-accordion-toggle w-full text-start flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-[#8d98af] rounded-lg hover:bg-slate-800 hover:text-white hover:rounded-lg focus:outline-hidden  " aria-expanded="true" aria-controls="booking-accordion-sub-1-collapse-1">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
                Bookings

                <svg class="hs-accordion-active:block ms-auto hidden size-4 text-gray-600 group-hover:text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>

                <svg class="hs-accordion-active:hidden ms-auto block size-4 text-gray-600 group-hover:text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
              </button>

              <div id="booking-accordion-sub-1-collapse-1" class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 hidden" role="region" aria-labelledby="booking-accordion">
                <ul class="pt-1 ps-2 space-y-2">
                  <li>
                    <a class="flex items-center hover:bg-slate-800 hover:text-white hover:rounded-lg gap-x-3.5 py-2 px-2.5 text-sm text-[#8d98af] rounded-lg hover:text-whitefocus:outline-hidden " href="{{route('user.livebooking')}}">
                    <i class="fa-solid fa-caret-right"></i>   Live Bookings
                    </a>
                  </li>
                  <li>
                     <a class="flex items-center hover:bg-slate-800 hover:text-white hover:rounded-lg gap-x-3.5 py-2 px-2.5 text-sm text-[#8d98af] rounded-lg hover:text-whitefocus:outline-hidden " href="{{route('user.upcomingbooking')}}">
                    <i class="fa-solid fa-caret-right"></i>   Upcoming Bookings
                    </a>
                  </li>
                  <li>
                    <a class="flex items-center hover:bg-slate-800 hover:text-white hover:rounded-lg gap-x-3.5 py-2 px-2.5 text-sm text-[#8d98af] rounded-lg hover:text-whitefocus:outline-hidden " href="{{route('user.completedbooking')}}">
                    <i class="fa-solid fa-caret-right"></i>   Completed Bookings
                    </a>
                  </li>
                  <li>
                     <a class="flex items-center hover:bg-slate-800 hover:text-white hover:rounded-lg gap-x-3.5 py-2 px-2.5 mb-4 text-sm text-[#8d98af] rounded-lg hover:text-whitefocus:outline-hidden " href="{{route('user.cancelledbooking')}}">
                    <i class="fa-solid fa-caret-right"></i>   Cancelled/Failed Bookings
                    </a>
                  </li>
                </ul>
              </div>
            </li>  


           
            <li>
              <a class="w-full flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-[#8d98af]  focus:outline-hidden hover:bg-slate-800 hover:text-white hover:rounded-lg" href="{{route('user.coupons')}}">
                

                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-ticket-icon lucide-ticket"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
                Coupon  
              </a>
            </li>

            <li>
              <a class="w-full flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-[#8d98af]  focus:outline-hidden hover:bg-slate-800 hover:text-white hover:rounded-lg" href="{{route('user.docs')}}">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                Documents 
              </a>
            </li>
          </ul>
        </div>
      </nav>
      <!-- End Body -->

      <!-- Footer -->
      <footer class="mt-auto p-2 bg-[#202b46]">
        <!-- Account Dropdown -->
        <div class="hs-dropdown [--strategy:absolute] [--auto-close:inside] relative w-full inline-flex">
          <button id="hs-sidebar-footer-example-with-dropdown" type="button" class="w-full inline-flex shrink-0 items-center gap-x-2 p-3 text-start text-sm text-gray-800 rounded-md cursor-pointer  bg-[#2a334b] focus:outline-hidden " aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">

            
           
          @if($user->image)
          
          @if(Str::startsWith($user->image, ['http://', 'https://']))
          
          <img src="{{ $user->image }}" class="shrink-0 size-7 rounded-full avatar">
          
          @else
          
          <img src="{{ Storage::url($user->image) }}" class="shrink-0 size-7 rounded-full avatar">
          
          @endif
          
          @endif
 
           <span class="font-VietanamPro inline-block ml-2 text-[#b5b5c3]"> {{$user->first_name}} {{$user->last_name}} </span>
            <svg class="shrink-0 size-3.5 ms-auto text-[#b5b5c3]" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/></svg>
          </button>

          <!-- Account Dropdown -->
          <div class="hs-dropdown-menu hs-dropdown-open:opacity-100 w-60 transition-[opacity,margin] duration opacity-0 hidden z-20 bg-white   rounded-lg  " style="box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;" role="menu" aria-orientation="vertical" aria-labelledby="hs-sidebar-footer-example-with-dropdown">
            <div class="p-1">
              <a class="flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-100" href="{{route('user.profile')}}">
                My account
              </a> 
              <a href="{{route('logout')}}" class="flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-100" href="#">
                Sign out
              </a>
            </div>
          </div>
          <!-- End Account Dropdown -->
        </div>
        <!-- End Account Dropdown -->
      </footer>
      <!-- End Footer -->
  </div>
</div>
<!-- End Sidebar -->
 
 
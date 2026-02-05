@php
    if(Sentinel::check())
    {
      $user = Sentinel::check();
    }
@endphp
<!-- ========== HEADER ========== -->
<header class="flex sticky top-0 flex-wrap   lg:justify-start lg:flex-nowrap z-50  w-full py-4 bg-white  ">
  <nav class="relative max-w-8xl w-full flex flex-wrap lg:grid lg:grid-cols-12 basis-full items-center px-4 md:px-6 lg:px-8 mx-auto">
    <div class="lg:col-span-3 flex items-center gap-2"> 
      
        <a href="{{route('index')}}" class="flex-none font-Poppins rounded-xl text-xl inline-block font-semibold focus:outline-none focus:opacity-80">
        <img src="{{asset('images/logo.png')}}" class="object-cover h-9 w-auto" alt="Goridez Logo">
         
        </a>
        <!-- End Logo -->
   
      </div>
  
      <!-- Button Group -->
      <div class="flex items-center gap-x-1 lg:gap-x-2 ms-auto py-1 lg:ps-6 lg:order-3 lg:col-span-3 font-VietanamPro">
       @if(Sentinel::check())
        <a href="{{route('dashboard')}}"   class="py-2 cursor-pointer px-3 inline-flex items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl bg-white border border-gray-200 text-black hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none">
          <i class="fa-regular fa-user"></i> Profile
        </a>
        @else
        <a href="{{route('login')}}"   class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl bg-white border border-gray-200 text-black hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none">
          <i class="fa-regular fa-right-to-bracket"></i> Sign in
      </a>
        @endif
        <a  href="{{route('contactus')}}" class="py-2 px-3  items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl border border-transparent bg-GoridezRed text-white  focus:outline-none  transition disabled:opacity-50 disabled:pointer-events-none hidden md:inline-flex">
            <i class="fa-light fa-user"></i> Contact
        </a>
  
        <div class="lg:hidden">
          <button   class="hs-collapse-toggle size-[38px] flex justify-center items-center text-sm font-semibold rounded-xl border border-gray-200 text-black hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none" id="hs-navbar-hcail-collapse" aria-expanded="false" aria-controls="hs-navbar-hcail" aria-label="Toggle navigation" data-hs-collapse="#hs-navbar-hcail">
            <svg class="hs-collapse-open:hidden shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" x2="21" y1="6" y2="6"/><line x1="3" x2="21" y1="12" y2="12"/><line x1="3" x2="21" y1="18" y2="18"/></svg>
            <svg class="hs-collapse-open:block hidden shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
          </button>
        </div>
      </div>
      <!-- End Button Group -->
  
      <!-- Collapse -->
      <div id="hs-navbar-hcail" class="hs-collapse hidden overflow-hidden transition-all duration-300 basis-full grow lg:block lg:w-auto lg:basis-auto lg:order-2 lg:col-span-6 font-VietanamPro" aria-labelledby="hs-navbar-hcail-collapse ">
        <div class="flex flex-col gap-y-4 gap-x-0 mt-5 lg:flex-row lg:justify-center lg:items-center lg:gap-y-0 lg:gap-x-7 lg:mt-0 hide-on-scroll transition-all duration-200">
            <div>
              @if(str_contains(Request::path(),'/'))
                <a href="{{route('index')}}" class="relative inline-block text-black hover:text-gray-600 focus:outline-none focus:text-gray-600 before:absolute before:bottom-0.5 before:start-0 before:-z-[1] before:w-full before:h-1 before:bg-red-500"><i class="fa-regular fa-house"></i> Home</a>
            @else 
            <a href="{{route('index')}}" class="inline-block text-black hover:text-gray-600 focus:outline-none focus:text-gray-600"><i class="fa-regular fa-house"></i> Home</a>
            @endif
          </div>

              <div>
              @if(Route::currentRouteName() === 'tempotraveller')
            <a href="{{ route('tempotraveller') }}" class="flex gap-1 items-center  text-black hover:text-gray-600 focus:outline-none focus:text-gray-600 group">
        <span class="inline-flex gap-1 items-center relative before:absolute before:bottom-0.5 before:left-0 before:w-full before:h-1 before:bg-red-500 before:-z-[1]">

          <svg  class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-caravan-icon lucide-caravan"><path d="M18 19V9a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v8a2 2 0 0 0 2 2h2"/><path d="M2 9h3a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2"/><path d="M22 17v1a1 1 0 0 1-1 1H10v-9a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v9"/><circle cx="8" cy="19" r="2"/></svg>
             
            Urbania & TempoTraveller
        </span>
    </a>
            @else
         <a class="flex gap-1 items-center   text-black hover:text-gray-600 focus:outline-none focus:text-gray-600" href="{{route('tempotraveller')}}">
          <svg  class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-caravan-icon lucide-caravan"><path d="M18 19V9a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v8a2 2 0 0 0 2 2h2"/><path d="M2 9h3a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2"/><path d="M22 17v1a1 1 0 0 1-1 1H10v-9a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v9"/><circle cx="8" cy="19" r="2"/></svg>
          Urbania & TempoTraveller</a>
            @endif
          </div>


          <div>
            @if(str_contains(Request::path(),'tariff'))
                <a href="{{route('tariff')}}" class="relative inline-block text-black hover:text-gray-600 focus:outline-none focus:text-gray-600 before:absolute before:bottom-0.5 before:start-0 before:-z-[1] before:w-full before:h-1 before:bg-red-500"><i class="fa-regular fa-list-tree"></i> Tariff</a>
            @else 
            <a href="{{route('tariff')}}" class="relative inline-block text-black focus:outline-none  " href="#" aria-current="page"><i class="fa-regular fa-list-tree"></i> Tariff</a>
            @endif

            
          </div>
          <div>
             
            @if(str_contains(Request::path(),'bike-scooty-rent-guwahati'))
                <a href="{{route('twowheelertariff')}}" class="relative inline-block text-black hover:text-gray-600 focus:outline-none focus:text-gray-600 before:absolute before:bottom-0.5 before:start-0 before:-z-[1] before:w-full before:h-1 before:bg-red-500"><i class="fa-regular fa-motorcycle"></i> Two Wheeler</a>
            @else 
            <a href="{{route('twowheelertariff')}}" class="relative inline-block text-black focus:outline-none  " href="#" aria-current="page"><i class="fa-regular fa-motorcycle"></i> Two Wheeler</a>
            @endif 


          </div>
          <div>

            @if(str_contains(Request::path(),'aboutus'))
            <a href="{{route('aboutus')}}" class="relative inline-block text-black hover:text-gray-600 focus:outline-none focus:text-gray-600 before:absolute before:bottom-0.5 before:start-0 before:-z-[1] before:w-full before:h-1 before:bg-red-500"><i class="fa-regular fa-scroll"></i> About</a>
        @else 
        <a href="{{route('aboutus')}}" class="inline-block text-black hover:text-gray-600 focus:outline-none focus:text-gray-600" href="#"><i class="fa-regular fa-scroll"></i> About</a>
        @endif 


           
          </div>
          
           



          <div>
            <a  href="{{route('contactus')}}" class="py-2 px-3  items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl border border-transparent bg-GoridezRed text-white  focus:outline-none  transition disabled:opacity-50 disabled:pointer-events-none  inline-flex lg:hidden">
              <i class="fa-light fa-user"></i> Contact
          </a> 
        </div>
          





        </div>
      </div>
      <!-- End Collapse -->
    </nav>
  </header>
  <!-- ========== END HEADER  ========== -->
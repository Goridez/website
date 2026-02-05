@php
    if(Sentinel::check())
    {
      $user = Sentinel::check();
    }
@endphp
<!-- ========== HEADER ========== -->
<header class="flex sticky top-0 flex-wrap shadow-[0_8px_30px_rgb(0,0,0,0.12)] lg:justify-start lg:flex-nowrap z-50  w-full py-4 bg-white  ">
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
          <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-round-icon lucide-user-round"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>  Profile
        </a>
        @else
        <a href="{{route('login')}}"   class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl bg-white border border-gray-200 text-black hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none">
          <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-in-icon lucide-log-in"><path d="m10 17 5-5-5-5"/><path d="M15 12H3"/><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/></svg> Sign in
      </a>
        @endif
        <a  href="{{route('contactus')}}" class="py-2 px-3  items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl border border-transparent bg-GoridezRed text-white  focus:outline-none  transition disabled:opacity-50 disabled:pointer-events-none hidden md:inline-flex">
            <svg  xmlns="http://www.w3.org/2000/svg" class="size-4"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-headset-icon lucide-headset"><path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z"/><path d="M21 16v2a4 4 0 0 1-4 4h-5"/></svg> Contact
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
                <a href="{{route('index')}}" class="text-black hover:text-gray-600 focus:outline-none focus:text-gray-600 group"> 
                <span class="inline-flex gap-1 items-center relative before:absolute before:bottom-0.5 before:left-0 before:w-full before:h-1 before:bg-red-500 before:-z-[1]"><svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
                <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
               </svg>  Home</span>
              </a>
            @else 
            <a href="{{route('index')}}" class="flex gap-1 items-center  text-black hover:text-gray-600 focus:outline-none focus:text-gray-600"><svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-house-icon lucide-house"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg> Home</a>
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
                   <a href="{{ route('tariff') }}" class="text-black hover:text-gray-600 focus:outline-none focus:text-gray-600 group">
        <span class="inline-flex gap-1 items-center relative before:absolute before:bottom-0.5 before:left-0 before:w-full before:h-1 before:bg-red-500 before:-z-[1]">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>
                <path d="M14 4h7"/><path d="M14 9h7"/><path d="M14 15h7"/><path d="M14 20h7"/>
            </svg>
            Tariff
        </span>
    </a>
            @else 
            <a href="{{route('tariff')}}" class="relative flex gap-1 items-center text-black focus:outline-none  " href="#" aria-current="page"><svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-list-icon lucide-layout-list"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/><path d="M14 4h7"/><path d="M14 9h7"/><path d="M14 15h7"/><path d="M14 20h7"/></svg> Tariff</a>
            @endif

            
          </div>
          <div>
             
            @if(str_contains(Request::path(),'bike-scooty-rent-guwahati'))
                 <a href="{{ route('twowheelertariff') }}" class="text-black hover:text-gray-600 focus:outline-none focus:text-gray-600 group">
        <span class="inline-flex gap-1 items-center relative before:absolute before:bottom-0.5 before:left-0 before:w-full before:h-1 before:bg-red-500 before:-z-[1]">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="18.5" cy="17.5" r="3.5"/><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="15" cy="5" r="1"/>
                <path d="M12 17.5V14l-3-3 4-3 2 3h2"/>
            </svg>
            Two Wheeler
        </span>
    </a>
            @else 
            <a href="{{route('twowheelertariff')}}" class="relative flex gap-1 items-center text-black focus:outline-none  " href="#" aria-current="page"><svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bike-icon lucide-bike"><circle cx="18.5" cy="17.5" r="3.5"/><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="15" cy="5" r="1"/><path d="M12 17.5V14l-3-3 4-3 2 3h2"/></svg> Two Wheeler</a>
            @endif 


          </div>



          <div>

            @if(str_contains(Request::path(),'about-us'))
               <a href="{{ route('aboutus') }}" class="  text-black hover:text-gray-600 focus:outline-none focus:text-gray-600 group">
        <span class="inline-flex gap-1 items-center relative before:absolute before:bottom-0.5 before:left-0 before:w-full before:h-1 before:bg-red-500 before:-z-[1]">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 17V5a2 2 0 0 0-2-2H4"/><path d="M8 21h12a2 2 0 0 0 2-2v-1a1 1 0 0 0-1-1H11a1 1 0 0 0-1 1v1a2 2 0 1 1-4 0V5a2 2 0 1 0-4 0v2a1 1 0 0 0 1 1h3"/>
            </svg>
            About
        </span>
    </a>
        @else 
        <a href="{{route('aboutus')}}" class="flex gap-1 items-center text-black hover:text-gray-600 focus:outline-none focus:text-gray-600" href="#"><svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scroll-icon lucide-scroll"><path d="M19 17V5a2 2 0 0 0-2-2H4"/><path d="M8 21h12a2 2 0 0 0 2-2v-1a1 1 0 0 0-1-1H11a1 1 0 0 0-1 1v1a2 2 0 1 1-4 0V5a2 2 0 1 0-4 0v2a1 1 0 0 0 1 1h3"/></svg> About</a>
        @endif 


           
          </div>


            

          
 


          



          <div>
            <a  href="{{route('contactus')}}" class="py-2 px-3  items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl border border-transparent bg-GoridezRed text-white  focus:outline-none  transition disabled:opacity-50 disabled:pointer-events-none  inline-flex lg:hidden">
              <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-headset-icon lucide-headset"><path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z"/><path d="M21 16v2a4 4 0 0 1-4 4h-5"/></svg> Contact
          </a> 
        </div>
          





        </div>
      </div>
      <!-- End Collapse -->
    </nav>
  </header>
  <!-- ========== END HEADER  ========== -->
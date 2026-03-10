@extends('website.layouts.main') 
@section('bodyID', 'aboutus')
@section('title', 'Car Rental Services In Guwahati')
@section('websitecontent') 

@include('website.partials.nav')

<!-- ====== Navbar Section Start -->
 
<!-- ====== Hero Section Start -->
<div class="relative bg-white pb-10 lg:pb-[110px] pt-10 lg:pt-[90px]   ">
<div class="container mx-auto p-6">
<div class="-mx-4 flex flex-wrap items-center">
<div class="w-full px-4 lg:w-5/12">
  <div class="hero-content">
    <h1
      class="mb-5 text-4xl font-bold leading-[1.208]! font-Funnel text-dark sm:text-[42px] lg:text-[40px] xl:text-5xl ">
        Car Rental <br> Service In <span class="text-GoridezRed">Guwahati.</span>
    </h1>
    <p class="mb-2 max-w-[480px] text-sm text-gray-600   font-VietanamPro">
   Need a Car in Guwahati, Assam? Rent well-maintained cars with flexible rental options, affordable rates, and no hidden charges. Book your ride now with Go Ridez. </p>
    
    <div class="mt-8  flex  gap-3">
      <a class="inline-flex justify-center items-center gap-x-2 text-center bg-GoridezRed  border border-transparent text-white text-sm font-medium rounded-full focus:outline-none focus:ring-2   focus:ring-offset-white py-3 px-8 font-Poppins" href="#">
          <i class="fa-light fa-phone-rotary"></i> Call Us
      </a>
      <a class="inline-flex justify-center items-center gap-x-2 text-center border border-rose-400 text-sm text-rose-700 rounded-full hover:border-rose-500 hover:text-rose-900 outline-none ring-2 ring-rose-400 ring-offset-2  ring-offset-white py-2.5 px-8 font-Poppins  " href="#">
          <i class="fa-brands fa-whatsapp"></i> WhatsApp
      </a>
    </div>
    
  </div>
</div>
<div class="hidden px-4 lg:block lg:w-1/12"></div>
<div class="w-full px-4 lg:w-6/12 hidden lg:block">
  <div class="lg:ml-auto lg:text-right">
    <div class="relative z-10 inline-block pt-11 lg:pt-0">
      <img src="{{asset('images/abouthero.webp')}}" alt="hero"
        class="max-w-full lg:ml-auto  h-110" style="border-top-left-radius: 100px;
  border-top-right-radius: 10px;
  border-bottom-right-radius: 10px;
  border-bottom-left-radius: 10px;
  overflow: hidden;;" />
      <span class="absolute -bottom-8 -left-8 z-[-1]">
        <svg width="93" height="93" viewBox="0 0 93 93" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="2.5" cy="2.5" r="2.5" fill="#3056D3" />
          <circle cx="2.5" cy="24.5" r="2.5" fill="#3056D3" />
          <circle cx="2.5" cy="46.5" r="2.5" fill="#3056D3" />
          <circle cx="2.5" cy="68.5" r="2.5" fill="#3056D3" />
          <circle cx="2.5" cy="90.5" r="2.5" fill="#3056D3" />
          <circle cx="24.5" cy="2.5" r="2.5" fill="#3056D3" />
          <circle cx="24.5" cy="24.5" r="2.5" fill="#3056D3" />
          <circle cx="24.5" cy="46.5" r="2.5" fill="#3056D3" />
          <circle cx="24.5" cy="68.5" r="2.5" fill="#3056D3" />
          <circle cx="24.5" cy="90.5" r="2.5" fill="#3056D3" />
          <circle cx="46.5" cy="2.5" r="2.5" fill="#3056D3" />
          <circle cx="46.5" cy="24.5" r="2.5" fill="#3056D3" />
          <circle cx="46.5" cy="46.5" r="2.5" fill="#3056D3" />
          <circle cx="46.5" cy="68.5" r="2.5" fill="#3056D3" />
          <circle cx="46.5" cy="90.5" r="2.5" fill="#3056D3" />
          <circle cx="68.5" cy="2.5" r="2.5" fill="#3056D3" />
          <circle cx="68.5" cy="24.5" r="2.5" fill="#3056D3" />
          <circle cx="68.5" cy="46.5" r="2.5" fill="#3056D3" />
          <circle cx="68.5" cy="68.5" r="2.5" fill="#3056D3" />
          <circle cx="68.5" cy="90.5" r="2.5" fill="#3056D3" />
          <circle cx="90.5" cy="2.5" r="2.5" fill="#3056D3" />
          <circle cx="90.5" cy="24.5" r="2.5" fill="#3056D3" />
          <circle cx="90.5" cy="46.5" r="2.5" fill="#3056D3" />
          <circle cx="90.5" cy="68.5" r="2.5" fill="#3056D3" />
          <circle cx="90.5" cy="90.5" r="2.5" fill="#3056D3" />
        </svg>
      </span>
    </div>
  </div>
</div>
</div>
</div>
</div>
<!-- ====== Hero Section End -->




 

<div class="max-w-7xl mx-auto px-4 py-10 sm:px-6 lg:px-8  ">
  <!-- Section Header -->
  <div class="max-w-2xl mx-auto text-center mb-10 lg:mb-14">
    <div class="flex items-center justify-center gap-4">
      <!-- Needle Left -->
      <div class="h-1 w-full max-w-16 rounded-[4px_0_0_4px] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
      <!-- Title -->
      <h2 class="font-Funnel text-2xl font-bold text-gray-900 sm:text-3xl">
          About Us
      </h2>
      <!-- Needle Right -->
      <div class="h-1 w-full max-w-16 -scale-x-100 rounded-[0_4px_4px_0] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
  </div>
  </div>
  <!-- End Section Header -->

  <!-- Company Story -->
  <div class="grid md:grid-cols-2 gap-12 mb-10 align-middle">
      <div class="lg:pr-8">
          <h3 class="text-2xl font-semibold text-gray-800 mb-4 font-Funnel">Our Story</h3>
          <p class="text-gray-600 mb-5 font-VietanamPro text-sm text-justify">GoRidez is a leading self-drive car rental company dedicated to providing affordable and reliable car rental services in the Northeast, particularly in <span class="text-GoridezRed">Guwahati</span> , <span class="text-GoridezRed">Jorhat</span> , <span class="text-GoridezRed">Lakhhimpur</span> and <span class="text-GoridezRed">Tezpur</span>. With a strong commitment to customer satisfaction, GoRidez ensures a seamless and hassle-free booking experience for travelers looking to explore the scenic beauty of Assam and its surrounding regions. Whether you're a tourist on vacation or a local planning a weekend getaway, our easy-to-use platform makes renting a vehicle quick, simple, and accessible to everyone.</p>

          <p class="text-gray-600 text-sm text-justify font-VietanamPro leading-5.5">Our diverse fleet of vehicles is designed to cater to every type of traveler and travel need. From fuel-efficient Hatchbacks perfect for city travel, to comfortable Sedans for long drives, and spacious MPVs and SUVs ideal for group or family trips,  <span class="text-GoridezRed">Goridez</span>  offers both Manual and Automatic transmission options. This flexibility allows customers to choose the vehicle that best suits their comfort, driving preferences, and itinerary, ensuring an enjoyable and convenient journey every time they hit the road with us.</p>
 
          
      </div>
      <div class="space-y-6">
          <img class="w-full h-64 object-cover rounded-xl" src="{{asset('images/review.webp')}}" alt="Our office">
          <div class="grid grid-cols-2 gap-6">
              <img class="w-full h-40 object-cover rounded-xl" src="{{asset('images/aboutcompany.webp')}}" alt="Team collaboration">
              <img class="w-full h-40 object-cover rounded-xl" src="{{asset('images/choosingus.webp')}}" alt="Company culture">
          </div>
      </div>
  </div>
  <!-- End Company Story -->

  <!-- Core Values -->
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10 mt-30">
      <!-- Value 1 -->
      <div class="group flex flex-col h-full bg-white   rounded-4xl hover:shadow-md transition" style="box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 12px;">
          <div class="p-6 md:p-8">
              <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mb-5">
                  <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
              </div>
              <h3 class="text-xl font-semibold text-gray-800 font-Funnel">Flexible Travel</h3>
              <p class="mt-3 text-gray-600 font-VietanamPro text-sm">Go wherever you want, whenever you want, without depending on drivers or fixed schedules.</p>
          </div>
      </div>
      <!-- Value 2 -->
      <div class="group flex flex-col h-full bg-white   rounded-4xl hover:shadow-md transition" style="box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 12px;">
          <div class="p-6 md:p-8">
              <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mb-5">
                  <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                  </svg>
              </div>
              <h3 class="text-xl font-semibold text-gray-800 font-Funnel">Transparent Pricing</h3>
              <p class="mt-3 text-gray-600 font-VietanamPro text-sm">At Go Ridez, we believe in honesty and clarity. Our rates are clearly displayed with no hidden fees.</p>
          </div>
      </div>
      <!-- Value 3 -->
      <div class="group flex flex-col h-full bg-white   rounded-4xl hover:shadow-md transition" style="box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 12px;">
          <div class="p-6 md:p-8">
              <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mb-5">
                  <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                  </svg>
              </div>
              <h3 class="text-xl font-semibold text-gray-800 font-Funnel">Easy Booking</h3>
              <p class="mt-3 text-gray-600 font-VietanamPro text-sm">Simple and quick reservation process so you can get on the road in just a few clicks.</p>
          </div>
      </div>
  </div>
  <!-- End Core Values -->
</div>


<!-- Approach -->
<div class="bg-slate-900">
    <!-- Approach -->
    <div class="max-w-5xl px-4 xl:px-0 py-10 lg:pt-20 lg:pb-20 mx-auto">
      <!-- Title -->
      <div class="max-w-3xl mb-10 lg:mb-14">
        <h2 class="text-white font-semibold text-2xl md:text-4xl md:leading-tight font-Funnel">Book With Ease</h2>
        <p class="mt-1 text-neutral-400 font-VietanamPro">Your trusted travel partner in Guwahati! Affordable rates, well-maintained cars, and doorstep service. Book in minutes, explore without limits!</p>
      </div>
      <!-- End Title -->
  
      <!-- Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 lg:items-center">
        <div class="aspect-w-16 aspect-h-9 lg:aspect-none">
          <img class="w-full object-cover rounded-xl opacity-85" src="{{asset('images/bookwithease.webp')}}" alt="Features Image">
        </div>
        <!-- End Col -->
  
        <!-- Timeline -->
        <div>
          <!-- Heading -->
          <div class="mb-4">
            <h3 class="text-[#ff0] text-xs font-medium uppercase">
              Steps
            </h3>
          </div>
          <!-- End Heading -->
  
          <!-- Item -->
          <div class="flex gap-x-5 ms-1">
            <!-- Icon -->
            <div class="relative last:after:hidden after:absolute after:top-8 after:bottom-0 after:start-4 after:w-px after:-translate-x-[0.5px] after:bg-neutral-800">
              <div class="relative z-10 size-8 flex justify-center items-center">
                <span class="flex shrink-0 justify-center items-center size-8 border border-neutral-800 text-[#ff0] font-semibold text-xs uppercase rounded-full">
                  1
                </span>
              </div>
            </div>
            <!-- End Icon -->
  
            <!-- Right Content -->
            <div class="grow pt-0.5 pb-8 sm:pb-12 font-VietanamPro">
              <p class="text-sm lg:text-base text-neutral-400">
                <span class="text-white ">Create Acoount ~ </span>
              Sign up easily through the GoRidez website  by providing your basic info (name, email, mobile). This gives you access to features like booking history and faster future reservations. 
              </p>
            </div>
            <!-- End Right Content -->
          </div>
          <!-- End Item -->
  
          <!-- Item -->
          <div class="flex gap-x-5 ms-1">
            <!-- Icon -->
            <div class="relative last:after:hidden after:absolute after:top-8 after:bottom-0 after:start-4 after:w-px after:-translate-x-[0.5px] after:bg-neutral-800">
              <div class="relative z-10 size-8 flex justify-center items-center">
                <span class="flex shrink-0 justify-center items-center size-8 border border-neutral-800 text-[#ff0] font-semibold text-xs uppercase rounded-full">
                  2
                </span>
              </div>
            </div>
            <!-- End Icon -->
  
            <!-- Right Content -->
            <div class="grow pt-0.5 pb-8 sm:pb-12 font-VietanamPro">
              <p class="text-sm lg:text-base text-neutral-400">
                <span class="text-white">Verify KYC Documents ~</span>
               Upload essential documents, such as your driving license and ID proof. GoRidez uses a secure process to verify your identity, ensuring compliance and safety.
              </p>
            </div>
            <!-- End Right Content -->
          </div>
          <!-- End Item -->
  
          <!-- Item -->
          <div class="flex gap-x-5 ms-1 ">
            <!-- Icon -->
            <div class="relative last:after:hidden after:absolute after:top-8 after:bottom-0 after:start-4 after:w-px after:-translate-x-[0.5px] after:bg-neutral-800">
              <div class="relative z-10 size-8 flex justify-center items-center">
                <span class="flex shrink-0 justify-center items-center size-8 border border-neutral-800 text-[#ff0] font-semibold text-xs uppercase rounded-full">
                  3
                </span>
              </div>
            </div>
            <!-- End Icon -->
  
            <!-- Right Content -->
            <div class="grow pt-0.5 pb-8 sm:pb-12 font-VietanamPro">
              <p class="text-sm md:text-base text-neutral-400">
                <span class="text-white">Choose Your Vehicle ~</span>
                Explore the fleet—select a car that suits your trip, from compact city cars to spacious SUVs. Compare pricing, features, and availability for your selected dates.
              </p>
            </div>
            <!-- End Right Content -->
          </div>
          <!-- End Item -->
  
          <!-- Item -->
          <div class="flex gap-x-5 ms-1">
            <!-- Icon -->
            <div class="relative last:after:hidden after:absolute after:top-8 after:bottom-0 after:start-4 after:w-px after:-translate-x-[0.5px] after:bg-neutral-800">
              <div class="relative z-10 size-8 flex justify-center items-center">
                <span class="flex shrink-0 justify-center items-center size-8 border border-neutral-800 text-[#ff0] font-semibold text-xs uppercase rounded-full">
                  4
                </span>
              </div>
            </div>
            <!-- End Icon -->
  
            <!-- Right Content -->
            <div class="grow pt-0.5 pb-8 sm:pb-12 font-VietanamPro">
              <p class="text-sm md:text-base text-neutral-400">
                <span class="text-white">Pay Online ~</span>
                Explore the fleet—select a car that suits your trip, from compact city cars to spacious SUVs. Compare pricing, features, and availability for your selected dates.
              </p>
            </div>
            <!-- End Right Content -->
          </div>
          <!-- End Item -->
  
          <a class="group inline-flex items-center gap-x-2 py-2 px-3 bg-[#ff0] font-medium text-xs text-neutral-800 rounded-full focus:outline-hidden" href="#">
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path><path class="opacity-0 group-hover:opacity-100 group-focus:opacity-100 group-hover:delay-100 transition" d="M14.05 2a9 9 0 0 1 8 7.94"></path><path class="opacity-0 group-hover:opacity-100 group-focus:opacity-100 transition" d="M14.05 6A5 5 0 0 1 18 10"></path></svg>
            Call Us +918761080440
          </a>
        </div>
        <!-- End Timeline -->
      </div>
      <!-- End Grid -->
    </div>
  </div>
  <!-- End Approach -->
  
<x-faq />
<x-featurebooking />

@include('website.partials.footer')


 
@endsection
@extends('user.layouts.main') 
@section('bodyID', 'userDashboard')
@section('content')

@php
$user = Sentinel::check(); 
@endphp

@include('user.partials.sidebar')
   <!-- Main Content -->
   
   <div class="flex-1 ">
    <div class="container mx-auto">
        <!-- Welcome Header -->
@if($kyc)
        @if($kyc->status == "verified")
        <div class="mb-8 mt-5">
            <h1 class="text-lg   lg:text-xl font-bold text-gray-800 mb-2 font-VietanamPro">
                <i class="fas fa-party-horn text-emerald-500 mr-2"></i>
                Hello {{$user->first_name}}, 
                <span >Welcome Back!</span>
            </h1>
        </div>  
        @elseif($kyc->status == "pending")
        <div class="bg-amber-100 border border-dashed border-amber-400 text-amber-700 rounded-lg p-4 font-VietanamPro" role="alert" tabindex="-1" aria-labelledby="hs-actions-label">
            <div class="flex">
              <div class="shrink-0">
                <i class="fa-solid fa-timer mr-1"></i>
              </div>
              <div class="ms-3">
                <h3 id="hs-actions-label" class=" font-semibold text-sm">
                  Verification Under Process 
                </h3>
                <div class="mt-2 text-xs text-amber-600">
                    
                  Your KYC Documents Are Under Review. Please Wait Till We Verify Your Documents!
                </div>
                <div class="mt-4">
                  <div class="flex gap-x-3">
                     
                    <a type="button" class="inline-flex items-center gap-x-2 text-[11px] font-semibold rounded-lg border border-transparent bg-amber-200 px-5 py-2 text-amber-600 hover:text-amber-800 focus:outline-hidden focus:text-amber-800 cursor-pointer  ">
                        <i class="fa-solid fa-timer mr-1"></i>  Pending  
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          @elseif($kyc->status == "denied")

          <div class="bg-rose-100 border border-dashed border-rose-400 text-rose-700 rounded-lg p-4 font-VietanamPro" role="alert" tabindex="-1" aria-labelledby="hs-actions-label">
            <div class="flex">
              <div class="shrink-0">
                <i class="fa-regular  fa-circle-exclamation"></i>
              </div>
              <div class="ms-3">
                <h3 id="hs-actions-label" class=" font-semibold text-sm">
                  Your Documents Have Been Rejected! 
                </h3>
                <div class="mt-2 text-xs text-rose-600">
                    
                 Please Re-Upload Proper  Driving License Image For Verification.
                </div>
                <div class="mt-4">
                  <div class="flex gap-x-3">
                     
                    <a href="{{route('user.docs')}}" class="inline-flex items-center gap-x-2 text-[11px] font-semibold rounded-lg border border-transparent bg-rose-200 px-5 py-2 text-rose-600 hover:text-rose-800 focus:outline-hidden focus:text-rose-800 cursor-pointer  ">
                        Re-Upload <i class="fa-light fa-arrow-right-long ml-1"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          @else

        <div class="bg-rose-100 border border-dashed border-rose-400 text-rose-700 rounded-lg p-4 font-VietanamPro" role="alert" tabindex="-1" aria-labelledby="hs-actions-label">
            <div class="flex">
              <div class="shrink-0">
                <i class="fa-regular  fa-circle-exclamation"></i>
              </div>
              <div class="ms-3">
                <h3 id="hs-actions-label" class=" font-semibold text-sm">
                  Please Verify Your KYC Documents 
                </h3>
                <div class="mt-2 text-xs text-rose-600">
                    
                  Upload Adhaar Card, Pan Card & Driving License Image For Verification.
                </div>
                <div class="mt-4">
                  <div class="flex gap-x-3">
                     
                    <a type="button" class="inline-flex items-center gap-x-2 text-[11px] font-semibold rounded-lg border border-transparent bg-rose-200 px-5 py-2 text-rose-600 hover:text-rose-800 focus:outline-hidden focus:text-rose-800 cursor-pointer  ">
                         Upload <i class="fa-light fa-arrow-right-long ml-1"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

@endif

@else 

<div class="bg-rose-100 border border-dashed border-rose-400 text-rose-700 rounded-lg p-4 font-VietanamPro" role="alert" tabindex="-1" aria-labelledby="hs-actions-label">
    <div class="flex">
      <div class="shrink-0">
        <i class="fa-regular  fa-circle-exclamation"></i>
      </div>
      <div class="ms-3">
        <h3 id="hs-actions-label" class=" font-semibold text-sm">
          Please Verify Your KYC Documents 
        </h3>
        <div class="mt-2 text-xs text-rose-600">
            
          Upload Adhaar Card, Pan Card & Driving License Image For Verification.
        </div>
        <div class="mt-4">
          <div class="flex gap-x-3">
             
            <a href="{{route('user.docs')}}" class="inline-flex items-center gap-x-2 text-[11px] font-semibold rounded-lg border border-transparent bg-rose-200 px-5 py-2 text-rose-600 hover:text-rose-800 focus:outline-hidden focus:text-rose-800 cursor-pointer  ">
                 Upload <i class="fa-light fa-arrow-right-long ml-1"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endif


<!-- Main Dashboard Grid -->
<div class="grid md:grid-cols-3 gap-6 mt-10">
    @if($booking)
        <!-- Upcoming Booking Card (Left Column) -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-3xl overflow-hidden transition duration-300 ease-in-out" style="box-shadow: 0px 3px 4px 0px rgba(0, 0, 0, 0.03);">
                <div class="flex flex-col md:flex-row">
                    <!-- Left Side - Car Image -->
                    <div class="md:w-2/5 p-4 bg-gray-50">
                        <div class="relative h-full">
                            <div class="absolute top-2 left-4 z-10">

                              @if($booking->booking_status == "live")
                              
                          <span class="bg-gradient-to-r from-emerald-400 to-emerald-500 text-white text-[10px] font-medium px-2.5 py-1.5 rounded-full shadow-md">
                                    <i class="fa-solid fa-wave-pulse mr-1 animate-pulse"></i>  Ongoing Booking
                                </span>
                              @else

                                <span class="bg-gradient-to-r from-purple-500 to-pink-500 text-white text-[10px] font-medium px-2.5 py-1.5 rounded-full shadow-md">
                                    <i class="fa-regular fa-stopwatch mr-1"></i>  Upcoming Booking
                                </span>

                                @endif


                            </div>
                            <img src="{{ Storage::url($booking->thumbnail) }}" 
                                 alt="{{ $booking->name }}" 
                                 class="w-full h-full object-contain rounded-2xl transform transition duration-300 hover:scale-105 hover:rotate-1 opacity-90 hover:opacity-100">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4 text-white rounded-b-2xl font-VietanamPro">
                                <h2 class="text-xl font-bold">{{ $booking->name }}</h2>
                                <p class="text-sm opacity-80">{{ $booking->model_year }} Model | {{ $booking->category }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side - Details -->
                    <div class="md:w-3/5 p-6 md:p-8 flex flex-col justify-between font-VietanamPro">
                        <!-- Booking Timeline -->
                        <ol class="relative border-l border-purple-100 ml-3 mb-6">
                            <li class="mb-6 ml-8">
                                <span class="absolute flex items-center justify-center w-8 h-8 bg-purple-100 rounded-full -left-4 ring-4 ring-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <div class="flex items-center mb-2">
                                    <h3 class="text-sm font-semibold text-gray-900 mr-2">Pickup</h3>
                                    <div class="text-xs px-2 py-1 font-medium bg-green-100 text-green-800 rounded-full">Confirmed</div>
                                </div>
                                <time class="block text-xs font-medium text-purple-600 mb-1">
                                    {{ \Carbon\Carbon::parse($booking->starttrip)->format('l, F j, Y • h:i A') }}
                                </time>
                                <p class="text-xs text-gray-600">{{ $booking->pickup_location }}</p>
                            </li>
                            <li class="ml-8">
                                <span class="absolute flex items-center justify-center w-8 h-8 bg-purple-100 rounded-full -left-4 ring-4 ring-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <div class="flex items-center mb-2">
                                    <h3 class="text-sm font-semibold text-gray-900">Return</h3>
                                </div>
                                <time class="block text-xs font-medium text-purple-600 mb-1">
                                    {{ \Carbon\Carbon::parse($booking->endtrip)->format('l, F j, Y • h:i A') }}
                                </time>
                                <p class="text-xs text-gray-600">{{ $booking->dropoff_location }}</p>
                            </li>
                        </ol>

                        <!-- Payment Details -->
                        <div class="pt-4 border-t border-gray-200 border-dashed font-VietanamPro">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-lg font-bold text-gray-800">
                                        <i class="fa-regular fa-indian-rupee-sign"></i> {{ $booking->amount }}
                                    </p>
                                    <p class="text-xs text-gray-600">Total Payment</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-500"> 
                                        {{ $booking->booking_pnr }}
                                    </span>
                                    
                                    @if($booking->payment_status === "paid")
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium border border-gray-200">
                                            <i class="fa-solid fa-check-circle mr-1 text-green-500"></i>
                                            Paid
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium border border-gray-200">
                                            <i class="fa-solid fa-circle-exclamation mr-1 text-red-500"></i>
                                            Due
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- No Bookings Card -->
        <div class="md:col-span-2 font-VietanamPro">
             <div class="relative overflow-hidden bg-white rounded-2xl shadow-lg">
      <!-- Top Decorative Border -->
      <div class="h-1 bg-gradient-to-r from-purple-600 via-pink-500 to-orange-500"></div>
      
      <div class="relative p-5 sm:p-6 md:p-8">
        <!-- Background Decorative Elements - Smaller for Mobile -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-b from-purple-50 to-transparent rounded-full opacity-30 -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-gradient-to-t from-amber-50 to-transparent rounded-full opacity-30 translate-y-1/2 -translate-x-1/2"></div>
        
        <div class="flex flex-col md:flex-row items-center gap-5 md:gap-6 relative z-10">
          <!-- Left Section: Illustration - Smaller on Mobile -->
          <div class="flex-shrink-0 w-full md:w-1/3 flex items-center justify-center">
            <div class="relative w-24 sm:w-28 md:w-32 h-24 sm:h-28 md:h-32">
              <!-- Decorative Circle Background -->
              <div class="absolute inset-0 bg-gradient-to-br from-purple-100 via-indigo-50 to-blue-100 rounded-full transform -rotate-6 scale-110"></div>
              <div class="absolute inset-0 flex items-center justify-center">
                <svg class="w-12 sm:w-14 md:w-16 h-12 sm:h-14 md:h-16 text-purple-600/80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17 17h.01"></path>
                  <path d="M7 7h.01"></path>
                  <rect x="2" y="3" width="20" height="18" rx="2"></rect>
                  <path d="M7 14h.01"></path>
                  <path d="M7 21v-2"></path>
                  <path d="M17 21v-2"></path>
                  <path d="M12 21v-3"></path>
                  <path d="M3 10h18"></path>
                  <path d="M3 14h18"></path>
                </svg>
              </div>
              
              <!-- Small Decorative Elements - Hidden on very small screens -->
              <div class="hidden sm:block absolute top-2 right-2 w-3 h-3 bg-orange-400 rounded-full opacity-40"></div>
              <div class="hidden sm:block absolute bottom-4 left-1 w-2 h-2 bg-purple-500 rounded-full opacity-40"></div>
              <div class="hidden sm:block absolute bottom-1 right-5 w-2.5 h-2.5 bg-sky-500 rounded-full opacity-40"></div>
            </div>
          </div>
          
          <!-- Right Section: Content - Optimized Text Sizes -->
          <div class="flex-1 flex flex-col items-center md:items-start text-center md:text-left">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-purple-50 rounded-full text-purple-700 text-xs font-medium mb-3">
              <i class="fa-solid fa-bell-exclamation text-xs"></i>
              <span>Booking Status</span>
            </div>
            
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 mb-2">Plan Your Next Journey</h2>
            <p class="text-xs sm:text-sm text-gray-600 max-w-sm mb-5">
              You don't have any upcoming trips scheduled. Discover our premium fleet and book your next adventure.
            </p>
            
            <!-- Action Cards - More Compact for Mobile -->
            <div class="grid grid-cols-1 gap-3 w-full">
              <!-- Driver Card -->
              <a href="{{route('rentwithdriver')}}" class="group">
                <div class="p-3 sm:p-4 bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 flex items-center gap-3 hover:border-purple-200">
                  <div class="h-8 w-8 sm:h-10 sm:w-10 rounded-lg flex items-center justify-center bg-gradient-to-br from-purple-500 to-indigo-600 text-white">
                    <i class="fa-solid fa-user-tie text-xs sm:text-sm"></i>
                  </div>
                  <div class="flex-1">
                    <h3 class="font-semibold text-sm sm:text-base text-gray-800 group-hover:text-purple-700 transition-colors">Rent With Driver</h3>
                    <p class="text-xs text-gray-500">Professional chauffeurs</p>
                  </div>
                  <i class="fa-solid fa-chevron-right text-xs text-gray-400 group-hover:text-purple-500 transition-colors"></i>
                </div>
              </a>
              
              <!-- Traveller Card -->
              <a href="{{route('tempotraveller')}}" class="group">
                <div class="p-3 sm:p-4 bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 flex items-center gap-3 hover:border-orange-200">
                  <div class="h-8 w-8 sm:h-10 sm:w-10 rounded-lg flex items-center justify-center bg-gradient-to-br from-orange-500 to-amber-500 text-white">
                    <i class="fa-solid fa-van-shuttle text-xs sm:text-sm"></i>
                  </div>
                  <div class="flex-1">
                    <h3 class="font-semibold text-sm sm:text-base text-gray-800 group-hover:text-orange-600 transition-colors">Tempo Traveller</h3>
                    <p class="text-xs text-gray-500">Perfect for group travel</p>
                  </div>
                  <i class="fa-solid fa-chevron-right text-xs text-gray-400 group-hover:text-orange-500 transition-colors"></i>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Bottom Decorative Pattern -->
      <div class="h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
    </div>
  
  
  <!-- View Size Indicator (hidden in production) -->
  <div class="fixed bottom-4 right-4 px-2 py-1 bg-gray-800 text-white text-xs rounded-md opacity-70">
    <span class="sm:hidden">xs</span>
    <span class="hidden sm:inline md:hidden">sm</span>
    <span class="hidden md:inline lg:hidden">md</span>
    <span class="hidden lg:inline xl:hidden">lg</span>
    <span class="hidden xl:inline">xl</span>
  </div>
        </div>
    @endif

    <!-- Quick Actions and Stats (Right Column) -->
    <div class="max-w-sm w-full bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
  
        <div class="bg-gradient-to-r from-rose-500 to-orange-400 p-6 relative overflow-hidden">
      <!-- Background Decoration Circle -->
      <div class="absolute -bottom-8 -right-8 w-36 h-36 rounded-full bg-white/10"></div>
      
      <!-- Icon -->
      {{-- <div class="text-3xl text-white mb-3 relative z-10">
      
      </div>
       --}}
      <!-- Title and Subtitle -->
      <h3 class="text-xl font-bold text-white mb-1 relative z-10 font-Funnel"> <i class="fa-light fa-calendar-heart mr-1"></i> Quick Booking</h3>
      <p class="text-sm text-white/90 mb-4 relative z-10">Reserve a new car in minutes</p>
      
      <!-- Contact Information -->
      <div class="flex flex-col md:flex-row  gap-1.5 relative z-10">
        <a href="mailto:info@goridez.com" class="flex items-center gap-2 text-white text-sm hover:text-white/80 transition-colors">
          <i class="fa-regular fa-envelope"></i>
          <span>info@goridez.com</span>
        </a>
        <a href="tel:+918761080440" class="flex items-center gap-2 text-white text-sm hover:text-white/80 transition-colors">
          <i class="fa-regular fa-phone"></i>
          <span>+91 8761080440</span>
        </a>
      </div>
    </div>
    
    <!-- Statistics Section -->
    <div class="p-6">
      <!-- Total Bookings Stat -->
      <div class="flex items-center justify-between py-3 border-b border-gray-100 font-VietanamPro">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center text-orange-500">
            <i class="fa-solid fa-bookmark"></i>
          </div>
          <span class="text-gray-700 font-medium text-sm">Total Bookings</span>
        </div>
        <span class="font-bold text-gray-800">{{$totalBookings}}</span>
      </div>
      
      <!-- Total Spent Stat -->
      <div class="flex items-center justify-between py-3">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center text-purple-600">
            <i class="fa-solid fa-wallet"></i>
          </div>
          <span class="text-gray-700 font-medium text-sm">Total Spent</span>
        </div>
        <span class="font-bold text-gray-800">₹ {{$totalAmount}}</span>
      </div>
      
      <!-- Book Now Button -->
      <a href="{{route('index')}}" class="w-full mt-4 py-3 px-4 bg-gradient-to-r from-rose-500 to-orange-400 text-white font-semibold rounded-lg flex items-center justify-center gap-2 hover:opacity-90 hover:-translate-y-0.5 transition-all duration-300">
        <i class="fa-solid fa-plus-circle"></i>
        <span>Book Now</span>
      </a>
    </div>
</div>

 
    
</div>
</div>



@endsection
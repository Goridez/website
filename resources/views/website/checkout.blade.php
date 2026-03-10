@php 
$user = Sentinel::check();
@endphp

@extends('website.layouts.main') 
@section('bodyID', 'checkout')
@section('websitecontent') 

@include('website.partials.nav')
<div class="container mx-auto py-8 sm:py-12 px-2 sm:px-4 max-w-4xl hidden" id="paymentSuccessContainer">
    <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-12 max-w-6xl w-full mx-0 lg:mx-4">
        <div class="flex flex-col items-center space-y-6 sm:space-y-8">
            <!-- Animated Checkmark Container -->
            <div class="mb-6 sm:mb-8">
                <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center mx-auto">
                    <i class="fa-regular fa-badge-check text-4xl text-green-500"></i>
                </div>
            </div>

            <!-- Success Content -->
            <div class="text-center space-y-4 max-w-3xl mx-auto">
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 font-Poppins">Payment Successful</h2>
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed font-VietanamPro">
                    Thank you for your Booking! We've received your payment of 
                    <span class="font-semibold text-gray-900" id="paymentTotal">00.00</span> 
                    and a confirmation email is on its way to your verified email
                    <span class="text-purple-500" id="userEmail"></span>   </p>

                <!-- Transaction Details Grid -->
                <div class="bg-gray-50 rounded-xl p-4 sm:p-6 space-y-6 text-left">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 text-xs sm:text-sm font-VietanamPro">
                        <div class="space-y-2">
                            <dt class="text-gray-500 font-medium">Booking PNR</dt>
                            <dd class="text-gray-900 font-semibold" id="bookingPNR">-</dd>
                        </div>
                        <div class="space-y-2">
                            <dt class="text-gray-500 font-medium">Booking Date & Time</dt>
                            <dd class="text-gray-900 font-semibold" id="bookingDateTime">-</dd>
                        </div>
                        <div class="space-y-2">
                            <dt class="text-gray-500 font-medium">Order ID</dt>
                            <dd class="text-gray-900 font-semibold" id="orderID">-</dd>
                        </div>
                        <div class="space-y-2">
                            <dt class="text-gray-500 font-medium">Payment Gateway</dt>
                            <dd class="text-gray-900 font-semibold">Razorpay</dd>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6 sm:pt-8 mb-4 sm:mb-6 font-VietanamPro">
                    <button class="px-6 sm:px-8 py-3 sm:py-4 bg-green-600 text-white rounded-xl font-semibold text-xs sm:text-sm flex-1" id="redirecTing">
                        Redirecting In <span id="countdown">10</span>s ...
                    </button>
                    <button class="px-6 sm:px-8 py-3 sm:py-4 border-2 border-gray-300 hover:border-gray-400 text-gray-700 rounded-xl font-semibold text-xs sm:text-sm flex-1">
                        <i class="far fa-user-headset mr-1 fa-lg"></i> Contact Us
                    </button>
                </div>

                <!-- Additional Information -->
                <div class="pt-6 sm:pt-8 border-t border-dashed border-gray-200 w-full text-center font-VietanamPro text-xs sm:text-sm">
                    <div class="space-y-4">
                        <p class="text-gray-500">
                            Need assistance? Our support team is here to help:
                            <a href="mailto:support@example.com" class="text-blue-600 hover:underline">support@goridez.com</a>
                        </p>
                        <div class="flex items-center justify-center space-x-3">
                            <i class="fa-solid fa-shield-check text-green-500 fa-lg"></i>
                            <span class="text-xs sm:text-sm text-gray-500">256-bit SSL Secure Connection</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container mx-auto py-12 px-4 max-w-6xl block" id="checkOutContainer">
    <h1 class="text-xl md:text-3xl font-bold text-gray-900 mb-2 font-Poppins"> Complete Your Booking</h1>
    <p class="text-gray-500 mb-10 font-Poppins text-xs ">Just a few more steps to secure your premium vehicle.</p>
 
    <div class="flex flex-col lg:flex-row gap-10">
        <!-- Left Column - Car Details -->
        <div class="w-full lg:w-1/2 bg-white rounded-2xl border border-gray-100  overflow-hidden">
            <div class="p-4 md:p-6 lg:p-8">
                {{-- <h2 class="text-xl font-bold text-gray-900 mb-6 VietanamPro">Your Selected Vehicle</h2> --}}
                
                <!-- Car Image -->
                <div class="relative h-72 mb-8 rounded-xl overflow-hidden bg-gray-50">
                    <img src="{{Storage::url($selectedCar["thumbnail"])}}" alt="Selected Car" class="object-contain w-full h-full mix-blend-multiply"/>
                    
                </div>
                
                <!-- Car Details -->
                <div class="mb-8">
                    <div class="flex justify-between items-start font-VietanamPro ">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">{{$selectedCar["car_name"]}}</h3>
                            <p class="text-gray-500 text-xs md:text-sm mb-3">{{ucfirst($selectedCar["category"])}} • {{ ucfirst($selectedCar["transmission"])}} • {{$selectedCar["seats"]}} Seats</p>
                        </div>
                        {{-- <div class="text-right">
                            <p class="text-sm text-gray-500">Daily Rate</p>
                            <p class="text-xl font-bold text-purple-600"><i class="fa-regular fa-indian-rupee-sign"></i>135</p>
                        </div> --}}
                    </div>
                    <div class="grid grid-cols-3 gap-4 text-sm mt-4">
                        <div class="flex flex-col items-center p-3 bg-gray-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 md:h-6 w-5 md:w-6 text-purple-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <span class="font-medium text-xs md:text-sm font-VietanamPro">{{ ucfirst($selectedCar["fuel_type"])}}</span>
                        </div>
                        <div class="flex flex-col items-center p-3 bg-gray-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 md:h-6 w-5 md:w-6 text-purple-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                            </svg>
                            <span class="font-medium text-xs md:text-sm font-VietanamPro">{{ ucfirst($selectedCar["transmission"])}}</span>
                        </div>
                        <div class="flex flex-col items-center p-3 bg-gray-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 md:h-6 w-5 md:w-6 text-purple-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            <span class="font-medium text-xs md:text-sm font-VietanamPro">Comfortable</span>
                        </div>
                    </div>
                </div>
                
                <!-- Timeline -->
                <div class="mb-8">
                    <h3 class="text-sm md:text-md font-semibold text-gray-900 mb-5 font-VietanamPro">Rental Schedule</h3>
                    <ol class="relative border-l border-purple-100 ml-3">
                        <li class="mb-8 ml-8">
                            <span class="absolute flex items-center justify-center w-8 h-8 bg-purple-100 rounded-full -left-4 ring-4 ring-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <div class="flex items-center mb-1">
                                <h3 class="text-sm md:text-md  font-VietanamPro font-semibold text-gray-900">Pickup</h3>
                                {{-- <div class="ml-2 px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Confirmed</div> --}}
                            </div>
                            <time class="block text-xs md:text-sm font-medium text-purple-600 mb-1">{{\Carbon\Carbon::parse($selectedCar["start_trip"])->format('l, F j, Y • h:i A')}}</time>
                            <p class="text-xs md:text-sm font-VietanamPro text-gray-600" id="pickupText">Select Pickup Location</p>
                        </li>
                        <li class="ml-8">
                            <span class="absolute flex items-center justify-center w-8 h-8 bg-purple-100 rounded-full -left-4 ring-4 ring-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <div class="flex items-center mb-1">
                                <h3 class="text-sm md:text-md  font-VietanamPro font-semibold text-gray-900">Return</h3>
                            </div>
                            <time class="block text-xs md:text-sm font-medium text-purple-600 mb-1">{{\Carbon\Carbon::parse($selectedCar["end_trip"])->format('l, F j, Y • h:i A')}}</time>
                            <p class="text-xs md:text-sm font-VietanamPro text-gray-600" id="dropoffText">Select Dropoff Location</p>
                        </li>
                    </ol>
                </div>
                
                <!-- Coupon -->
                <div class="font-VietenamPro">
                    <h3 class="text-sm md:text-lg font-semibold text-gray-900 mb-3">Special Offers</h3>
                    <div class="px-2 py-3 md:py-4 md:px-4 border border-dashed border-purple-200 rounded-xl bg-purple-50">
                        <div class="flex items-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 text-purple-600 mr-1.5 mdLmr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span class="font-medium text-purple-900 text-xs md:text-sm  ">Apply Discount Code</span>
                        </div>
                        <div class="flex">
                            
                            <input id="coupon_code" type="text" style="text-transform: uppercase" class="px-4 sm:text-xs md:text-md  font-VietanamPro py-3 border border-purple-200 bg-white rounded-l-lg w-full focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Enter Promo Code">
                            <button id="applyCouponBtn" class="text-xs md:text-md bg-gradient-to-r from-purple-600 to-indigo-500 hover:from-purple-700 hover:to-indigo-600 cursor-pointer text-white px-6 py-3 rounded-r-lg font-medium transition duration-200">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Checkout Form -->
        <div class="w-full lg:w-1/2 bg-white rounded-2xl border border-gray-100  overflow-hidden">
            <div class="p-4 md:p-6 lg:p-8">
                
                <!-- Location Selection -->
                <div class="mb-8 ">
                    <h3 class="text-sm md:text-md font-semibold text-gray-900 mb-4 font-VietanamPro">Pickup & Return Locations</h3>

              <form id="checkoutForm" data-parsley-errors-messages-disabled class="mt-5 font-VietanamPro"> 
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2"><i class="fa-solid  fa-map-pin mr-1"></i> Pickup Location</label>
                            <div class="relative">
                                <select required name="pickupSelect" id="pickupSelect" data-hs-select='{
                                    "hasSearch": true,
                                     "searchClasses": "block w-full sm:text-xs border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                                       "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
                                    "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-xs items-center\">Select Pickup Location</span>",
                                    "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
                                    "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                                    "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                                    "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                                    "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                                    "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                                  }' class="hidden">
                                  <option value=""></option>
                                  @if(count($pickdropOptions) > 0)
        @foreach($pickdropOptions as $pickup)
    @if(!in_array($pickup->name, ['Airport', 'Railway Station']))
        <option value="{{ $pickup->id }}" 
                data-charge="0"
                data-type="regular">
            {{ $pickup->name }}
        </option>
    @endif
@endforeach
    @endif  
                                  </select> 
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2"><i class="fa-solid  fa-map-pin mr-1"></i> Return Location</label>
                            <div class="relative">
                                <select required name="dropoffSelect" id="dropoffSelect"  data-hs-select='{
                                    "hasSearch": true,
                                     "searchClasses": "block w-full sm:text-xs border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                                       "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
                                    "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-xs items-center\">Select Return Location</span>",
                                    "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
                                    "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                                    "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                                    "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                                    "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                                    "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                                  }' class="hidden">
                                   
                                    <option value=""></option>
                                   @if(count($pickdropOptions) > 0)
  @foreach($pickdropOptions as $dropoff)
    @if(!in_array($dropoff->name, ['Airport', 'Railway Station']))
        <option value="{{ $dropoff->id }}" 
                data-charge="0"
                data-type="regular">
            {{ $dropoff->name }}
        </option>
    @endif
@endforeach
@endif
                                  </select> 
                            </div>
                        </div>



                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2"><i class="fa-solid  fa-map-pin mr-1"></i> Destination</label>
                            <div class="relative">
                                <select required id="destinationSelect" name="destinationSelect"  data-hs-select='{
                                    "hasSearch": true,
                                     "searchClasses": "block w-full sm:text-xs border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                                       "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
                                    "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-xs items-center\">Select Destination</span>",
                                    "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
                                    "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                                    "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                                    "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                                    "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                                    "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                                  }' class="hidden">
                                  <option value=""></option> 
                                   @if(count($destinationOptions) > 0)
                                   @foreach($destinationOptions as $destination)
                                   <option value="{{ $destination->id }}">{{ $destination->name }}</option>  
                                   @endforeach 
                                   @endif 
                                  </select> 
                            </div>
                        </div>
                        <span id="extrainput" class="mt-8  block"></span>

                        @if(is_null($user->phone) && empty($user->phone)) 
                         <div class="mb-6">
              <label class="text-gray-800 text-xs md:text-sm block mb-2 font-semibold font-VietanamPro">Phone Number</label>
              <div class="relative">
                <div class="flex">
                  <!-- Country Dropdown -->
                  <select name="phonecode" data-hs-select='{
  "hasSearch": true,
  "searchLimit": 5,
  "searchPlaceholder": "Search",
  "searchClasses": "block w-full text-sm border-1 border-gray-400 rounded-lg focus:border-gray-100 focus:ring-0 before:absolute before:inset-0 before:z-[1] py-2 px-3",
  "searchWrapperClasses": "bg-white p-2 -mx-1 sticky top-0",
  "placeholder": "Code",
  "toggleTag": "<button class=\" rounded-l-xl rounded-r-none  border-r-0  \" type=\"button\" aria-expanded=\"false\"><span class=\"me-2\" data-icon></span><span class=\"text-gray-800  \" data-title></span></button>",
  "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-2 focus:ring-blue-500",
  "dropdownClasses": "mt-2 shadow-lg max-h-72 pb-1 px-1 space-y-0.5 z-20 w-64 bg-white border-none border-gray-50 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300",
  "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100",
  "optionTemplate": "<div><div class=\"flex items-center\"><div class=\"me-2\" data-icon></div><div class=\"text-gray-800\" data-title></div></div></div>",
  "extraMarkup": "<div class=\"absolute top-1/2 end-3    -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
}
'
                  class="hidden ">
                    <option value="">Choose</option>
                    <option value="44">+44</option>
                    <option value="1">+1</option>
                    <option value="213">+213</option>
                    <option value="376">+376</option>
                    <option value="244">+244</option>
                    <option value="1264">+1264</option>
                    <option value="1268">+1268</option>
                    <option value="54">+54</option>
                    <option value="374">+374</option>
                    <option value="297">+297</option>
                    <option value="61">+61</option>
                    <option value="43">+43</option>
                    <option value="994">+994</option>
                    <option value="973">+973</option>
                    <option value="880">+880</option>
                    <option value="375">+375</option>
                    <option value="32">+32</option>
                    <option value="501">+501</option>
                    <option value="229">+229</option>
                    <option value="1441">+1441</option>
                    <option value="975">+975</option>
                    <option value="591">+591</option>
                    <option value="387">+387</option>
                    <option value="267">+267</option>
                    <option value="55">+55</option>
                    <option value="673">+673</option>
                    <option value="359">+359</option>
                    <option value="226">+226</option>
                    <option value="95">+95</option>
                    <option value="257">+257</option>
                    <option value="855">+855</option>
                    <option value="237">+237</option>
                    <option value="1">+1</option>
                    <option value="238">+238</option>
                    <option value="1345">+1345</option>
                    <option value="236">+236</option>
                    <option value="56">+56</option>
                    <option value="86">+86</option>
                    <option value="57">+57</option>
                    <option value="269">+269</option>
                    <option value="242">+242</option>
                    <option value="243">+243</option>
                    <option value="682">+682</option>
                    <option value="506">+506</option>
                    <option value="385">+385</option>
                    <option value="53">+53</option>
                    <option value="357">+357</option>
                    <option value="420">+420</option>
                    <option value="45">+45</option>
                    <option value="253">+253</option>
                    <option value="1767">+1767</option>
                    <option value="1809">+1809</option>
                    <option value="593">+593</option>
                    <option value="20">+20</option>
                    <option value="503">+503</option>
                    <option value="240">+240</option>
                    <option value="291">+291</option>
                    <option value="372">+372</option>
                    <option value="251">+251</option>
                    <option value="500">+500</option>
                    <option value="298">+298</option>
                    <option value="679">+679</option>
                    <option value="358">+358</option>
                    <option value="33">+33</option>
                    <option value="594">+594</option>
                    <option value="689">+689</option>
                    <option value="241">+241</option>
                    <option value="220">+220</option>
                    <option value="995">+995</option>
                    <option value="49">+49</option>
                    <option value="233">+233</option>
                    <option value="350">+350</option>
                    <option value="30">+30</option>
                    <option value="299">+299</option>
                    <option value="1473">+1473</option>
                    <option value="502">+502</option>
                    <option value="224">+224</option>
                    <option value="245">+245</option>
                    <option value="592">+592</option>
                    <option value="509">+509</option>
                    <option value="504">+504</option>
                    <option value="852">+852</option>
                    <option value="36">+36</option>
                    <option value="354">+354</option>
                    <option value="91" selected>+91</option>
                    <option value="62">+62</option>
                    <option value="98">+98</option>
                    <option value="964">+964</option>
                    <option value="353">+353</option>
                    <option value="972">+972</option>
                    <option value="39">+39</option>
                    <option value="1876">+1876</option>
                    <option value="81">+81</option>
                    <option value="962">+962</option>
                    <option value="7">+7</option>
                    <option value="254">+254</option>
                    <option value="686">+686</option>
                    <option value="850">+850</option>
                    <option value="82">+82</option>
                    <option value="965">+965</option>
                    <option value="996">+996</option>
                    <option value="856">+856</option>
                    <option value="371">+371</option>
                    <option value="961">+961</option>
                    <option value="266">+266</option>
                    <option value="231">+231</option>
                    <option value="218">+218</option>
                    <option value="423">+423</option>
                    <option value="370">+370</option>
                    <option value="352">+352</option>
                    <option value="853">+853</option>
                    <option value="389">+389</option>
                    <option value="261">+261</option>
                    <option value="265">+265</option>
                    <option value="60">+60</option>
                    <option value="960">+960</option>
                    <option value="223">+223</option>
                    <option value="356">+356</option>
                    <option value="692">+692</option>
                    <option value="222">+222</option>
                    <option value="230">+230</option>
                    <option value="52">+52</option>
                    <option value="691">+691</option>
                    <option value="373">+373</option>
                    <option value="377">+377</option>
                    <option value="976">+976</option>
                    <option value="382">+382</option>
                    <option value="212">+212</option>
                    <option value="258">+258</option>
                    <option value="95">+95</option>
                    <option value="264">+264</option>
                    <option value="674">+674</option>
                    <option value="977">+977</option>
                    <option value="31">+31</option>
                    <option value="64">+64</option>
                    <option value="505">+505</option>
                    <option value="227">+227</option>
                    <option value="234">+234</option>
                    <option value="683">+683</option>
                    <option value="47">+47</option>
                    <option value="968">+968</option>
                    <option value="92">+92</option>
                    <option value="680">+680</option>
                    <option value="507">+507</option>
                    <option value="675">+675</option>
                    <option value="595">+595</option>
                    <option value="51">+51</option>
                    <option value="63">+63</option>
                    <option value="48">+48</option>
                    <option value="351">+351</option>
                    <option value="974">+974</option>
                    <option value="40">+40</option>
                    <option value="7">+7</option>
                    <option value="250">+250</option>
                    <option value="966">+966</option>
                    <option value="221">+221</option>
                    <option value="381">+381</option>
                    <option value="248">+248</option>
                    <option value="65">+65</option>
                    <option value="421">+421</option>
                    <option value="386">+386</option>
                    <option value="677">+677</option>
                    <option value="27">+27</option>
                    <option value="94">+94</option>
                    <option value="249">+249</option>
                    <option value="597">+597</option>
                    <option value="46">+46</option>
                    <option value="41">+41</option>
                    <option value="963">+963</option>
                    <option value="886">+886</option>
                    <option value="255">+255</option>
                    <option value="66">+66</option>
                    <option value="228">+228</option>
                    <option value="216">+216</option>
                    <option value="90">+90</option>
                    <option value="993">+993</option>
                    <option value="256">+256</option>
                    <option value="380">+380</option>
                    <option value="971">+971</option>
                    <option value="598">+598</option>
                    <option value="998">+998</option>
                    <option value="58">+58</option>
                    <option value="84">+84</option>
                    <option value="967">+967</option>
                    <option value="260">+260</option>
                    <option value="263">+263</option>
                    
                  </select>
                  <!-- Phone Input -->
                  <div class="relative flex items-center w-full">
                  <input    name="phone" type="number" class="py-3 pl-4 pr-9 pe-11 block w-full border-gray-200 border shadow-sm rounded-tr-xl rounded-br-xl text-sm   focus:border-gray-600 focus:ring-0 disabled:opacity-50 disabled:pointer-events-none  "  placeholder="Phone number" required data-parsley-pattern="^\d{10}$"
                  data-parsley-trigger="input">
                  <i class="fa-light fa-phone-rotary w-[18px] h-[18px] absolute right-3"></i> 
                </div>
              </div>
              </div>
            </div>
@endif







                    </div>
                </div>

                <!-- Additional Options -->
                {{-- <div class="mb-8 font-VietanamPro mt-8 md:mt-0">
                    <h3 class="text-sm md:text-md font-semibold text-gray-900 mb-4"><i class="fa-duotone  fa-plane-up fa-rotate-by mr-1" style="--fa-rotate-angle: 45deg;"></i> Airport Pick/Drop Facility</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-4 border border-gray-100 rounded-lg hover:bg-gray-50 cursor-pointer transition duration-150 text-sm">
                            <div class="flex items-center">
                                <input id="airport-pick" name="airportpick" value="pick" type="checkbox" class="h-5 w-5 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                                <div class="ml-3">
                                    <label for="premium-insurance" class="font-medium text-xs md:text-sm text-gray-900">To Airport </label>
                                    <p class="text-[10px] md:text-xs text-gray-500 mt-0.5">Full coverage with zero deductible</p>
                                </div>
                            </div>
                            <span class="font-medium text-gray-900 whitespace-nowrap text-xs md:text-sm"><i class="fa-regular fa-indian-rupee-sign"></i> 600</span>
                        </div>
                        <div class="flex items-center justify-between p-4 border border-gray-100 rounded-lg hover:bg-gray-50 cursor-pointer transition duration-150 text-sm">
                            <div class="flex items-center">
                                <input id="airport-drop" value="drop" name="airportdrop" type="checkbox" class="h-5 w-5 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                                <div class="ml-3">
                                    <label for="additional-driver" class="font-medium text-xs md:text-sm text-gray-900">From Airport</label>
                                    <p class="text-[10px] md:text-xs text-gray-500 mt-0.5">Add   authorized driver</p>
                                </div>
                            </div>
                            <span class="font-medium whitespace-nowrap text-xs md:text-sm text-gray-900"><i class="fa-regular fa-indian-rupee-sign"></i> 600</span>
                        </div>
                    </div>
                </div>
                 --}}
              <!-- Payment Summary -->
<div class="mb-6 sm:mb-8 font-VietanamPro w-full max-w-3xl mx-auto">
    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4">Payment Summary</h3>
    <div class="p-4 sm:p-5 bg-gray-50 rounded-xl text-xs sm:text-sm">
        <div class="flex justify-between py-2 border-b border-gray-100">
            <span class="text-gray-600">Base Rate <span class="hidden md:inline-block">({{$selectedCar['tripDuration']}})</span></span>
            <span class="font-medium text-gray-900"><i class="fa-regular fa-indian-rupee-sign"></i> {{number_format(round($selectedCar["price"],2),2)}}</span>
        </div> 

        <div class=" justify-between py-2 border-b border-gray-100 hidden" id="pickPriceBar">
            <span class="text-gray-600">Airport Pick</span>
            <span class="font-medium text-gray-900"><i class="fa-regular fa-indian-rupee-sign"></i> 600.00</span>
        </div>

        <div class=" justify-between py-2 border-b border-gray-100 hidden" id="dropPriceBar">
            <span class="text-gray-600">Airport Drop</span>
            <span class="font-medium text-gray-900"><i class="fa-regular fa-indian-rupee-sign"></i> 600.00</span>
        </div>

        <div class="flex justify-between py-2 border-b border-gray-100">
            <span class="text-gray-600">Taxes & Fees (18%)</span>
            <span class="font-medium text-gray-900"><i class="fa-regular fa-indian-rupee-sign"></i> {{number_format(round($selectedCar["taxes"],2),2)}}</span>
        </div>

      @if(session()->has('selected_car'))
      @php
      $data = session('selected_car');
      @endphp

      @if(isset($data['coupon']))
          <div class="flex justify-between py-2">
            <span class=" text-green-500"><i class="fa-regular fa-badge-percent"></i> Coupon Applied</span>
            <span class="font-medium  text-green-500" id="discount_amount">- <i class="fa-regular fa-indian-rupee-sign"></i> {{$data['coupon']['discount_amount']}}</span>
          </div>
          @else
          <div class="coupon_summary justify-between py-2 hidden">
            <span class=" text-green-500"><i class="fa-regular fa-badge-percent"></i> Coupon Applied</span>
            <span class="font-medium  text-green-500" id="discount_amount"></span>
          </div>
           
    @endif
    @endif


        <div class="mt-4 pt-4 border-t border-gray-200 border-dashed">
            <div class="flex justify-between items-center">
                <span class="font-bold text-gray-900">Total</span>
                <span class="font-bold text-lg sm:text-xl text-black-600"><i class="fa-regular fa-indian-rupee-sign"></i>
                    @if(isset($data['coupon']))
                        <input type="hidden"  value="{{round($data["discounted_total"],2)}}" id="totalInp" /> 
                     @else
                         <input type="hidden"  value="{{round($selectedCar["total"],2)}}" id="totalInp" />
                     @endif

                     @if(isset($data['coupon'])) 
                    <span id="total">{{number_format(round($data["discounted_total"],2),2)}}</span>
                    @else
                      <span id="total">{{number_format(round($selectedCar["total"],2),2)}}</span>
                     @endif
                
                </span>
            </div>
        </div>
    </div>
</div>
<!-- Payment Method - Razorpay Only -->
<div class="mb-8 font-VietanamPro w-full max-w-3xl mx-auto">
    <h3 class="text-md md:text-lg font-semibold text-gray-900 mb-4">Payment Method</h3>
    <div class="p-3 md:p-5 border border-gray-100 rounded-xl bg-gray-50 flex items-center">
        <input id="razorpay" name="payment" type="radio" checked class="h-5 w-5 text-rose-600 focus:ring-rose-500 border-gray-300">
        <label for="razorpay" class="ml-3 flex items-center justify-between w-full">
            <div>
                <span class="font-medium text-sm md:text-lg font_funnel text-gray-900">Razorpay</span>
                <p class="text-[10px] md:text-sm font-VietanamPro text-gray-600 mt-0.5">Fast & Secure Payments</p>
            </div>
            <div class="flex space-x-1.5">
                <div class="lg:w-10 lg:h-6 w-5 h-3  bg-blue-500 rounded-md"></div>
                <div class="lg:w-10 lg:h-6 w-5 h-3  bg-red-500 rounded-md"></div>
                <div class="lg:w-10 lg:h-6 w-5 h-3  bg-yellow-500 rounded-md"></div>
            </div>
        </label>
    </div>
</div>
           
                
                <!-- Proceed to Booking Button -->
                <div>

                 @if($paymentOption->payment_type == 'partial')
    <div class="my-4 font-VietanamPro bg-green-100 border border-green-500 border-dashed text-xs text-green-800 rounded-lg p-4 dark:bg-green-800/10 dark:border-green-900 dark:text-green-500" role="alert" tabindex="-1" aria-labelledby="hs-soft-color-success-label">
        <span id="hs-soft-color-success-label" class="font-bold">Advance Booking:</span> 
        Pay ₹2000 for totals over ₹2000, or ₹1000 for totals below ₹2000. Remaining balance due later.
    </div>
@else
    <div class="my-4 font-VietanamPro bg-blue-100 border border-blue-500 border-dashed text-xs text-blue-800 rounded-lg p-4 dark:bg-blue-800/10 dark:border-blue-900 dark:text-blue-500" role="alert" tabindex="-1">
        <span class="font-bold">Full Payment:</span> 
        Complete payment of total amount required to confirm booking.
    </div>
@endif

<div class="flex items-start my-4">
  <div class="flex items-center h-5">
   <input type="checkbox" required 
          value="1" 
          class="w-4 h-4 text-rose-600 bg-gray-100 border-gray-300 rounded focus:ring-rose-500 focus:ring-2 
                 checked:bg-rose-600 checked:border-rose-600 
                 focus:checked:bg-rose-600 
                 indeterminate:bg-gray-300
                 accent-rose-600">
  </div>
  <label class="ml-2 text-sm font-VietanamPro text-gray-900">
    I agree to the 
    <a href="{{route('terms')}}" class="text-rose-600 hover:underline">Terms and Conditions</a> 
    and 
    <a href="{{route('privacy')}}" class="text-rose-600 hover:underline">Privacy Policy</a>.
  </label>
</div>
 </form>

                    <button id="makePayment" form="checkoutForm" class="w-full bg-gradient-to-br from-rose-500 to-rose-600  text-white font-bold py-4 px-6 rounded-lg transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1 cursor-pointer font-VietanamPro">
                         Proceed to Booking
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>




<style>
    /* Custom styles */
    .timeline-dot {
        box-shadow: 0 0 0 4px white;
    } 
   
    /* Enhanced gradient for buttons */
    .custom-gradient {
        background-image: linear-gradient(135deg, #9333ea, #6366f1);
    }
</style> 
<script src="https://checkout.razorpay.com/v1/checkout.js"></script> 
@include('website.partials.footer')
 
@endsection

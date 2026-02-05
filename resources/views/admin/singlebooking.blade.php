@extends('admin.layouts.main')
@section('title', 'Dashboard | Booking Details')
@section('content')
<div class="container px-4 py-6 mx-auto">
    @if(!empty($bookingDetails))
    <!-- Hero Banner -->
    <div class="relative overflow-hidden  bg-[url('https://preline.co/assets/svg/examples/abstract-1.svg')] bg-blue-600 bg-no-repeat bg-cover bg-bottom rounded-xl shadow-lg mb-8">
         
        <div class="px-8 py-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div class="mb-4 md:mb-0">
                    <div class="flex items-center space-x-3">
                        <h1 class="text-3xl font-bold text-white">Booking #{{ $bookingDetails->booking_pnr }}</h1>
                      
                      
                        @if($bookingDetails->status == 'cancelled')
                        <span class="px-3 py-1 text-xs font-medium text-red-800 bg-white bg-opacity-90 rounded-full">Cancelled</span>
                        @elseif($bookingDetails->status == 'confirmed')
                        <span class="px-3 py-1 text-xs font-medium text-green-800 bg-white bg-opacity-90 rounded-full">Confirmed</span>
                        @else
                        <span class="px-3 py-1 text-xs font-medium text-gray-800 bg-white bg-opacity-90 rounded-full">{{ ucfirst($bookingDetails->status) }}</span>
                        @endif

                        @if($bookingDetails->mode == 'offline')
                        <span class="px-3 py-1 text-xs font-medium text-pink-800 bg-white bg-opacity-90 rounded-full">{{ ucfirst($bookingDetails->mode) }} Booking</span> 
                        @else
                        <span class="px-3 py-1 text-xs font-medium text-violet-800 bg-white bg-opacity-90 rounded-full">{{ ucfirst($bookingDetails->mode) }} Booking</span>
                        @endif


                    </div>
                    <p class="mt-2 text-blue-100">
                        <span class="text-blue-100">Booked on</span> 
                        <span class="font-medium text-white">{{ date('d M Y, h:i A', strtotime($bookingDetails->booking_datetime)) }}</span>
                    </p>
                </div>
                
                @if ($bookingDetails->status == "completed")  
                <div class="flex space-x-3"> 
                    <button data-text=' <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Download Invoice' id="{{$bookingDetails->booking_pnr}}" type="button" class="downloadCompleteBill inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white bg-opacity-90 border border-transparent rounded-md shadow-sm hover:bg-opacity-100 focus:outline-none focus:ring-2 focus:ring-white">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Download Invoice 
                    </button> 
                </div>
                @endif

            </div>
        </div>
        
        <!-- Breadcrumb -->
        <nav class="flex px-8 py-3 bg-white bg-opacity-10" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-xs py-1 font-medium">
                <li><a href="#" class="text-blue-500 hover:text-white">Dashboard</a></li>
                <li class="flex items-center">
                    <svg class="w-4 h-4 text-blue-200" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                    </svg>
                    <a href="#" class="ml-2 text-blue-500 hover:text-white">Booking</a>
                </li>
                <li class="flex items-center">
                    <svg class="w-4 h-4 text-blue-200" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                    </svg>
                    <span class="ml-2 text-blue-500 font-bold">{{ $bookingDetails->booking_pnr }}</span>
                </li>
            </ol>
        </nav>
    </div>


 
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Booking Status Card -->
        <div class="overflow-hidden bg-white rounded-lg shadow font-VietanamPro">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-medium text-gray-900 font-Funnel"><i class="fa-regular fa-circle-dot mr-1"></i> Booking Status</h2>
           
                    @if($bookingDetails->status == 'cancelled')
                    <span class="px-3 py-1 text-xs font-medium text-red-800 bg-red-100 rounded-full">Cancelled</span>
                    @elseif($bookingDetails->status == 'confirmed')
                    <span class="px-3 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">Confirmed</span>
                    @else
                    <span class="px-3 py-1 text-xs font-medium text-gray-800 bg-gray-100 rounded-full">{{ ucfirst($bookingDetails->status) }}</span>
                    @endif
                </div>
                <hr class="mt-2 block   border-gray-200 border-dashed" />
                <div class="space-y-4 mt-4">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Payment Status</span>
                        @if($bookingDetails->payment_status == 'paid')
                        <span class="text-sm font-medium text-green-600"><i class="fa-regular fa-circle-check"></i> Paid</span>
                        @else
                        <span class="text-sm font-medium text-red-600"><i class="fa-regular fa-circle-exclamation"></i> {{ ucfirst($bookingDetails->payment_status) }}</span>
                        @endif
                    </div>
                    <div class="flex justify-between font-VietanamPro">
                        <span class="text-sm text-gray-500">Refund Status</span>
                        @if($bookingDetails->refund_status == 'refunded')
                        <span class="text-xs font-medium text-emerald-500 bg-emerald-100 px-4 py-1 rounded-3xl ">Refunded</span>
                        @elseif($bookingDetails->refund_status == 'required')
                        <span class="text-xs font-medium text-blue-800   bg-blue-100 px-4 py-1 rounded-3xl ">Reuired</span>
                        @elseif($bookingDetails->refund_status == 'initiated')
                        <span class="text-xs font-medium text-amber-500   bg-amber-100 px-4 py-1 rounded-3xl ">Initiated</span>
                        @else
                        <span class="text-xs font-medium text-gray-600 bg-gray-100 px-4 py-1 rounded-3xl ">{{ ucfirst($bookingDetails->refund_status) }}</span>
                        @endif
                    </div>
                    <div class="flex justify-between border-t border-gray-200 border-dashed">
                        <span class="text-sm text-gray-500 mt-4">Car Status</span>
                        @if($bookingDetails->car_status == 'returned')
                        <span class="text-sm font-medium text-green-600 mt-4">Returned</span>
                        @elseif($bookingDetails->car_status == 'dropped')
                        <span class="text-sm font-medium text-amber-600 mt-4">Dropped</span>
                        @else
                        <span class="text-sm font-medium text-gray-600 mt-4">{{ ucfirst($bookingDetails->car_status) }}</span>
                        @endif
                    </div>

                    <div class="flex justify-between border-t border-gray-200 border-dashed">  
                        <span class="text-sm text-gray-500 mt-4">Booking Date</span>
                        <span class="text-xs font-medium text-gray-900 mt-4">{{ date('d M Y, h:i A', strtotime($bookingDetails->booking_datetime)) }}</span>
                    </div>

                    <div class="flex justify-between border-t border-gray-200 border-dashed">  
                        <span class="text-sm text-gray-500 mt-4"><i class="fa-regular mr-1 fa-plane-prop fa-rotate-by" style="--fa-rotate-angle: -45deg;"></i> To Airport </span>
                        <span class="text-xs font-medium text-gray-900 mt-4">{{ucfirst($bookingDetails->toairport)}}</span>
                    </div>

                    <div class="flex justify-between">  
                        <span class="text-sm text-gray-500"><i class="fa-regular mr-1 fa-plane-prop fa-rotate-by" style="--fa-rotate-angle: -45deg;"></i>  From Airport </span>
                        <span class="text-xs font-medium text-gray-900">{{ucfirst($bookingDetails->fromairport)}}</span>
                    </div>

                     <div class="flex items-center gap-2  border-t border-gray-200 border-dashed">
                                
                          <div id="paymentLink" class="flex-1 p-3 mt-4.5 font-VietanamPro bg-gray-50 border border-gray-200 border-dashed rounded-lg text-[13px] font-medium @if($bookingDetails->payment_link !== NULL) text-violet-500 @else text-gray-400 @endif break-all hover:bg-gray-100 transition-colors">
                              @if($bookingDetails->payment_link == NULL)
                               Pay Link Not Available
                               @else 
                               {{$bookingDetails->payment_link}}
                               @endif
                          </div>
                          <button
                              type="button"
                              class="js-clipboard-example p-3 mt-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none copy-btn" data-clipboard-text="{{$bookingDetails->payment_link}}" 
                          >
                              <svg
                                  class="js-clipboard-default size-4 group-hover:rotate-6 transition"
                                  xmlns="http://www.w3.org/2000/svg"
                                  width="24"
                                  height="24"
                                  viewBox="0 0 24 24"
                                  fill="none"
                                  stroke="currentColor"
                                  stroke-width="2"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                              >
                                  <rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect>
                                  <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                              </svg>
                              <svg
                                  class="js-clipboard-success hidden size-4 text-blue-600"
                                  xmlns="http://www.w3.org/2000/svg"
                                  width="24"
                                  height="24"
                                  viewBox="0 0 24 24"
                                  fill="none"
                                  stroke="currentColor"
                                  stroke-width="2"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                              >
                                  <polyline points="20 6 9 17 4 12"></polyline>
                              </svg>
                          </button>
                      </div>

                     


                </div>
            </div>
        </div>

        <!-- Customer Profile Card -->
     <div class="overflow-hidden bg-white rounded-xl shadow-md">
        <div class="relative">
            <div class="h-24 bg-gradient-to-r from-purple-500 to-indigo-600"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center p-1 shadow-lg transform translate-y-10">
                    <img class="object-cover w-full h-full rounded-full" src="{{ $bookingDetails->userimage }}" alt="{{ $bookingDetails->first_name }} {{ $bookingDetails->last_name }}">
                </div>
            </div>
        </div>
        <div class="pt-10 pb-6 px-6">
            <div class="text-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">{{ $bookingDetails->first_name }} {{ $bookingDetails->last_name }}</h2>
                <p class="text-sm text-gray-500">Customer</p>
            </div>
            
            <div class="space-y-4">
                <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full mr-3">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Email Address</p>
                        <p class="text-sm font-medium text-gray-900">{{ $bookingDetails->email }}</p>
                    </div>
                </div>
                
                <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full mr-3">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Phone Number</p>
                        <p class="text-sm font-medium text-gray-900">+{{ $bookingDetails->phone_code }} {{ $bookingDetails->phone }}</p>
                    </div>
                </div>
            </div>
             
        </div>
    </div>

        <!-- Vehicle Details Card -->
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-6">
                <h2 class="mb-4 text-lg font-medium text-gray-900 font-Funnel"><i class="fa-regular fa-circle-dot mr-1"></i> Vehicle Details</h2>
                <div class="flex items-center mb-4">
                    <img class="object-contain w-24  rounded" src="{{ Storage::url($bookingDetails->vehicle_thumbnail) }}" alt="{{ $bookingDetails->vehicle_name }}">
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-900">{{ $bookingDetails->vehicle_name }}</p>
                        <div class="flex items-center mt-1">
                            <span class="px-2 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded">{{ ucfirst($bookingDetails->fuel_type) }}</span>
                            <span class="px-2 py-1 ml-2 text-xs font-medium text-purple-800 bg-purple-100 rounded">{{ ucfirst($bookingDetails->transmission) }}</span>
                            <span class="px-2 py-1 ml-2 text-xs font-medium text-gray-800 bg-gray-100 rounded">{{ ucfirst($bookingDetails->variant_name) }}</span>
                        </div>
                    </div>
                </div>
                <div class="space-y-3">
                     
                    <hr class="border-gray-200 border-dashed">

                     <!-- Timeline -->
                <div class="mb-0"> 
                    <ol class="relative border-l border-purple-100 ml-3">
                        <li class="mb-8 ml-8">
                            <span class="absolute flex items-center justify-center w-8 h-8 bg-purple-100 rounded-full -left-4 ring-4 ring-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <div class="flex items-center mb-1">
                                <h3 class="text-sm font-VietanamPro font-semibold text-gray-900">Pickup</h3>
                                {{-- <div class="ml-2 px-2 py-0.5 text-[10px] font-medium bg-green-100 text-green-800 rounded-full">Confirmed</div> --}}
                            </div>
                            <time class="block text-xs font-medium text-purple-600 mb-1">{{\Carbon\Carbon::parse($bookingDetails->starttrip)->format('l, F j, Y • h:i A')}}</time>
                          
                            <p class="text-xs text-gray-700 font-medium font-VietanamPro" id="pickupText">{{ $bookingDetails->toairport == 'yes' ? 'Airport' : $bookingDetails->pickup_location_name}}</p>
                       
                       
                        </li>
                        <li class="ml-8">
                            <span class="absolute flex items-center justify-center w-8 h-8 bg-purple-100 rounded-full -left-4 ring-4 ring-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <div class="flex items-center mb-1">
                                <h3 class="text-sm font-VietanamPro font-semibold text-gray-900">Return</h3>
                            </div>
                            <span class="block text-xs font-medium text-purple-600 mb-1">{{\Carbon\Carbon::parse($bookingDetails->endtrip)->format('l, F j, Y • h:i A')}}</span>
                           @if($bookingDetails->is_extended == "yes")
                            <span class="block text-xs font-medium text-rose-600 mb-1"><span class="inline-flex items-center gap-x-1 py-0.5 px-2 rounded-full text-[10px] font-medium bg-red-100 text-rose-600 dark:bg-rose-600/30">Extended</span> {{\Carbon\Carbon::parse($bookingDetails->ended_time)->format('D, M j, Y • h:i A')}}</span>
                            @endif
                            <p class="text-xs text-gray-700 font-medium font-VietanamPro" id="dropoffText"> {{ $bookingDetails->fromairport == 'yes' ? 'Airport' : $bookingDetails->dropoff_location_name}}</p>
                        </li>
                    </ol>
                </div>

                <div class="flex justify-between mt-4 font-Funnel border-t pt-3 border-gray-200 border-dashed">  
                        <span class="text-sm font-semibold  text-amber-800"> Destination </span>
                        <span class="text-sm font-medium text-gray-900">
                            @if($bookingDetails->destination == "Other" && !empty($bookingDetails->manual_destination))
                            {{$bookingDetails->manual_destination}}  
                            @else
                            {{$bookingDetails->destination}}  
                            @endif
                        </span>
                    </div>
 
                    <div class="flex justify-between mt-5 border-t pt-3 border-gray-200 border-dashed">
                        <span class="text-sm text-gray-500">Duration</span>
                        <span class="text-sm font-medium text-gray-900">
                            @php 
                            $startTrip = \Carbon\Carbon::parse($bookingDetails->starttrip);
                            $endTrip = \Carbon\Carbon::parse($bookingDetails->endtrip); 
                            $diffInMinutes = $startTrip->diffInMinutes($endTrip);
                            $totalHours = $diffInMinutes / 60;  
                            $days = floor($totalHours / 24);
                            $hours = $totalHours % 24;
                            $tripDuration = $days . ' day' . ($days != 1 ? 's' : '') . ' ' . $hours . ' hour' . ($hours != 1 ? 's' : '');  
                            echo $tripDuration;
                            @endphp 
                        </span>
                    </div> 
                </div>
            </div>
        </div>
    </div>

     <div class="w-full py-8 px-0">
        <div class="container mx-auto">
            <div class="bg-white border-0 rounded-lg shadow-sm overflow-hidden">
                <!-- Header -->
                <div class="border-b border-gray-200 border-dashed px-8 py-4">
                    <div class="flex items-center gap-x-4">
                        <span class="flex-shrink-0 inline-flex justify-center items-center w-10 h-10 rounded-full bg-orange-50 text-orange-500">
                            <i class="fa-regular fa-credit-card text-lg"></i>
                        </span>
                        <h2 class="text-lg font-bold text-gray-800 font-Funnel">Payment Information</h2>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="p-8 font-VietnamPro">
                    <div class="grid gap-4 lg:grid-cols-3">
                        <!-- Payment Details -->
                        <div class="space-y-6">
                            <div class="bg-white rounded-xl p-6 border border-gray-300 border-dashed transition-shadow duration-300">
                                <h3 class="text-sm font-semibold text-gray-800 mb-5 flex items-center font-Funnel">
                                    <span class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center mr-3">
                                        <i class="fa-solid fa-receipt text-orange-500"></i>
                                    </span>
                                    Payment Details
                                </h3>
                                
                                <div class="space-y-4 text-sm font-VietanamPro">
                                    <div class="flex items-center justify-between py-3 text-xs border-b border-gray-200 border-dashed">
                                        <div class="flex items-center gap-x-2">
                                            <span class="text-orange-500">
                                                <i class="fa-duotone fa-circle-caret-right"></i>
                                            </span>
                                            <span class="text-gray-600">Order ID</span>
                                        </div>
                                        <span class="font-medium text-gray-900 bg-gray-50 px-3 py-1 rounded-md">{{ $bookingDetails->order_id }}</span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between py-3 text-xs border-b border-gray-200 border-dashed">
                                        <div class="flex items-center gap-x-2">
                                            <span class="text-orange-500">
                                                <i class="fa-duotone fa-circle-caret-right"></i>
                                            </span>
                                            <span class="text-gray-600">Payment ID</span>
                                        </div>
                                        <span class="font-medium text-gray-900 bg-gray-50 px-3 py-1 rounded-md">{{ $bookingDetails->payment_id }}</span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between py-3 text-xs ">
                                        <div class="flex items-center gap-x-2">
                                            <span class="text-orange-500">
                                                <i class="fa-duotone fa-circle-caret-right"></i>
                                            </span>
                                            <span class="text-gray-600">Payment Mode</span>
                                        </div>
                                        <span class="font-medium text-gray-900 bg-gray-50 px-3 py-1 rounded-md">{{ ucfirst($bookingDetails->mode) }}</span>
                                    </div>

                                    
                                </div>
                                
                            </div>
                            
                        </div>
                        
                        <!-- Cost Breakdown -->
                        <div>
                            <div class="bg-gray-50 rounded-xl p-7 text-sm transition-shadow duration-300 font-VietanamPro">
                                <h3 class="text-base font-semibold text-gray-800 mb-5 flex items-center">
                                    <span class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                        <i class="fa-solid fa-calculator text-blue-500"></i>
                                    </span>
                                    Cost Breakdown
                                </h3>
                                
                                 <!-- Base Rate -->
                <div class="flex justify-between py-3 text-xs border-b border-gray-200 border-dashed">
                  <span class="text-gray-600">Base Rate ({{$tripDuration}})</span>

             @php
    
    $finalTotal = $bookingDetails->amount;  
    $pickupFee = ($bookingDetails->toairport == "yes") ? 600 : 0;
    $dropFee = ($bookingDetails->fromairport == "yes") ? 600 : 0;
    $discount = $bookingDetails->discounted_amount ?? 0;  
 
    $subtotalBeforeDiscount = $finalTotal + $discount; 
    $baseAndTax = $subtotalBeforeDiscount - $pickupFee - $dropFee;  
    if($bookingDetails->mode == 'online')
    {
       $baseFare = $baseAndTax / 1.18; 
    }
    else {
        if ($bookingDetails->is_extended == "yes") {
               $baseFare = $baseAndTax - $bookingDetails->extended_charge; 
        }
        else {
            $baseFare = $baseAndTax;
        }
    
    }
     
    $tax = $baseFare * 0.18; 
@endphp



                  <span class="font-medium text-gray-900">₹ {{ number_format(round($baseFare, 2)) }}</span>
                </div>

                               <!-- Extended Trip -->
@if($bookingDetails->is_extended == "yes")
<div class="flex justify-between py-3 text-xs border-b border-gray-200 border-dashed font-semibold">
    <span class="text-rose-600">Extended Charge</span>
    <span class="font-medium text-rose-600">₹ {{ number_format(round($bookingDetails->extended_charge, 2)) }}</span>
</div>
@endif

                
               <!-- Airport Pickup -->
@if($bookingDetails->toairport == "yes")
<div class="flex justify-between py-3 text-xs border-b border-gray-200 border-dashed">
    <span class="text-gray-600">Airport Pick</span>
    <span class="font-medium text-gray-900">₹ 600.00</span>
</div>
@endif

<!-- Airport Drop -->
@if($bookingDetails->fromairport == "yes")
<div class="flex justify-between py-3 text-xs border-b border-gray-200 border-dashed">
    <span class="text-gray-600">Airport Drop</span>
    <span class="font-medium text-gray-900">₹ 600.00</span>
</div>
@endif

<!-- Taxes (only for online payments) -->
@if($bookingDetails->mode == 'online')
<div class="flex justify-between py-3 text-xs border-b border-gray-200 border-dashed">
    <span class="text-gray-600">Taxes & Fees (18%)</span>
    <span class="font-medium text-gray-900">₹ {{ number_format(round($tax, 2)) }}</span>
</div>
@else
<div class="flex justify-between py-3 text-xs border-b border-gray-200 border-dashed">
    <span class="text-gray-600">Taxes & Fees</span>
    <span class="font-medium text-gray-900">No GST</span>
</div>
@endif

<!-- Discount (if applied) -->
@if($discount > 0)
<div class="flex justify-between font-semibold py-3 text-xs border-b border-gray-200 border-dashed">
    <span class="text-green-500">Discount</span>
    <span class="font-medium text-green-500">- ₹ {{ number_format(round($discount, 2)) }}</span>
</div>
@endif

                
                <!-- Total -->
                <div class="mt-6 pt-4 ">
                  <div class="flex justify-between items-center bg-blue-50 p-4 rounded-lg">
                    
                    <span class="font-semibold text-gray-900">Total Amount</span>
                @if($bookingDetails->mode == 'online')
                    <span class="font-bold text-lg text-blue-800">₹ {{ number_format(round($bookingDetails->amount, 2)) }}</span>
                @else
                @php 
                  if ($bookingDetails->is_extended == "yes") {
                         $alltotal = $baseFare + $bookingDetails->extended_charge; 
                      }
                        else {
                        $alltotal = $baseFare;
                    }     
                 @endphp
                <span class="font-bold text-lg text-blue-800">₹ {{ number_format(round($alltotal, 2)) }}</span>  
                @endif

                  </div>
                </div>
                            </div>
                        </div>
                        
                        <!-- Payment History -->
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-xl border border-gray-300 border-dashed h-full">
                                <div class="p-6 border-b border-gray-200 border-dashed">
                                    <h3 class="text-base font-semibold text-gray-800 flex items-center">
                                        <span class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center mr-3">
                                            <i class="fa-solid fa-clock-rotate-left text-gray-500"></i>
                                        </span>
                                        Payment History
                                    </h3>
                                </div>
                                
                                <!-- Scrollable Payment List -->
                                <div class="p-6">
                                    <div class="h-70 overflow-y-auto space-y-3">
                                       
                                        <!-- Payment Item -->
                                       @foreach($paymentHistory as $index => $payment)
    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors duration-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="font-medium text-gray-900 text-sm">Payment #{{ $index + 1 }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $payment->created}}</p>
            </div>
            <div class="text-right">
                <p class="font-semibold text-gray-900 text-sm">₹ {{ number_format($payment->recieved_amount, 2) }}</p>
                <span class="inline-flex items-center px-2 py-1 rounded-full text-[10px] bg-green-100 text-green-800 mt-1">
                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1"></span>
                    Recieved
                </span>
            </div>
        </div>
    </div>
    @endforeach
                                         
                                        
                                        
                                        
                                        
                                    
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 
  <div class="grid gap-6 lg:grid-cols-2 mt-10">
    <!-- Timeline -->
    <div class="  overflow-hidden bg-white rounded-lg shadow font-VietanamPro">
        <div class="px-6 py-5 border-b border-dashed border-gray-200">
            <h2 class="text-lg font-medium text-gray-900 font-Funnel"><i class="fa-regular fa-timeline fa-rotate-270"></i> Booking Timeline</h2>
        </div>
        <div class="p-10">
            <ol class="relative border-l border-gray-200">
                <li class="mb-6 ml-6">
                    <span class="absolute flex items-center justify-center w-6 h-6 bg-blue-100 rounded-full -left-3 ring-8 ring-white">
                        <svg class="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                        </svg>
                    </span>
                    <h3 class="mb-1 text-sm font-semibold text-gray-900">Booking Created</h3>
                    <time class="block mb-2 text-xs font-normal text-gray-500">{{ date('d M Y, h:i A', strtotime($bookingDetails->booking_datetime)) }}</time>
                    <p class="text-sm font-normal text-gray-500">Booking was created with PNR {{ $bookingDetails->booking_pnr }}</p>
                </li>

                @if($bookingDetails->payment_status == 'paid')

                <li class="mb-6 ml-6">
                    <span class="absolute flex items-center justify-center w-6 h-6 bg-green-100 rounded-full -left-3 ring-8 ring-white">
                        <svg class="w-3 h-3 text-green-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    </span>
                    <h3 class="mb-1 text-sm font-semibold text-gray-900">Payment Completed</h3>
                    <time class="block mb-2 text-xs font-normal text-gray-500">{{ date('d M Y, h:i A', strtotime($bookingDetails->booking_datetime)) }}</time>
                    <p class="text-sm font-normal text-gray-500">Payment of ₹{{ number_format($bookingDetails->amount, 2) }} completed</p>
                </li> 

                @endif



                @if($bookingDetails->status == 'cancelled')
                <li class="mb-6 ml-6">
                    <span class="absolute flex items-center justify-center w-6 h-6 bg-red-100 rounded-full -left-3 ring-8 ring-white">
                        <svg class="w-3 h-3 text-red-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                    </span>
                    <h3 class="mb-1 text-sm font-semibold text-gray-900">Booking Cancelled</h3>
                    <time class="block mb-2 text-xs font-normal text-gray-500">{{ date('d M Y', strtotime($bookingDetails->booking_datetime)) }}</time>
                    <p class="text-sm font-normal text-gray-500">Booking was cancelled</p>
                </li>
                @endif


                @if($bookingDetails->status == 'completed')
                <li class="ml-6">
                    <span class="absolute flex items-center justify-center w-6 h-6 bg-green-100 rounded-full -left-3 ring-8 ring-white">
                        <svg class="w-3 h-3 text-green-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    </span>
                    <h3 class="mb-1 text-sm font-semibold text-gray-900">Booking Completed</h3>
                    <time class="block mb-2 text-xs font-normal text-gray-500">{{ date('d M Y', strtotime($bookingDetails->ended_time)) }}</time>
                    <p class="text-sm font-normal text-gray-500">Booking Completed</p>
                </li>
               @endif


                @if($bookingDetails->refund_status == 'initiated')
                <li class="ml-6">
                    <span class="absolute flex items-center justify-center w-6 h-6 bg-amber-100 rounded-full -left-3 ring-8 ring-white">
                        <svg class="w-3 h-3 text-amber-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    </span>
                    <h3 class="mb-1 text-sm font-semibold text-gray-900">Refund Initiated</h3>
                    <time class="block mb-2 text-xs font-normal text-gray-500">{{ date('d M Y', strtotime($bookingDetails->booking_datetime)) }}</time>
                    <p class="text-sm font-normal text-gray-500">Refund initiated for booking</p>
                </li>
               @endif


               @if($bookingDetails->refund_status == 'refunded')
                <li class="ml-6">
                    <span class="absolute flex items-center justify-center w-6 h-6 bg-green-100 rounded-full -left-3 ring-8 ring-white">
                        <svg class="w-3 h-3 text-green-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    </span>
                    <h3 class="mb-1 text-sm font-semibold text-gray-900">Refund Completed</h3>
                    <time class="block mb-2 text-xs font-normal text-gray-500">{{ date('d M Y', strtotime($bookingDetails->booking_datetime)) }}</time>
                    <p class="text-sm font-normal text-gray-500">Refund Completed</p>
                </li>
               @endif


            </ol>
        </div>
    </div> 
     





    <!-- Additional Charges Card -->
    <div class="overflow-hidden bg-white rounded-xl shadow-md">
        <div class="px-6 py-4  bg-violet-500">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <h2 class="text-lg font-semibold text-white font-Funnel">Additional Charges</h2>
            </div>
        </div>
        <div class="p-6">
            <div class="space-y-4 font-VietanamPro">
                <div class="flex justify-between pb-4 border-b border-gray-200 border-dashed ">
                    <span class="text-sm text-gray-500"><i class="fa-regular fa-circle-dot mr-1"></i> Fuel Charges</span>
                    <span class="text-sm font-medium text-gray-900">₹{{ number_format($bookingDetails->fuel_charges,2) == '' ? '0.00' : number_format($bookingDetails->fuel_charges,2) }}</span>
                </div>
                <div class="flex justify-between pb-4 border-b border-gray-200 border-dashed">
                    <span class="text-sm text-gray-500"><i class="fa-regular fa-circle-dot mr-1"></i> Late Delivery Charges</span>
                    <span class="text-sm font-medium text-gray-900">₹ {{ $bookingDetails->late_delhivery_charges == '' ? '0.00' : number_format($bookingDetails->late_delhivery_charges,2) }}</span>
                </div>
                <div class="flex justify-between pb-4 border-b border-gray-200 border-dashed">
                    <span class="text-sm text-gray-500"><i class="fa-regular fa-circle-dot mr-1"></i> Cleaning Charges</span>
                    <span class="text-sm font-medium text-gray-900">₹ {{ $bookingDetails->cleaning_charges == '' ? '0.00' : number_format($bookingDetails->cleaning_charges,2) }}</span>
                </div>
                <div class="flex justify-between pb-4 border-b border-gray-200 border-dashed">
                    <span class="text-sm text-gray-500"><i class="fa-regular fa-circle-dot mr-1"></i> Damage Charges</span>
                    <span class="text-sm font-medium text-gray-900">₹ {{ $bookingDetails->damage_charges == '' ? '0.00' : number_format($bookingDetails->damage_charges,2) }}</span>
                    
                </div>
                <div class="flex justify-between pb-4 border-b border-gray-200 border-dashed">
                    <span class="text-sm text-gray-500"><i class="fa-regular fa-circle-dot mr-1"></i> Fast Tag Charges</span>
                    <span class="text-sm font-medium text-gray-900">₹ {{ $bookingDetails->fasttag_charges == '' ? '0.00' : number_format($bookingDetails->fasttag_charges,2) }}</span> 
                </div>

                <div class="flex justify-between pb-4 border-b border-gray-200 border-dashed">
                    <span class="text-sm text-gray-500"><i class="fa-regular fa-circle-dot mr-1"></i> Returned Amount</span>
                    <span class="text-sm font-medium text-gray-900">₹ {{ $bookingDetails->returned_amount == '' ? '0.00' : number_format($bookingDetails->returned_amount,2) }}</span> 
                </div>

                @php 
    $totalBill = 
        (float)($bookingDetails->amount) +
        (float)($bookingDetails->fuel_charges ?? 0) +
        (float)($bookingDetails->late_delhivery_charges ?? 0) +
        (float)($bookingDetails->cleaning_charges ?? 0) +
        (float)($bookingDetails->damage_charges ?? 0) +
        (float)($bookingDetails->fasttag_charges ?? 0) -
        (float)($bookingDetails->returned_amount ?? 0);
@endphp
                
                <div class="flex justify-between">
                    <span class="text-sm text-rose-600 font-bold">Total Bill</span>

                   
                    <span class="text-lg font-bold text-rose-600">₹{{ number_format($totalBill, 2) }}</span>
                  

                </div>
            </div>
            
             
        </div>
    </div> 
</div>
@endif
 
     {{--  --}}
</div>




@endsection
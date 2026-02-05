@extends('admin.layouts.main')

@section('title', 'Dashboard')

@section('content') 
<div class="py-0 my-0"  id="dashboard">
  {{-- MAIN DASHBOARD --}}
  <!-- Card Section -->
<div class="max-w-[85rem] px-4 py-4 sm:px-6 mx-auto">
  <!-- Grid -->
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
    <!-- Card -->
    <div class="flex flex-col bg-white shadow-[rgba(17,_17,_26,_0.1)_0px_0px_16px] rounded-xl dark:bg-neutral-900  ">
      <div class="p-4 md:p-5 flex justify-between gap-x-3">
        <div>
          <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-neutral-500">
            Total users
          </p>
          <div class="mt-1 flex items-center gap-x-2">
            <h3 class="text-xl sm:text-2xl font-medium text-gray-800 dark:text-neutral-200">
              {{$metrics['totalUsers']}}
            </h3>
            <span class="flex items-center gap-x-1 text-green-600">
              <svg class="inline-block size-5 self-center" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
              {{-- <span class="inline-block text-lg">
                1.7%
              </span> --}}
            </span>
          </div>
        </div>
        <div class="shrink-0 flex justify-center items-center size-[46px] bg-blue-600 text-white rounded-full dark:bg-blue-900 dark:text-blue-200">
          <i class="fa-light fa-user fa-lg"></i>
        </div>
      </div>

      
    </div>
    <!-- End Card -->

    <!-- Card -->
    <div class="flex flex-col bg-white   shadow-[rgba(17,_17,_26,_0.1)_0px_0px_16px] rounded-xl dark:bg-neutral-900  ">
      <div class="p-4 md:p-5 flex justify-between gap-x-3">
        <div>
          <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-neutral-500">
            Available Cars
          </p>
          <div class="mt-1 flex items-center gap-x-2">
            <h3 class="mt-1 text-xl font-medium text-gray-800 dark:text-neutral-200">
              0
            </h3>
          </div>
        </div>
        <div class="shrink-0 flex justify-center items-center size-[46px] bg-blue-600 text-white rounded-full dark:bg-blue-900 dark:text-blue-200">
          <i class="fa-light fa-car-battery fa-lg"></i>
        </div>
      </div>

      
    </div>
    <!-- End Card -->

    <!-- Card -->
    <div class="flex flex-col bg-white   shadow-[rgba(17,_17,_26,_0.1)_0px_0px_16px] rounded-xl dark:bg-neutral-900  ">
      <div class="p-4 md:p-5 flex justify-between gap-x-3">
        <div>
          <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-neutral-500">
            Total Bookings
          </p>
          <div class="mt-1 flex items-center gap-x-2">
            <h3 class="text-xl sm:text-2xl font-medium text-gray-800 dark:text-neutral-200">
              {{$metrics['totalSuccessBookings']}}
            </h3>
             
          </div>
        </div>
        <div class="shrink-0 flex justify-center items-center size-[46px] bg-blue-600 text-white rounded-full dark:bg-blue-900 dark:text-blue-200">
          <i class="fa-light fa-calendar-days fa-lg"></i>
        </div>
      </div>

      
    </div>
    <!-- End Card -->

    <!-- Card -->
    <div class="flex flex-col bg-white shadow-[rgba(17,_17,_26,_0.1)_0px_0px_16px] rounded-xl dark:bg-neutral-900  ">
      <div class="p-4 md:p-5 flex justify-between gap-x-3">
        <div>
          <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-neutral-500">
            Visitors
          </p>
          <div class="mt-1 flex items-center gap-x-2">
            <h3 class="mt-1 text-xl font-medium text-gray-800 dark:text-neutral-200">
              0
            </h3>
          </div>
        </div>
        <div class="shrink-0 flex justify-center items-center size-[46px] bg-blue-600 text-white rounded-full dark:bg-blue-900 dark:text-blue-200">
          <i class="fa-light fa-telescope fa-lg"></i>
        </div>
      </div>

      
    </div>
    <!-- End Card -->
  </div>
  <!-- End Grid -->
</div>
<!-- End Card Section -->



 






<div class="grid grid-cols-2  gap-4 px-6 mt-5">
  <div class="bg-white dark:bg-neutral-900 shadow-[rgba(17,_17,_26,_0.1)_0px_0px_16px] rounded-xl">
     

    <div id="most-booked-vehicles-chart"></div> 
</div>  


<div class="bg-white dark:bg-neutral-900  shadow-[rgba(17,_17,_26,_0.1)_0px_0px_16px] rounded-xl">
      <!-- Legend Indicator -->
<div class="flex justify-center sm:justify-end items-center gap-x-4 mb-3 sm:mb-6 py-3 px-6">
  <div class="inline-flex items-center">
    <span class="size-2.5 inline-block bg-blue-600 rounded-sm me-2"></span>
    <span class="text-[13px] text-gray-600 dark:text-neutral-400">
      Online Booking
    </span>
  </div>
  <div class="inline-flex items-center">
    <span class="size-2.5 inline-block bg-purple-600 rounded-sm me-2"></span>
    <span class="text-[13px] text-gray-600 dark:text-neutral-400">
      Offline Booking
    </span>
  </div>
</div>
<!-- End Legend Indicator --> 
      <div id="booking-chart"></div>
    </div> 
  </div>








  <div class=" px-6 mt-10">
    
<div class="w-full bg-white rounded-2xl card-glow overflow-hidden border border-gray-100 font-VietanamPro">
    <!-- Header with enhanced gradient and texture -->
    <div class="bg-white border-b border-dashed border-gray-200 px-8 py-6 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                <defs>
                    <pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse">
                        <circle cx="10" cy="10" r="1.5" fill="#fff"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#dots)"/>
            </svg>
        </div>
        <div class="flex justify-between items-center relative z-10">
            <div>
                <h2 class="text-slate-800 text-xl font-bold tracking-tight">Financial Overview</h2>
          
            </div>
            <div class="bg-white/10 backdrop-blur-sm p-2 rounded-lg">
                <i class="fa-duotone fa-chart-line text-blue-500 text-xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Stats Grid with enhanced design -->
    <div class="grid md:grid-cols-3 gap-8 p-8">
        <!-- Received Payments Card -->
        <div class="card-stats bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border border-green-100 relative">
            <div class="absolute right-0 top-0 mt-4 mr-4">
                <div class="text-green-600">
                     
                </div>
            </div>
            <div class="text-green-600 bg-green-100 p-3 rounded-xl mb-4 inline-block">
                <i class="fas fa-arrow-down text-xl"></i>
            </div>
            <h3 class="text-gray-700 font-medium text-sm mb-2">Received Payments</h3>
            <p class="text-gray-900 text-xl font-bold mb-1"><i class="fa-regular fa-indian-rupee-sign"></i>{{ number_format($metrics['receivedPayments'], 2) }}</p>
            <div class="flex items-center mt-3">
                <div class="h-1.5 flex-grow rounded-full bg-gray-200 overflow-hidden">
                    <div class="h-full bg-green-500 rounded-full" style="width: {{ $metrics['receivedPercentage'] }}%;"></div>
                </div>
                <span class="text-gray-500 text-xs ml-2">{{ $metrics['receivedPercentage'] }}%</span>
            </div>
            <p class="text-gray-500 text-xs mt-3 flex items-center">
                <i class="fas fa-file-invoice mr-1"></i>
                From {{ $metrics['paidTransactions'] }} transactions
            </p>
        </div>
        
        <!-- Due Payments Card -->
        <div class="card-stats bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-6 border border-amber-100 relative">
            <div class="absolute right-0 top-0 mt-4 mr-4">
                <div class="text-amber-600">
                     
                </div>
            </div>
            <div class="text-amber-600 bg-amber-100 p-3 rounded-xl mb-4 inline-block">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <h3 class="text-gray-700 font-medium text-sm mb-2">Due Payments</h3>
            <p class="text-gray-900 text-xl font-bold mb-1"><i class="fa-regular fa-indian-rupee-sign"></i>{{ number_format($metrics['duePayments'], 2) }}</p>
            <div class="flex items-center mt-3">
                <div class="h-1.5 flex-grow rounded-full bg-gray-200 overflow-hidden">
                    <div class="h-full bg-amber-500 rounded-full" style="width: {{ $metrics['duePercentage'] }}%;"></div>
                </div>
                <span class="text-gray-500 text-xs ml-2">{{ $metrics['duePercentage'] }}%</span>
            </div>
            <p class="text-gray-500 text-xs mt-3 flex items-center">
                <i class="fas fa-file-invoice mr-1"></i>
                From {{ $metrics['dueTransactions'] }} invoices
            </p>
        </div>
        
        <!-- Total Refunds Card -->
        <div class="card-stats bg-gradient-to-br from-red-50 to-rose-50 rounded-xl p-6 border border-red-100 relative">
            <div class="absolute right-0 top-0 mt-4 mr-4">
                <div class="text-red-600">
                    
                </div>
            </div>
            <div class="text-red-600 bg-red-100 p-3 rounded-xl mb-4 inline-block">
                <i class="fas fa-exchange-alt text-xl"></i>
            </div>
            <h3 class="text-gray-700 font-medium text-sm mb-2">Total Refunds</h3>
            <p class="text-gray-900 text-xl font-bold mb-1"><i class="fa-regular fa-indian-rupee-sign"></i>{{ number_format($metrics['totalRefunds'], 2) }}</p>
            <div class="flex items-center mt-3">
                <div class="h-1.5 flex-grow rounded-full bg-gray-200 overflow-hidden">
                    <div class="h-full bg-red-500 rounded-full" style="width: {{ $metrics['refundPercentage'] }}%;"></div>
                </div>
                <span class="text-gray-500 text-xs ml-2">{{ $metrics['refundPercentage'] }}%</span>
            </div>
            <p class="text-gray-500 text-xs mt-3 flex items-center">
                <i class="fas fa-file-invoice mr-1"></i>
                From {{ $metrics['refundTransactions'] }} transactions
            </p>
        </div>
    </div>
    
    <!-- Summary Stats -->
    <div class="px-8 py-4 bg-gray-50 border-t border-gray-100">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-3">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Total Balance</p>
                <p class="text-lg font-bold text-gray-800"><i class="fa-regular fa-indian-rupee-sign"></i>{{ number_format($metrics['totalBalance'], 2) }}</p>
            </div>
            <div class="text-center p-3">
                <p class="text-xs text-gray-500 uppercase tracking-wider">This Month</p>
                <p class="text-lg font-bold text-gray-800"><i class="fa-regular fa-indian-rupee-sign"></i>{{ number_format($metrics['thisMonthRevenue'], 2) }}</p>
            </div>
            <div class="text-center p-3">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Success Rate</p>
                <p class="text-lg font-bold text-green-600">{{ $metrics['successRate'] }}%</p>
            </div>
            <div class="text-center p-3">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Active Invoices</p>
                <p class="text-lg font-bold text-gray-800">{{ $metrics['activeInvoices'] }}</p>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="px-8 py-5 flex justify-end items-center border-t font-Funnel border-gray-100">
        <p class="text-xs text-gray-500">Showing Consolidated Data From All Payment Channels</p>
        
    </div>
</div>

  </div>
















<div class="grid grid-cols-3  gap-4 px-6 mt-5">

 <div class="bg-white shadow-[rgba(17,_17,_26,_0.1)_0px_0px_16px] rounded-xl      p-4"> 
        <div id="location-bookings-chart"  class="mt-2"></div>
    </div>
    
    <!-- Total Bookings with Percentage -->
    <div class="bg-white shadow-[rgba(17,_17,_26,_0.1)_0px_0px_16px] rounded-xl      p-4">
   
        <div id="booking-status-chart"  class="h-auto"></div>
    </div>

<div class="col-span-1">
    <div class="bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-lg">
        <!-- Card Header -->
        <div class="bg-gradient-to-tr from-rose-500 to-amber-500 px-6 py-4">
            <div class="flex items-center justify-between">
                <h3 class="text-white text-lg font-semibold font-Funnel">
                    <i class="fa-light fa-map-marker-alt mr-1"></i> Location Bookings
                </h3>
                <span class="bg-red-500/90 font-VietanamPro bg-opacity-20 rounded-full px-3 py-1 text-[10px] font-medium text-white">
                    {{ now()->format('M Y') }}
                </span>
            </div>
        </div>
        
        <!-- Card Body -->
        <div class="p-6">
            <!-- Summary Stats -->
            <div class="grid grid-cols-2 gap-4 mb-6 font-VietanamPro">
                <div class="bg-blue-50 rounded-lg p-4">
                    <p class="text-gray-500 text-xs font-medium">Total Locations</p>
                    <p class="text-xl mt-1 font-bold text-blue-600">{{ $totalLocations }}</p>
                </div>
                <div class="bg-indigo-50 rounded-lg p-4">
                    <p class="text-gray-500 text-xs font-medium">Total Bookings</p>
                    <p class="text-xl mt-1 font-bold text-indigo-600">{{ $totalBookings }}</p>
                </div>
            </div>
            
            <!-- Location List -->
            <div class="space-y-4 max-h-96 overflow-y-auto pr-2">
                @foreach($locations as $index => $location)
                <div class="p-3 hover:bg-gray-50 rounded-lg transition-colors duration-200">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                                <span class="text-blue-600 font-medium text-xs"><i class="fa-regular fa-map-marker-alt"></i></span>
                            </div>
                            <div class="flex justify-between items-center relative">
                                <h4 class="font-medium text-gray-900 font-Funnel">{{ $location->location_name }}</h4>
                                <p class="text-[10px] text-orange-500 bg-orange-50 font-VietanamPro font-semibold px-3 py-1 rounded-3xl ml-3   ">
                                       {{ $location->total_bookings }} Bookings
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div class="flex w-full h-1 bg-gray-200 rounded-full overflow-hidden">
                        @php
                            $total = max(1, $location->completed + $location->cancelled + $location->booked);
                            $completedWidth = ($location->completed / $total) * 100;
                            $cancelledWidth = ($location->cancelled / $total) * 100;
                            $bookedWidth = ($location->booked / $total) * 100;
                        @endphp
                        
                        <div class="h-1 bg-emerald-500" style="width: {{ $completedWidth }}%"></div>
                        <div class="h-1 bg-rose-500" style="width: {{ $cancelledWidth }}%"></div>
                        <div class="h-1 bg-yellow-400" style="width: {{ $bookedWidth }}%"></div>
                    </div>
                    
                    <!-- Status Labels -->
                    <div class="flex justify-between text-[10px] font-VietanamPro text-gray-500 mt-1">
                        <span class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1"></span>
                            Completed: {{ $location->completed }}
                        </span>
                        <span class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-rose-500 mr-1"></span>
                            Cancelled: {{ $location->cancelled }}
                        </span>
                        <span class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-yellow-300 mr-1"></span>
                            Booked: {{ $location->booked }}
                        </span>
                    </div>
                </div>
                @endforeach
                
                @if($locations->isEmpty())
                <div class="text-center py-8">
                    <i class="fas fa-map-marked-alt text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">No bookings this month</p>
                </div>
                @endif
            </div>
        </div>
        
         
    </div>
</div>

</div>













 




</div>
@endsection

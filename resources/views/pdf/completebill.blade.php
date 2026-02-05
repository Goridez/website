<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
     <link href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@300..800&display=swap" rel="stylesheet">
     @vite('resources/css/app.css') 
 
</head>
<body class=" print-friendly">
    <div class="max-w-4xl mx-auto bg-white">
        
        <!-- Header -->
        <div class="bg-slate-800 text-white px-8 py-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold mb-1 flex">Goridez</h1>
                    <p class="text-slate-300 text-sm font-VietanamPro">Car Rental Services Guwahati</p>
                </div>
                <img src="data:image/png; base64, {{ base64_encode(file_get_contents(public_path('images/logowhite.png'))) }}" class="w-40 object-contain -ml-20"> 
                <div class="text-right">
                    <div class="bg-slate-700 rounded-md px-4 py-3">
                        <div class="text-sm text-slate-300 uppercase font-bold">Invoice</div> 
                        <div class="text-sm text-slate-300 font-Funnel mt-1">{{ $invoiceData['invoice_date'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="px-8 py-6">
            
            <!-- Company & Customer Information -->
            <div class="grid grid-cols-2 gap-8 mb-8">
                <!-- Company Info -->
                <div>
                    <h3 class="text-sm font-semibold text-slate-500 uppercase mb-3 font-Funnel">From</h3>
                    <div class="bg-slate-50 border-l-4 border-slate-600 p-4">
                        <h4 class="text-lg font-semibold text-slate-800 mb-2 font-VietanamPro">Goridez</h4>
                        <div class="text-slate-600 text-xs space-y-1 font-VietanamPro">
                            <p>Guwahati, Assam</p>
                            <p>Kali Mandir, Hengrabari Rd, Hengrabari</p>
                            <p class="font-medium"> +91 8761080440 &nbsp;•&nbsp; info@goridez.com </p> 
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div>
                    <h3 class="text-sm font-semibold text-slate-500 uppercase mb-3 ">Bill To</h3>
                    <div class="bg-gray-50 border-l-4 border-gray-600 p-4 font-VietanamPro">
                        <h4 class="text-lg font-semibold text-slate-800 mb-2 ">
                            {{ $bookingDetails->first_name }} {{ $bookingDetails->last_name }}
                        </h4>
                        <div class="text-slate-600 text-xs space-y-1">
                            <p>{{ $bookingDetails->email }}</p>
                            <p class="font-medium">+ {{ $bookingDetails->phone_code }} {{ $bookingDetails->phone }}</p>
                            <p>
                                <span class="font-medium">PNR:</span> 
                                <span class="font-semibold text-slate-800">{{ $bookingDetails->booking_pnr }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Stats -->
            <div class="grid grid-cols-4 gap-4 mb-8">
                <div class="text-center bg-slate-50 border border-slate-200 rounded-md p-4">
                    <div class="text-2xl font-bold text-slate-700">
                         @php 
                            $startTrip = \Carbon\Carbon::parse($bookingDetails->starttrip);
                            $endTrip = \Carbon\Carbon::parse($bookingDetails->endtrip); 
                            $diffInMinutes = $startTrip->diffInMinutes($endTrip);
                            $totalHours = $diffInMinutes / 60;  
                            $days = floor($totalHours / 24);
                            $hours = $totalHours % 24; 
                            echo $days;
                            @endphp 
                    </div>
                    <div class="text-xs font-medium text-slate-500 uppercase">Days</div>
                </div>
                <div class="text-center bg-slate-50 border border-slate-200 rounded-md p-4">
                    <div class="text-2xl font-bold text-slate-700">
                         @php 
                            $startTrip = \Carbon\Carbon::parse($bookingDetails->starttrip);
                            $endTrip = \Carbon\Carbon::parse($bookingDetails->endtrip); 
                            $diffInMinutes = $startTrip->diffInMinutes($endTrip);
                            $totalHours = $diffInMinutes / 60;  
                            $days = floor($totalHours / 24);
                            $hours = $totalHours % 24; 
                            echo $hours;
                            @endphp 
                    </div>
                    <div class="text-xs font-medium text-slate-500 uppercase">Hours</div>
                </div>
                <div class="text-center bg-slate-50 border border-slate-200 rounded-md p-4">
                    <div class="text-xl font-VietanamPro font-bold text-slate-700">₹{{ number_format($invoiceData['costs']["grand_total"], 0) }}</div>
                    <div class="text-xs font-medium text-slate-500 uppercase">Total</div>
                </div>
                <div class="flex items-center justify-center bg-slate-50 border border-slate-200 rounded-md p-4">
                    <div class="inline-block px-3 py-1 rounded-xl font-VietanamPro text-xs font-medium text-white uppercase
                        @if($bookingDetails->payment_status == 'paid') bg-emerald-500 
                        @elseif($bookingDetails->payment_status == 'partial') bg-amber-400 
                        @else bg-rose-500  @endif">
                        {{ ucfirst($bookingDetails->payment_status) }}
                    </div>
                </div>
            </div>

            <!-- Vehicle Information -->
            <div class="border border-slate-200 rounded-md mb-8">
                <div class="bg-slate-50 px-6 py-3 border-b border-slate-200">
                    <h3 class="font-semibold text-slate-800">Vehicle Details</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-start gap-6">
                        
                        <div class="flex-1">
                            <h4 class="text-lg font-semibold text-slate-800 mb-3 font-Funnel">{{ $bookingDetails->vehicle_name }}  •  <span class="text-slate-500 text-[16px] ml-1 ">{{ $bookingDetails->variant_name }}</span></h4>
     
                            <div class="flex gap-3">
                                <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded text-xs font-VietanamPro font-medium">
                                    {{ ucfirst($bookingDetails->fuel_type) }}
                                </span>
                                <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded text-xs font-VietanamPro font-medium">
                                    {{ ucfirst($bookingDetails->transmission) }}
                                </span>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trip Details -->
            <div class="grid grid-cols-2 gap-6 mb-8">
                <div class="border border-slate-200 rounded-md">
                    <div class="bg-slate-50 px-4 py-3 border-b border-slate-200">
                        <h4 class="font-semibold text-slate-800 font-VietanamPro text-sm">Pickup Details</h4>
                    </div>
                    <div class="p-4 font-VietanamPro ">
                        <p class="font-medium text-slate-800 mb-2 text-sm">{{ $bookingDetails->pickup_location_name }}</p>
                        <div class="text-xs text-slate-600">
                            <p class="font-medium mb-1">Date & Time</p>
                            <p>{{ $invoiceData['rental_period']['start_date'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="border border-slate-200 rounded-md">
                    <div class="bg-slate-50 px-4 py-3 border-b border-slate-200">
                        <h4 class="font-semibold text-slate-800 font-VietanamPro text-sm">Drop-off Details</h4>
                    </div>
                    <div class="p-4 font-VietanamPro">
                        <p class="font-medium text-slate-800 mb-2 text-sm">{{ $bookingDetails->dropoff_location_name }}</p>
                        <div class="text-xs text-slate-600">
                            <p class="font-medium mb-1">Date & Time</p>
                            <p>{{ $invoiceData['rental_period']['end_date'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

             

            <!-- Billing Details -->
            <div class="border border-slate-200 rounded-md mb-8">
                <div class="bg-slate-50 px-6 py-3 border-b border-slate-200">
                    <h3 class="font-semibold text-slate-800">Rent Details</h3>
                </div>
                
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700 uppercase">Description</th> 
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-700 uppercase">Duration</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-700 uppercase">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm font-VietanamPro">
                        <!-- Base Rental -->
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800">{{ $bookingDetails->vehicle_name }}</div> 
                            </td>
                          
                            <td class="px-6 py-4 text-right text-slate-700">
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
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-slate-800">
                                ₹{{ number_format(round($invoiceData['costs']['base_rental_cost']), 2) }}
                            </td>
                        </tr>

                       
                    </tbody>
                </table>
            </div>

          
                

                <!-- Financial Summary -->

                @pageBreak
             <div class="mt-4"></div>

     @if($invoiceData['costs']['total_additional_charges'] > 0)
                <div class="border border-slate-200 rounded-md ">
                        <div class="bg-slate-50 px-6 py-3 border-b border-slate-200">
                            <h4 class="font-semibold text-slate-800 font-Funnel">Additional Charges</h4>
                        </div>
                        <div >

              <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700 uppercase">Description</th>  
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-700 uppercase">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm font-VietanamPro">
 <!-- Additional Charges -->
                        @if($invoiceData['costs']['additional_charges']['fuel_charges'] > 0)
                        <tr>
                            <td class="px-6 py-2.5 text-xs">
                                <div class="font-medium text-slate-600">Fuel Charges</div> 
                            </td>
                            
                            
                            <td class="px-6 py-2.5 text-xs text-right font-medium text-slate-800">
                                ₹{{ number_format($invoiceData['costs']['additional_charges']['fuel_charges'], 2) }}
                            </td>
                        </tr>
                        @endif

                        @if($invoiceData['costs']['additional_charges']['late_delivery_charges'] > 0)
                        <tr>
                            <td class="px-6 py-2.5 text-xs">
                                <div class="font-medium text-slate-600">Late Delivery Charges</div> 
                            </td>
                            
                            
                            <td class="px-6 py-2.5 text-xs text-right font-medium text-slate-800">
                                ₹{{ number_format($invoiceData['costs']['additional_charges']['late_delivery_charges'], 2) }}
                            </td>
                        </tr>
                        @endif

                        @if($invoiceData['costs']['additional_charges']['cleaning_charges'] > 0)
                        <tr>
                            <td class="px-6 py-2.5 text-xs">
                                <div class="font-medium text-slate-600">Cleaning Charges</div> 
                            </td>
                            
                            
                            <td class="px-6 py-2.5 text-xs text-right font-medium text-slate-800">
                                ₹{{ number_format($invoiceData['costs']['additional_charges']['cleaning_charges'], 2) }}
                            </td>
                        </tr>
                        @endif

                        @if($invoiceData['costs']['additional_charges']['damage_charges'] > 0)
                        <tr>
                            <td class="px-6 py-2.5 text-xs">
                                <div class="font-medium text-slate-600">Damage Charges</div> 
                            </td>
                            
                            
                            <td class="px-6 py-2.5 text-xs text-right font-medium text-slate-800">
                                ₹{{ number_format($invoiceData['costs']['additional_charges']['damage_charges'], 2) }}
                            </td>
                        </tr>
                        @endif

                        @if($invoiceData['costs']['additional_charges']['fasttag_charges'] > 0)
                        <tr>
                            <td class="px-6 py-2.5 text-xs">
                                <div class="font-medium text-slate-600">FASTag Charges</div> 
                            </td>
                            
                            
                            <td class="px-6 py-2.5 text-xs text-right font-medium text-slate-800">
                                ₹{{ number_format($invoiceData['costs']['additional_charges']['fasttag_charges'], 2) }}
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
 @endif





                
               <div class="border border-slate-200 rounded-md mt-3">
                        <div class="bg-slate-50 px-6 py-3 border-b border-slate-200">
                            <h4 class="font-semibold text-slate-800 font-Funnel">Billing Summary</h4>
                        </div>
                        <div class="p-4">
                            <div class="bg-slate-50 rounded-md px-6 py-3">
                                <div class="space-y-4">

                                           <div class="flex justify-between py-3 text-xs border-b border-gray-200 border-dashed">
                  <span class="text-gray-700 font-Funnel font-semibold text-sm">Base Rate ({{$tripDuration}})</span>
                  <span class="  text-gray-800 font-Funnel font-semibold text-sm">₹ {{number_format(round($invoiceData['costs']["base_rental_cost"]),2)}}</span>
                </div>

                @if($bookingDetails->toairport == "yes")
                <!-- Airport Pick -->
                <div class="flex justify-between pb-2 font-Funnel font-semibold text-sm border-b border-gray-200 border-dashed" id="pickPriceBar">
                  <span class="text-gray-700">Airport Pick</span>
                  <span class="font-Funnel font-semibold text-sm text-gray-800 ">₹ 600.00</span>
                </div>
                @endif
                
                @if($bookingDetails->toairport == "yes")
                <!-- Airport Drop -->
                <div class="flex justify-between pb-2 font-Funnel font-semibold text-sm border-b border-gray-200 border-dashed" id="dropPriceBar">
                  <span class="text-gray-700">Airport Drop</span>
                  <span class="font-Funnel font-semibold text-sm text-gray-800">₹ 600.00</span>
                </div>
                @endif


                <div class="flex justify-between  ">
                  <span class="text-gray-700 pb-1 font-Funnel font-semibold text-sm ">Taxes & Fees (18%)</span>
                  <span class="font-Funnel font-semibold text-sm text-gray-800">₹ {{number_format(round(($totalHours * $bookingDetails->weekday_hourly_rate) * 0.18),2)}}</span>
                </div>


                @if($bookingDetails->discounted_amount > 0 && $bookingDetails->discounted_amount  != NULL)
                 
                <div class="flex justify-between  pb-2      border-b border-gray-200 border-dashed" id="dropPriceBar">
                  <span class="text-green-500 font-Funnel font-semibold text-sm  ">Discount</span>
                  <span class="font-Funnel font-semibold text-sm text-green-500 "> ₹ {{number_format(round($invoiceData['costs']["discount"]),2)}}</span>
                </div>
                @endif

                 <div class="mt-6 pt-4 ">
                  <div class="flex justify-between items-center bg-blue-50 px-2 py-3 rounded-lg">
                
                    <span class="font-semibold font-Funnel text-sm text-gray-800">Total Amount</span>
                    <span class="font-bold text-sm text-blue-800">₹ {{ number_format($invoiceData['costs']["grand_total"], 0) }}</span>
                  </div>
                </div>

                                  
                                </div>
                                

                                @if($invoiceData['costs']['returned_amount'] > 0)
                                <div class="mt-6 pt-6 border-t border-slate-200 border-dashed space-y-3 font-VietanamPro">
                                    {{-- <div class="flex justify-end items-center">
                                        <span class="text-slate-600 flex items-center font-semibold text-sm">
                                            <svg class="w-4 h-4 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                            </svg>
                                            Paid  
                                        </span>
                                     
                                    </div> --}}
                                    
                                    
                                    
                                    
                                    <div class="flex justify-between items-center font-VietanamPro">
                                        <span class="text-slate-600 font-Funnel font-semibold text-sm flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                                            </svg>
                                             Amount Returned
                                        </span>
                                        <span class="font-semibold text-sm font-Funnel text-blue-600">₹{{ number_format($invoiceData['costs']['returned_amount'], 2) }}</span>
                                    </div>
                                   
                    </div>
 @endif



                    </div>
                </div>
            </div>

            <!-- Terms & Conditions -->
            <div class="border border-slate-200 rounded-md bg-slate-50 mb-8 mt-4">
                <div class="px-6 py-3 border-b border-slate-200">
                    <h4 class="font-semibold text-slate-800 font-Funnel">Terms & Conditions</h4>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1   gap-4 text-xs font-VietanamPro text-slate-600">
                        <div class="space-y-1.5">
                            <p><span class="mr-1">•</span>  All payments are subject to applicable taxes and fees.</p>
                            <p><span class="mr-1">•</span>  Late return charges apply as per rental agreement.</p>
                            <p><span class="mr-1">•</span>  Vehicle must be returned in the same condition as received.</p>  
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center border-t border-slate-200 pt-4">
                <div  >
                    <h5 class="font-semibold text-slate-800  mt-2 font-VietanamPro flex items-center justify-center">  <svg class="size-4 mr-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M2 9.1371C2 14 6.01943 16.5914 8.96173 18.9109C10 19.7294 11 20.5 12 20.5C13 20.5 14 19.7294 15.0383 18.9109C17.9806 16.5914 22 14 22 9.1371C22 4.27416 16.4998 0.825464 12 5.50063C7.50016 0.825464 2 4.27416 2 9.1371Z" fill="#ff1a3c"></path> </g></svg>  
            Thank You For Choosing Goridez</h5>
                 </div>
            </div>
        </div>
    </div>
</body>
</html>

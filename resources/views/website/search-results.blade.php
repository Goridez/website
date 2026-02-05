 
@extends('website.layouts.main') 
@section('bodyID', 'searchresults')
@section('websitecontent') 


 
<x-searchresultsnav />
<!-- Main wrapper -->
<div class="min-h-screen  ">
  <!-- Keep your existing header here -->
 
  <!-- Main content area -->
  <div class="relative flex ">

  

   
   
    <!-- Main content with cars grid -->
    <div class="flex-1 ">
      <!-- Secondary navbar -->
      <div class="sticky   top-[4.86rem]  z-10 bg-white border-b border-gray-200 px-4 py-0 md:py-4">
        <div class="flex items-center justify-center">
          <div class="flex items-center justify-between space-x-4">
           
            <div class="  flex items-center justify-center   font-VietanamPro ">
              <div class="w-full max-w-5xl">
               <x-findcar :locationOptions="$locationOptions" :location="$location"  :starttrip="$start" :endtrip="$end"  />
              </div>
            </div>


          </div>
          
        </div>
      </div>

      

      <!-- Cars grid -->
      <div class="md:px-3.5 lg:px-10 py-5  ">

         {{-- ADDITIONAL LAYER --}}
        <div class="flex  items-center  justify-center lg:justify-between  ">
          
          <h4 class="font-semibold font-VietanamPro hidden lg:block text-sm"><i class="fa-duotone fa-party-horn mr-2 fa-lg text-emerald-500"></i> Found <span id="totalAvailableCars">{{count($availableCars)}} </span>  @if(count($availableCars) === 1) Car @else Cars @endif in {{$location->name}}  </h4>

          
        <div class="flex gap-3"> 
          <button type="button" class="py-3 px-4 inline-flex items-center gap-x-2 text-xs font-medium font-VietanamPro rounded-xl border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" aria-haspopup="dialog" aria-expanded="false" aria-controls="filter-modal" data-hs-overlay="#filter-modal">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" aria-hidden="true" role="presentation" focusable="false" style="display: block; fill: none; height: 16px; width: 16px; stroke: currentcolor; stroke-width: 3; overflow: visible;"><path fill="none" d="M7 16H3m26 0H15M29 6h-4m-8 0H3m26 20h-4M7 16a4 4 0 1 0 8 0 4 4 0 0 0-8 0zM17 6a4 4 0 1 0 8 0 4 4 0 0 0-8 0zm0 20a4 4 0 1 0 8 0 4 4 0 0 0-8 0zm0 0H3"></path></svg> Filters
          </button>


          
        

          <div class="flex   items-center space-x-2 border-red-500 focus:border-red-500 focus:ring-red-500" >
            <select id="sortCars"  data-hs-select='{
              "placeholder": "<span class=\"inline-flex w-44 font-VietanamPro text-xs items-center\"><i class=\"fa-regular fa-arrow-up-wide-short fa-lg mr-2\"></i> Sorting Order</span>",
                "toggleTag": "<button type=\"button\"><span data-title></span></button>",
              "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-auto lg:w-64 cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
              "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
              "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
              "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
            }' class="hidden"> 
              <option selected value="low_to_high">Price (Low To High) </option> 
              <option value="high_to_low">Price (High To Low) </option> 
            </select>
          </div>
        </div>

        </div>
        {{-- ADDITIONAL LAYER --}}

        @if(count($availableCars) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4   gap-8 mt-10 mb-10" id="vehicles-container">
          <!-- Car Card Template -->

         

         
          
          
          @foreach($availableCars as $car)
          <!-- Main Card Container -->
            <div style="box-shadow: rgba(0, 0, 0, 0.05) 0px 4px 12px;" 
     class="group relative p-4 bg-white rounded-xl overflow-hidden transition-all duration-200 hover:shadow-lg hover:-translate-y-1 mt-4">
     
              <div class="relative mb-3 h-60 w-full overflow-hidden rounded-2xl    transition-all">
                  <!-- Car Image with Hover Zoom -->
                  <div class="h-full w-full flex items-center justify-center transition-all duration-300 group-hover:scale-105 relative">
                      <img src="{{Storage::url($car->thumbnail)}}" 
                         class="h-full w-full object-contain transition-transform duration-300 group-hover:scale-105"
                         alt="{{ $car->name }}" loading="lazy">
                  </div>
              </div>
          
              <!-- Details Section -->
              <div class="space-y-1.5">
                  <!-- Title & Rating Section -->
                  <div class="flex items-center justify-between">
                      <h3 class="truncate font-semibold font-VietanamPro">{{ $car->name }}</h3>
                      
                  </div>
          
                  <!-- Car Specifications -->
                  <p class="text-gray-500 text-xs font-Poppins font-medium">{{ ucfirst($car->transmission) }} • {{ ucfirst($car->fuel_type) }} • {{ $car->seats }} Seater</p>
          
                  <!-- Variant Selection -->
                  <div class="mt-3 mb-2">
                      <div class="variant-options flex flex-wrap gap-2">
                          @foreach($car->variants as $index => $variant)
                              <label class="variant-option {{ !$variant['is_available'] ? 'opacity-50' : '' }}" 
                                     title="{{ $variant['available_count'] }}/{{ $variant['total_count'] }} available">
                                  <input type="radio" name="variant_{{ $car->id }}" 
                                         class="variant-radio hidden" 
                                         value="{{ $variant['id'] }}"
                                         data-price="{{ $variant['total_price'] }}" 
                                         data-tax="{{ $variant['tax_amount'] }}"
                                         data-vehicle-detail-id="{{ $variant['vehicle_detail_id'] }}"
                                         data-ac="{{ $variant['ac'] }}"
                                         data-sunroof="{{ $variant['sunroof'] }}"
                                         data-music-system="{{ $variant['music_system'] }}"
                                         {{ $index == $car->default_variant_index ? 'checked' : '' }}
                                         {{ !$variant['is_available'] ? 'disabled' : '' }}>
                                  <span class="text-xs px-3 py-1.5 rounded-sm cursor-pointer inline-block relative
                                              {{ $index == $car->default_variant_index ? 'bg-GoridezRed text-white' : 'bg-gray-100 text-gray-700 ' }} 
                                              {{ !$variant['is_available'] ? '!cursor-not-allowed border border-gray-300 border-dashed' : '' }}">
                                      {{ $variant['name'] }}
                                      {{-- <span class="ml-1 text-[9px] {{ $index == $car->default_variant_index ? 'text-white/70' : 'text-gray-500' }}">
                                          ({{ $variant['available_count'] }}/{{ $variant['total_count'] }})
                                      </span> --}}
                                  </span>
                              </label>
                          @endforeach
                      </div>
                  </div>
               
                  <!-- Feature Badges -->
                  @php 
                      $defaultVariant = $car->variants[$car->default_variant_index];
                  @endphp
                  
                  <div class="feature-badges">
                      {!! $defaultVariant['ac'] == 'yes' ? '<p class="text-gray-700 text-[10px] mr-1 font-Poppins font-medium bg-gray-100 rounded-md px-3 py-1.5 inline feature-badge" data-feature="ac"> <i class="fa-regular fa-snowflake mt-4 mr-1 text-cyan-500"></i> AC </p>' : '' !!}
          
                      {!! $defaultVariant['sunroof'] == 'yes' ? '<p class="text-gray-700 text-[10px] mr-1 font-Poppins font-medium bg-gray-100 rounded-md px-3 py-1.5 inline feature-badge" data-feature="sunroof"> <i class="fa-duotone fa-sun mt-4 mr-1 text-amber-500"></i> Sunroof </p>' : '' !!}
          
                      {!! $defaultVariant['music_system'] == 'yes' ? '<p class="text-gray-700 text-[10px] mr-1 font-Poppins font-medium bg-gray-100 rounded-md px-3 py-1.5 inline feature-badge" data-feature="music_system"> <i class="fa-regular fa-speaker mt-4 mr-1 text-violet-500"></i> Music </p>' : '' !!}
                  </div>
               
                  <!-- Pricing & CTA Section -->
                  <div class="pt-2 font-VietanamPro flex items-center justify-between mt-4">
                      <!-- Price Details -->
                      <div class="price-container" data-vehicle-id="{{ $car->id }}">
                          <span class="font-semibold text-md text-gray-900">₹ {{ $defaultVariant['total_price'] }}   </span> 
                          <span class="ml-2 text-[10px] text-gray-500">+ ₹ {{ $defaultVariant['tax_amount'] }} taxes</span>
                      </div>
                      
                      <!-- Rent Now Button -->
                      <button class="bg-GoridezRed text-white px-4 py-2 rounded-3xl text-sm font-medium hover:scale-105 transition-all hover:shadow-rose-300/30 relative overflow-hidden rentNow" 
                              data-vehicleid="{{ $car->id }}"
                              data-variantid="{{ $defaultVariant['id'] }}"
                              data-vehicledetailid="{{ $defaultVariant['vehicle_detail_id'] }}"
                              data-starttrip="{{ $start }}"
                              data-endtrip="{{ $end }}"
                              data-location="{{ $location->name }}">
                          <!-- Button Shine Effect -->
                          <div class="absolute inset-0 bg-gradient-to-r from-white/0 to-white/20 opacity-0 hover:opacity-100 transition-opacity -rotate-45 w-1/2"></div>
                          <!-- Button Content -->
                          <div class="relative z-0 flex items-center gap-1 text-xs cursor-pointer">
                              <i class="fa-solid fa-bolt animate-pulse"></i>
                              Rent Now
                          </div>
                      </button>
                  </div>
              </div>
          
              <!-- Status Badges -->
           <div class="absolute left-3 top-3 w-full flex justify-between items-center gap-2">
  <!-- Availability Badge -->
  <span class="rounded-full bg-white px-3 py-1.5 text-[10px] shadow-lg font-Poppins flex items-center">
    <i class="fa-solid fa-check-circle text-green-500 mr-1 text-sm"></i> Available
  </span>
  
  <!-- Details Badge with Violet Gradient -->
  <span   class="cursor-pointer tariff_details_btn rounded-full mr-5 bg-gradient-to-tr from-violet-500 to-fuchsia-600 text-white px-3 py-1.5 text-[10px] shadow-lg font-Poppins flex items-center">
    <i class="fa-regular fa-circle-info fa-lg mr-1"></i> Details
  </span>
</div>
          </div>
          
          @endforeach
          
          <!-- Add JavaScript for variant selection -->
          
          

          

           
          <!-- Repeat car cards as needed -->
        </div>
        @else

         
        @endif

         
        
      </div> 
    </div> 
  </div>


<!-- Mobile filter sidebar -->
<div id="mobile-filter-sidebar" class="fixed inset-0 z-50 lg:hidden transform translate-x-[-100%] transition-transform duration-300">
  <div class="absolute inset-0 bg-gray-500 bg-opacity-75"></div>
  <div class="relative bg-white w-64 h-full">
    <!-- Mobile filter content (copy from desktop sidebar) -->
  </div>
</div>

 




 




<div id="filter-modal"   class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="hs-scale-animation-modal-label">
  <div class="hs-overlay-animation-target hs-overlay-open:scale-100 hs-overlay-open:opacity-100 scale-95 opacity-0 ease-in-out transition-all duration-200 sm:max-w-lg sm:w-full m-3 sm:mx-auto min-h-[calc(100%-56px)] flex items-center">
    <div class="w-full flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
     <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="filter-modal-label" class="font-bold text-gray-800 dark:text-white font-Funnel">
          Filter
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#filter-modal">
          <span class="sr-only">Close</span>
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
      <div class="p-4 overflow-y-auto"> 
        {{-- MODAL BODY START --}}

            @foreach ($locationOptions as $option) 
            @if($location->name == $option->name ) 
            <input type="hidden" id="location_id_filter" type="text" value="{{$option->id}}">
            @endif
            @endforeach
            <input type="hidden" id="start_trip_filter" type="text" value="{{$start}}"> 
            <input type="hidden"  id="end_trip_filter" type="text" value="{{$end}}">

      

         <div class="hs-accordion active  pt-1 pb-3" id="fuel-accordion-1">
            <!-- Accordion button -->
            <button type="button"
                    class="hs-accordion-toggle group w-full flex items-center justify-between font-medium mb-2 text-sm"
                    aria-controls="fuel-collapse-1"
                    data-hs-accordion-always-open
            >
              <h4 class="font-Rubik text-gray-800">
                <i class="fa-regular fa-gas-pump mr-1"></i> Fuel Type
              </h4>
              <span class="hs-accordion-active:rotate-180 transition-transform duration-200">
                <i class="fa-light fa-angle-down fa-lg"></i>
              </span>
            </button>
          
            <!-- Accordion content -->
            <div id="fuel-collapse-1"
                 class="hs-accordion-content font-Funnel  w-full overflow-hidden transition-[height] duration-300"
                 aria-labelledby="fuel-accordion-1"
            >
              <div class="grid grid-cols-2 gap-4 py-3 px-2">
                <label class="flex items-center">
                  <input type="checkbox"
                  value="petrol"
                  name="fuel[]"
                           class="peer h-4.5 w-4.5 cursor-pointer transition-all appearance-none rounded-sm  border border-slate-300 focus:ring-rose-600 checked:bg-rose-500 checked:border-rose-500">
                  <span class="ml-2 text-sm text-gray-800">Petrol</span>
                </label>
                <label class="flex items-center">
                  <input type="checkbox"
                  value="diesel"
                  name="fuel[]"
                           class="peer h-4.5 w-4.5 cursor-pointer transition-all appearance-none rounded-sm  border border-slate-300 focus:ring-rose-600 checked:bg-rose-500 checked:border-rose-500">
                  <span class="ml-2 text-sm text-gray-800">Diesel</span>
                </label>
              </div>
            </div>
          </div>


          <div class="hs-accordion active border-t border-dashed border-gray-200 pt-6 pb-5" id="seating-accordion">
    <button type="button"
            class="hs-accordion-toggle group w-full flex items-center justify-between font-medium mb-2 text-sm"
            aria-controls="seating-content">
      <h4 class="font-Rubik text-gray-800">
        <i class="fa-regular fa-loveseat mr-1"></i> Seating Capacity
      </h4>
      <span class="hs-accordion-active:rotate-180 transition-transform duration-200">
        <i class="fa-light fa-angle-down fa-lg"></i>
      </span>
    </button>

    <div id="seating-content"
         class="hs-accordion-content   w-full overflow-hidden transition-[height] duration-300">
      <div class="grid grid-cols-2 gap-4 py-3 px-2">
        <label class="flex items-center">
          <input type="checkbox" 
              name="seats[]"
          value="5"
                      class="peer h-4.5 w-4.5 cursor-pointer transition-all appearance-none rounded-sm  border border-slate-300 focus:ring-rose-600 checked:bg-rose-500 checked:border-rose-500">
          <span class="ml-2 text-sm text-gray-800 font-Funnel">5 Seater</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
          name="seats[]"
          value="7"
                    class="peer h-4.5 w-4.5 cursor-pointer transition-all appearance-none rounded-sm  border border-slate-300 focus:ring-rose-600 checked:bg-rose-500 checked:border-rose-500">
          <span class="ml-2 text-sm text-gray-800 font-Funnel">7 Seater</span>
        </label>
      </div>
    </div>
  </div>




  <!-- Categories Accordion -->
  <div class="hs-accordion active border-t border-dashed border-gray-200 pt-6 pb-5" id="categories-accordion">
    <button type="button"
        class="hs-accordion-toggle group w-full flex items-center justify-between font-medium mb-2 text-sm"
        aria-controls="categories-content">
        <h4 class="font-Rubik text-gray-800">
            <i class="fa-regular fa-code-branch mr-1"></i> Manufacturers
        </h4>
        <span class="hs-accordion-active:rotate-180 transition-transform duration-200">
            <i class="fa-light fa-angle-down fa-lg"></i>
        </span>
    </button>

    <div id="categories-content"
        class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300">
        <div class="grid grid-cols-2 gap-5 py-3 px-2">
            @foreach($manufacturers as $manufacturer)
                <label class="flex items-center ">
                    <input type="checkbox"
                           name="manufacturer[]"
                           value="{{ $manufacturer->id }}"
                           class="peer h-4.5 w-4.5 cursor-pointer transition-all appearance-none rounded-sm  border border-slate-300 focus:ring-rose-600 checked:bg-rose-500 checked:border-rose-500">
                    <span class="ml-2 text-sm text-gray-800  font-Funnel ">{{ $manufacturer->name }}</span>
                </label>
            @endforeach
        </div>
    </div>
</div>



  <!-- Transmission Accordion -->
  <div class="hs-accordion active border-t border-dashed border-gray-200 pt-6 pb-2" id="transmission-accordion">
    <button type="button"
            class="hs-accordion-toggle group w-full flex items-center justify-between font-medium mb-2 text-sm"
            aria-controls="transmission-content">
      <h4 class="font-Rubik text-gray-800">
        <i class="fa-regular fa-engine mr-1"></i> Transmission
      </h4>
      <span class="hs-accordion-active:rotate-180 transition-transform duration-200">
        <i class="fa-light fa-angle-down fa-lg"></i>
      </span>
    </button>

    <div id="transmission-content"
         class="hs-accordion-content   w-full overflow-hidden transition-[height] duration-300">
      <div class="grid grid-cols-2 gap-4 py-3 px-2">
        <label class="flex items-center">
          <input type="checkbox" 
              name="transmission[]"
           value="manual"
              class="peer h-4.5 w-4.5 cursor-pointer transition-all appearance-none rounded-sm  border border-slate-300 focus:ring-rose-600 checked:bg-rose-500 checked:border-rose-500">
          <span class="ml-2 text-sm text-gray-800 font-Funnel">Manual</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
          name="transmission[]"
          value="automatic"
              class="peer h-4.5 w-4.5 cursor-pointer transition-all appearance-none rounded-sm  border border-slate-300 focus:ring-rose-600 checked:bg-rose-500 checked:border-rose-500">
          <span class="ml-2 text-sm text-gray-800 font-Funnel">Automatic</span>
        </label>
      </div>
    </div>
  </div>

          


          {{-- MODAL BODY END --}}
      </div>
      <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-neutral-700">
        
        <button id="show-cars-btn" class="py-3 px-6 w-40 h-12   inline-flex items-center justify-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-[#222222] hover:bg-black text-white font-VietanamPro   focus:outline-hidden   disabled:opacity-50 disabled:pointer-events-none" @if(count($availableCars) == 0) disabled @endif>
         <span id="total-cars-count"> Show {{count($availableCars)}}  Cars</span>
        </button>
      </div>
    </div>
  </div>
</div>







<div id="findCar-modal" class="hs-overlay hidden size-full fixed top-0 start-0 !z-100 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="findCar-label">
  <div class="hs-overlay-open:mt-0 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-10 opacity-0 transition-all max-w-full max-h-full h-full">
    <div class="flex flex-col bg-white pointer-events-auto max-w-full max-h-full h-full dark:bg-neutral-800">
      <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="findCar-label" class="font-bold font-Funnel text-gray-800 dark:text-white">
         <i class="fa-light fa-magnifying-glass-location fa-flip-horizontal mr-1"></i> Find Your Car
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#findCar-modal">
          <span class="sr-only">Close</span>
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
      <div class="p-4 overflow-y-auto bg-white">
         <form class="block md:hidden inPageSearchForm">
  <!-- Location -->
  <label for="location" class="block text-md font-medium font-Funnel text-gray-800 mb-0.5 mt-4">
    <i class="fa-regular fa-location-dot mr-1"></i> Where
  </label>
  <select required name="location"
    data-hs-select='{
      "placeholder": "<span class=\"inline-flex w-44 font-VietanamPro text-xs items-center\"><i class=\"fa-regular fa-arrow-up-wide-short fa-lg mr-2\"></i> Sorting Order</span>",
      "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
      "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap mt-4 font-VietanamPro !w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
      "dropdownClasses": "mt-2 z-50 font-VietanamPro w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
      "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
      "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
      "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
    }'
    class="hidden"
  >
    <option value="">Select Location</option>
    @foreach ($locationOptions as $option)
    <option value="{{ $option->id }}" {{ $location->name == $option->name ? 'selected' : '' }}>
      {{ $option->name }}
    </option>
    @endforeach
  </select>

  <!-- Calendar Pair Container -->
  <div class="calendar-pair">
    <!-- Pickup DateTime -->
    <label for="pickup" class="block text-md font-medium font-Funnel text-gray-800 mb-0.5 mt-8">
      <i class="fa-regular fa-suitcase-rolling mr-1"></i> Start Trip
    </label>
    <input
      class="pickup w-full mt-2 bg-gray-100 ml-0 px-4 py-3 rounded-lg font-VietanamPro text-md border-none text-sm text-gray-900 focus:outline-none cursor-pointer"
      style="outline: none !important; box-shadow: none !important; border-color: transparent !important; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
      type="text"
      placeholder="Select date"
      name="starttrip"
      value="{{$start->format('d-m-Y h:i A')}}"
      readonly
      required
    >

    <!-- Dropoff DateTime -->
    <label for="dropoff" class="block text-md font-medium font-Funnel text-gray-800 mb-0.5 mt-8">
      <i class="fa-regular fa-hourglass-end mr-1"></i> End Trip
    </label>
    <input
      class="dropoff w-full mt-2 bg-gray-100 ml-0 px-4 py-3 rounded-lg font-VietanamPro text-md border-none text-sm text-gray-900 focus:outline-none cursor-pointer"
      style="outline: none !important; box-shadow: none !important; border-color: transparent !important; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
      type="text"
      placeholder="Select date"
      name="endtrip"
      value="{{$end->format('d-m-Y h:i A')}}"
      readonly
      required
    >
  </div>

  <!-- Search Button -->
  <button
    type="submit" 
    class="findcar font-Funnel text-white z-50 rounded-lg bg-[#1f1f1f] px-8 py-3.5 w-full mt-7 transition-all duration-300 shadow-md hover:shadow-lg flex items-center justify-center gap-2 transform hover:scale-105 cursor-pointer text-md"
  >
    Search <i class="fa-solid fa-arrow-right-long ml-1"></i>
  </button>
</form>
      </div> 
    </div>
  </div>
</div>  

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('change', function (e) {
        if (e.target.matches('.variant-radio')) {
            const radio = e.target;
            const variantOption = radio.closest('.variant-option');
            const cardContainer = variantOption.closest('.group');
            const allOptions = variantOption.closest('.variant-options').querySelectorAll('.variant-option span');

             
            allOptions.forEach(span => {
                span.classList.remove('bg-GoridezRed', 'text-white');
                span.classList.add('bg-gray-100', 'text-gray-700');

                const counter = span.querySelector('span');
                if (counter) {
                    counter.classList.remove('text-white/70');
                    counter.classList.add('text-gray-500');
                }
            });

           
            const selectedSpan = variantOption.querySelector('span');
            selectedSpan.classList.remove('bg-gray-100', 'text-gray-700');
            selectedSpan.classList.add('bg-GoridezRed', 'text-white');

            const counter = selectedSpan.querySelector('span');
            if (counter) {
                counter.classList.remove('text-gray-500');
                counter.classList.add('text-white/70');
            }

            
            const vehicleId = radio.name.split('_')[1];
            const priceContainer = document.querySelector(`.price-container[data-vehicle-id="${vehicleId}"]`);
            const price = radio.dataset.price;
            const tax = radio.dataset.tax;

            if (priceContainer) {
                priceContainer.innerHTML = `
                    <span class="font-semibold text-md text-gray-900">₹ ${price} </span> 
                    <span class="ml-2 text-[10px] text-gray-500">+ ₹ ${tax} taxes</span>
                `;
            }

            
            const rentButton = cardContainer.querySelector('.rentNow');
            if (rentButton) {
                rentButton.dataset.variantid = radio.value;
                rentButton.dataset.vehicledetailid = radio.dataset.vehicleDetailId;
            }

        
            const featureBadges = cardContainer.querySelector('.feature-badges');
            let badgesHTML = '';

            if (radio.dataset.ac === 'yes') {
                badgesHTML += '<p class="text-gray-700 text-[10px] mr-1 font-Poppins font-medium bg-gray-100 rounded-md px-3 py-1.5 inline feature-badge" data-feature="ac"> <i class="fa-regular fa-snowflake mt-4 mr-1 text-cyan-500"></i> AC </p>';
            }

            if (radio.dataset.sunroof === 'yes') {
                badgesHTML += '<p class="text-gray-700 text-[10px] mr-1 font-Poppins font-medium bg-gray-100 rounded-md px-3 py-1.5 inline feature-badge" data-feature="sunroof"> <i class="fa-duotone fa-sun mt-4 mr-1 text-amber-500"></i> Sunroof </p>';
            }

            if (radio.dataset.musicSystem === 'yes') {
                badgesHTML += '<p class="text-gray-700 text-[10px] mr-1 font-Poppins font-medium bg-gray-100 rounded-md px-3 py-1.5 inline feature-badge" data-feature="music_system"> <i class="fa-regular fa-speaker mt-4 mr-1 text-violet-500"></i> Music </p>';
            }

            if (featureBadges) {
                featureBadges.innerHTML = badgesHTML;
            }
        }
    });
});
</script>

<div id="car-details-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="car-details-modal-label">
  <div class="hs-overlay-animation-target hs-overlay-open:scale-100 hs-overlay-open:opacity-100 scale-95 opacity-0 ease-in-out transition-all duration-200 md:max-w-2xl md:w-full m-3 md:mx-auto min-h-[calc(100%-3.5rem)] flex items-center">
    <div class="w-full flex flex-col bg-white border-none shadow-sm rounded-3xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70 max-h-[90vh]">
      
      <div class="flex justify-between items-center py-4 px-6 ">
        <h3 id="car-details-modal-label" class="font-Funnel font-medium text-gray-800 dark:text-white">
          Car Details
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#car-details-modal">
          <span class="sr-only">Close</span>
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
      <div class="p-4 overflow-y-auto no-scrollbar">
         
<!-- End Slider -->
<div class="bg-gray-50 px-4 pb-4  rounded-3xl">

<h5 class="font-Funnel font-bold text-sm text-gray-600"><i class="fa-regular   fa-bullseye-pointer "></i> Terms & Conditions</h5>
<ul class="text-gray-500 text-sm font-VietanamPro space-y-3 mt-5">
  
  <li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Customer will be held liable to any Challan for exceeding speed, no parking, drink and drive or any violation of traffic rules and regulations.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Customer will be held liable for any Scratch or dent on the car depending upon the severity of damage from Rs.3000-5000 (for hatchback) to Rs.5000-8000 (for compact SUV/SUV/Sedan) per panel.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Customer will be held liable for any accidental damages up to Rs.20,000 for Hatchback, 30,000 for Compact SUV & 50,000 for SUV. The customer should not be under the influence of alcohol/drugs and won't use these substances during the trip. If an accident occurs under the influence of alcohol/drugs, the customer will be fully liable for damage to the car or, if the car is found to be completely damaged, the Insured Declared Value (IDV) of the insurance has to be paid by the customer in such a case.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Customer will be held liable if the clutch assembly is found burnt/damaged due to half clutch engagement.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Customer will be liable for towing charges for clutch assembly overhaul or in case of an accident.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Customer will be held liable for torn/damaged tyres during the trip and will pay the full amount.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Customer shall take full accountability for risks associated with using the vehicle and in case of any accident or incident, the customer will not claim any financial or non-financial damages to the company or its employees.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Customer shall not carry, sell or do any other illicit activity in the said vehicle.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Customer shall not use the vehicle for any activity which is not permissible in the eyes of the law.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Customer will be held liable for injury, disability, death, loss, or damage of third parties as well as themselves & co-passengers during the trip.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Fuel level should be at the same level at the time of receiving the car. No adjustment/refund for additional fuel at the time of dropping.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Full payment at the time of pickup & no refund in case the vehicle is returned before the mentioned date of return.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Booking amount is non-refundable in any circumstances.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Km capping per day is 300 Km/day, exceeding that Rs.5 per km for hatchbacks and Rs.7 per km for SUVs will be charged.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Car pick and drop time will be done between 7:00 AM to 10:00 PM.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Extra hours will be charged at 10% of the car’s rent.</span>
</li>
<li class="flex items-start gap-2">
    <i class="fa-duotone fa-circle-caret-right  mt-1"></i> 
    <span>Go Ridez Tours & Travels will not be liable for any illicit activities, loss of property & life during the trip.</span>
</li>

</ul>

</div>

             
      </div>
      <div class="flex justify-end items-center gap-x-2 py-3 px-4  ">
        <button type="button" class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-full border border-gray-200 bg-white text-gray-600 shadow-sm hover:bg-gray-50  " >
          <i class="fa-regular fa-file-contract"></i> Download Agreement
        </button>
       
      </div>
    </div>
  </div>
</div>
  


  @include('website.partials.footer')
  @endsection
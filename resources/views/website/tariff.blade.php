@extends('website.layouts.main') 
@section('title', 'Self Drive Car Rental Service in Jorhat')
@section('bodyID', 'tariff')
 
 
@section('websitecontent')  
@include('website.partials.nav')
@section('customcss')
 <style>
    .top-categories__header {
    width: 100%;
    gap: 16px;
    margin: 0px;
    display: flex
;
    align-items: center;
    justify-content: center;
    padding: 0px;
}
    .needle-right {
        border-radius: 0px 4px 4px 0px;
        width: 100%;
        max-width: 64px;
        height: 4px;
        background: linear-gradient(90deg, #ECE7EB 0%, #2A0722 100%);
        -webkit-clip-path: polygon(0% 50%, 100% 0%, 100% 100%);
        clip-path: polygon(0% 50%, 100% 0%, 100% 100%);
        -webkit-transform: scaleX(-1);
        transform: scaleX(-1);
        display: block;
    }
    .owl-carousel-tempo .owl-item {
    display: flex;
    justify-content: center;
}

.owl-carousel-tempo .item {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}

.owl-nav {
  display: none;
}
</style>
@endsection
<!-- Hero -->
<div class="overflow-hidden relative">
  <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 pt-20">
      <div class="relative mx-auto max-w-[85rem] space-y-5 sm:space-y-10">
          <!-- Title -->
          <div class="text-center">
              <p class="text-xs font-semibold text-gray-500 uppercase mb-3">
                  Car Rental Service In Guwahati 
              </p>
              <div class="flex items-center justify-center gap-4">
                  <!-- Needle Left -->
                  <div class="h-1 w-full max-w-16 rounded-[4px_0_0_4px] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
                  <!-- Title -->
                  <h1 class="font-Funnel text-2xl font-bold text-gray-900 sm:text-3xl">
                      Choose Your Perfect Ride
                  </h1>
                  <!-- Needle Right -->
                  <div class="h-1 w-full max-w-16 -scale-x-100 rounded-[0_4px_4px_0] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
              </div>
          </div>
          <!-- End Title -->


 
          <div class="grid grid-cols-1 md:grid-cols-3  gap-6 mt-10 w-full ">
                  <select required id="tariffLocationSelect" name="location"
                    data-hs-select='{
              "placeholder": "<span class=\"inline-flex w-44 font-VietanamPro text-xs items-center\"><i class=\"fa-regular fa-arrow-up-wide-short fa-lg mr-2\"></i> Sorting Order</span>",
                "toggleTag": "<button type=\"button\"><span data-title></span></button>",
              "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
              "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
              "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
              "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
            }'
                    class="hidden w-full"
                  >
                    <option value="">Select Location</option>
                    @foreach ($locationOptions as $option)
                     <option value="{{ $option->id }}" @if (ucfirst($option->name) == "Guwahati") selected @endif>
                     {{ $option->name }}
                     </option>
                    @endforeach
                  </select>
             
        
{{--  --}}
        <div class="relative md:col-span-2  w-full"> 
             <button class="owl-prev-category absolute top-1.5 -left-3 shadow-lg flex items-center justify-center w-10 h-10 rounded-full bg-white border border-gray-200 hover:bg-gray-50 z-50">
             <i class="fa-regular fa-angle-left"></i>
             </button>
             <button class="owl-next-category absolute top-1.5 -right-3 shadow-lg  flex items-center justify-center w-10 h-10 rounded-full bg-white border border-gray-200 hover:bg-gray-50 z-50">
             <i class="fa-regular fa-angle-right"></i>
            </button>
             <div class="category-slider owl-carousel owl-theme font-VietanamPro w-full">
               @foreach($categories as $category)
               <div class="item ">  
                  <label class="category-label block text-center p-4 bg-white   cursor-pointer  border border-gray-200 rounded-full text-xs" 
                  for="{{ $category->id }}">
                  {{ $category->name }}
                </label>
              <input type="radio" name="category" class="radio-custom hidden" 
               value="{{ $category->id }}" id="{{ $category->id }}" />
              </div>
            @endforeach
            </div> 
        </div> 
{{--  --}}



       </div>  




















        <!-- Card Grid -->
         <div class="relative max-w-[85rem] h-auto lg:h-[80vh] py-10   lg:px-8 lg:py-14">


             <button class="owl-prev-tariff absolute top-1/3 -left-3 shadow-lg flex items-center justify-center w-10 h-10 rounded-full bg-white border border-gray-200 hover:bg-gray-50 z-50">
             <i class="fa-regular fa-angle-left"></i>
             </button>
             <button class="owl-next-tariff absolute top-1/3 -right-3 shadow-lg  flex items-center justify-center w-10 h-10 rounded-full bg-white border border-gray-200 hover:bg-gray-50 z-50">
             <i class="fa-regular fa-angle-right"></i>
            </button>
          <!-- Card 1 -->

           <div class="owl-carousel-tariff owl-carousel owl-theme font-VietanamPro" id="owlTariffContainer">
                    

           </div>
          

        </div>
        <!-- End Card Grid -->

        <!-- SVG Element (Left) -->
        <div class="absolute top-50 -left-16 transform -rotate-30 -translate-y-1/2 -translate-x-4 md:-translate-x-8 lg:-translate-x-12 hidden lg:block" aria-hidden="true">
            <svg class="w-48 h-auto md:w-30  "   viewBox="0 0 717 653" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M170.176 228.357C177.176 230.924 184.932 227.329 187.498 220.329C190.064 213.329 186.47 205.574 179.47 203.007L170.176 228.357ZM98.6819 71.4156L85.9724 66.8638L85.8472 67.2136L85.7413 67.5698L98.6819 71.4156ZM336.169 77.9736L328.106 88.801L328.288 88.9365L328.475 89.0659L336.169 77.9736ZM616.192 128.685C620.658 122.715 619.439 114.254 613.469 109.788L516.183 37.0035C510.213 32.5371 501.753 33.756 497.286 39.726C492.82 45.696 494.039 54.1563 500.009 58.6227L586.485 123.32L521.788 209.797C517.322 215.767 518.541 224.227 524.511 228.694C530.481 233.16 538.941 231.941 543.407 225.971L616.192 128.685ZM174.823 215.682C179.47 203.007 179.475 203.009 179.48 203.011C179.482 203.012 179.486 203.013 179.489 203.014C179.493 203.016 179.496 203.017 179.498 203.018C179.501 203.019 179.498 203.018 179.488 203.014C179.469 203.007 179.425 202.99 179.357 202.964C179.222 202.912 178.991 202.822 178.673 202.694C178.035 202.437 177.047 202.026 175.768 201.456C173.206 200.314 169.498 198.543 165.106 196.099C156.27 191.182 144.942 183.693 134.609 173.352C114.397 153.124 97.7311 122.004 111.623 75.2614L85.7413 67.5698C68.4512 125.748 89.856 166.762 115.51 192.436C128.11 205.047 141.663 213.953 151.976 219.692C157.158 222.575 161.591 224.698 164.777 226.118C166.371 226.828 167.659 227.365 168.578 227.736C169.038 227.921 169.406 228.065 169.675 228.168C169.809 228.22 169.919 228.261 170.002 228.293C170.044 228.309 170.08 228.322 170.109 228.333C170.123 228.338 170.136 228.343 170.147 228.347C170.153 228.349 170.16 228.352 170.163 228.353C170.17 228.355 170.176 228.357 174.823 215.682ZM111.391 75.9674C118.596 55.8511 137.372 33.9214 170.517 28.6833C204.135 23.3705 255.531 34.7533 328.106 88.801L344.233 67.1462C268.876 11.0269 210.14 -4.91361 166.303 2.01428C121.993 9.01681 95.9904 38.8917 85.9724 66.8638L111.391 75.9674ZM328.475 89.0659C398.364 137.549 474.018 153.163 607.307 133.96L603.457 107.236C474.34 125.837 406.316 110.204 343.864 66.8813L328.475 89.0659Z" fill="currentColor" class="fill-cyan-500 dark:fill-white"/>
                 
                <path d="M229.298 165.61C225.217 159.371 216.85 157.621 210.61 161.702C204.371 165.783 202.621 174.15 206.702 180.39L229.298 165.61ZM703.921 410.871C711.364 410.433 717.042 404.045 716.605 396.602L709.47 275.311C709.032 267.868 702.643 262.189 695.2 262.627C687.757 263.065 682.079 269.454 682.516 276.897L688.858 384.71L581.045 391.052C573.602 391.49 567.923 397.879 568.361 405.322C568.799 412.765 575.187 418.444 582.63 418.006L703.921 410.871ZM206.702 180.39C239.898 231.14 343.567 329.577 496.595 322.758L495.394 295.785C354.802 302.049 259.09 211.158 229.298 165.61L206.702 180.39ZM496.595 322.758C567.523 319.598 610.272 335.61 637.959 353.957C651.944 363.225 662.493 373.355 671.17 382.695C675.584 387.447 679.351 391.81 683.115 396.047C686.719 400.103 690.432 404.172 694.159 407.484L712.097 387.304C709.691 385.166 706.92 382.189 703.298 378.113C699.837 374.217 695.636 369.362 690.951 364.319C681.43 354.07 669.255 342.306 652.874 331.451C619.829 309.553 571.276 292.404 495.394 295.785L496.595 322.758Z" fill="currentColor" class="fill-orange-500"/>
              </svg>
        </div>
        <!-- End SVG Element (Left) -->

        <!-- SVG Element (Right) -->
        <div class="absolute bottom-0 -right-45 transform -translate-y-1/2 -translate-x-4 md:-translate-x-8 lg:-translate-x-12" aria-hidden="true">
          <svg class="w-48 h-auto md:w-48  " width="1115" height="636" viewBox="0 0 1115 636" fill="none" xmlns="http://www.w3.org/2000/svg">
             
            <path d="M451.609 382.417C446.219 388.708 446.95 398.178 453.241 403.567L555.763 491.398C562.054 496.788 571.524 496.057 576.913 489.766C582.303 483.474 581.572 474.005 575.281 468.615L484.15 390.544L562.222 299.413C567.612 293.122 566.881 283.652 560.59 278.263C554.299 272.873 544.829 273.604 539.44 279.895L451.609 382.417ZM837.202 559.655C841.706 566.608 850.994 568.593 857.947 564.09C864.9 559.586 866.885 550.298 862.381 543.345L837.202 559.655ZM464.154 407.131C508.387 403.718 570.802 395.25 638.136 410.928C704.591 426.401 776.318 465.66 837.202 559.655L862.381 543.345C797.144 442.631 718.724 398.89 644.939 381.709C572.033 364.734 504.114 373.958 461.846 377.22L464.154 407.131Z" fill="currentColor" class="fill-cyan-500"/>
            <path d="M447.448 0.194357C439.203 -0.605554 431.87 5.43034 431.07 13.6759L418.035 148.045C417.235 156.291 423.271 163.623 431.516 164.423C439.762 165.223 447.095 159.187 447.895 150.942L459.482 31.5025L578.921 43.0895C587.166 43.8894 594.499 37.8535 595.299 29.6079C596.099 21.3624 590.063 14.0296 581.818 13.2297L447.448 0.194357ZM1086.03 431.727C1089.68 439.166 1098.66 442.239 1106.1 438.593C1113.54 434.946 1116.62 425.96 1112.97 418.521L1086.03 431.727ZM434.419 24.6572C449.463 42.934 474.586 81.0463 521.375 116.908C568.556 153.07 637.546 187.063 742.018 200.993L745.982 171.256C646.454 157.985 582.444 125.917 539.625 93.0974C496.414 59.978 474.537 26.1903 457.581 5.59138L434.419 24.6572ZM742.018 200.993C939.862 227.372 1054.15 366.703 1086.03 431.727L1112.97 418.521C1077.85 346.879 956.138 199.277 745.982 171.256L742.018 200.993Z" fill="currentColor" class="fill-gray-800"/>
          </svg>
        </div>
        <!-- End SVG Element (Right) -->
      </div>
    </div>
  </div>
  <!-- End Hero -->

 


 
  
<x-testimonial />
<x-faq />
<x-featurebooking />
@include('website.partials.footer') 


 
<div id="car-details-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="car-details-modal-label">
  <div class="hs-overlay-animation-target hs-overlay-open:scale-100 hs-overlay-open:opacity-100 scale-95 opacity-0 ease-in-out transition-all duration-200 md:max-w-2xl md:w-full m-3 md:mx-auto min-h-[calc(100%-3.5rem)] flex items-center">
    <div class="w-full flex flex-col bg-white border-none shadow-sm rounded-3xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70 max-h-[90vh]">
      
      <div class="flex justify-between items-center py-4 px-6 ">
        <h3 id="car-details-modal-label" class="font-VietanamPro font-medium text-gray-800 dark:text-white">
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
      <div class="p-4 overflow-y-auto">
         
<!-- End Slider -->
<div class="bg-gray-50 p-4 rounded-3xl">

<h5 class="font-Poppins font-bold text-sm text-gray-600"><i class="fa-regular   fa-bullseye-pointer "></i> Terms & Conditions</h5>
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
  
@endsection
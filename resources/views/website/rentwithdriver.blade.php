@extends('website.layouts.main') 
@section('title', 'Car Rental With Driver in Guwahati')
@section('bodyID', 'rentwithdriver')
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
</style>
@endsection
 <!-- ========== MAIN CONTENT ========== -->
 <main id="content">
    <div class="overflow-hidden">
      <!-- Hero -->
      <div class="relative">
        <!-- Gradients -->
        <div aria-hidden="true" class="flex absolute -bottom-38 end-0 -z-10">
          <div class="bg-rose-400 opacity-30 blur-3xl w-120 h-120"></div>
          <div class="bg-cyan-100 opacity-90 blur-3xl w-64 h-64 transform translate-y-32"></div>
        </div>

        <div aria-hidden="true" class="flex absolute -top-48 start-0 -z-10">
            <div class="bg-rose-400 opacity-30 blur-3xl w-96 h-96"></div>
            <div class="bg-amber-200 opacity-90 blur-3xl w-64 h-64 transform translate-y-32"></div>
          </div>
        <!-- End Gradients -->
        
        <div class="max-w-7xl px-4 pt-10 sm:px-6 lg:px-8 lg:pt-0 mx-auto  py-10 lg:py-0">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <!-- Left Column - Title -->
            <div class="lg:pr-6">
              <h1 class="text-3xl leading-tight   md:text-4xl md:leading-tight lg:text-5xl lg:leading-tight bg-gradient-to-r from-rose-600 to-amber-600 bg-clip-text text-transparent font-Funnel font-extrabold">Car Rental With Driver</h1>
              <p class="mt-4 text-md text-gray-500 font-VietanamPro">Car rental with driver in Guwahati for smooth, stress-free travel. Flexible packages, expert drivers. </p>
              
                <div class="mt-5 font-VietanamPRo ">
  <nav class="flex gap-y-2 no-scrollbar lg:gap-y-0 gap-x-2 shadow-[0_8px_30px_rgb(0,0,0,0.12)] flex-row p-2  bg-white font-sans overflow-x-auto scrollbar-hide snap-x snap-mandatory lg:inline-flex lg:overflow-x-visible rounded-full" aria-label="Tabs" role="tablist" aria-orientation="horizontal">
    <!-- Self Drive Car Rental -->
    <a href="{{route('index')}}" class="flex-shrink-0 -mb-px py-3 px-4 bg-slate-100  sm:px-8 inline-flex items-center justify-center gap-x-2 text-slate-800 text-xs lg:text-sm font-medium text-center hover:text-slate-700 focus:outline-none focus:text-slate-700 disabled:opacity-50 disabled:pointer-events-none active snap-center w-auto rounded-full">
      Self Drive Car Rental
    </a>

    <a href="{{route('rentwithdriver')}}" class="flex-shrink-0 -mb-px py-3 px-4 bg-red-500 sm:px-8 inline-flex items-center justify-center gap-x-2 text-white   text-xs lg:text-sm font-medium text-center snap-center w-auto rounded-full">
      Driver Car Rental
    </a>
    <!-- Car Rental With Driver -->
    <a href="{{route('tempotraveller')}}" class="flex-shrink-0 -mb-px py-3 px-6 bg-slate-100  sm:px-8 inline-flex items-center justify-center gap-x-2 text-slate-800 text-xs lg:text-sm font-medium text-center hover:text-slate-900 focus:outline-none focus:text-slate-900 disabled:opacity-50 disabled:pointer-events-none snap-center w-auto rounded-full">
      Tempo Traveller
    </a>
    <!-- Tempo Traveller -->
    
  </nav>
</div>
              
              
              
              
              
              
              <div class="mt-9 flex flex-col sm:flex-row gap-3">
                <a href="tel:+918761080440" class="inline-flex justify-center items-center gap-x-2 text-center bg-GoridezRed border border-transparent text-white text-sm font-medium rounded-full focus:outline-none focus:ring-2   focus:ring-offset-2 focus:ring-offset-white py-3 px-8 font-Poppins" href="#">
                    <i class="fa-light fa-phone-rotary"></i> Call Us
                </a>
                <a href="https://wa.me/+918761080440" target="_blank" class="inline-flex justify-center items-center gap-x-2 text-center border border-[#ec3323] text-sm text-GoridezRed rounded-full   hover:text-rose-900 outline-none ring-2 ring-[#ec3323] ring-offset-2  ring-offset-white py-2.5 px-8 font-Poppins  " href="#">
                  <i class="fa-brands fa-whatsapp"></i> WhatsApp
              </a>
              </div>
            </div>
            
            <!-- Right Column - Original Masonry Cards -->
            
             <!-- Masonry Cards -->
<div class="max-w-[90rem] px-4 py-10 sm:px-6 lg:px-0 lg:py-5 mx-auto hidden lg:block">
    <!-- Grid -->
    <div class="grid sm:grid-cols-10 gap-6">
      <div class="sm:self-end col-span-12 sm:col-span-7 md:col-span-8 lg:col-span-5 lg:col-start-3">
        <!-- Card -->
        <a class="group relative block rounded-xl overflow-hidden focus:outline-hidden" href="#">
          <div class="aspect-w-12 aspect-h-7 sm:aspect-none rounded-xl overflow-hidden">
            <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out rounded-xl w-full h-64 object-cover" src="https://images.unsplash.com/photo-1694933114200-3f8e27cf94c9?q=80&w=3003&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Masonry Cards Image">
          </div>
          {{-- <div class="absolute bottom-0 start-0 end-0 p-2 sm:p-4">
            <div class="text-sm font-semibold text-gray-800 rounded-lg bg-white p-4 md:text-xl">
              Workplace personalities
            </div>
          </div> --}}
        </a>
        <!-- End Card -->
      </div>
      <!-- End Col -->
  
      <div class="sm:self-end col-span-12 sm:col-span-5 md:col-span-4 lg:col-span-3">
        <!-- Card -->
        <a class="group relative block rounded-xl overflow-hidden focus:outline-hidden" href="#">
          <div class="aspect-w-12 aspect-h-7 sm:aspect-none rounded-xl overflow-hidden">
            <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out rounded-xl w-full object-cover" src="https://images.unsplash.com/photo-1626019240499-926f8bf154c8?q=80&w=3162&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Masonry Cards Image">
          </div>
           
        </a>
        <!-- End Card -->
      </div>
      <!-- End Col -->
  
      <div class="col-span-12 md:col-span-4">
        <!-- Card -->
        <a class="group relative block rounded-xl overflow-hidden focus:outline-hidden" href="#">
          <div class="aspect-w-12 aspect-h-7 sm:aspect-none rounded-xl overflow-hidden">
            <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out rounded-xl w-full object-cover" src="https://plus.unsplash.com/premium_photo-1683133731787-60b51a51a9e1?q=80&w=3270&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Masonry Cards Image">
          </div>
          
        </a>
        <!-- End Card -->
      </div>
      <!-- End Col -->
  
      <div class="col-span-12 sm:col-span-6 md:col-span-4">
        <!-- Card -->
        <a class="group relative block rounded-xl overflow-hidden focus:outline-hidden" href="#">
          <div class="aspect-w-12 aspect-h-7 sm:aspect-none rounded-xl overflow-hidden">
            <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out rounded-xl w-full object-cover" src="https://images.unsplash.com/photo-1710225395366-b0bfc6514eb0?q=80&w=987&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Masonry Cards Image">
          </div>
          
        </a>
        <!-- End Card -->
      </div>
      <!-- End Col -->
  
     
      <!-- End Col -->
    </div>
    <!-- End Grid -->
  </div>
  <!-- End Masonry Cards -->
           
          </div>
          
          <!-- Background Elements -->
          <div class="absolute top-1/2 start-1/2 -z-1 transform -translate-y-1/2 -translate-x-1/2 w-85 h-85 border border-dashed border-rose-200 rounded-full dark:border-violet-900/60"></div>
          <div class="absolute top-1/2 start-1/2 -z-1 transform -translate-y-1/2 -translate-x-1/2 w-[575px] h-[575px] border border-dashed border-orange-300 rounded-full opacity-80 dark:border-violet-900/60"></div>
          <div class="absolute top-1/2 start-1/2 -z-1 transform -translate-y-1/2 -translate-x-1/2 w-[840px] h-[840px] border border-dashed border-amber-300 rounded-full opacity-60 dark:border-violet-900/60"></div>
          <div class="absolute top-1/2 start-1/2 -z-1 transform -translate-y-1/2 -translate-x-1/2 w-[1080px] h-[1080px] border border-dashed border-orange-300 rounded-full opacity-40 dark:border-violet-900/60"></div>
       
        </div>
      </div>
      <!-- End Hero -->
    </div>
  </main>
  <!-- ========== END MAIN CONTENT ========== -->



 




<!-- Hero -->
<div class="overflow-hidden   relative">
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8  pt-20">
      <div class="relative mx-auto max-w-7xl grid space-y-5 sm:space-y-10">
        <!-- Title -->
        <div class="text-center">
          <p class="text-xs font-semibold text-gray-500 uppercase mb-3">
            Car Rental With Driver Fleet
          </p>
           
          <div class="flex w-full items-center justify-center gap-4 m-0 p-0">
            <!-- Needle Left -->
            <div class="block h-1 w-full max-w-16 rounded-[4px_0_0_4px] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
            
            <!-- Title -->
            <div class="font-Funnel text-2xl font-bold text-gray-900 sm:text-3xl">
              Choose Your Perfect Ride
            </div>
            
            <!-- Needle Right -->
            <div class="block h-1 w-full max-w-16 -scale-x-100 rounded-[0_4px_4px_0] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
          </div>

        </div>
        <!-- End Title -->

        <!-- Card Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 mt-6 gap-6 w-full">
          <!-- Card 1 -->
          <x-CarCard 
    :image="asset('images/tempo/dzire.png')" 
    :seat="5" 
    :fuel="'Petrol'" 
    :name="'Swift Dzire'" 
    :rate="'₹3,000 - ₹4,500'" 
    :detailsID="'car'" 
/>
 
        <x-CarCard 
        :image="asset('images/tempo/ertiga.webp')" 
        :seat="7" 
        :fuel="'DIesel'" 
        :name="'Ertiga'" 
        :rate="'₹4,000 - ₹5,500'"
        :detailsID="'car'"
         />

        <x-CarCard
         :image="asset('images/tempo/innovacrysta.jpg')" 
         :seat="8" 
        :fuel="'Diesel'" 
         :name="'Innova Crysta'" 
         :rate="'₹4,500 - ₹6,000'" 
         :detailsID="'car'" />
          

        </div>
        <!-- End Card Grid -->

        <!-- SVG Element (Left) -->
        <div class="absolute top-50 -left-24 transform -rotate-30 -translate-y-1/2 -translate-x-4 md:-translate-x-8 lg:-translate-x-12" aria-hidden="true">
            <svg class="w-48 h-auto md:w-30  "   viewBox="0 0 717 653" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M170.176 228.357C177.176 230.924 184.932 227.329 187.498 220.329C190.064 213.329 186.47 205.574 179.47 203.007L170.176 228.357ZM98.6819 71.4156L85.9724 66.8638L85.8472 67.2136L85.7413 67.5698L98.6819 71.4156ZM336.169 77.9736L328.106 88.801L328.288 88.9365L328.475 89.0659L336.169 77.9736ZM616.192 128.685C620.658 122.715 619.439 114.254 613.469 109.788L516.183 37.0035C510.213 32.5371 501.753 33.756 497.286 39.726C492.82 45.696 494.039 54.1563 500.009 58.6227L586.485 123.32L521.788 209.797C517.322 215.767 518.541 224.227 524.511 228.694C530.481 233.16 538.941 231.941 543.407 225.971L616.192 128.685ZM174.823 215.682C179.47 203.007 179.475 203.009 179.48 203.011C179.482 203.012 179.486 203.013 179.489 203.014C179.493 203.016 179.496 203.017 179.498 203.018C179.501 203.019 179.498 203.018 179.488 203.014C179.469 203.007 179.425 202.99 179.357 202.964C179.222 202.912 178.991 202.822 178.673 202.694C178.035 202.437 177.047 202.026 175.768 201.456C173.206 200.314 169.498 198.543 165.106 196.099C156.27 191.182 144.942 183.693 134.609 173.352C114.397 153.124 97.7311 122.004 111.623 75.2614L85.7413 67.5698C68.4512 125.748 89.856 166.762 115.51 192.436C128.11 205.047 141.663 213.953 151.976 219.692C157.158 222.575 161.591 224.698 164.777 226.118C166.371 226.828 167.659 227.365 168.578 227.736C169.038 227.921 169.406 228.065 169.675 228.168C169.809 228.22 169.919 228.261 170.002 228.293C170.044 228.309 170.08 228.322 170.109 228.333C170.123 228.338 170.136 228.343 170.147 228.347C170.153 228.349 170.16 228.352 170.163 228.353C170.17 228.355 170.176 228.357 174.823 215.682ZM111.391 75.9674C118.596 55.8511 137.372 33.9214 170.517 28.6833C204.135 23.3705 255.531 34.7533 328.106 88.801L344.233 67.1462C268.876 11.0269 210.14 -4.91361 166.303 2.01428C121.993 9.01681 95.9904 38.8917 85.9724 66.8638L111.391 75.9674ZM328.475 89.0659C398.364 137.549 474.018 153.163 607.307 133.96L603.457 107.236C474.34 125.837 406.316 110.204 343.864 66.8813L328.475 89.0659Z" fill="currentColor" class="fill-cyan-500 dark:fill-white"/>
                 
                <path d="M229.298 165.61C225.217 159.371 216.85 157.621 210.61 161.702C204.371 165.783 202.621 174.15 206.702 180.39L229.298 165.61ZM703.921 410.871C711.364 410.433 717.042 404.045 716.605 396.602L709.47 275.311C709.032 267.868 702.643 262.189 695.2 262.627C687.757 263.065 682.079 269.454 682.516 276.897L688.858 384.71L581.045 391.052C573.602 391.49 567.923 397.879 568.361 405.322C568.799 412.765 575.187 418.444 582.63 418.006L703.921 410.871ZM206.702 180.39C239.898 231.14 343.567 329.577 496.595 322.758L495.394 295.785C354.802 302.049 259.09 211.158 229.298 165.61L206.702 180.39ZM496.595 322.758C567.523 319.598 610.272 335.61 637.959 353.957C651.944 363.225 662.493 373.355 671.17 382.695C675.584 387.447 679.351 391.81 683.115 396.047C686.719 400.103 690.432 404.172 694.159 407.484L712.097 387.304C709.691 385.166 706.92 382.189 703.298 378.113C699.837 374.217 695.636 369.362 690.951 364.319C681.43 354.07 669.255 342.306 652.874 331.451C619.829 309.553 571.276 292.404 495.394 295.785L496.595 322.758Z" fill="currentColor" class="fill-orange-500"/>
              </svg>
        </div>
        <!-- End SVG Element (Left) -->

        <!-- SVG Element (Right) -->
        <div class="absolute bottom-0 -right-55 transform -translate-y-1/2 -translate-x-4 md:-translate-x-8 lg:-translate-x-12" aria-hidden="true">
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

 

  <x-faq />
  <x-featurebooking />
@include('website.partials.footer')
 
<div id="car-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="car-modal-label">
  <div class="hs-overlay-animation-target hs-overlay-open:scale-100 hs-overlay-open:opacity-100 scale-95 opacity-0 ease-in-out transition-all duration-200 sm:max-w-lg sm:w-full m-3 sm:mx-auto min-h-[calc(100%-56px)] flex items-center">
    <div class="w-full flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
      <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="car-modal-label" class="font-bold text-gray-800 dark:text-white font-Funnel">
          Details
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#car-modal">
          <span class="sr-only">Close</span>
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
      <div class=" px-4 pb-4 overflow-y-auto"> 
        <h3 class="text-gray-700 font-Funnel font-semibold mt-3"><i class="fa-brands fa-readme"></i> Terms & Conditions</h3>
        <ul class="text-gray-600 flex flex-col gap-2.5 font-VietanamPro text-sm">
          <li class="mt-2"><i class="fa-regular fa-circle-dot mr-1"></i> Minimum range for City Tour (80Kms for 8 Hours duration)</li>
          <li><i class="fa-regular fa-circle-dot mr-1"></i> Maximum range for Meghalaya, Tawang & Kaziranga Tour Package depending upon number of days of the trip (negotiable rates)</li>
        </ul>
      </div>
      <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-neutral-700">
        <button type="button" class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-full border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#car-modal">
          Close
        </button> 
      </div>
    </div>
  </div>
</div>
@endsection
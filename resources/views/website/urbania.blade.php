@extends('website.layouts.main') 
@section('title', 'Force Urbania Rental Service in Guwahati')
@section('bodyID', 'urbania')
@section('websitecontent')  
@include('website.partials.nav')
@section('customcss')
<style>
.top-categories__header {
width: 100%;
gap: 16px;
margin: 0px;
display: flex;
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
.urbaniaCarousel h2 {
color: #FFF;
text-align: center;
padding: 5rem 0;
margin: 0;
font-style: italic;
font-weight: 300;
}
.typing {
overflow: hidden; 
border-right: .10em solid orange; 
white-space: nowrap; 
margin: 0 auto; 
letter-spacing: .07em;
animation: 
 typing 2.5s steps(100, end),
 blink-caret .5s step-end infinite;
}
@keyframes typing {
  from { width: 0 }
  to { width: 100% }
}
@keyframes blink-caret {
  from, to { border-color: transparent }
  50% { border-color: orange }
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
         <div class="max-w-7xl px-4 pt-10 sm:px-6 lg:px-8 lg:pt-0 mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center py-10 lg:py-0">
               <!-- Left Column - Title -->
               <div class="lg:pr-6">
                  <h1 class="text-3xl leading-tight md:text-4xl md:leading-tight lg:text-5xl lg:leading-tight bg-gradient-to-r from-rose-600 to-amber-600 bg-clip-text text-transparent font-Funnel font-extrabold typing">Force Urbania Rental</h1>
                  <p class="mt-4 text-md text-gray-500 font-VietanamPro">The ultimate solution for tours, events, and group outings. Enjoy spacious interiors, affordable prices, and straightforward booking with our Force Urbania Rental in Guwahati.</p>
                  <div class="mt-5 ">
                     <nav class="flex gap-y-2 no-scrollbar lg:gap-y-0 gap-x-2 shadow-[0_8px_30px_rgb(0,0,0,0.12)] flex-row p-2  bg-white font-Funnel overflow-x-auto md:overflow-x-hidden   snap-x snap-mandatory lg:inline-flex lg:overflow-x-visible rounded-full" aria-label="Tabs" role="tablist" aria-orientation="horizontal">
                        <!-- Self Drive Car Rental -->
                        <a href="{{route('index')}}"  class="flex-shrink-0 -mb-px py-3 px-4 bg-slate-100  sm:px-8 inline-flex items-center justify-center gap-x-2 text-slate-800 text-xs lg:text-sm font-medium text-center hover:text-slate-700 focus:outline-none focus:text-slate-700 disabled:opacity-50 disabled:pointer-events-none active snap-center w-auto rounded-full">
                        Self Drive Car Rental
                        </a>
                        <!-- Car Rental With Driver -->
                        <a href="{{route('rentwithdriver')}}" class="flex-shrink-0 -mb-px py-3 px-6 bg-red-500 sm:px-8 inline-flex items-center justify-center gap-x-2 text-white text-xs lg:text-sm font-medium text-center hover:text-slate-900 focus:outline-none focus:text-slate-900 disabled:opacity-50 disabled:pointer-events-none snap-center w-auto rounded-full">
                        Driver Car Rental
                        </a>
                        <!-- Tempo Traveller -->
                        <!-- <a href="{{route('tempotraveller')}}" class="flex-shrink-0 -mb-px py-3 px-4 bg-red-500 sm:px-8 inline-flex items-center justify-center gap-x-2 text-white text-xs lg:text-sm font-medium text-center snap-center w-auto rounded-full">
                        Tempo Traveller
                        </a> -->
                     </nav>
                  </div>
                  <div class="mt-9 flex flex-col sm:flex-row gap-3">
                     <a href="tel:+918761080440"  class="inline-flex justify-center items-center gap-x-2 text-center bg-GoridezRed border border-transparent text-white text-sm font-medium rounded-full focus:outline-none focus:ring-2   focus:ring-offset-2 focus:ring-offset-white py-3 px-8 font-Poppins" href="#">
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
            <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out rounded-xl w-full h-64 object-cover" src="{{asset('images/tempo/urbania13seater.webp')}}" alt="foce urbania rental">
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
            <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out rounded-xl w-full object-cover" src="https://images.unsplash.com/photo-1626019240499-926f8bf154c8?q=80&w=3162&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="foce urbania rental">
          </div>
           
        </a>
        <!-- End Card -->
      </div>
      <!-- End Col -->
  
      <div class="col-span-12 md:col-span-4">
        <!-- Card -->
        <a class="group relative block rounded-xl overflow-hidden focus:outline-hidden" href="#">
          <div class="aspect-w-12 aspect-h-7 sm:aspect-none rounded-xl overflow-hidden">
            <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out rounded-xl w-full object-cover" src="https://plus.unsplash.com/premium_photo-1683133731787-60b51a51a9e1?q=80&w=3270&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="foce urbania rental">
          </div>
          
        </a>
        <!-- End Card -->
      </div>
      <!-- End Col -->
  
      <div class="col-span-12 sm:col-span-6 md:col-span-4">
        <!-- Card -->
        <a class="group relative block rounded-xl overflow-hidden focus:outline-hidden" href="#">
          <div class="aspect-w-12 aspect-h-7 sm:aspect-none rounded-xl overflow-hidden">
            <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out rounded-xl w-full object-cover h-70 w-200" src="{{asset('images/tempo/urbania17seater.webp')}}" alt="foce urbania rental">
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
               <!--  -->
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







<!-- Old Hero was here -->
<!-- ---------- -->
<!-- Old Hero ends here -->








<!-- Hero -->
<div class="overflow-hidden relative">
<div class="w-full mx-auto px-0 lg:px-8 pt-20">
   <div class="relative mx-auto max-w-[85rem] space-y-5 sm:space-y-10">
      <!-- Title -->
      <div class="text-center">
         <h2 class="text-xs font-semibold text-gray-500 uppercase mb-3">
            Force Urbania Rental Service in Guwahati
         </h2>
         <div class="flex items-center justify-center gap-4">
            <!-- Needle Left -->
            <div class="h-1 w-full max-w-16 rounded-[4px_0_0_4px] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
            <!-- Title -->
            <h2 class="font-Funnel text-2xl font-bold text-gray-900 sm:text-3xl">
               Choose Your Perfect Ride
            </h2>
            <!-- Needle Right -->
            <div class="h-1 w-full max-w-16 -scale-x-100 rounded-[0_4px_4px_0] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
         </div>
      </div>
      <!-- End Title -->
      <div class="container mx-auto p-4">
         <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Card 1 -->
            <div class="p-0 md:p-6 justify-items-end">
               <x-CarCard
                  :image="asset('images/tempo/urbania13seater.webp')"
                  :seat="13"
                  :fuel="'Diesel'"
                  :name="'Traveller 13 Seater'"
                  :rate="'₹6,000 - ₹8,300'"
                  :detailsID="'traveller'"
                  />
            </div>
            <!-- Card 2 -->
            <div class="p-0 md:p-6 justify-items-start">
               <x-CarCard
                  :image="asset('images/tempo/urbania17seater.webp')"
                  :seat="17"
                  :fuel="'Diesel'"
                  :name="'Traveller 17 Seater'"
                  :rate="'₹6,500 - ₹8,700'"
                  :detailsID="'traveller'"
                  />
            </div>
         </div>
      </div>
   </div>
</div>








<div class="urbaniaCarousel container mx-auto p-4 mt-10">
   <div class="flex items-center justify-center gap-4 mb-8">
      <!-- Needle Left -->
      <div class="h-1 w-full max-w-16 rounded-[4px_0_0_4px] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
      <!-- Title -->
      <h3 class="font-Funnel text-xl font-bold text-gray-900 ">
         Urbania Images
      </h3>
      <!-- Needle Right -->
      <div class="h-1 w-full max-w-16 -scale-x-100 rounded-[0_4px_4px_0] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
   </div>
  <div class="owl-carousel owl-theme">
    <div class="item">
      <img src="{{asset('images/tempo/urbania13seater.webp')}}" alt="urbania1" class="rounded-2xl" alt="urbania rental in guwahati">
    </div>
    <div class="item">
      <img src="{{asset('images/tempo/urbania2.webp')}}" alt="urbania1" class="rounded-2xl" alt="force urbania rent in guwahati">
    </div>
    <div class="item">
      <img src="{{asset('images/tempo/urbania3.webp')}}" alt="urbania1" class="rounded-2xl" alt="urbania">
    </div>
    <div class="item">
      <img src="{{asset('images/tempo/urbania17seater.webp')}}" alt="urbania1" class="rounded-2xl" alt="force urbania rental">
      </div>
    </div>
  </div>
</div>








<!-- Advantages Section -->
<div class="container max-w-7xl mx-auto p-4 mb-20 mt-10">
<div class="text-center">
         <h2 class="text-xs font-semibold text-gray-500 uppercase mb-3">
            Urbania Rental Service
         </h2>
         <div class="flex items-center justify-center gap-4">
            <!-- Needle Left -->
            <div class="h-1 w-full max-w-16 rounded-[4px_0_0_4px] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
            <!-- Title -->
            <h3 class="font-Funnel text-xs font-bold text-gray-900 sm:text-3xl">
               Advantages
            </h3>
            <!-- Needle Right -->
            <div class="h-1 w-full max-w-16 -scale-x-100 rounded-[0_4px_4px_0] bg-gradient-to-r from-[#ECE7EB] to-[#2A0722] [clip-path:polygon(0%_50%,100%_0%,100%_100%)]"></div>
         </div>
      </div>
   <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
      <!-- Card 1: What Sets Us Apart? -->
      <div class="bg-white rounded-4xl border-[rgba(109,40,217)] border-2 shadow-[7px_7px_0px_0px_rgba(109,40,217)] p-5 flex flex-col">
         <h2 class="text-xl font-bold text-gray-700 mb-4 font-Funnel text-center">What Sets Us Apart?</h2>
         {{-- 
         <h3 class="text-sm font-Poppins text-gray-600 mb-4">Choose Our Tempo Traveller Rental Service in Guwahati</h3>
         --}}
         <ul class="space-y-3 text-gray-600 text-sm font-VietanamPro bg-gray-100 p-4 rounded-2xl">
            <li class="flex items-start ">
               <i class="fa-solid fa-circle-check mr-2.5 mt-1 text-green-500"></i>
               <span><strong>Wide Range of Vehicles ~</strong> From 9-seater to 26-seater Tempo Travellers and Force Urbania rent in Guwahati, we have a vehicle for every group size.</span>
            </li>
            <li class="flex items-start">
               <i class="fa-solid fa-circle-check mr-2.5 mt-1 text-green-500"></i>
               <span><strong>Affordable Pricing ~</strong> Competitive rates with no hidden charges.</span>
            </li>
            <li class="flex items-start">
               <i class="fa-solid fa-circle-check mr-2.5 mt-1 text-green-500"></i>
               <span><strong>Experienced Drivers ~</strong> Safe and professional drivers familiar with Guwahati and nearby areas.</span>
            </li>
            <li class="flex items-start">
               <i class="fa-solid fa-circle-check mr-2.5 mt-1 text-green-500"></i>
               <span><strong>24/7 Customer Support ~</strong> We’re always here to assist you.</span>
            </li>
            <li class="flex items-start">
               <i class="fa-solid fa-circle-check mr-2.5 mt-1 text-green-500"></i>
               <span><strong>Well-Maintained Fleet ~</strong> Clean vehicles for a comfortable ride.</span>
            </li>
         </ul>
      </div>
      <!-- Card 2: Our Fleet of Tempo Travellers -->
      <div class="bg-white rounded-4xl border-[rgba(109,40,217)] border-2  shadow-[7px_7px_0px_0px_rgba(109,40,217)] p-6 flex flex-col">
         <h2 class="text-xl font-bold text-gray-700 mb-4 font-Funnel text-center">Our Fleet of Force Urbania</h2>
         {{-- 
         <h3 class="text-lg font-semibold text-gray-700 mb-4">Explore Our Fleet – Tempo Traveller and Force Urbania Rent in Guwahati</h3>
         --}}
         {{-- 
         <p class="text-gray-600 mb-4">We offer a diverse fleet of Tempo Travellers and Force Urbania vehicles to cater to your travel needs:</p>
         --}}
         <ul class="space-y-4 text-gray-600 text-sm font-VietanamPro bg-gray-100 p-4 rounded-2xl">
            <li class="flex items-start">
               <i class="fa-solid fa-circle-check mr-2.5 mt-1 text-green-500"></i>
               <span><strong>9-Seater Tempo Traveller ~ </strong> Perfect for small groups and families.</span>
            </li>
            <li class="flex items-start">
               <i class="fa-solid fa-circle-check mr-2.5 mt-1 text-green-500"></i>
               <span><strong>12-Seater Tempo Traveller ~ </strong> Ideal for medium-sized groups.</span>
            </li>
            <li class="flex items-start">
               <i class="fa-solid fa-circle-check mr-2.5 mt-1 text-green-500"></i>
               <span><strong>16-Seater Tempo Traveller ~ </strong> Great for corporate outings or large families.</span>
            </li>
            <li class="flex items-start">
               <i class="fa-solid fa-circle-check mr-2.5 mt-1 text-green-500"></i>
               <span><strong>26-Seater Tempo Traveller ~ </strong> A premium option for luxury group travel.</span>
            </li>
         </ul>
      </div>
      <!-- Card 3 ~  Pricing and Packages -->
      <div class="bg-white rounded-4xl border-[rgba(109,40,217)] border-2    shadow-[7px_7px_0px_0px_rgba(109,40,217)] p-6 flex flex-col">
         <h2 class="text-xl font-bold text-gray-700 mb-4 font-Funnel text-center">Pricing and Packages</h2>
         {{-- 
         <h3 class="text-lg font-semibold text-gray-700 mb-4">Affordable Tempo Traveller Rent in Guwahati – Packages for Every Budget</h3>
         --}}
         {{-- 
         <p class="text-gray-600 mb-4">We offer flexible pricing and packages for Tempo Traveller rent in Guwahati ~ </p>
         --}}
         <ul class="space-y-4 text-gray-600 text-sm font-VietanamPro bg-gray-100 p-4 rounded-2xl">
            <li class="flex items-start">
               <i class="fa-solid fa-circle-check mr-2.5 mt-1 text-green-500"></i>
               <span><strong>Daily Rental ~ </strong> Perfect for full-day sightseeing tours.</span>
            </li>
            <li class="flex items-start">
               <i class="fa-solid fa-circle-check mr-2.5 mt-1 text-green-500"></i>
               <span><strong>Outstation Packages ~ </strong> Explore nearby destinations with our outstation rental services.</span>
            </li>
         </ul>
      </div>
   </div>
</div>






<!-- Testimonial Section -->
<x-testimonial />








{{-- FAQ --}}
<section class="relative overflow-hidden bg-white dark:bg-dark pt-20 pb-12 lg:pt-[60px] lg:pb-[60px] font-VietanamPro">
   <div class="container mx-auto">
      <div class="flex flex-wrap -mx-4">
         <div class="w-full px-4">
            <div class="mx-auto mb-[60px] max-w-[520px] text-center lg:mb-20">
               <span class="block mb-2 text-lg font-semibold text-primary">FAQ</span>
               <h2 class="text-dark dark:text-white mb-4 text-xl md:text-2xl lg:text-3xl font-bold">
                  Any Questions? Look Here <i class="fa-solid fa-arrow-right-long ml-1"></i>
               </h2>
            </div>
         </div>
      </div>
      <div class="flex flex-wrap -mx-4">
         <div class="w-full px-4 lg:w-1/2">
            <!-- FAQ Item 1 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-1">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex py-3 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-md md:text-lg font-semibold text-dark dark:text-white">
                              Can I book Urbania Rental Service for outstation trips? 
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-1" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-1">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, the Urbania Rental service is available for both local sightseeing within Guwahati and outstation trips to destinations across the region.

                        </p>
                     </div>
                  </div>
               </div>
            </div>
            <!-- FAQ Item 2 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-2">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-md md:text-lg font-semibold text-dark dark:text-white">
                              Is 24x7 road assistance available with Urbania Rental in Guwahati?

                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-2" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-2">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, all GoRidez vehicles, including Urbania, come with 24x7 road assistance for your peace of mind.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
            <!-- FAQ Item 3 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-3">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-md md:text-lg font-semibold text-dark dark:text-white">
                              Why choose GoRidez for Urbania Rental Service in Guwahati?

                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-3" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-3">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           GoRidez stands out for its transparent pricing, excellent customer service, flexible booking, and commitment to a stress-free, enjoyable travel experience in Guwahati and beyond.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="w-full px-4 lg:w-1/2">
            <!-- FAQ Item 4 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-4">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-md md:text-lg font-semibold text-dark dark:text-white">
                              What amenities can I expect in the Force Urbania van?

                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-4" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-4">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Urbania vans come with comfortable seating, air conditioning, ample luggage space, and modern safety features.

                        </p>
                     </div>
                  </div>
               </div>
            </div>
            <!-- FAQ Item 5 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-5">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-md md:text-lg font-semibold text-dark dark:text-white">
                              Are discounts or offers available on Force Urbania Rental?

                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-5" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-5">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           GoRidez frequently provides offers and discounts to make your rental experience more affordable.

                        </p>
                     </div>
                  </div>
               </div>
            </div>
            <!-- FAQ Item 6 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-6">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-md md:text-lg font-semibold text-dark dark:text-white">
                              What types of trips can I hire Force Urbania in Guwahati?

                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-6" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-6">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Force Urbania Rental in Guwahati is suitable for local sightseeing, outstation journeys, airport transfers, weddings, and special events etc.

                        </p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>







 <!-- Hero -->
<div class="relative overflow-hidden">
  <img src="{{asset('images/mock.webp')}}" class="h-[38rem] absolute right-15 top-10 z-40 hidden lg:block" alt="Goridez Mock Phone Image">
    <!-- Gradients -->
    <div aria-hidden="true" class="flex absolute -top-96 start-1/2 transform -translate-x-1/2">
      <div class="bg-gradient-to-r from-violet-300/50 to-purple-100 blur-3xl w-[25rem] h-[44rem] rotate-[-60deg] transform -translate-x-[10rem] dark:from-violet-900/50 dark:to-purple-900"></div>
      <div class="bg-gradient-to-tl from-blue-50 via-blue-100 to-blue-50 blur-3xl w-[90rem] h-[50rem] rounded-fulls origin-top-left -rotate-12 -translate-x-[15rem] dark:from-indigo-900/70 dark:via-indigo-900/70 dark:to-blue-900/70"></div>
    </div>
   
    <div class="relative z-10">
     
      <div class="max-w-[85rem]  px-4 sm:px-6 lg:px-8 py-10 lg:py-16 lg:ml-20">
        <div class="max-w-2xl text-left ">
          <p class="font-VietanamPro inline-block text-sm font-medium bg-clip-text bg-gradient-to-l from-blue-600 to-violet-500 text-transparent dark:from-blue-400 dark:to-violet-400">
            Goridez <i class="fa-solid fa-heart mx-1 text-red-500"></i>  Tours & Travells
          </p>
  
          <!-- Title -->
          <div class="mt-5 max-w-xl">
            <h2 class="block font-Poppins font-semibold text-gray-800 text-2xl md:text-3xl lg:text-4xl dark:text-neutral-200">
              Experience the Ultimate Group Travel Solution
            </h2>
          </div>
          <!-- End Title -->
  
          <div class="mt-5 max-w-3xl">
            <p class="text-sm md:text-md text-gray-500 dark:text-neutral-400 font-VietanamPro">GoRidez’s Force Urbania Rental Service in Guwahati combines comfort and convenience for an unforgettable group travel experience. Book today and travel in style!</p>
          </div>
  
          <!-- Buttons -->
          <div class="mt-8 gap-3 flex  ">
            <a href="tel:+918761080440" class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none" href="#">
              Start Booking
              <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </a>
            <a href="https://wa.me/+918761080440" target="_blank" class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800" href="#">
              <svg class="shrink-0 size-4" width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.875 18C8.531 18 9.875 16.656 9.875 15V12H6.875C5.219 12 3.875 13.344 3.875 15C3.875 16.656 5.219 18 6.875 18Z" fill="#0ACF83"></path>
                <path d="M3.875 9C3.875 7.344 5.219 6 6.875 6H9.875V12H6.875C5.219 12 3.875 10.656 3.875 9Z" fill="#A259FF"></path>
                <path d="M3.875 3C3.875 1.344 5.219 0 6.875 0H9.875V6H6.875C5.219 6 3.875 4.656 3.875 3Z" fill="#F24E1E"></path>
                <path d="M9.87501 0H12.875C14.531 0 15.875 1.344 15.875 3C15.875 4.656 14.531 6 12.875 6H9.87501V0Z" fill="#FF7262"></path>
                <path d="M15.875 9C15.875 10.656 14.531 12 12.875 12C11.219 12 9.87501 10.656 9.87501 9C9.87501 7.344 11.219 6 12.875 6C14.531 6 15.875 7.344 15.875 9Z" fill="#1ABCFE"></path>
              </svg>
              Enquire Now
            </a>
          </div>
          <!-- End Buttons -->
        </div>
      </div>
    </div>
</div>
  <!-- End Hero -->




<div id="traveller-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="traveller-modal-label">
   <div class="hs-overlay-animation-target hs-overlay-open:scale-100 hs-overlay-open:opacity-100 scale-95 opacity-0 ease-in-out transition-all duration-200 sm:max-w-lg sm:w-full m-3 sm:mx-auto min-h-[calc(100%-56px)] flex items-center">
      <div class="w-full flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
         <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
            <h3 id="traveller-modal-label" class="font-bold text-gray-800 dark:text-white font-Funnel">
               Details
            </h3>
            <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#traveller-modal">
               <span class="sr-only">Close</span>
               <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 6 6 18"></path>
                  <path d="m6 6 12 12"></path>
               </svg>
            </button>
         </div>
         <div class="p-4 overflow-y-auto">
            <ul class="text-gray-600 flex flex-col gap-2.5 font-VietanamPro text-sm">
               <li><i class="fa-regular fa-circle-dot mr-1"></i> Stylish, safe and comfortable experience customised to meet all your needs.</li>
               <li><i class="fa-regular fa-circle-dot mr-1"></i> Powered by the proven, Mercedes-derived FM 2.6 CR ED TCIC diesel engine developing 115 HP and 350 Nm peak torque, the Urbania is truly unmatched.</li>
               <li><i class="fa-regular fa-circle-dot mr-1"></i> Anti-Lock Braking System (ABS), Electronic Brakeforce Distribution System (EBD), Hill Hold Assist With ESP.</li>
               <li><i class="fa-regular fa-circle-dot mr-1"></i> Independent Front Suspension With Transverse Spring And Dual Acting Telescopic Shock Absorbers.</li>
               <li><i class="fa-regular fa-circle-dot mr-1"></i> Single-Panel Firewall, USB Ports And Individual Reading Lamp.</li>
            </ul>
            <h3 class="text-gray-700 font-Funnel font-semibold mt-3"><i class="fa-brands fa-readme"></i> Terms & Conditions</h3>
            <ul class="text-gray-600 flex flex-col gap-2.5 font-VietanamPro text-sm">
               <li class="mt-2"><i class="fa-regular fa-circle-dot mr-1"></i> Minimum range for City Tour (80Kms for 8 Hours duration)</li>
               <li><i class="fa-regular fa-circle-dot mr-1"></i> Maximum range for Meghalaya, Tawang & Kaziranga Tour Package depending upon number of days of the trip (negotiable rates)</li>
            </ul>
         </div>
         <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-neutral-700">
            <button type="button" class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-full border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#traveller-modal">
            Close
            </button> 
         </div>
      </div>
   </div>
</div>
<div id="urbania-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="urbania-modal-label">
   <div class="hs-overlay-animation-target hs-overlay-open:scale-100 hs-overlay-open:opacity-100 scale-95 opacity-0 ease-in-out transition-all duration-200 sm:max-w-lg sm:w-full m-3 sm:mx-auto min-h-[calc(100%-56px)] flex items-center">
      <div class="w-full flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
         <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
            <h3 id="urbania-modal-label" class="font-bold text-gray-800 dark:text-white font-Funnel">
               Details
            </h3>
            <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#urbania-modal">
               <span class="sr-only">Close</span>
               <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 6 6 18"></path>
                  <path d="m6 6 12 12"></path>
               </svg>
            </button>
         </div>
         <div class="p-4 overflow-y-auto">
            <ul class="text-gray-600 flex flex-col gap-2.5 font-VietanamPro text-sm">
               <li><i class="fa-regular fa-circle-dot mr-1"></i> Stylish, safe and comfortable experience customised to meet all your needs.</li>
               <li><i class="fa-regular fa-circle-dot mr-1"></i> 
                  Powered by the proven, Mercedes-derived FM 2.6 CR ED TCIC diesel engine developing 
                  115 HP and 350 Nm peak torque, the Urbania is truly unmatched.
               </li>
               <li><i class="fa-regular fa-circle-dot mr-1"></i> 
                  Anti-Lock Braking System (ABS), Electronic Brakeforce Distribution System (EBD), 
                  Hill Hold Assist With ESP.
               </li>
               <li><i class="fa-regular fa-circle-dot mr-1"></i> 
                  Independent Front Suspension With Transverse Spring And Dual Acting Telescopic Shock Absorbers.
               </li>
               <li><i class="fa-regular fa-circle-dot mr-1"></i> 
                  Single-Panel Firewall, USB Ports And Individual Reading Lamp.
               </li>
            </ul>
            <h3 class="text-gray-700 font-Funnel font-semibold mt-3"><i class="fa-brands fa-readme"></i> Terms & Conditions</h3>
            <ul class="text-gray-600 flex flex-col gap-2.5 font-VietanamPro text-sm">
               <li class="mt-2"><i class="fa-regular fa-circle-dot mr-1"></i> Minimum range for City Tour (80Kms for 8 Hours duration)</li>
               <li><i class="fa-regular fa-circle-dot mr-1"></i> Maximum range for Meghalaya, Tawang & Kaziranga Tour Package depending upon number of days of the trip (negotiable rates)</li>
            </ul>
         </div>
         <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-neutral-700">
            <button type="button" class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-full border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#urbania-modal">
            Close
            </button> 
         </div>
      </div>
   </div>
</div>

@include('website.partials.footer')
@endsection
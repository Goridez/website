@extends('website.layouts.main') 
@section('title', 'Tempo Traveller Rental Service in Guwahati')
@section('bodyID', 'rentwithdriver')
@section('websitecontent')  
@include('website.partials.nav')
@section('customcss')
<style>

</style>




@endsection


<section class="relative overflow-hidden bg-white dark:bg-dark pt-20 pb-12 lg:pt-[60px] lg:pb-[60px] font-VietanamPro">
   <div class="container mx-auto">
      <div class="flex flex-wrap -mx-4">
         <div class="w-full px-4">
            <div class="mx-auto mb-[60px] max-w-[520px] text-center lg:mb-20">
               <span class="block mb-2 text-sm text-gray-500 text-Funnel font-semibold text-primary">Frequently Asked Questions</span>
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
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Can I drive outside Guwahati?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-1" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-1">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, you can drive anywhere in India unless restricted by local regulations or your rental terms.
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
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              How do I book a car?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-2" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-2">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           You can book directly from our website or by calling our customer support.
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
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Is online booking available?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-3" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-3">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, you can book a car online 24/7 through www.goridez.com.
                        </p>
                     </div>
                  </div>
               </div>
            </div>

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
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Do I need to pay in advance?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-4" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-4">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, a partial or full advance payment is required to confirm your booking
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
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              What documents are required to rent a car?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-5" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-5">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           You need a valid driving license, Aadhar card or Passport, and a mobile number.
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
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Is my personal data safe with GoRidez?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-6" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-6">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, your data is encrypted and used only for verification purposes.
                        </p>
                     </div>
                  </div>
               </div>
            </div>

            <!-- FAQ Item 7 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-7">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Can the car be delivered to my location?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-7" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-7">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, doorstep delivery is available at an additional cost.
                        </p>
                     </div>
                  </div>
               </div>
            </div>

            <!-- FAQ Item 8 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-8">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Is airport delivery available?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-8" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-8">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, airport pick-up and drop-off services are available.
                        </p>
                     </div>
                  </div>
               </div>
            </div>

             <!-- FAQ Item 9 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-9">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex py-3 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Can I rent a car for a week or more?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-9" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-9">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, long-term rentals are available at discounted rates
                        </p>
                     </div>
                  </div>
               </div>
            </div>
 
            <!-- FAQ Item 10 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-10">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Can I take the car to hill stations?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-10" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-10">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, but avoid rough terrain or unpaved roads unless it’s a suitable vehicle.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
 
            <!-- FAQ Item 11 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-11">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Are GoRidez cars allowed in Meghalaya or Arunachal?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-11" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-11">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, inter-state travel is allowed. Make sure you check local entry taxes.
                        </p>
                     </div>
                  </div>
               </div>
            </div>

            <!-- FAQ Item 12 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20pgithx_95px_0px_rgba(201,203,204,0.30)]  dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-12">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Is the car inspected before handover?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-12" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-12">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                          Yes, a joint inspection is done at pick-up and drop-off.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
 

         <div class="w-full px-4 lg:w-1/2">
         <!-- FAQ Item 13 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-13">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Is insurance included?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-13" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-13">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, all GoRidez vehicles come with standard insurance coverage
                        </p>
                     </div>
                  </div>
               </div>
            </div>

            <!-- FAQ Item 14 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-14">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              How are prices calculated?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-14" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-14">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Prices depend on car type, duration, km limits, and location.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
 
            <!-- FAQ Item 15-->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-15">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Are there any hidden charges?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-15" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-15">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           No. All charges are transparent and shown during booking.
                        </p>
                     </div>
                  </div>
               </div>
            </div>

            <!-- FAQ Item 16 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-16">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Is GoRidez suitable for family trips?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-16" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-16">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                            Yes, we have spacious cars and SUVs ideal for family or group travel.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
 
            <!-- FAQ Item 17 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-17">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Is it safe for senior citizens?
                           </h4>
                        </div>
                     </button>
                    <div id="faq-collapse-17" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-17">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, our vehicles are regularly inspected and offer comfortable rides for all age groups.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
 
            <!-- FAQ Item 18 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-18">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Do you offer cars for weddings or events?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-18" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-18">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                            Yes, premium cars are available for weddings and special occasions.
                        </p>
                     </div>
                  </div>
               </div>
            </div>

            <!-- FAQ Item 19 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-19">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Do you provide invoice and GST bills?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-19" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-19">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, we provide GST-compliant invoices for business clients.
                        </p>
                     </div>
                  </div>
               </div>
            </div>

            <!-- FAQ Item 20 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-20">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Is there a GoRidez mobile app?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-20" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-20">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Currently, we operate through our website. The app is coming soon.
                        </p>
                     </div>
                  </div>
               </div>
            </div>

             <!-- FAQ Item 21 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-21">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex py-3 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              How do I contact GoRidez?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-21" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-21">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           You can call us, WhatsApp, or use the contact form on our website.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
 
            <!-- FAQ Item 22 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20px_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-22">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Is support available 24/7?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-22" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-22">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, we offer 24/7 customer support.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
 
            <!-- FAQ Item 23 -->
            <div class="w-full p-4 mb-8 bg-white rounded-lg shadow-[0px_20pgithx_95px_0px_rgba(201,203,204,0.30)] dark:shadow-[0px_20px_95px_0px_rgba(0,0,0,0.30)] dark:bg-dark-2 sm:p-8 lg:px-6 xl:px-8">
               <div class="hs-accordion-group">
                  <div class="hs-accordion" id="faq-23">
                     <button class="hs-accordion-toggle flex w-full text-left faq-btn">
                        <div class="bg-primary/5 dark:bg-white/5 text-primary mr-5 flex h-10 w-full max-w-[40px] items-center justify-center rounded-lg">
                           <svg class="hs-accordion-active:rotate-180 transition-transform text-GoridezRed" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11 15.675C10.7937 15.675 10.6219 15.6062 10.45 15.4687L2.54374 7.69998C2.23436 7.3906 2.23436 6.90935 2.54374 6.59998C2.85311 6.2906 3.33436 6.2906 3.64374 6.59998L11 13.7844L18.3562 6.53123C18.6656 6.22185 19.1469 6.22185 19.4562 6.53123C19.7656 6.8406 19.7656 7.32185 19.4562 7.63123L11.55 15.4C11.3781 15.5719 11.2062 15.675 11 15.675Z" fill="currentColor"/>
                           </svg>
                        </div>
                        <div class="w-full">
                           <h4 class="mt-2 md:mt-1 text-sm md:text-lg font-semibold text-dark dark:text-white">
                              Do you provide emergency assistance?
                           </h4>
                        </div>
                     </button>
                     <div id="faq-collapse-23" class="hs-accordion-content bg-white hidden pl-[62px]" aria-labelledby="faq-23">
                        <p class="py-3 bg-white text-base leading-relaxed text-body-color dark:text-dark-6">
                           Yes, call our helpline any time during your trip for urgent help.
                        </p>
                     </div>
                  </div>
               </div>
            </div>

         </div>
      </div>
   </div>
 
  
 </section>





@include('website.partials.footer')
@endsection

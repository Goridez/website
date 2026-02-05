
@extends('user.layouts.main') 
@section('bodyID', 'userDashboard')
@section('content')
@include('user.partials.sidebar')
<div class="flex-1">
  <div class="container mx-auto">

    
    {{--  --}}


      <form class="max-w-5xl mx-auto pt-8 px-8 bg-white rounded-2xl shadow-lg font-VietnamPro" 
            id="uploadUserDocForm" 
            method="POST" 
            enctype="multipart/form-data"
            data-parsley-errors-messages-disabled>

            @if($kyc)
 
              
             @if($kyc->status == "verified")
              
              <!-- Documents Preview Section -->
  <div class="mb-8 pb-6 font-VietanamPro">
    <h3 class="text-md font-bold text-gray-700 mb-4 flex items-center gap-2">
      <div class="bg-emerald-500 rounded-full h-5 w-5 flex items-center justify-center text-white">
        <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
      </div>
      <span>Uploaded Documents</span>
    </h3>
    

    
    <div class="grid  grid-cols-1 gap-4 mt-5">
       

      <!-- License -->
      <div class=" rounded-xl overflow-hidden shadow-sm">
        <div class="bg-purple-50 p-4">
          <div class="flex items-center">
            <div class="bg-purple-100 rounded-full p-2 mr-3">
              <svg class="w-6 h-6 text-purple-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
              </svg>
            </div>
            <h4 class="font-medium text-sm text-purple-700">Driving License</h4>
          </div>
        </div>
        <div class="p-4">
          <div class="  bg-gray-100 rounded-lg overflow-hidden">
         <img src="{{Storage::url($kyc->license)}}" alt="License Preview" 
     class="object-contain  w-full max-h-[500px] h-auto" /> </div>
          <div class="flex justify-between items-center mt-3">
            <span class="text-xs text-gray-500">Uploaded on {{\Carbon\Carbon::parse($kyc->created)->format('M j, Y')}}</span>
            <span class="bg-purple-100 text-purple-600 text-xs px-2 py-1 rounded-full">Submitted</span>
          </div>
        </div>
      </div>
    </div>  
  </div>

  
 


             
             @elseif($kyc->status == "pending")
            

               <!-- Verification Status -->
  <div class="mb-8 font-VietanamPro">
    <h3 class="text-lg font-bold text-gray-700 mb-4">Verification Status</h3>
    <div class="relative">
      <!-- Progress bar -->
      <div class="overflow-hidden h-1.5 mb-6 text-xs flex rounded-full bg-gray-200">
        <div class="w-1/3 shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-amber-500"></div>
      </div>
      
      <!-- Progress steps -->
      <div class="flex justify-between text-xs text-gray-600">
        <div class="text-center">
          <div class="bg-emerald-500 rounded-full h-6 w-6 flex items-center justify-center text-white mb-1 mx-auto">
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
          </div>
          <span class="font-medium text-emerald-600">Uploaded</span>
        </div>
        <div class="text-center">
          <div class="bg-amber-500 rounded-full h-6 w-6 flex items-center justify-center text-white mb-1 mx-auto">
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <span class="font-medium text-amber-600">Processing</span>
        </div>
        <div class="text-center">
          <div class="bg-gray-300 rounded-full h-6 w-6 flex items-center justify-center text-white mb-1 mx-auto">
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <span class="text-gray-500">Verified</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Estimated Time Notice -->
  <div class="bg-blue-50 border border-blue-200 rounded-xl px-3 py-5 mb-8 font-VietanamPro">
    <div class="flex">
      <div class="shrink-0">
        <svg class="w-5 h-5 text-blue-500 mt-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
      </div>
      <div class="ml-3">
        <h3 class="font-semibold text-blue-700 text-sm">Verification in Progress</h3>
        <p class="text-blue-600 text-xs mt-1">Your documents are being reviewed. This process typically takes 24-48 hours. You'll receive an email once the verification is complete.</p>
      </div>
    </div>
  </div>

  <!-- What's Next Section -->
  <div class="mb-8 font-VietanamPro">
    <h3 class="text-lg font-bold text-gray-700 mb-4">What's Next?</h3>
    <div class="grid md:grid-cols-3 gap-4">
      <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 border-dashed">
        <div class="bg-indigo-100 rounded-full h-10 w-10 flex items-center justify-center mb-3">
          <svg class="w-5 h-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
          </svg>
        </div>
        <h4 class="font-medium text-gray-800 text-sm mb-1">Stay Updated</h4>
        <p class="text-gray-600 text-xs">We'll notify you when your verification is complete</p>
      </div>
      
      <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 border-dashed">
        <div class="bg-green-100 rounded-full h-10 w-10 flex items-center justify-center mb-3">
          <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
          </svg>
        </div>
        <h4 class="font-medium text-gray-800 text-sm mb-1">Complete Profile</h4>
        <p class="text-gray-600 text-xs">Finish setting up your account details</p>
      </div>
      
      <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 border-dashed">
        <div class="bg-amber-100 rounded-full h-10 w-10 flex items-center justify-center mb-3">
          <svg class="w-5 h-5 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <h4 class="font-medium text-gray-800 text-sm mb-1">Need Help?</h4>
        <p class="text-gray-600 text-xs">Contact our support team for assistance</p>
      </div>
    </div>
  </div>

  <!-- Action Button -->
  <div class="mt-6 border-t border-gray-200 border-dashed py-6 flex justify-center">
    
  </div>
</div>

              {{--  --}}
               @else  
               @if($kyc->status == "denied")


               <div class="mt-4 pb-6"> 
                <div class="bg-rose-100 pb-6 border border-dashed border-rose-400 text-rose-700 rounded-lg p-4 font-VietanamPro" role="alert" tabindex="-1" aria-labelledby="hs-actions-label">
                  <div class="flex">
                    <div class="shrink-0">
                      <i class="fa-regular  fa-circle-exclamation"></i>
                    </div>
                    <div class="ms-3">
                      <h3 id="hs-actions-label" class=" font-semibold text-sm">
                        Your Documents Have Been Rejected! 
                      </h3>
                      <div class="mt-2 text-xs text-rose-600">
                          
                       Please Re-Upload Proper Driving License Image For Verification.
                      </div>
                      <div class="mt-4">
                        <div class="flex gap-x-3">
                           
                          <a type="button" class="inline-flex items-center gap-x-2 text-[11px] font-semibold rounded-lg border border-transparent bg-rose-200 px-5 py-2 text-rose-600 hover:text-rose-800 focus:outline-hidden focus:text-rose-800 cursor-pointer  ">
                              Re-Upload <i class="fa-light fa-arrow-right-long ml-1"></i>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
               </div>
               @endif

 
             <div class="grid  grid-cols gap-4 mt-4">
              

<div id="userLicenseUpload" data-hs-file-upload='{
      "url": "/",
      "acceptedFiles": "image/*",
      "maxFiles": 1,
      "singleton": true 
}'>
  <template data-hs-file-upload-preview="">
    <div class="p-3 bg-white border border-solid border-gray-300 rounded-xl dark:bg-neutral-800 dark:border-neutral-600">
      <div class="mb-1 flex justify-between items-center">
        <div class="flex items-center gap-x-3">
          <span class="size-10 flex justify-center items-center border border-gray-200 text-gray-500 rounded-lg dark:border-neutral-700 dark:text-neutral-500" data-hs-file-upload-file-icon="">
            <img class="rounded-lg hidden" data-dz-thumbnail="">
          </span>
          <div>
            <p class="text-sm font-medium text-gray-800 dark:text-white">
              <span class="truncate inline-block max-w-75 align-bottom" data-hs-file-upload-file-name=""></span>.<span data-hs-file-upload-file-ext=""></span>
            </p>
            <p class="text-xs text-gray-500 dark:text-neutral-500" data-hs-file-upload-file-size=""></p>
          </div>
        </div>
        <div class="flex items-center gap-x-2">
          <button type="button" class="text-gray-500 hover:text-gray-800 focus:outline-hidden focus:text-gray-800 dark:text-neutral-500 dark:hover:text-neutral-200 dark:focus:text-neutral-200" data-hs-file-upload-remove="">
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 6h18"></path>
              <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
              <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
              <line x1="10" x2="10" y1="11" y2="17"></line>
              <line x1="14" x2="14" y1="11" y2="17"></line>
            </svg>
          </button>
        </div>
      </div>

      <div class="flex items-center gap-x-3 whitespace-nowrap">
        <div class="flex w-full h-2 bg-gray-200 rounded-full overflow-hidden dark:bg-neutral-700" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" data-hs-file-upload-progress-bar="">
          <div class="flex flex-col justify-center rounded-full overflow-hidden bg-blue-600 text-xs text-white text-center whitespace-nowrap transition-all duration-500 hs-file-upload-complete:bg-green-500" style="width: 0" data-hs-file-upload-progress-bar-pane=""></div>
        </div>
        <div class="w-10 text-end">
          <span class="text-sm text-gray-800 dark:text-white">
            <span data-hs-file-upload-progress-bar-value="">0</span>%
          </span>
        </div>
      </div>
    </div>
  </template>

  <div class="cursor-pointer p-12 flex justify-center bg-white border border-dashed border-gray-300 rounded-xl dark:bg-neutral-800 dark:border-neutral-600" data-hs-file-upload-trigger="">
    <div class="text-center">
      <span class="inline-flex justify-center items-center size-12 bg-gray-100 text-gray-800 rounded-full dark:bg-neutral-700 dark:text-neutral-200">
        <i class="fa-regular fa-arrow-up-from-bracket"></i>
      </span>

      <div class="mt-4 flex flex-wrap justify-center text-xs text-gray-600">
        <span class="pe-1 font-medium text-gray-800 dark:text-neutral-200">
          Attach License 
        </span>
        <span class="bg-white font-semibold text-blue-600 hover:text-blue-700 rounded-lg decoration-2 hover:underline focus-within:outline-hidden focus-within:ring-2 focus-within:ring-blue-600 focus-within:ring-offset-2 dark:bg-neutral-800 dark:text-blue-500 dark:hover:text-blue-600">browse (Under 10MB)</span>
      </div>
 
    </div>
  </div>

  <div class="mt-4 space-y-2 empty:mt-0" data-hs-file-upload-previews=""></div>
</div>
          </div>

          <!-- Form Footer -->
          <div class="mt-10 border-t border-dashed border-gray-200 py-6 flex items-center justify-end">
              <button id="save" 
                      type="submit"
                      class="py-2 px-5 text-xs font-medium tracking-wide rounded-full text-white bg-emerald-500 hover:bg-emerald-600 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2  disabled:opacity-50">
                  Upload
              </button>
          </div> 
          @endif
          @else
          <div class="grid   grid-cols gap-4 mt-4">
            

<div id="userLicenseUpload" data-hs-file-upload='{
    "url": "/",
    "acceptedFiles": "image/*",
    "maxFiles": 1,
    "singleton": true 
}'>
<template data-hs-file-upload-preview="">
  <div class="p-3 bg-white border border-solid border-gray-300 rounded-xl dark:bg-neutral-800 dark:border-neutral-600">
    <div class="mb-1 flex justify-between items-center">
      <div class="flex items-center gap-x-3">
        <span class="size-10 flex justify-center items-center border border-gray-200 text-gray-500 rounded-lg dark:border-neutral-700 dark:text-neutral-500" data-hs-file-upload-file-icon="">
          <img class="rounded-lg hidden" data-dz-thumbnail="">
        </span>
        <div>
          <p class="text-sm font-medium text-gray-800 dark:text-white">
            <span class="truncate inline-block max-w-75 align-bottom" data-hs-file-upload-file-name=""></span>.<span data-hs-file-upload-file-ext=""></span>
          </p>
          <p class="text-xs text-gray-500 dark:text-neutral-500" data-hs-file-upload-file-size=""></p>
        </div>
      </div>
      <div class="flex items-center gap-x-2">
        <button type="button" class="text-gray-500 hover:text-gray-800 focus:outline-hidden focus:text-gray-800 dark:text-neutral-500 dark:hover:text-neutral-200 dark:focus:text-neutral-200" data-hs-file-upload-remove="">
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 6h18"></path>
            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
            <line x1="10" x2="10" y1="11" y2="17"></line>
            <line x1="14" x2="14" y1="11" y2="17"></line>
          </svg>
        </button>
      </div>
    </div>

    <div class="flex items-center gap-x-3 whitespace-nowrap">
      <div class="flex w-full h-2 bg-gray-200 rounded-full overflow-hidden dark:bg-neutral-700" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" data-hs-file-upload-progress-bar="">
        <div class="flex flex-col justify-center rounded-full overflow-hidden bg-blue-600 text-xs text-white text-center whitespace-nowrap transition-all duration-500 hs-file-upload-complete:bg-green-500" style="width: 0" data-hs-file-upload-progress-bar-pane=""></div>
      </div>
      <div class="w-10 text-end">
        <span class="text-sm text-gray-800 dark:text-white">
          <span data-hs-file-upload-progress-bar-value="">0</span>%
        </span>
      </div>
    </div>
  </div>
</template>

<div class="cursor-pointer p-12 flex justify-center bg-white border border-dashed border-gray-300 rounded-xl dark:bg-neutral-800 dark:border-neutral-600" data-hs-file-upload-trigger="">
  <div class="text-center">
    <span class="inline-flex justify-center items-center size-12 bg-gray-100 text-gray-800 rounded-full dark:bg-neutral-700 dark:text-neutral-200">
      <i class="fa-regular fa-arrow-up-from-bracket"></i>
    </span>

    <div class="mt-4 flex flex-wrap justify-center text-xs text-gray-600">
      <span class="pe-1 font-medium text-gray-800 dark:text-neutral-200">
        Attach License 
      </span>
      <span class="bg-white font-semibold text-blue-600 hover:text-blue-700 rounded-lg decoration-2 hover:underline focus-within:outline-hidden focus-within:ring-2 focus-within:ring-blue-600 focus-within:ring-offset-2 dark:bg-neutral-800 dark:text-blue-500 dark:hover:text-blue-600">browse (Under 10MB)</span>
    </div>

  </div>
</div>

<div class="mt-4 space-y-2 empty:mt-0" data-hs-file-upload-previews=""></div>
</div>
        </div>

        <!-- Form Footer -->
        <div class="mt-10 border-t border-dashed border-gray-200 py-6 flex items-center justify-end">
            <button id="save" 
                    type="submit"
                    class="py-2 px-5 text-xs font-medium tracking-wide rounded-full text-white bg-emerald-500 hover:bg-emerald-600 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2  disabled:opacity-50">
                Upload
            </button>
        </div> 
          @endif
      </form>


      {{--  --}}
  </div>
</div>
@endsection
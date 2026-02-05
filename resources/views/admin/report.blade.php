@extends('admin.layouts.main')

@section('title', 'Dashboard | Report')

@section('content')
 
<div class="container mx-auto" >

     
   
    <div class="hidden sm:block border-b border-gray-200 dark:border-neutral-700 font-VietanamPro mb-4">
      <nav class="flex items-center justify-between" aria-label="Tabs" role="tablist" data-hs-tab-select="#tab-select">
         
        <div class="flex gap-x-2">
          <button type="button" class="hs-tab-active:bg-white hs-tab-active:border-b-transparent hs-tab-active:text-emerald-500 dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-3 px-4 inline-flex items-center gap-x-2 bg-gray-50 text-sm font-medium text-center border border-gray-200 text-gray-500 rounded-t-lg hover:text-gray-700 focus:outline-hidden focus:text-gray-700 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200 active" id="hs-tab-to-select-item-1" aria-selected="true" data-hs-tab="#payment-report-tab" aria-controls="payment-report-tab" role="tab">
            <i class="fa-duotone fa-credit-card"></i> Payment Report 
          </button>

           {{-- <button type="button" class="hs-tab-active:bg-white hs-tab-active:border-b-transparent hs-tab-active:text-orange-600 dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-3 px-4 inline-flex items-center gap-x-2 bg-gray-50 text-sm font-medium text-center border border-gray-200 text-gray-500 rounded-t-lg hover:text-gray-700 focus:outline-hidden focus:text-gray-700 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200" id="hs-tab-to-select-item-3" aria-selected="false" data-hs-tab="#booking-report-tab" aria-controls="booking-report-tab" role="tab">
            <i class="fa-duotone fa-calendar-lines-pen"></i>  Booking Report 
          </button>  --}}

          {{-- <button type="button" class="hs-tab-active:bg-white hs-tab-active:border-b-transparent hs-tab-active:text-blue-600 dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-3 px-4 inline-flex items-center gap-x-2 bg-gray-50 text-sm font-medium text-center border border-gray-200 text-gray-500 rounded-t-lg hover:text-gray-700 focus:outline-hidden focus:text-gray-700 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200" id="hs-tab-to-select-item-2" aria-selected="false" data-hs-tab="#userdata-report-tab" aria-controls="userdata-report-tab" role="tab">
           <i class="fa-duotone fa-server"></i> User Data 
          </button>  --}}
        </div>  
      </nav> 
    </div>



{{-- PAYMENT REPORT TAB CONTENT START --}}
 <div id="payment-report-tab" role="tabpanel" aria-labelledby="hs-tab-to-select-item-1">

 
 <div class="pt-0"   > 
  <div class="bg-white dark:bg-neutral-900 rounded-2xl p-8"> 
    
  <form id="generatePaymentReport" class="grid grid-cols-12 gap-4 items-end">
    <div class="col-span-5">
      <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
        <input type="text" placeholder="Enter Start Date" name="start_date" id="start_date" class="block py-3 bg-gray-100 px-4 w-full border border-gray-200 rounded-lg text-sm" required readonly>
    </div>
    <div class="col-span-5">
 
        <label class="block text-sm font-medium text-gray-700 mb-1">End Date <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
        <input type="text" placeholder="Enter End Date" name="end_date" id="end_date" class="block py-3 bg-gray-100 px-4 w-full border border-gray-200 rounded-lg text-sm" required readonly>
    </div>
    <div class="col-span-2 flex items-end h-full">
        <button type="submit" class="w-full h-[46px] py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm  rounded-lg border border-transparent font-Poppins bg-violet-500 text-white hover:bg-violet-600 disabled:opacity-50 disabled:pointer-events-none">
            Generate Report
        </button>
    </div>

    
</form>

 <!-- Progress -->
  <div class="mt-8  hidden">
    <div class="mb-2 flex justify-between items-center">
      <h3 class="text-sm font-semibold text-gray-500 dark:text-white font-VietanamPro"><i class="fa-duotone fa-spinner-third fa-spin"></i> Processing...</h3>
   
    </div>
    <div class="flex w-full h-[5px] mt-3 bg-gray-200 rounded-full overflow-hidden dark:bg-neutral-700" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
      <div class="flex flex-col justify-center rounded-full overflow-hidden bg-emerald-500 text-xs text-white text-center whitespace-nowrap transition duration-500  " style="width: 0%"></div>
    </div>
  </div>
  {{--  --}}



  </div>
</div>
</div>

{{-- PAYMENT REPORT TAB CONTENT END --}}


{{-- BOOKING REPORT TAB CONTENT START --}}
 <div id="booking-report-tab" class="hidden" role="tabpanel" >

 
 <div class="pt-0"   > 
  <div class="bg-white dark:bg-neutral-900 rounded-2xl p-8">  




  <form id="generateBookingReport" class="grid grid-cols-12 gap-4 items-end">
    <div class="col-span-5">
      <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
        <input type="text" placeholder="Enter Start Date" name="start_date" id="start_date" class="block py-3 bg-gray-100 px-4 w-full border border-gray-200 rounded-lg text-sm" required readonly>
    </div>
    <div class="col-span-5">
 
        <label class="block text-sm font-medium text-gray-700 mb-1">End Date <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
        <input type="text" placeholder="Enter End Date" name="end_date" id="end_date" class="block py-3 bg-gray-100 px-4 w-full border border-gray-200 rounded-lg text-sm" required readonly>
    </div>
    <div class="col-span-2 flex items-end h-full">
        <button type="submit" class="w-full h-[46px] py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm  rounded-lg border border-transparent font-Poppins bg-violet-500 text-white hover:bg-violet-600 disabled:opacity-50 disabled:pointer-events-none">
            Generate Report
        </button>
    </div>

    
</form>

 <!-- Progress -->
  <div class="mt-8   hidden">
    <div class="mb-2 flex justify-between items-center">
      <h3 class="text-sm font-semibold text-gray-500 dark:text-white font-VietanamPro"><i class="fa-duotone fa-spinner-third fa-spin"></i> Processing...</h3>
   
    </div>
    <div class="flex w-full h-[5px] mt-3 bg-gray-200 rounded-full overflow-hidden dark:bg-neutral-700" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
      <div class="flex flex-col justify-center rounded-full overflow-hidden bg-emerald-500 text-xs text-white text-center whitespace-nowrap transition duration-500  " style="width: 0%"></div>
    </div>
  </div>
  {{--  --}}











  </div>
</div>
</div>

{{-- BOOKING REPORT TAB CONTENT END --}}

{{-- USER DATA REPORT TAB CONTENT START --}}
 {{-- <div id="userdata-report-tab" class="hidden" role="tabpanel" >

 
 <div class="pt-0"   > 
  <div class="bg-white dark:bg-neutral-900 rounded-2xl p-8">  
3
  </div>
</div>
</div> --}}

{{-- USER DATA REPORT TAB CONTENT END --}}



  
  </div> 
  @endsection
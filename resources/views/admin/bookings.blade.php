@extends('admin.layouts.main')

@section('title', 'Dashboard | Bookings')

@section('content')
 
<div class="container mx-auto" id="adminBookings">

    <!-- Mobile Select -->
    <select id="tab-select" class="sm:hidden py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400" aria-label="Tabs">
      <option value="#live-booking-tab">Live Bookings</option>
      <option value="#upcoming-booking-tab">Upcoming Bookings</option>
      <option value="#completed-booking-tab">Completed Bookings</option>
      <option value="#cancelled-booking-tab">Cancelled Bookings</option>
    </select>
  
    <!-- Desktop Tabs -->
    <div class="hidden sm:block border-b border-gray-200 dark:border-neutral-700 font-VietanamPro">
      <nav class="flex items-center justify-between" aria-label="Tabs" role="tablist" data-hs-tab-select="#tab-select">
        
        <!-- Left Tab Buttons -->
        <div class="flex gap-x-2">
          <button type="button" class="hs-tab-active:bg-white hs-tab-active:border-b-transparent hs-tab-active:text-emerald-500 dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-3 px-4 inline-flex items-center gap-x-2 bg-gray-50 text-sm font-medium text-center border border-gray-200 text-gray-500 rounded-t-lg hover:text-gray-700 focus:outline-hidden focus:text-gray-700 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200 active" id="hs-tab-to-select-item-1" aria-selected="true" data-hs-tab="#live-booking-tab" aria-controls="live-booking-tab" role="tab">
            <i class="fa-duotone fa-signal-stream animate-pulse"></i> Live 
          </button>
          <button type="button" class="hs-tab-active:bg-white hs-tab-active:border-b-transparent hs-tab-active:text-blue-600 dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-3 px-4 inline-flex items-center gap-x-2 bg-gray-50 text-sm font-medium text-center border border-gray-200 text-gray-500 rounded-t-lg hover:text-gray-700 focus:outline-hidden focus:text-gray-700 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200" id="hs-tab-to-select-item-2" aria-selected="false" data-hs-tab="#upcoming-booking-tab" aria-controls="upcoming-booking-tab" role="tab">
            <i class="fa-duotone fa-forward"></i> Upcoming 
          </button>
          <button type="button" class="hs-tab-active:bg-white hs-tab-active:border-b-transparent hs-tab-active:text-orange-600 dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-3 px-4 inline-flex items-center gap-x-2 bg-gray-50 text-sm font-medium text-center border border-gray-200 text-gray-500 rounded-t-lg hover:text-gray-700 focus:outline-hidden focus:text-gray-700 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200" id="hs-tab-to-select-item-3" aria-selected="false" data-hs-tab="#completed-booking-tab" aria-controls="completed-booking-tab" role="tab">
            <i class="fa-duotone fa-badge-check"></i> Completed 
          </button>
          <button type="button" class="hs-tab-active:bg-white hs-tab-active:border-b-transparent hs-tab-active:text-rose-600 dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-3 px-4 inline-flex items-center gap-x-2 bg-gray-50 text-sm font-medium text-center border border-gray-200 text-gray-500 rounded-t-lg hover:text-gray-700 focus:outline-hidden focus:text-gray-700 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200" id="hs-tab-to-select-item-4" aria-selected="false" data-hs-tab="#cancelled-booking-tab" aria-controls="cancelled-booking-tab" role="tab">
            <i class="fa-duotone fa-circle-exclamation"></i> Cancelled 
          </button>
        </div>

<div class="flex items-center justify-center gap-x-2">


  <select class="hidden font-VietanamPro" id="booking-location-filter" data-hs-select='{
              "toggleTag": "<button type=\"button\" aria-expanded=\"false\"><span data-title></span></button>",
              "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 px-3 pe-9 flex text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 before:absolute before:inset-0 before:z-[1] dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800",
              "dropdownClasses": "mt-2 z-50 w-44 max-h-72 p-1 space-y-0.5 bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
              "optionClasses": "py-2 px-3 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-md focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500\" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
              "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
            }'  >
                    <option value="all">All Location</option>
                      @foreach($locations as $loc)
        <option value="{{ $loc->id }}">{{ $loc->name }}</option>
    @endforeach
                </select>


  <select class="hidden font-VietanamPro" id="booking-payment-filter" data-hs-select='{
              "toggleTag": "<button type=\"button\" aria-expanded=\"false\"><span data-title></span></button>",
              "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 px-3 pe-9 flex text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 before:absolute before:inset-0 before:z-[1] dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800",
              "dropdownClasses": "mt-2 z-50 w-44 max-h-72 p-1 space-y-0.5 bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
              "optionClasses": "py-2 px-3 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-md focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500\" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
              "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
            }'  >
         
                    <option value="all">All Payments</option>
                    <option value="paid">Paid</option>
                    <option value="partial">Partially Paid</option> 
                    <option value="unpaid">Unpaid</option> 
                </select>


          <select class="hidden font-VietanamPro" id="booking-mode-filter" data-hs-select='{
              "toggleTag": "<button type=\"button\" aria-expanded=\"false\"><span data-title></span></button>",
              "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 px-3 pe-9 flex text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 before:absolute before:inset-0 before:z-[1] dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800",
              "dropdownClasses": "mt-2 z-50 w-44 max-h-72 p-1 space-y-0.5 bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
              "optionClasses": "py-2 px-3 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-md focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500\" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
              "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
            }'  >
                    <option value="all">All Bookings</option>
                    <option value="online">Online</option>
                    <option value="offline">Offline</option> 
                </select>
  
        <button id="export-bookings" class="bg-violet-500 text-white px-5 py-2.5 rounded-md font-VietanamPro text-xs mb-0.5 mr-2"><i class="fa-regular fa-file-spreadsheet mr-0.5"></i> Export</button>
              </div>
      </nav>

     
    </div>
  
  </div>
  
  <div class="mt-0 pt-0">
    {{--  --}}

{{-- LIVE BOOKING TAB START --}}
    <div id="live-booking-tab" role="tabpanel" aria-labelledby="hs-tab-to-select-item-1">

      {{--  --}}
 <div class="pt-0"   > 
  <div class="bg-white dark:bg-neutral-900 rounded-2xl p-8">  
        <div id="live_bookings" class="flex flex-col">
          <div class="flex items-center space-x-2 mb-4">
            <div class="flex-1">
              <div class="relative max-w-xs">
                <label for="hs-table-filter-search" class="sr-only">Search</label>
                <input type="text" autocomplete="off" name="hs-table-filter-search" id="hs-table-filter-search" class="py-2 px-3 ps-9 block w-full font-VietanamPro border-none outline-transparent outline-none  bg-gray-50 shadow-sm rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600  " placeholder="Search for items" data-hs-datatable-search="">
                <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
                  <svg class="size-4 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                  </svg>
                </div>
              </div>
            </div>
        
            <div class="flex-1 flex items-center justify-end space-x-2">
              <!-- Select -->
              <select class="hidden" data-hs-select='{
                "toggleTag": "<button type=\"button\" aria-expanded=\"false\"><span data-title></span></button>",
                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 px-3 pe-9 flex text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 before:absolute before:inset-0 before:z-[1] dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800",
                "dropdownClasses": "mt-2 z-50 w-20 max-h-72 p-1 space-y-0.5 bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                "optionClasses": "py-2 px-3 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-md focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500\" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
              }' data-hs-datatable-page-entities="">
                <option value="10" selected="">10</option>
                <option value="15">15</option>
                <option value="20">20</option>
                <option value="25">25</option>
                <option value="50">50</option>
              </select>
              <!-- End Select -->  
            </div>
          </div>
        
          <div class="overflow-x-auto h-auto ">
            <div class="min-w-full inline-block align-middle">
              <div class="overflow-hidden">
                <table  class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                  <thead class="border-b border-gray-200 dark:border-neutral-700 bg-gray-0 font-VietanamPro ">
                    <tr class="py-10">
                      
                      <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                        <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                          Booking PNR
                          <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                            <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                          </svg>
                        </div>
                      </th> 
                      <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                        <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                          Car
                          <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                            <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                          </svg>
                        </div>
                      </th> 
                      

                      <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                        <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                          User
                          <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                            <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                          </svg>
                        </div>
                      </th> 

 

                      <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                        <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                          Phone
                          <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                            <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                          </svg>
                        </div>
                      </th> 


                      <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                        <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                          Start Trip
                          <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                            <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                          </svg>
                        </div>
                      </th> 


                      <th scope="col" class="border-gray-200 py-2 px-3 text-start font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500 border-r dark:border-neutral-700">Status</th> 

                      <th scope="col" class="border-gray-200 py-2 px-3 text-end font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500">Action</th>
                    </tr>
                  </thead> 
                  <tbody class="divide-y divide-gray-200 dark:divide-neutral-700 font-VietanamPro font-[300] "> 
                  </tbody>
                </table>
              </div>
            </div>
          </div> 
          <div class="flex items-center mt-4">
            <div class="flex items-center space-x-1  " data-hs-datatable-paging="">
              <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-datatable-paging-prev="">
                <span aria-hidden="true">«</span>
                <span class="sr-only">Previous</span>
              </button>
              <div class="flex items-center space-x-1 [&>.active]:bg-gray-100 dark:[&>.active]:bg-neutral-700" data-hs-datatable-paging-pages=""></div>
              <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-datatable-paging-next="">
                <span class="sr-only">Next</span>
                <span aria-hidden="true">»</span>
              </button>
            </div>
            <div class="text-xs text-gray-500 ms-auto dark:text-neutral-400 font-VietanamPro" data-hs-datatable-info="">
              Showing
              <span data-hs-datatable-info-from=""></span>
              to
              <span data-hs-datatable-info-to=""></span>
              of
              <span data-hs-datatable-info-length=""></span>
              Bookings
            </div>
          </div>
        </div>
  </div>
  </div>
  
  
       
    </div>
{{-- LIVE BOOKING TAB END --}}



{{-- UPCOMING BOOKING TAB START --}}
    <div id="upcoming-booking-tab" class="hidden" role="tabpanel" aria-labelledby="hs-tab-to-select-item-2">
       
 
  {{--  --}}
<div class="pt-0"> 
<div class="bg-white dark:bg-neutral-900 rounded-2xl p-8">  
    <div id="upcoming_bookings" class="flex flex-col">
      <div class="flex items-center space-x-2 mb-4">
        <div class="flex-1">
          <div class="relative max-w-xs">
            <label for="hs-table-filter-search" class="sr-only">Search</label>
            <input type="text" autocomplete="off" name="hs-table-filter-search" id="hs-table-filter-search" class="py-2 px-3 ps-9 block w-full font-VietanamPro border-none outline-transparent outline-none  bg-gray-50 shadow-sm rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600  " placeholder="Search for items" data-hs-datatable-search="">
            <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
              <svg class="size-4 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.3-4.3"></path>
              </svg>
            </div>
          </div>
        </div>
    
        <div class="flex-1 flex items-center justify-end space-x-2">
          <!-- Select -->
          <select class="hidden" data-hs-select='{
            "toggleTag": "<button type=\"button\" aria-expanded=\"false\"><span data-title></span></button>",
            "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 px-3 pe-9 flex text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 before:absolute before:inset-0 before:z-[1] dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800",
            "dropdownClasses": "mt-2 z-50 w-20 max-h-72 p-1 space-y-0.5 bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
            "optionClasses": "py-2 px-3 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-md focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
            "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500\" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
            "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
          }' data-hs-datatable-page-entities="">
            <option value="10" selected="">10</option>
            <option value="15">15</option>
            <option value="20">20</option>
            <option value="25">25</option>
            <option value="50">50</option>
          </select>
          <!-- End Select -->  
        </div>
      </div>
    
      <div class="overflow-x-auto h-auto ">
        <div class="min-w-full inline-block align-middle">
          <div class="overflow-hidden">
            <table  class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
              <thead class="border-b border-gray-200 dark:border-neutral-700 bg-gray-0 font-VietanamPro ">
                <tr class="py-10">
                  
                  <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                    <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                      Booking PNR
                      <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                        <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                      </svg>
                    </div>
                  </th> 
                  <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                    <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                      Car
                      <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                        <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                      </svg>
                    </div>
                  </th> 
                  

                  <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                    <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                      User
                      <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                        <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                      </svg>
                    </div>
                  </th> 



                  <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                    <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                      Phone
                      <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                        <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                      </svg>
                    </div>
                  </th> 


                  <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                    <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                     Start Trip
                      <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                        <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                      </svg>
                    </div>
                  </th> 


                  <th scope="col" class="border-gray-200 py-2 px-3 text-start font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500 border-r dark:border-neutral-700">Status</th> 

                  <th scope="col" class="border-gray-200 py-2 px-3 text-end font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500">Action</th>
                </tr>
              </thead> 
              <tbody class="divide-y divide-gray-200 dark:divide-neutral-700 font-VietanamPro font-[300] "> 
              </tbody>
            </table>
          </div>
        </div>
      </div> 
      <div class="flex items-center mt-4">
        <div class="flex items-center space-x-1  " data-hs-datatable-paging="">
          <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-datatable-paging-prev="">
            <span aria-hidden="true">«</span>
            <span class="sr-only">Previous</span>
          </button>
          <div class="flex items-center space-x-1 [&>.active]:bg-gray-100 dark:[&>.active]:bg-neutral-700" data-hs-datatable-paging-pages=""></div>
          <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-datatable-paging-next="">
            <span class="sr-only">Next</span>
            <span aria-hidden="true">»</span>
          </button>
        </div>
        <div class="text-xs text-gray-500 ms-auto dark:text-neutral-400 font-VietanamPro" data-hs-datatable-info="">
          Showing
          <span data-hs-datatable-info-from=""></span>
          to
          <span data-hs-datatable-info-to=""></span>
          of
          <span data-hs-datatable-info-length=""></span>
          Bookings
        </div>
      </div>
    </div>
</div>
</div>








    </div>
{{-- UPCOMING BOOKING TAB END --}}



{{-- COMPLETED BOOKING TAB START --}}
    <div id="completed-booking-tab" class="hidden" role="tabpanel" aria-labelledby="hs-tab-to-select-item-3">
       

 {{--  --}}
 <div class="pt-0"> 
  <div class="bg-white dark:bg-neutral-900 rounded-2xl p-8">  
      <div id="completed_bookings" class="flex flex-col">
        <div class="flex items-center space-x-2 mb-4">
          <div class="flex-1">
            <div class="relative max-w-xs">
              <label for="hs-table-filter-search" class="sr-only">Search</label>
              <input type="text" autocomplete="off" name="hs-table-filter-search" id="hs-table-filter-search" class="py-2 px-3 ps-9 block w-full font-VietanamPro border-none outline-transparent outline-none  bg-gray-50 shadow-sm rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600  " placeholder="Search for items" data-hs-datatable-search="">
              <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
                <svg class="size-4 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="11" cy="11" r="8"></circle>
                  <path d="m21 21-4.3-4.3"></path>
                </svg>
              </div>
            </div>
          </div>
      
          <div class="flex-1 flex items-center justify-end space-x-2">
            <!-- Select -->
            <select class="hidden" data-hs-select='{
              "toggleTag": "<button type=\"button\" aria-expanded=\"false\"><span data-title></span></button>",
              "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 px-3 pe-9 flex text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 before:absolute before:inset-0 before:z-[1] dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800",
              "dropdownClasses": "mt-2 z-50 w-20 max-h-72 p-1 space-y-0.5 bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
              "optionClasses": "py-2 px-3 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-md focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500\" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
              "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
            }' data-hs-datatable-page-entities="">
              <option value="10" selected="">10</option>
              <option value="15">15</option>
              <option value="20">20</option>
              <option value="25">25</option>
              <option value="50">50</option>
            </select>
            <!-- End Select -->  
          </div>
        </div>
      
        <div class="overflow-x-auto h-auto ">
          <div class="min-w-full inline-block align-middle">
            <div class="overflow-hidden">
              <table  class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                <thead class="border-b border-gray-200 dark:border-neutral-700 bg-gray-0 font-VietanamPro ">
                  <tr class="py-10">
                    
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Booking PNR
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th> 
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Car
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th> 
                    
  
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        User
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th> 
  
  
  
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Phone
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th> 
  
  
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Start Trip
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th> 
  
  
                    <th scope="col" class="border-gray-200 py-2 px-3 text-start font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500 border-r dark:border-neutral-700">Status</th> 
  
                    <th scope="col" class="border-gray-200 py-2 px-3 text-end font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500">Action</th>
                  </tr>
                </thead> 
                <tbody class="divide-y divide-gray-200 dark:divide-neutral-700 font-VietanamPro font-[300] "> 
                </tbody>
              </table>
            </div>
          </div>
        </div> 
        <div class="flex items-center mt-4">
          <div class="flex items-center space-x-1  " data-hs-datatable-paging="">
            <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-datatable-paging-prev="">
              <span aria-hidden="true">«</span>
              <span class="sr-only">Previous</span>
            </button>
            <div class="flex items-center space-x-1 [&>.active]:bg-gray-100 dark:[&>.active]:bg-neutral-700" data-hs-datatable-paging-pages=""></div>
            <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-datatable-paging-next="">
              <span class="sr-only">Next</span>
              <span aria-hidden="true">»</span>
            </button>
          </div>
          <div class="text-xs text-gray-500 ms-auto dark:text-neutral-400 font-VietanamPro" data-hs-datatable-info="">
            Showing
            <span data-hs-datatable-info-from=""></span>
            to
            <span data-hs-datatable-info-to=""></span>
            of
            <span data-hs-datatable-info-length=""></span>
            Bookings
          </div>
        </div>
      </div>
  </div>
  </div>
  
  






    </div>
{{-- COMPLETED BOOKING TAB END --}}



{{-- CANCELLED BOOKING TAB START --}} 
    <div id="cancelled-booking-tab" class="hidden" role="tabpanel" aria-labelledby="hs-tab-to-select-item-4">
         
 {{--  --}}
 <div class="pt-0"> 
  <div class="bg-white dark:bg-neutral-900 rounded-2xl p-8">  
      <div id="cancelled_bookings" class="flex flex-col">
        <div class="flex items-center space-x-2 mb-4">
          <div class="flex-1">
            <div class="relative max-w-xs">
              <label for="hs-table-filter-search" class="sr-only">Search</label>
              <input type="text" autocomplete="off" name="hs-table-filter-search" id="hs-table-filter-search" class="py-2 px-3 ps-9 block w-full font-VietanamPro border-none outline-transparent outline-none  bg-gray-50 shadow-sm rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600  " placeholder="Search for items" data-hs-datatable-search="">
              <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
                <svg class="size-4 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="11" cy="11" r="8"></circle>
                  <path d="m21 21-4.3-4.3"></path>
                </svg>
              </div>
            </div>
          </div>
      
          <div class="flex-1 flex items-center justify-end space-x-2">
            <!-- Select -->
            <select class="hidden" data-hs-select='{
              "toggleTag": "<button type=\"button\" aria-expanded=\"false\"><span data-title></span></button>",
              "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 px-3 pe-9 flex text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 before:absolute before:inset-0 before:z-[1] dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800",
              "dropdownClasses": "mt-2 z-50 w-20 max-h-72 p-1 space-y-0.5 bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
              "optionClasses": "py-2 px-3 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-md focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500\" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
              "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
            }' data-hs-datatable-page-entities="">
              <option value="10" selected="">10</option>
              <option value="15">15</option>
              <option value="20">20</option>
              <option value="25">25</option>
              <option value="50">50</option>
            </select>
            <!-- End Select -->  
          </div>
        </div>
      
        <div class="overflow-x-auto h-auto ">
          <div class="min-w-full inline-block align-middle">
            <div class="overflow-hidden">
              <table  class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                <thead class="border-b border-gray-200 dark:border-neutral-700 bg-gray-0 font-VietanamPro ">
                  <tr class="py-10">
                    
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Booking PNR
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th> 
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Car
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th> 
                    
  
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        User
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th> 
  
  
  
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Phone
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th> 
  
  
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                       Start Trip
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th> 
  
  
                    <th scope="col" class="border-gray-200 py-2 px-3 text-start font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500 border-r dark:border-neutral-700">Status</th> 
  
                    <th scope="col" class="border-gray-200 py-2 px-3 text-end font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500">Action</th>
                  </tr>
                </thead> 
                <tbody class="divide-y divide-gray-200 dark:divide-neutral-700 font-VietanamPro font-[300] "> 
                </tbody>
              </table>
            </div>
          </div>
        </div> 
        <div class="flex items-center mt-4">
          <div class="flex items-center space-x-1  " data-hs-datatable-paging="">
            <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-datatable-paging-prev="">
              <span aria-hidden="true">«</span>
              <span class="sr-only">Previous</span>
            </button>
            <div class="flex items-center space-x-1 [&>.active]:bg-gray-100 dark:[&>.active]:bg-neutral-700" data-hs-datatable-paging-pages=""></div>
            <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-datatable-paging-next="">
              <span class="sr-only">Next</span>
              <span aria-hidden="true">»</span>
            </button>
          </div>
          <div class="text-xs text-gray-500 ms-auto dark:text-neutral-400 font-VietanamPro" data-hs-datatable-info="">
            Showing
            <span data-hs-datatable-info-from=""></span>
            to
            <span data-hs-datatable-info-to=""></span>
            of
            <span data-hs-datatable-info-length=""></span>
            Bookings
          </div>
        </div>
      </div>
  </div>
  </div>
  
  








  </div>
{{-- CANCELLED BOOKING TAB END --}} 






  {{--  --}}
  </div>







  {{-- END TRIP MODAL START --}}

<div id="endtripModal" class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="endtripModal-label">
  <div class="hs-overlay-animation-target hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
    <div class="flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
      <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="endtripModal-label" class="font-bold text-gray-800 dark:text-white">
          End Trip • <span id="bookingPNR" class="text-sm text-gray-500 italic"></span>
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#endtripModal">
          <span class="sr-only">Close</span>
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
      <div class="p-4 overflow-y-auto">

      <form  autocomplete="off" id="endTripExtraCharges" class="font-VietanamPro" data-parsley-errors-messages-disabled> 
         

      <input type="hidden" name="id" id="id">
        <label class="text-xs font-medium text-gray-700  block mb-2">Trip Ending Datetime</label> 
       <input required readonly name="ending_datetime" id="ending_datetime"    class="bg-transparent rounded-lg w-full text-xs text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-2.5" placeholder="Select Ending Datetime" /> 

        <div id="extendedTripInputContainer" class="extended-input-container hidden mt-3">
    <label class="text-xs font-medium text-gray-700 block mb-2">Extended Trip Price</label>
    <div class="input-with-button flex items-center">
        <input type="number" id="extendedTripPrice" name="extended_trip_price" class="  rounded-lg w-full text-xs text-gray-800 border-b bg-gray-100 border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Extended trip price"  >
        <div class="hs-tooltip inline-block">
        <button type="button" id="calculateExtendedPrice" class="hs-tooltip-toggle transition btn btn-calculate ml-2 px-3 py-2 text-white bg-violet-500 rounded-lg hover:bg-violet-600  disabled:opacity-50" disabled>
          <span class="hs-tooltip-content hs-tooltip-shown:opacity-100 hs-tooltip-shown:visible opacity-0 transition-opacity inline-block absolute invisible z-10 py-1 px-2 bg-gray-900 text-xs font-VietanamPro font-medium text-white rounded-md shadow-2xs dark:bg-neutral-700" role="tooltip">
         Calculate Totla Extented Price
        </span>
          <i class="fa-duotone fa-calculator-simple fa-lg"></i>
        </button>
    </div>
    </div>
</div>

       <div class="mt-3">
       <label class="text-xs font-medium text-gray-700  block mb-2">Fuel Charges</label> 
       <input    name="fuel_charges" type="number" class="bg-transparent rounded-lg w-full text-xs text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-2.5" placeholder="Exra  Fuel Charges" /> 
       </div>  

      <div class="mt-3">
       <label class="text-xs font-medium text-gray-700  block mb-2">Late Delivery Charges</label> 
       <input    name="late_delhivery_charges" type="number" class="bg-transparent rounded-lg w-full text-xs text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-2.5" placeholder="Late Delivery Charges" /> 
      </div> 

      <div class="mt-3">
        <label class="text-xs font-medium text-gray-700  block mb-2">Cleaning Charges</label> 
        <input    name="cleaning_charges" type="number" class="bg-transparent rounded-lg w-full text-xs text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-2.5" placeholder="Cleaning Charges" /> 
       </div>


       <div class="mt-3">
        <label class="text-xs font-medium text-gray-700  block mb-2">Damage Charges</label> 
        <input name="damage_charges" type="number" class="bg-transparent rounded-lg w-full text-xs text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-2.5" placeholder="Damage Charges" /> 
       </div>

       <div class="mt-3">
        <label class="text-xs font-medium text-gray-700  block mb-2">Fast Tag Charges</label> 
        <input name="fasttag_charges" type="number" class="bg-transparent rounded-lg w-full text-xs text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-2.5" placeholder="Fast Tag Charges" /> 
       </div>

       <div class="mt-3">
        <label class="text-xs font-medium text-gray-700  block mb-2">Returned Charges</label> 
        <input name="returned_amount" type="number" class="bg-transparent rounded-lg w-full text-xs text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-2.5" placeholder="Retuned Charges" /> 
       </div>



        </form> 

      </div>

      
      <div class="flex justify-between items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-neutral-700">
         
        <div class="flex items-center">
                <input type="checkbox" id="extendedTrip" class="shrink-0 mt-0.5 border-gray-200 rounded text-rose-500 focus:ring-rose-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-rose-500 dark:checked:border-rose-500 dark:focus:ring-offset-gray-800"  >
                <label for="extendedTrip" class="text-[13px] cursor-pointer font-VietanamPro text-gray-600 ms-3 dark:text-neutral-400">Mark this as extended trip</label>
            </div>

        
        <div>
        <button type="button" class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-3xl border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#endtripModal">
          Close
        </button>
        <button  id="save"   form="endTripExtraCharges"  class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-3xl border border-transparent bg-rose-500 text-white hover:bg-rose-700 focus:outline-hidden focus:bg-rose-700 disabled:opacity-50 disabled:pointer-events-none">
          End Trip
        </button>
      </div>
      </div>
    </div>
  </div>
</div>
  {{-- END TRIP MODAL END --}}




{{-- ISSUE REFUND FORM --}}
<div id="issueRefund-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="issueRefund-modal-label">
  <div class="hs-overlay-animation-target hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
    <div class="flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
      <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="issueRefund-modal-label" class="font-bold text-gray-800 dark:text-white">
           Issue Refund
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#issueRefund-modal">
          <span class="sr-only">Close</span>
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
      <div class="p-4 overflow-y-auto">
        <form id="issueRefundForm">

          <input type="hidden" name="booking_id" id="booking_id">

            <div>
                        <label class="block text-sm text-gray-800 font-medium mb-2">Refund Type<sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                        <div class="relative">
                            <select name="type"  required id="refundType" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                            "hasSearch": false, 
                       "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Refund Type</span>",
                         "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                        "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                        "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                        "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                        "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                        "optionTemplate": "<div class=\"flex items-center\"><div class=\"me-2\" data-icon></div><div><div class=\"hs-selected:font-semibold text-sm text-gray-800 dark:text-neutral-200 \" data-title></div></div><div class=\"ms-auto\"><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-4 text-blue-600\" xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" viewBox=\"0 0 16 16\"><path d=\"M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z\"/></svg></span></div></div>",
                        "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                      }'>
                                <option value=""></option>
                                <option value="optimum">Optimum</option>
                                <option value="normal">Normal</option>
                                 
                            </select>
                        </div>
                        </div>

                        <label  class="block mt-5 text-sm font-medium text-gray-700  mb-2">Payment ID<sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label> 
            <input
            id="payment_id"
            name="payment_id" 
            class="w-full h-11 px-4 rounded-lg border bg-gray-100 border-gray-200  text-sm text-slate-800 placeholder:text-slate-400 
              focus:outline-none    "
              placeholder="Payment ID"
              readonly
              required  
          />

         

            <label  class="block mt-5 text-sm font-medium text-gray-700  mb-2">Amount<sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label> 
            <input
            type="number"
            id="refundAmount"
            name="amount" 
            class="w-full h-11 px-4 rounded-lg border bg-gray-100 border-gray-200  text-sm text-slate-800 placeholder:text-slate-400 
              focus:outline-none    "
              placeholder="Amount"
              readonly
              required  
          />



        </form>  
      </div>
      <div class="flex   items-center gap-x-2 py-3 font-VietanamPro px-4 border-t border-gray-200 dark:border-neutral-700">

         

            <div>
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#issueRefund-modal">
          Close
        </button>
        <button  form="issueRefundForm" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-800 text-white hover:bg-blue-900 focus:outline-hidden focus:bg-blue-900 disabled:opacity-50 disabled:pointer-events-none">
           Refund
        </button>

      </div>
      </div>
    </div>
  </div>
</div>




<div id="refundStatus-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="refundStatus-modal-label">
  <div class="hs-overlay-animation-target hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
    <div class="flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
      <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="refundStatus-modal-label" class="font-bold text-gray-800 dark:text-white">
            Refund Status
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#refundStatus-modal">
          <span class="sr-only">Close</span>
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
      <div class="p-0 m-0 overflow-y-auto" id="refundStatus-container">
        
       
      </div>
      <div class="flex justify-end items-center gap-x-2 py-3 font-VietanamPro px-4 border-t border-gray-200 dark:border-neutral-700">
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#refundStatus-modal">
          Close
        </button>
       
      </div>
    </div>
  </div>
</div>


@endsection
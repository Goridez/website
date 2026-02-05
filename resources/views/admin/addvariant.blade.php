@extends('admin.layouts.main')

@section('title', 'Dashboard | Add Variant')

@section('content')
 
<div class="px-2 pt-0"   >
  
<div class="bg-white dark:bg-neutral-900  rounded-2xl p-8 "> 
 
      <div id="variants-datatable" class="flex flex-col">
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

              
            <button   class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-violet-500 text-white  focus:outline-none" aria-haspopup="dialog" aria-expanded="false" aria-controls="variant-modal" data-hs-overlay="#variant-modal">
              <i class="fa-regular fa-plus"></i> New Variant
            </button>
      
              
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
                        Vehicle
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th>
      
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Variant
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th>
       

                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Rate Per Hour
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th>
 
 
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
            Vehicles
          </div>
        </div>
      </div>
</div>
</div>






{{-- ADD LOCATION MODAL --}}


<div id="variant-modal" class="font-VietanamPro hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="variant-modal-label">
    <div class="hs-overlay-animation-target hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
      <div class="flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
        <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
          <h3 id="variant-modal-label" class="font-semibold text-gray-600 text-sm dark:text-white">
              Add Variant
          </h3>
          <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#variant-modal">
            <span class="sr-only">Close</span>
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M18 6 6 18"></path>
              <path d="m6 6 12 12"></path>
            </svg>
          </button>
        </div>
        <div class="p-4 overflow-y-auto">
         
           <form id="addNewVariant" method="POST">


            <label   class="block text-sm font-medium mb-2">Variant <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
            <div class="relative grid grid-cols-[1fr_auto] gap-2 items-center">
                <!-- Modified grid setup -->

                <select name="vehicle_id"   id="vehicle_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                 "hasSearch": true,
               "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                 "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
            
                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Vehicle</span>",
                 "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
              }'>
                    <option value=""></option>
                    @if(count($vehicles) > 0) @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}">{{ $vehicle->name }}</option>
                        @endforeach @endif
                </select>

                
            </div>

            <label  class="block mt-4 text-sm font-medium text-gray-700  mb-2">Variant Name <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
               
            <input
            name="variant"
            type="text" 
            class="w-full h-11 px-4 rounded-lg border border-gray-200  text-sm text-slate-800 placeholder:text-slate-400 
              focus:outline-none  bg-white "
              placeholder="Enter Variant Name"
            required  
          />



          <label  class="block text-sm font-medium text-gray-700 mt-4 mb-2">Rate Per Day <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
               
            <input
            name="rateperday"
            type="number" 
            class="w-full h-11 px-4 rounded-lg border border-gray-200 bg-white  text-sm text-slate-800 placeholder:text-slate-400 
              focus:outline-none   "
              placeholder="Enter Rate Per Day"
            required  
          />


          <label  class="block text-sm font-medium text-gray-700 mt-4 mb-2">Hourly Rate <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
               
            <input
            name="hourlyrate"
            type="text" 
            class="w-full h-11 px-4 rounded-lg border border-gray-200  text-sm text-slate-800 placeholder:text-slate-400 
              focus:outline-none  bg-gray-100 "
              placeholder="Auto Hourly Rate"
              readonly
            required  
          />

        </form>
      
    
        </div>
        <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-neutral-700">
          <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#variant-modal">
            Close
          </button>
          <button form="addNewVariant" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none cursor-pointer" id="save">
            Save
          </button>
        </div>
      </div>
    </div>
  </div>
  
  
  
   



<div id="edit-variant-modal" class="font-VietanamPro hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="edit-variant-modal-label">
    <div class="hs-overlay-animation-target hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
      <div class="flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
        <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
          <h3 id="edit-variant-modal-label" class="font-semibold text-gray-600 text-sm dark:text-white">
              Add Variant
          </h3>
          <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#edit-variant-modal">
            <span class="sr-only">Close</span>
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M18 6 6 18"></path>
              <path d="m6 6 12 12"></path>
            </svg>
          </button>
        </div>
        <div class="p-4 overflow-y-auto">
         
           <form id="editVariantForm" method="POST">
            <input type="hidden" name="id" id="edit_variant_id">


            <label   class="block text-sm font-medium mb-2">Variant <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
            <div class="relative grid grid-cols-[1fr_auto] gap-2 items-center">
                <!-- Modified grid setup -->

                <select name="vehicle_id"   id="vehicle_id_edit" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                 "hasSearch": true,
               "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                 "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
            
                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Vehicle</span>",
                 "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
              }'>
                    <option value=""></option>
                    @if(count($vehicles) > 0) @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}">{{ $vehicle->name }}</option>
                        @endforeach @endif
                </select>

                
            </div>

            <label  class="block mt-4 text-sm font-medium text-gray-700  mb-2">Variant Name <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
               
            <input
            name="variant"
            type="text" 
            class="w-full h-11 px-4 rounded-lg border border-gray-200  text-sm text-slate-800 placeholder:text-slate-400 
              focus:outline-none  bg-white "
              placeholder="Enter Variant Name"
            required  
          />

 


        





          <label  class="block text-sm font-medium text-gray-700 mt-4 mb-2">Rate Per Day<sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup>  <span class="text-gray-500">[Actual Price For Payment]</span> </label>
               
            <input
            name="rateperday"
            type="number" 
            class="w-full h-11 px-4 rounded-lg border border-gray-200 bg-white  text-sm text-slate-800 placeholder:text-slate-400 
              focus:outline-none   "
              placeholder="Enter Rate Per Day"
            required  
          />


          <label  class="block text-sm font-medium text-gray-700 mt-4 mb-2">Hourly Rate <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
               
            <input
            name="hourlyrate"
            type="text" 
            class="w-full h-11 px-4 rounded-lg border border-gray-200  text-sm text-slate-800 placeholder:text-slate-400 
              focus:outline-none  bg-gray-100 "
              placeholder="Auto Hourly Rate"
              readonly
            required  
          />



             <label  class="block text-sm font-medium text-gray-700 mt-6 mb-2">Over Price Rate<sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup>  <span class="text-gray-500">[For Showcase In Discounts]</span> </label>
               
            <input
            name="overrateperday"
            type="number" 
            class="w-full h-11 px-4 rounded-lg border border-gray-200 bg-white  text-sm text-slate-800 placeholder:text-slate-400 
              focus:outline-none   "
              placeholder="Enter Over Rate Per Day"
            required  
          />


        </form>
      
    
        </div>
        <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-neutral-700">
          <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#edit-variant-modal">
            Close
          </button>
          <button form="editVariantForm" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none cursor-pointer" id="save">
            Save
          </button>
        </div>
      </div>
    </div>
  </div>
  
  
@endsection

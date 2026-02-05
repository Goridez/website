@extends('admin.layouts.main')

@section('title', 'Instant Booking')

@section('content') 


<div class="container mx-auto " id="instantBooking">
    <form  novalidate data-parsley-validate class="w-full mx-auto pt-6 pb-10 px-8 bg-white rounded-2xl shadow-lg font-VietanamPro" id="instantBookingForm" data-parsley-errors-messages-disabled method="POST" enctype="multipart/form-data">

        <div class="mb-2 border-b border-dashed border-gray-200  pb-3">
            <h3 class="text-gray-800 text-lg  font-semibold  font-Funnel"><i class="fa-light fa-calendar-days mr-1"></i>  Instant Booking</h3> 
          </div>


       <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-5 mt-8">
    <!-- Location -->
    <div>
        <label for="location_id" class="block text-sm font-medium mb-2">
            Location <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup>
        </label>
        <div class="relative">
            <select name="location_id" required id="location_id"
                class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm disabled:opacity-50 disabled:pointer-events-none"
                data-hs-select='{
                    "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Locations</span>",
                    "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                    "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                    "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                    "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                    "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                    "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                }'>
                <option value=""></option>
                @if(count($locations) > 0)
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}">{{ $location->name }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>

    <!-- Start and End Trip -->
    <div class="calendar-pair grid grid-cols-2 gap-5 ">
        <div>
            <label for="starttrip" class="block text-sm font-medium mb-2">
                Start Trip <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup>
            </label>
            <input type="text" name="starttrip" id="pickup"
                class="pickup py-3 px-4 pe-9 block w-full border-gray-300 rounded-lg text-sm disabled:opacity-50"
                readonly placeholder="Choose Pickup Date Time" />
        </div>

        <div>
            <label for="endtrip" class="block text-sm font-medium mb-2">
                End Trip <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup>
            </label>
            <input type="text" name="endtrip" id="dropoff"
                class="dropoff py-3 px-4 pe-9 block w-full border-gray-300 rounded-lg text-sm disabled:opacity-50"
                readonly placeholder="Choose Dropoff Date Time" />
        </div>
    </div>
</div>

  
{{-- <pre>
    {{ print_r($users)}}
</pre> --}}

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-6"> 
                    <div>
                        <label class="block text-sm text-gray-800 font-medium mb-2">User <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                        <div class="relative">
                            <select name="user" required id="user" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                            "hasSearch": true,
                           "searchPlaceholder": "Search User...",
                       "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select User</span>",
                         "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                        "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                        "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                        "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                        "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                        "optionTemplate": "<div class=\"flex items-center\"><div class=\"me-2\" data-icon></div><div><div class=\"hs-selected:font-semibold text-sm text-gray-800 dark:text-neutral-200 \" data-title></div></div><div class=\"ms-auto\"><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-4 text-blue-600\" xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" viewBox=\"0 0 16 16\"><path d=\"M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z\"/></svg></span></div></div>",
                        "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                      }'>
                                <option value=""></option>
                                @if(count($users) > 0) @foreach($users as $user)
                                @php 
                                $imageUrl = Str::startsWith($user->image, ['http://', 'https://'])
                                ? $user->image
                               : Storage::url($user->image); 
                                @endphp
                                <option value="{{ $user->id }}" data-hs-select-option='{
                                    "icon": "<img class=\"shrink-0 size-8 rounded-full\" src=\"{{$imageUrl}}\" alt=\"User Image\" />"}'>
                                    {{ $user->first_name }} {{ $user->last_name }}&nbsp; • &nbsp;+{{ $user->phone_code }} {{ $user->phone }}&nbsp; • &nbsp;{{ $user->email }}
                                    </option>  
                                @endforeach @endif  
                            </select>
                        </div>
                    </div> 


                    <div>
                        <label class="block text-sm font-medium text-gray-800  mb-2"> Vehicle <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                        <div class="relative">
                            <select required name="vehicleSelect" id="vehicleSelect"  data-hs-select='{
                                "hasSearch": true,
                                "searchPlaceholder": "Search User...",
                                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-xs items-center\">Select Vehicle</span>",
                               "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                              }' class="hidden">
                              <option value=""></option>   
                              </select> 
                        </div>
                    </div>
                  </div>


                  <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8"> 

                    <div>
                        <label class="block text-sm font-medium  mb-2"> Variant <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label> 
                        <div class="relative">
                        <select required name="variantSelect" id="variantSelect"  data-hs-select='{
                                "hasSearch": true,
                                "searchPlaceholder": "Search Variant...",
                                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-xs items-center\">Select Vehicle</span>",
                                "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                              }' class="hidden">
                              <option value=""></option>   
                              </select>  
                    </div>
                </div>



                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-2"> To Airport <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label> 
                            <select required name="toairport" id="toairport"  data-hs-select='{
                                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-xs items-center\">Payment Status</span>",
                                "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                              }' class="hidden">
                              <option value=""></option>  
                              <option value="yes">Yes</option>  
                              <option value="no" selected>No</option>  
                              </select> 
                        </div> 


                  <div>
                    <label class="block text-sm font-medium text-gray-800 mb-2"> From Airport <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label> 
                        <select required name="fromairport" id="fromairportSelect"   data-hs-select='{
                            "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-xs items-center\">Payment Status</span>",
                            "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                            "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                            "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                            "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                            "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                            "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                          }' class="hidden">
                          <option value=""></option>  
                          <option value="yes">Yes</option>  
                          <option value="no" selected>No</option>  
                          </select>  
                </div>


 
                  </div>




                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8"> 
                    <div>
                        <label class="block text-sm font-medium text-gray-800  mb-2">Pickup Location <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                        <div class="relative">
                            <select required name="instantPickupSelect" id="instantPickupSelect" data-hs-select='{
                                "hasSearch": true,
                                 "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                                   "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
                                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-xs items-center\">Select Pickup Location</span>",
                                "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                              }' class="hidden">
                              <option value=""></option> 
                              </select> 
                        </div>
                    </div>


                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-2">Return Location <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                        <div class="relative">
                            <select required name="instantDropoffSelect" id="instantDropoffSelect"  data-hs-select='{
                                "hasSearch": true,
                                 "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                                   "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
                                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-xs items-center\">Select Return Location</span>",
                                "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                              }' class="hidden"> 
                                <option value=""></option> 
                              </select> 
                        </div>
                    </div>


                    <div>
                        <label for="instantDestinationSelect" class="block text-sm font-medium text-gray-800 mb-2"> Destination <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                        <div class="relative">
                            <select required name="instantDestinationSelect" id="instantDestinationSelect"  data-hs-select='{
                               "hasSearch": true,
                                 "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                                   "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
                                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-xs items-center\">Select Destination</span>",
                                "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                              }' class="hidden"> 
                              <option value=""></option>  
                              </select>  
                    </div>
                </div>

                </div>

          <div class="grid grid-cols-1   mt-4"  id="extrainput"></div>




            
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8">
                        <div>
                  <label for="payment_mode" class="block text-sm font-medium text-gray-800 mb-2"> Payment Mode <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                        <div class="relative">
                            <select required name="payment_mode" id="payment_mode"  data-hs-select='{ 
                                 "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                                   "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
                                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-xs items-center\">Select Payment Mode</span>",
                                "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                              }' class="hidden"> 
                              <option value="razorpay" >Razorpay</option>  
                              <option value="offline" selected>Offline</option>  
                              </select>  
                    </div>
                   </div> 





                    <div>
                        <label class="block text-sm text-gray-800 font-medium mb-2">Discount Amount</label>
                        <input name="discountedamount" id="discountedAmount" type="number" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm"  min="0"   placeholder="Enter Discount Amount" />
                    </div> 

                    <div>
                        
                        <label class="block text-sm text-gray-800 font-medium mb-2">Total Payable (0 Tax In Instant Booking)<sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                        <input name="totalPayable" id="totalPayable" type="text" class="py-3 px-4 pe-9 block w-full border-gray-300 rounded-lg text-sm"     placeholder="Choose Dropoff Date Time" />
                    </div>  
                    </div>  


                   
                


                <div class="mt-10  border-t border-dashed border-gray-200  pt-5 flex items-center justify-end font-Poppins">
                   
                    <button id="save" class="cursor-pointer   py-3 px-5 text-xs tracking-wide rounded-full text-white bg-emerald-500 focus:outline-none disabled:opacity-50">
                      Confirm Booking
                    </button>
                  </div>
                   

</form>
</div>

<div id="bookingConfirm-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="bookingConfirm-modal-label">
  <div class="hs-overlay-animation-target hs-overlay-open:scale-100 hs-overlay-open:opacity-100 scale-95 opacity-0 ease-in-out transition-all duration-200 sm:max-w-lg sm:w-full m-3 sm:mx-auto min-h-[calc(100%-56px)] flex items-center">
      <div class="w-full flex flex-col bg-white border border-gray-200 shadow-2xs rounded-3xl pointer-events-auto">
          <div class="flex justify-between items-center py-4 px-5 border-b bg-gradient-to-r from-emerald-50 to-blue-50 border-gray-200 rounded-t-3xl">
              <h3 id="bookingConfirm-modal-label" class="font-bold text-gray-800 text-md font-VietanamPro"><i class="fa-solid fa-badge-check text-emerald-500   mr-1.5"></i> Booking Confirmation</h3>

              <button
                  type="button"
                  class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-white text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none"
                  aria-label="Close"
                  data-hs-overlay="#bookingConfirm-modal"
              >
                  <span class="sr-only">Close</span>
                  <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M18 6 6 18"></path>
                      <path d="m6 6 12 12"></path>
                  </svg>
              </button>
          </div>
          <div class="p-4 overflow-y-auto">
               
              <!-- Body -->
              <div class="p-2 space-y-2">
                  <!-- Celebration Section -->
                  <div class="text-center space-y-3">
                      <i class="fa-duotone fa-party-horn text-4xl text-emerald-500"></i>
                      <h2 class="text-xl font-bold text-gray-800 font-Funnel tracking-tight">Congratulations!</h2>
                      <p class="text-gray-600 text-sm font-VietanamPro">The booking has been successfully confirmed. 🎉</p>
                  </div>

                  <!-- Payment Link Section -->
                  <div class="space-y-2 mt-6">
                      <label class="block text-xs font-semibold text-gray-700 mb-1 font-VietanamPro">Payment Link</label>
                      <div class="flex items-center gap-2">
                          <div id="paymentLink" class="flex-1 p-3 font-VietanamPro bg-gray-50 border border-gray-200 border-dashed rounded-lg text-sm font-medium text-violet-500 break-all hover:bg-gray-100 transition-colors">
                              
                          </div>
                          <button
                              type="button"
                              class="js-clipboard-example p-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none"
                              data-clipboard-target="#paymentLink"
                              data-clipboard-action="copy"
                          >
                              <svg
                                  class="js-clipboard-default size-4 group-hover:rotate-6 transition"
                                  xmlns="http://www.w3.org/2000/svg"
                                  width="24"
                                  height="24"
                                  viewBox="0 0 24 24"
                                  fill="none"
                                  stroke="currentColor"
                                  stroke-width="2"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                              >
                                  <rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect>
                                  <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                              </svg>
                              <svg
                                  class="js-clipboard-success hidden size-4 text-blue-600"
                                  xmlns="http://www.w3.org/2000/svg"
                                  width="24"
                                  height="24"
                                  viewBox="0 0 24 24"
                                  fill="none"
                                  stroke="currentColor"
                                  stroke-width="2"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                              >
                                  <polyline points="20 6 9 17 4 12"></polyline>
                              </svg>
                          </button>
                      </div>
                      <p class="text-xs text-gray-500 mt-1 font-VietanamPro">Click to copy and share this Payment Link.</p>
                  </div>

                  <!-- Booking Details -->
                  <div class="space-y-3 bg-gray-50 rounded-lg p-3 font-VietanamPro mt-8">
                      <h4 class="font-medium text-sm mb-4 text-gray-700"><i class="fa-regular fa-scroll text-gray-600 mr-1.5"></i>Booking Summary</h4>
                      <dl class="grid grid-cols-2 gap-3 text-xs">
                          <div class="flex  gap-x-3">
                           
                              <dt class="text-gray-600">Booking ID ~</dt>
                              <dd id="bookingPNR" class="font-bold text-gray-700">-</dd>
                              
                          </div>
                          <div class="flex  gap-x-3">
                              <dt class="text-gray-600">Total Amount ~</dt>
                              <dd id="bookingTotal" class="font-bold text-green-600">-</dd>
                          </div>
                      </dl>
                  </div>
              </div>
          </div>
          <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200">
              <button
                  type="button"
                  class="py-2 px-6 inline-flex items-center gap-x-2 text-xs font-medium rounded-full border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none"
                  data-hs-overlay="#bookingConfirm-modal"
              >
                  Close
              </button>

              <a id="viewBooking"  class="cursor-pointer px-6 py-2.5 font-VietanamPro text-xs font-medium text-white bg-gradient-to-bl from-violet-500 via-fuchsia-500 to-red-500 rounded-full transition-colors shadow-xs">
                  <i class="fa-regular fa-calendar-range mr-1.5"></i>View Booking
              </a>
          </div>
      </div>
  </div>
</div>


@endsection
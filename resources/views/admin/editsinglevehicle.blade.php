@extends('admin.layouts.main')

@section('title', 'Dashboard | Edit Vehicle')

@section('content')
<div class="container mx-auto ">
  <form class="w-full mx-auto py-10 px-8 bg-white rounded-2xl shadow-lg font-VietanamPro" novalidate id="editAssignedVehicleForm" data-parsley-errors-messages-disabled method="POST" enctype="multipart/form-data">
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <!-- Left Column -->
        <div class="space-y-4">
            <label for="variant_id" class="block text-sm font-medium mb-2">Variant <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
            <div class="relative grid grid-cols-[1fr_auto] gap-2 items-center">
                <!-- Modified grid setup -->

                {{-- <input type="hidden" name="vehicle_id" value="{{$id}}"> --}}

                <select name="variant_id"   id="variant_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                  "hasSearch": true,
               "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                 "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
            
                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Variant</span>",
                 "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
              }'>
                    <option value=""></option>
                    @if(count($variants) > 0) @foreach($variants as $variant)
                        <option   value="{{ $variant->id }}" @if( $vehicledata->variant_id ==  $variant->id) selected @endif>{{ $variant->name }} </option>
                        @endforeach @endif
                </select>

                
            </div>


             <div class="space-y-4">
            <label for="vendor_id" class="block text-sm font-medium mb-2">Vendor <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
            <div class="relative ">
                <!-- Modified grid setup -->

                <input type="hidden" name="vehicle_id" value="{{$id}}">

                <select name="vendor_id"   id="vendor_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                  "hasSearch": true,
               "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                 "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
            
                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Vendor</span>",
                 "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
              }'>
                    <option value=""></option>
                    @if(count($vendors) > 0) @foreach($vendors as $vendor)
                        <option value="{{ $vendor->id }}"  @if( $vehicledata->vendor_id ==  $vendor->id) selected @endif>{{ ucfirst($vendor->name) }}</option>
                        @endforeach @endif
                </select>

                
            </div>
            </div>


            <!-- Location ID (Foreign Key) -->
            <div class="mt-6">
                <label for="location_id" class="block text-sm font-medium mb-2">Location <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <div class="relative">
                    <select name="location_id" required id="location_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
               "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Locations</span>",
                 "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
              }'>
                        <option value=""></option>
                        @if(count($locations) > 0) @foreach($locations as $location)
                        <option value="{{ $location->id }}" @if( $vehicledata->location_id ==  $location->id) selected @endif>{{ $location->name }}</option>
                        @endforeach @endif
                    </select>
                </div>
            </div>

            <!-- Vehicle Type -->
            <div class="mt-6">
                <label for="vehicle_type" class="block text-sm font-medium mb-2">Vehicle Type <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <div class="relative">
                    <select id="vehicle_type" name="vehicle_type" required class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Type</span>",
                  "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                 "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                 "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                 "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                 "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                 "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
               }'>
                        <option value=""></option>
                         
                        @foreach(["commercial","private"] as $type)
                                    <option  @if ($vehicledata->vehicle_type == $type)
                                        selected
                                    @endif value="{{$type}}">{{$type}}</option>
                              @endforeach


                    </select>
                </div>
            </div>

            <!-- Vehicle Party -->
            <div class="mt-6">
                <label for="vehicle_party" class="py-3 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none">Vehicle Party <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <div class="relative">
                    <select id="vehicle_party" name="vehicle_party" required class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Party</span>",
                  "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                 "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                 "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                 "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                 "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                 "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
               }'>
                        <option value=""></option>
                     

                         @foreach(["goridez","thirdparty"] as $party)
                                    <option  @if ($vehicledata->vehicle_party == $party)
                                        selected
                                    @endif value="{{$party}}">{{ucfirst($party)}}</option>
                              @endforeach



                    </select>
                </div>
            </div>

            <!-- GPS -->
            <div class="mt-6">
                <label for="gps" class="block text-sm font-medium mb-2">GPS <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <div class="relative">
                    <select id="gps" name="gps" required class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select GPS</span>",
                  "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                 "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                 "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                 "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                 "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                 "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
               }'>
                        <option value="">Select option</option>
                       @foreach(["yes","no"] as $gps)
                                    <option  @if ($vehicledata->gps == $gps)
                                        selected
                                    @endif value="{{$gps}}">{{ucfirst($gps)}}</option>
                              @endforeach
                    </select>
                </div>
            </div>

            <!-- Model Year -->
            <div class="mt-6">
                <label for="model_year" class="block text-sm font-medium mb-2">Model Year <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <input value="{{$vehicledata->model_year}}" type="text" name="model_year" required id="model_year" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none placeholder:text-xs" placeholder="Choose Model Year">
            </div>

            <!-- Registration Date -->
            <div class="mt-6">
                <label for="registration_date" class="block text-sm font-medium mb-2">Registration Date <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <input type="text" value="{{$vehicledata->registration_date}}" readonly name="registration_date" required id="registration_date" class="cursor-pointer py-3 px-4 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none placeholder:text-xs" placeholder="Enter Regestration Date">
            </div>

            <!-- Color -->
            <div class="mt-6">
                <label for="color" class="block text-sm font-medium mb-2">Color <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
               
                <div class="relative grid grid-cols-[1fr_auto] gap-2 items-center">
                    <!-- Modified grid setup -->
    
                    <select name="color"   id="color_select" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                    "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Color</span>",
                     "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                    "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                    "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                    "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                    "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                    "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                  }'>
                        <option value=""></option>
                        @if(count($colors) > 0) @foreach($colors as $color)
                        <option value="{{ $color->id }}" @if ($vehicledata->color_id == $color->id)
                                        selected
                                    @endif>{{ $color->color }}</option>
                        @endforeach @endif
                    </select> 

                <button type="button" class="shrink-0 cursor-pointer rounded-full h-11 w-11 bg-blue-100 border text-blue-500 border-blue-500 border-dashed flex items-center justify-center" aria-haspopup="dialog" aria-expanded="false" aria-controls="color-modal"
                data-hs-overlay="#color-modal">
                    <i class="fa-regular fa-circle-plus text-lg"></i>
                </button>
            </div>
        </div>

            <!-- Number -->
            <div class="mt-6">
                <label for="number" class="block text-sm font-medium mb-2">Number <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <input value="{{$vehicledata->number}}" type="text" name="number" required id="number" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none placeholder:text-xs" placeholder="Enter Car Number">
            </div>

            <!-- Registration -->
            <div class="mt-6">
                <label for="regestration" class="block text-sm font-medium mb-2">Registration</label>
                <input value="{{$vehicledata->regestration}}" type="text" name="regestration" id="regestration" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none placeholder:text-xs" placeholder="Enter Registration Number">
            </div>

            <!-- Chassis Number -->
            <div class="mt-6">
                <label for="chasis_number" class="block text-sm font-medium mb-2">Chassis Number</label>
                <input value="{{$vehicledata->chasis_number}}" type="text" name="chasis_number" id="chasis_number" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none placeholder:text-xs" placeholder="Enter Chasis Number">
            </div>

            <!-- Engine Number -->
            <div class="mt-6">
                <label for="engine_number"  class="block text-sm font-medium mb-2">Engine Number</label>
                <input value="{{$vehicledata->engine_number}}" type="text" name="engine_number" id="engine_number" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none placeholder:text-xs" placeholder="Enter Engine Number">
            </div>





        </div>

        <!-- Right Column -->
        <div class="space-y-4">

            <!-- RC Document -->

            <div>
                <label for="rc_document" class="block text-sm font-medium mb-2">RC </label>
                <input type="file" id="rc_document" name="rc_document" class="block w-full border border-dashed border-gray-300   rounded-lg text-xs focus:z-10 focus:bg-blue-50  isabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400
                file:bg-gray-50 file:border-0
                file:me-4
                file:py-3 file:px-4
                dark:file:bg-neutral-700 dark:file:text-neutral-400">
            </div>
            <!-- PUC Document -->
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">PUC </label>
                <input type="file" name="puc_document" id="puc" class="block w-full border border-dashed border-gray-300   rounded-lg text-xs focus:z-10  disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400
          file:bg-gray-50 file:border-0
          file:me-4
          file:py-3 file:px-4
          dark:file:bg-neutral-700 dark:file:text-neutral-400">
            </div>

            <!-- Insurance Document -->
            <div class="mt-6">
                <label for="insaurence" class="block text-sm font-medium mb-2 mt-3">Insaurence </label>
                <input type="file" name="insaurence_document" id="insaurence" class="block w-full border border-dashed border-gray-300   rounded-lg text-xs focus:z-10  disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400
  file:bg-gray-50 file:border-0
  file:me-4
  file:py-3 file:px-4
  dark:file:bg-neutral-700 dark:file:text-neutral-400">
            </div>

            <!-- Fitness Document -->
            <div class="mt-6">
                <label for="fitness" class="block text-sm font-medium mb-2">Fitness </label>
                <input type="file" name="fitness_document" id="fitness" class="block w-full border border-dashed border-gray-300   rounded-lg text-xs focus:z-10  disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400
            file:bg-gray-50 file:border-0
            file:me-4
            file:py-3 file:px-4
            dark:file:bg-neutral-700 dark:file:text-neutral-400">
            </div>

            <!-- All India Permit Document -->
            <div class="mt-6">
                <label for="allindiapermit" class="block text-sm font-medium mb-2  "> India Permit </label>
                <input type="file" name="allindiapermit_document" id="allindiapermit" class="block w-full border border-dashed border-gray-300   rounded-lg text-xs focus:z-10  disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400
    file:bg-gray-50 file:border-0
    file:me-4
    file:py-3 file:px-4
    dark:file:bg-neutral-700 dark:file:text-neutral-400">
            </div>

            <!-- Rent A Cab Scheme -->
            <div class="mt-6">
                <label for="rent_a_cab_scheme" class="block text-sm text-gray-800 font-medium mb-3 ml-1">Rent A Cab Scheme <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <div class="grid sm:grid-cols-2 gap-2">
                    <label for="rentacabyes" class="flex p-3 w-full bg-white border border-dashed border-gray-300 rounded-lg text-sm  dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                        <span class="text-sm text-gray-600 dark:text-neutral-400">Yes</span>
                        <input type="radio" name="rent_a_cab_scheme" class="shrink-0 ms-auto mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                        id="rentacabyes" {{ $vehicledata->rent_a_cab_scheme == 'yes' ? 'checked' : '' }} value="yes" required>
                    </label>

                    <label for="rentacabno" class="flex p-3 w-full bg-white border border-dashed border-gray-300 rounded-lg text-sm  dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                        <span class="text-sm text-gray-600 dark:text-neutral-400">No</span>
                        <input type="radio" name="rent_a_cab_scheme" class="shrink-0 ms-auto mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                        id="rentacabno" {{ $vehicledata->rent_a_cab_scheme == 'no' ? 'checked' : '' }} value="no" required>
                    </label>
                </div>
            </div>

            <!-- AC -->
            <div class="mt-6">
                <label for="ac" class="block text-sm text-gray-800 font-medium mb-3 ml-1">AC <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <div class="grid sm:grid-cols-2 gap-2">
                    <label for="acyes" class="flex p-3 w-full bg-white border border-dashed border-gray-300 rounded-lg text-sm  dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                        <span class="text-sm text-gray-600 dark:text-neutral-400">Yes</span>
                        <input type="radio" name="ac" class="shrink-0 ms-auto mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                        id="acyes" {{ $vehicledata->ac == 'yes' ? 'checked' : '' }} value="yes" required>
                    </label>

                    <label for="acno" class="flex p-3 w-full bg-white border border-dashed border-gray-300 rounded-lg text-sm  dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                        <span class="text-sm text-gray-600 dark:text-neutral-400">No</span>
                        <input type="radio" name="ac" class="shrink-0 ms-auto mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                        id="acno" {{ $vehicledata->ac == 'no' ? 'checked' : '' }} value="no" required>
                    </label>
                </div>
            </div>

            <!-- Music System -->
            <div class="mt-6">
                <label for="music_system" class="block text-sm text-gray-800 font-medium mb-3 ml-1">Music System <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <div class="grid sm:grid-cols-2 gap-2">
                    <label for="musicsystemyes" class="flex p-3 w-full bg-white border border-dashed border-gray-300 rounded-lg text-sm  dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                        <span class="text-sm text-gray-600 dark:text-neutral-400">Yes</span>
                        <input required type="radio" name="music_system" class="shrink-0 ms-auto mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                        id="musicsystemyes" {{ $vehicledata->music_system == 'yes' ? 'checked' : '' }} value="yes">
                    </label>

                    <label for="musicsystemno" class="flex p-3 w-full bg-white border border-dashed border-gray-300 rounded-lg text-sm  dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                        <span class="text-sm text-gray-600 dark:text-neutral-400">No</span>
                        <input type="radio" required name="music_system" class="shrink-0 ms-auto mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                        id="musicsystemno" {{ $vehicledata->music_system == 'no' ? 'checked' : '' }} value="no">
                    </label>
                </div>
            </div>

            <!-- Sunroof -->
            <div class="mt-6">
                <label for="sunroof" class="block text-sm text-gray-800 font-medium mb-3 ml-1">Sunroof <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <div class="grid sm:grid-cols-2 gap-2">
                    <label for="sunroofyes" class="flex p-3 w-full bg-white border border-dashed border-gray-300 rounded-lg text-sm  dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                        <span class="text-sm text-gray-600 dark:text-neutral-400">Yes</span>
                        <input type="radio" required name="sunroof" class="shrink-0 ms-auto mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                        id="sunroofyes" {{ $vehicledata->sunroof == 'yes' ? 'checked' : '' }} value="yes">
                    </label>

                    <label for="sunroofno" class="flex p-3 w-full bg-white border border-dashed border-gray-300 rounded-lg text-sm  dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                        <span class="text-sm text-gray-600 dark:text-neutral-400">No</span>
                        <input type="radio" required name="sunroof" class="shrink-0 ms-auto mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                        id="sunroofno"  {{ $vehicledata->sunroof == 'no' ? 'checked' : '' }} value="no">
                    </label>
                </div>
            </div>

            <!-- Status -->
            <div class="mt-6">
                <label for="status" class="block text-sm text-gray-800 font-medium mb-3 ml-1">Status <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <div class="relative">
                    <select id="status" name="status" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Status</span>",
                  "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                 "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                 "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                 "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                 "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                 "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
               }'>
                        <option value=""></option>
                        

                        @foreach(["active","inactive"] as $status)
                                    <option  @if ($vehicledata->status == $status)
                                        selected
                                    @endif value="{{$status}}">{{ucfirst($status)}}</option>
                              @endforeach

                    </select>


                    
                </div>
            </div>

        </div>
    </div>


            <div class="mt-8 flex justify-end border-t border-gray-200 border-dashed py-6">
                <button id="save" class="cursor-pointer   py-3 px-5 text-sm font-VietanamPro tracking-wide rounded-full text-white bg-emerald-500 focus:outline-none disabled:opacity-50">
                    Save  
                  </button>
            </div>
             
</form>


</div>
  






 {{-- COLOR MODAL --}}

<div id="color-modal" class="font-VietanamPro hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="color-modal-label">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-4xl lg:w-full m-3 lg:mx-auto min-h-[calc(100%-56px)] flex items-center">
      <div class="w-full flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
        <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
          <h3 id="color-modal-label" class="font-bold text-gray-800 dark:text-white">
            Colors
          </h3>
          <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#color-modal">
            <span class="sr-only">Close</span>
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M18 6 6 18"></path>
              <path d="m6 6 12 12"></path>
            </svg>
          </button>
        </div>
        <div class="p-4 overflow-y-auto">
  
          <div class="flex mb-6">
          <input
          name="colorname"
          type="text" 
          class=" w-1/3 h-11 px-4 rounded-lg border border-slate-200 bg-white text-sm text-slate-800 placeholder:text-slate-400 
            focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 
            shadow-sm hover:border-indigo-300"
            placeholder="Enter color name"
          required  
        />
   
      <Button 
        type="submit"
        id="addColor"
        class="h-11 w-11 rounded-full bg-green-100 text-green-500 border border-green border-dashed     font-medium    
        transition-all duration-200   active:scale-95 ml-2 cursor-pointer"
      >
      <i class="fas fa-plus-circle fa-lg"></i>
      </Button>
          </div>
  
          <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
              <div class="p-1.5 min-w-full inline-block align-middle"> 
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                  <table class="min-w-full divide-y divide-gray-200" id="colorsTable">
                    <thead class="bg-gray-50">
                      <tr>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Car &nbsp;Color</th> 
                        <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase">Action</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                      @if(count($colors) > 0)
                      @foreach($colors as $color)
                          <tr>
                              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $color->id }}</td>
                              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $color->color }}</td> 
                              <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium"> <button id="{{ $color->id }}" type="button" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer delete-color-btn"><i class="fad fa-trash-alt"></i> Delete</button></td> 
                          </tr>
                      @endforeach
                  @else
                      <tr>
                          <td colspan="4" class="text-center px-6 py-4 whitespace-nowrap text-sm text-gray-800">No colors found!</td>
                      </tr>
                  @endif
           
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-neutral-700">
          <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#color-modal">
            Close
          </button>
          
        </div>
      </div>
    </div>
  </div>
  
  
@endsection
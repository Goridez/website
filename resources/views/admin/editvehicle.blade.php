@extends('admin.layouts.main')

@section('title', 'Dashboard | Add Vehicle')

@section('content')
<div class="container mx-auto ">
  
  <form class="max-w-5xl mx-auto pt-10 px-8 bg-white rounded-2xl shadow-lg font-VietanamPro" id="editVehicleForm" data-parsley-errors-messages-disabled  method="POST" enctype="multipart/form-data">
    @csrf

    <input type="hidden" name="vehicle_id" value="{{$vehicledata->id}}">
    
         <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
          <div class="bg-gray-50 flex items-center justify-center p-3">
            <img class="h-40 object-contain mix-blend-multiply" src={{Storage::url($vehicledata->thumbnail)}}> 
          </div>
          {{--  --}}
     <div class="mb-7"  id="hs-file-upload"  data-hs-file-upload='{  
      "url": "/",
      "acceptedFiles": "image/*",
      "maxFiles": 1,
      "singleton": true 
    }'>
                  <template data-hs-file-upload-preview="">
                      <div class="p-3 bg-white border border-solid border-gray-300 rounded-xl">
                          <div class="mb-1 flex justify-between items-center">
                              <div class="flex items-center gap-x-3">
                                  <span class="size-10 flex justify-center items-center border border-gray-200 text-gray-500 rounded-lg" data-hs-file-upload-file-icon="">
                <img class="rounded-lg hidden" data-dz-thumbnail="">
              </span>
                                  <div>
                                      <p class="text-sm font-medium text-gray-800">
                                          <span class="truncate inline-block max-w-75 align-bottom" data-hs-file-upload-file-name=""></span>.<span data-hs-file-upload-file-ext=""></span>
                                      </p>
                                      <p class="text-xs text-gray-500" data-hs-file-upload-file-size=""></p>
                                  </div>
                              </div>
                              <div class="flex items-center gap-x-2">
                                  <button type="button" class="text-gray-500 hover:text-gray-800 focus:outline-hidden focus:text-gray-800" data-hs-file-upload-remove="">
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
                              <div class="flex w-full h-2 bg-gray-200 rounded-full overflow-hidden" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" data-hs-file-upload-progress-bar="">
                                  <div class="flex flex-col justify-center rounded-full overflow-hidden bg-blue-600 text-xs text-white text-center whitespace-nowrap transition-all duration-500 hs-file-upload-complete:bg-green-500" style="width: 0" data-hs-file-upload-progress-bar-pane=""></div>
                              </div>
                              <div class="w-10 text-end">
                                  <span class="text-sm text-gray-800">
                <span data-hs-file-upload-progress-bar-value="">0</span>%
                                  </span>
                              </div>
                          </div>
                      </div>
                  </template>

                  <div class="cursor-pointer p-6 flex justify-center bg-white border border-dashed border-gray-300 rounded-xl" data-hs-file-upload-trigger="">
                      <div class="text-center">
                          <span class="inline-flex justify-center items-center size-10 bg-gray-100 text-gray-800 rounded-full">
              <i class="fa-regular fa-image"></i>
          </span>

                          <div class="mt-4 flex flex-wrap justify-center   text-gray-500 text-xs">
                              <span class="pe-1 font-medium text-gray-500">
              Choose Car Thumbnail Image  
            </span>
                              <span class="bg-white font-semibold text-blue-600 hover:text-blue-700 rounded-lg decoration-2 hover:underline focus-within:outline-hidden focus-within:ring-2 focus-within:ring-blue-600 focus-within:ring-offset-2">browse</span>
                          </div>
                      </div>
                  </div>

                  <div class="mt-4 space-y-2 empty:mt-0" data-hs-file-upload-previews=""></div>
              </div>
              {{--  --}}
              </div>






      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Left Column -->
          <div class="space-y-4">
             

              <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Manufacturer <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                  <div class="grid grid-cols-[1fr_auto] gap-2 items-center mt-3">
                      <div class="validation-target">
                          <select id="manufacturer_select" required name="manufacturer_id" data-hs-select='{
                  "hasSearch": true,
                   "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                     "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
                  "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Manufacturer</span>",
                  "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                  "toggleClasses": "hs-error:border-red-500 hs-success:border-teal-500 hs-error:focus:border-red-500 hs-success:focus:border-teal-500 hs-error:focus:ring-red-500 hs-success:focus:ring-teal-500 hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                  "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                  "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                  "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                  "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                }' class=" flex-[3_1_0%] hidden">
                <option value=""></option> 
                @if(count($manufacturers) > 0)
                @foreach($manufacturers as $manufacturer)
                <option @if ($vehicledata->manufacturer_id == $manufacturer->id)
                    selected
                @endif value="{{ $manufacturer->id }}">{{ $manufacturer->name }}</option>  
                @endforeach 
              @endif 
                   </select>
                </div>
           


                      <button type="button" class="cursor-pointer rounded-full h-11 w-11 bg-blue-100 border text-blue-500   border-blue-500 border-dashed" aria-haspopup="dialog" aria-expanded="false" aria-controls="manufacturer-modal" data-hs-overlay="#manufacturer-modal">
                          <i class="fa-regular fa-circle-plus"></i>
                      </button>
                  </div>
              </div>

              <!-- Vehicle Name -->
              <div class="mt-7">
                  <label class="block text-sm font-medium text-gray-700 mb-3">Vehicle Name <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                  <input value="{{$vehicledata->name}}" name="name"  type="text" class="py-3 placeholder:text-xs  px-4 block w-full text-black border-gray-200 rounded-lg text-sm   focus:ring-0" placeholder="Enter Vehicle Name" required>
              </div>




              <!-- Fuel Type -->
              <div class="mt-7">
                  <label class="block text-sm font-medium text-gray-700 mb-3">Fuel Type <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                  <div class="grid sm:grid-cols-2 gap-2">
                      <label for="petrol" class="flex p-3 w-full bg-white  border border-dashed border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                          <input type="radio" name="fuel_type" class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                          id="petrol" {{ $vehicledata->fuel_type == 'petrol' ? 'checked' : '' }} value="petrol">
                          <span class="text-sm text-gray-600 ms-3 dark:text-neutral-400">Petrol</span>
                      </label>

                      <label for="hs-radio-checked-in-form" class="flex p-3 w-full bg-white border border-dashed border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                          <input type="radio" name="fuel_type" class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                          id="hs-radio-checked-in-form" {{ $vehicledata->fuel_type == 'diesel' ? 'checked' : '' }} value="diesel">
                          <span class="text-sm text-gray-600 ms-3 dark:text-neutral-400">Diesel</span>
                      </label>
                  </div>
              </div>


              <div class="mt-7">

                  <label class="block text-sm font-medium text-gray-700 mb-3">Drive <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>

                  <div class="grid grid-cols-[1fr_auto] gap-2 items-center mt-3">
                      <div class="validation-target">
                          <select id="drive_select" name="drive" required data-hs-select='{
                  "hasSearch": false,
                   "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                     "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
                  "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Drive</span>",
                "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                 "toggleClasses": "hs-error:border-red-500 hs-success:border-teal-500 hs-error:focus:border-red-500 hs-success:focus:border-teal-500 hs-error:focus:ring-red-500 hs-success:focus:ring-teal-500 hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                  "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                  "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                  "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                  "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                }' class=" flex-[3_1_0%] hidden">
                              <option value=""></option> 
                               @foreach(["FWD","RWD","AWD","4WD"] as $drive)
                                    <option  @if ($vehicledata->drive == $drive)
                                        selected
                                    @endif value="{{$drive}}">{{$drive}}</option>
                              @endforeach
                          </select>

                      </div>
                  </div>


                  <div class="mt-7">
                      <label class="block text-sm font-medium text-gray-700 mb-1">Airbags <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                      <div class="grid grid-cols-[1fr_auto] gap-2 items-center mt-3">
                          <div class="validation-target">
                              <select id="airbag_select" name="airbags" required data-hs-select='{
              "hasSearch": false,
               "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                 "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
              "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Airbags</span>",
          "toggleTag": "<button type=\"button\"><span data-title></span></button>",
             "toggleClasses": "hs-error:border-red-500 hs-success:border-teal-500 hs-error:focus:border-red-500 hs-success:focus:border-teal-500 hs-error:focus:ring-red-500 hs-success:focus:ring-teal-500 hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                  "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
              "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
              "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
            }' class=" flex-[3_1_0%] hidden">
                                  <option value=""></option>
                                  @foreach([2,4,5,6,7,8] as $airbag)
                                    <option  @if ($vehicledata->airbags == $airbag)
                                        selected
                                    @endif value="{{$airbag}}">{{$airbag}}</option>
                              @endforeach
                              </select>
                          </div>
                      </div>
                  </div>



              </div>
          </div>



          <!-- Right Column -->
          <div class="space-y-4">
              <!-- Car Model -->
              

              <div >
                  <label class="block text-sm font-medium text-gray-700 mb-1">Car Model <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                  <div class="grid grid-cols-[1fr_auto] gap-2 items-center mt-3">

                      <div class="validation-target">

                          <select id="carmodel_select" name="car_model_id" required data-hs-select='{
                  "hasSearch": true,
                   "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                     "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
                  "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Car Model</span>",
                  "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                  "toggleClasses": "hs-error:border-red-500 hs-success:border-teal-500 hs-error:focus:border-red-500 hs-success:focus:border-teal-500 hs-error:focus:ring-red-500 hs-success:focus:ring-teal-500 hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                  "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                  "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                  "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                  "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                }' class=" flex-[3_1_0%] hidden"> 
                              <option value=""></option> 
                              @if(count($carmodels) > 0)
                              @foreach($carmodels as $model) 
                                  <option   @if ($vehicledata->car_model_id == $model->id)
                    selected
                @endif  value="{{ $model->id }}">{{ $model->name }}</option>  
                              @endforeach
                          @endif 
                          </select>
                      </div>
                      <button type="button" class="cursor-pointer rounded-full h-11 w-11 bg-blue-100 border text-blue-500   border-blue-500 border-dashed"  aria-haspopup="dialog" aria-expanded="false" aria-controls="model-modal" data-hs-overlay="#model-modal">
                          <i class="fa-regular fa-circle-plus"></i>
                      </button>
                  </div>
              </div>



              <div class="mt-7">
                <label class="block text-sm font-medium text-gray-700 mb-1">Category <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <div class="grid grid-cols-[1fr_auto] gap-2 items-center mt-3">
                    <div class="validation-target">
                        <select id="category_select" name="category_id" required data-hs-select='{
                "hasSearch": true,
                 "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                   "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Category</span>",
               "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                  "toggleClasses": "hs-error:border-red-500 hs-success:border-teal-500 hs-error:focus:border-red-500 hs-success:focus:border-teal-500 hs-error:focus:ring-red-500 hs-success:focus:ring-teal-500 hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                  "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                  "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                  "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                  "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
              }' class=" flex-[3_1_0%] hidden"> 
                <option value=""></option>
                @if(count($categories) > 0)
                @foreach($categories as $category)
                <option  @if ($vehicledata->category_id == $category->id)
                    selected
                @endif value="{{ $category->id }}">{{ $category->name }}</option>  
                @endforeach 
              @endif 
                </select>
              </div>



                    <button type="button" class="cursor-pointer rounded-full h-11 w-11 bg-blue-100 border text-blue-500   border-blue-500 border-dashed" aria-haspopup="dialog" aria-expanded="false" aria-controls="category-modal" data-hs-overlay="#category-modal">
                        <i class="fa-regular fa-circle-plus"></i>
                    </button>
                </div>
            </div>


              <!-- Transmission -->
              <div class="mt-7">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Transmission <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                  <div class="grid sm:grid-cols-2 gap-2">
                      <label for="manual" class="flex p-3 w-full bg-white  border border-dashed border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                          <input type="radio" name="transmission" class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                          id="manual" value="manual" {{ $vehicledata->transmission == 'manual' ? 'checked' : '' }}>
                          <span class="text-sm text-gray-600 ms-3 dark:text-neutral-400">Manual</span>
                      </label>

                      <label for="automatic" class="flex p-3 w-full bg-white border border-dashed border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                          <input type="radio" name="transmission" class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800"
                          id="automatic" value="automatic" {{ $vehicledata->transmission == 'automatic' ? 'checked' : '' }}>
                          <span class="text-sm text-gray-600 ms-3 dark:text-neutral-400">Automatic</span>
                      </label>
                  </div>
              </div>


              <div class="mt-7">
                  <label class="block text-sm font-medium text-gray-700 mb-3">Fuel Capacity <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                  <input value="{{$vehicledata->fuel_capacity}}"  name="fuel_capacity" type="number" class="py-3 placeholder:text-xs  px-4 block w-full text-black border-gray-200 rounded-lg text-sm   focus:ring-0" placeholder="Litre" required>
              </div>


              <div class="mt-7">
                  <label  class="block text-sm font-medium text-gray-700 mb-3">Security Deposit <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                  <input value="{{$vehicledata->security_deposit}}"   name="security_deposit" type="number" class="py-3 placeholder:text-xs  px-4 block w-full text-black border-gray-200 rounded-lg text-sm   focus:ring-0" placeholder="2000" required>
              </div>



              <div class="mt-7">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Seats <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                  <div class="grid grid-cols-[1fr_auto] gap-2 items-center mt-3">
                      <div class="validation-target">
                          <select id="seat_select" name="seats" required data-hs-select='{
              "hasSearch": false,
               "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                 "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
              "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Seats</span>",
              "toggleTag": "<button type=\"button\"><span data-title></span></button>",
              "toggleClasses": "hs-error:border-red-500 hs-success:border-teal-500 hs-error:focus:border-red-500 hs-success:focus:border-teal-500 hs-error:focus:ring-red-500 hs-success:focus:ring-teal-500 hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                  "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
              "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
              "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
            }' class=" flex-[3_1_0%] hidden">
                               <option value=""></option> 
                              @foreach([4,5,6,7,8,12,13,17] as $seat)
                                    <option  @if ($vehicledata->seats == $seat)
                                        selected
                                    @endif value="{{$seat}}">{{$seat}}</option>
                              @endforeach
                          </select>
                      </div>
                  </div>
              </div>



          </div>
      </div>

      <!-- Bottom Full Width Row -->
      <div class="mt-8  py-8 border-t border-dashed border-gray-200 flex justify-end gap-4">
          <button class="bg-emerald-500 cursor-pointer  text-white text-sm px-7.5 py-2.5 rounded-full">
              Save
          </button>
      </div>
  
  </form>

</div>






{{-- FIRST MODAL --}}


<div id="manufacturer-modal" class="font-VietanamPro hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="manufacturer-modal-label">
  <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-4xl lg:w-full m-3 lg:mx-auto min-h-[calc(100%-56px)] flex items-center">
    <div class="w-full flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
      <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="manufacturer-modal-label" class="font-bold text-gray-800 dark:text-white">
          Manufacturers
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#manufacturer-modal">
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
        name="manufacturername"
        type="text" 
        class=" w-1/3 h-11 px-4 rounded-lg border border-slate-200 bg-white text-sm text-slate-800 placeholder:text-slate-400 
          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 
          shadow-sm hover:border-indigo-300"
          placeholder="Enter manufacturer name"
        required  
      />
 
    <Button 
      type="submit"
      id="addManufacturer"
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
                <table class="min-w-full divide-y divide-gray-200" id="manufacturersTable">
                  <thead class="bg-gray-50">
                    <tr>
                      <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">ID</th>
                      <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Car &nbsp;Manufacturer</th> 
                      <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200">
                    @if(count($manufacturers) > 0)
                    @foreach($manufacturers as $manufacturer)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $manufacturer->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $manufacturer->name }}</td> 
                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium"> <button id="{{ $manufacturer->id }}" type="button" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer delete-manufacturer-btn"><i class="fad fa-trash-alt"></i> Delete</button></td> 
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" class="text-center px-6 py-4 whitespace-nowrap text-sm text-gray-800">No manufacturers found!</td>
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
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#manufacturer-modal">
          Close
        </button>
        
      </div>
    </div>
  </div>
</div>





{{-- SECOND MODAL --}}


<div id="model-modal" class="font-VietanamPro hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="model-modal-label">
  <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-4xl lg:w-full m-3 lg:mx-auto min-h-[calc(100%-56px)] flex items-center">
    <div class="w-full flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
      <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="model-modal-label" class="font-bold text-gray-800 dark:text-white">
          Car Models
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#model-modal">
          <span class="sr-only">Close</span>
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
      <div class="p-4 overflow-y-auto">



        <div class="flex mb-6"> 
          <select id="manufacturer_select" required name="manufacturer_id" data-hs-select='{
            "hasSearch": true,
             "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-gray-200 focus:ring-none before:absolute before:inset-0 before:z-1 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
            "searchWrapperClasses": "bg-white p-4 -mx-1 sticky top-0 dark:bg-neutral-900",
            "placeholder": "Select Manufacturer",
           "toggleTag": "<button type=\"button\"><span data-title></span></button>",
            "toggleClasses": "hs-error:border-red-500 hs-success:border-teal-500 hs-error:focus:border-red-500 hs-success:focus:border-teal-500 hs-error:focus:ring-red-500 hs-success:focus:ring-teal-500 hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-auto md:w-80 w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
            "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
            "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
            "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
            "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
          }' class=" flex-[3_1_0%] hidden modelModalManufacturer">
          <option value=""></option> 
          @if(count($manufacturers) > 0)
          @foreach($manufacturers as $manufacturer)
          <option value="{{ $manufacturer->id }}">{{ $manufacturer->name }}</option>  
          @endforeach 
        @endif 
             </select>


        <input
        name="car_model"
        type="text" 
        class="ml-3 w-1/3 h-11 px-4 rounded-lg border border-slate-200 bg-white text-sm text-slate-800 placeholder:text-slate-400 
          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 
          shadow-sm hover:border-indigo-300"
          placeholder="Enter Model Name"
        required  
      />
 
    <Button 
      type="submit"
      id="addCarModel"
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
          
                <table class="min-w-full divide-y divide-gray-200" id="carModelsTable">
                  <thead class="bg-gray-50">
                    <tr>
                      <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">ID</th>
                      <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Manufacturer</th> 
                      <th scope="col" class="px-6 py-3  text-start text-xs font-medium text-gray-500 uppercase">Model</th>
                      <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200">
                    @if(count($carmodels) > 0)
                    @foreach($carmodels as $model)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $model->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $model->manufacturer_name }}</td> 
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $model->name }}</td> 
                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium"> <button id="{{ $model->id }}" type="button" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer delete-model-btn"><i class="fad fa-trash-alt"></i> Delete</button></td> 
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" class="text-center px-6 py-4 whitespace-nowrap text-sm text-gray-800">No manufacturers found!</td>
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
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#model-modal">
          Close
        </button>
        
      </div>
    </div>
  </div>
</div>





{{-- THIRD MODAL --}}


<div id="category-modal" class="font-VietanamPro hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="category-modal-label">
  <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-4xl lg:w-full m-3 lg:mx-auto min-h-[calc(100%-56px)] flex items-center">
    <div class="w-full flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
      <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="category-modal-label" class="font-bold text-gray-800 dark:text-white">
          Car Category
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#category-modal">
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
        name="categoryname"
        type="text" 
        class="w-1/3 h-11 px-4 rounded-lg border border-slate-200 bg-white text-sm text-slate-800 placeholder:text-slate-400 
          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 
          shadow-sm hover:border-indigo-300"
          placeholder="Enter Category"
        required  
      />
 
    <Button 
      type="submit"
      id="addCarCategory"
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
          
                <table class="min-w-full divide-y divide-gray-200" id="carCategoryTable">
                  <thead class="bg-gray-50">
                    <tr>
                      <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">ID</th>
                      <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Category</th>  
                      <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200">
                    @if(count($categories) > 0)
                    @foreach($categories as $category)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $category->id }}</td>
                             <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $category->name }}</td> 
                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium"> <button id="{{ $category->id }}" type="button" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer delete-category-btn"><i class="fad fa-trash-alt"></i> Delete</button></td> 
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="3" class="text-center px-6 py-4 whitespace-nowrap text-sm text-gray-800">No Categories Found!</td>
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
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#category-modal">
          Close
        </button>
        
      </div>
    </div>
  </div>
</div>

@endsection
@extends('admin.layouts.main')

@section('title', 'Dashboard | Settings')

@section('content')
<div class="p-4 sm:p-6 lg:p-8">  
  <div class="flex flex-col lg:flex-row lg:items-start gap-4 lg:gap-6 font-VietanamPro">

    <!-- ==================== -->
    <!-- Mobile Tab Navigation (Horizontal on mobile/tablet) -->
    <!-- ==================== -->
    <div class="lg:hidden">
      <nav class="flex overflow-x-auto scrollbar-hide bg-white rounded-lg p-2 shadow-sm border border-gray-50" aria-label="Tabs" role="tablist">
        <!-- Booking Settings Tab -->
        <button type="button" 
                class="hs-tab-active:bg-blue-100 hs-tab-active:text-blue-600 hs-tab-active:border-blue-200 flex-shrink-0 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 hover:text-blue-600 hover:bg-blue-50 focus:outline-none border border-transparent rounded-lg px-3 py-2 active transition-all duration-200 min-w-max" 
                id="mobile-tab-item-1" 
                data-hs-tab="#vertical-tab-with-border-1" 
                aria-controls="vertical-tab-with-border-1" 
                role="tab">
          <div class="flex items-center justify-center w-6 h-6 rounded-full bg-blue-100">
            <i class="fa-light fa-calendar-days text-blue-600 text-xs"></i>
          </div>
          <span class="font-medium whitespace-nowrap">Booking</span>
        </button>

        <!-- Payment Settings Tab -->
        <button type="button" 
                class="hs-tab-active:bg-green-100 hs-tab-active:text-green-600 hs-tab-active:border-green-200 flex-shrink-0 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 hover:text-green-600 hover:bg-green-50 focus:outline-none border border-transparent rounded-lg px-3 py-2 transition-all duration-200 min-w-max" 
                id="mobile-tab-item-2" 
                data-hs-tab="#vertical-tab-with-border-2" 
                aria-controls="vertical-tab-with-border-2" 
                role="tab">
          <div class="flex items-center justify-center w-6 h-6 rounded-full bg-green-100">
            <i class="fa-light fa-credit-card text-green-600 text-xs"></i>
          </div>
          <span class="font-medium whitespace-nowrap">Payment</span>
        </button>

        <!-- Sitemap Tab -->
        <button type="button" 
                class="hs-tab-active:bg-rose-100 hs-tab-active:text-rose-600 hs-tab-active:border-rose-200 flex-shrink-0 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 hover:text-rose-600 hover:bg-rose-50 focus:outline-none border border-transparent rounded-lg px-3 py-2 transition-all duration-200 min-w-max" 
                id="mobile-tab-item-3" 
                data-hs-tab="#vertical-tab-with-border-3" 
                aria-controls="vertical-tab-with-border-3" 
                role="tab">
          <div class="flex items-center justify-center w-6 h-6 rounded-full bg-rose-100">
            <i class="fa-light fa-sitemap text-rose-600 text-xs"></i>
          </div>
          <span class="font-medium whitespace-nowrap">Sitemap</span>
        </button>
      </nav>
    </div>

    <!-- ==================== -->
    <!-- Desktop Sidebar Tabs Navigation (Hidden on mobile) -->
    <!-- ==================== -->
    <div class="hidden lg:block lg:w-80 xl:w-96">
      <div style="box-shadow: rgba(149, 157, 165, 0.1) 0px 0px 10px;" class="p-4 sm:p-6 rounded-lg bg-white relative overflow-hidden transition-shadow duration-300">
        
        <!-- Decorative elements -->
        <div class="absolute -top-3 -right-3 w-12 h-12 sm:w-16 sm:h-16 bg-blue-100 rounded-full opacity-20"></div>
        <div class="absolute -bottom-3 -left-3 w-8 h-8 sm:w-12 sm:h-12 bg-purple-100 rounded-full opacity-20"></div>
        
        <!-- Tab navigation -->
        <nav class="flex flex-col space-y-1 relative z-10" aria-label="Tabs" role="tablist" aria-orientation="vertical">
          
          <!-- Booking Settings Tab -->
          <button type="button" 
                  class="hs-tab-active:border-blue-500 hs-tab-active:text-blue-600 dark:hs-tab-active:text-blue-600 pe-4 inline-flex items-center gap-x-3 border-e-2 border-transparent text-sm text-gray-500 hover:text-blue-600 focus:outline-none dark:text-neutral-400 dark:hover:text-blue-500 active group rounded-l-md transition-all duration-200 py-3" 
                  id="vertical-tab-with-border-item-1" 
                  data-hs-tab="#vertical-tab-with-border-1" 
                  aria-controls="vertical-tab-with-border-1" 
                  role="tab">
            <div class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 group-hover:bg-blue-200 transition-colors duration-200">
              <i class="fa-light fa-calendar-days text-blue-600 text-sm"></i>
            </div>
            <span class="font-medium text-gray-700 group-hover:text-blue-600 transition-colors duration-200">
              Booking Settings
            </span>
          </button>

          <!-- Payment Settings Tab -->
          <button type="button" 
                  class="hs-tab-active:border-green-500 hs-tab-active:text-green-600 dark:hs-tab-active:text-green-600 pe-4 inline-flex items-center gap-x-3 border-e-2 border-transparent text-sm text-gray-500 hover:text-green-600 focus:outline-none dark:text-neutral-400 dark:hover:text-green-500 group rounded-l-md transition-all duration-200 py-3" 
                  id="vertical-tab-with-border-item-2" 
                  data-hs-tab="#vertical-tab-with-border-2" 
                  aria-controls="vertical-tab-with-border-2" 
                  role="tab">
            <div class="flex items-center justify-center w-8 h-8 rounded-full bg-green-100 group-hover:bg-green-200 transition-colors duration-200">
              <i class="fa-light fa-credit-card text-green-600 text-sm"></i>
            </div>
            <span class="font-medium text-gray-700 group-hover:text-green-600 transition-colors duration-200">
              Payment Settings
            </span>
          </button>

          <!-- Sitemap Tab -->
          <button type="button" 
                  class="hs-tab-active:border-rose-500 hs-tab-active:text-rose-600 dark:hs-tab-active:text-rose-600 pe-4 inline-flex items-center gap-x-3 border-e-2 border-transparent text-sm text-gray-500 hover:text-rose-600 focus:outline-none dark:text-neutral-400 dark:hover:text-rose-500 group rounded-l-md transition-all duration-200 py-3" 
                  id="vertical-tab-with-border-item-3" 
                  data-hs-tab="#vertical-tab-with-border-3" 
                  aria-controls="vertical-tab-with-border-3" 
                  role="tab">
            <div class="flex items-center justify-center w-8 h-8 rounded-full bg-rose-100 group-hover:bg-rose-200 transition-colors duration-200">
              <i class="fa-light fa-sitemap text-rose-600 text-sm"></i>
            </div>
            <span class="font-medium text-gray-700 group-hover:text-rose-600 transition-colors duration-200">
              Sitemap
            </span>
          </button>
        </nav>
      </div>
    </div>

    <!-- ==================== -->
    <!-- Content Panel Area -->
    <!-- ==================== -->
    <div class="flex-1 lg:min-w-0">
      <div style="box-shadow: rgba(149, 157, 165, 0.1) 0px 0px 10px;" class="bg-white p-4 sm:p-6 rounded-lg">
        
        <!-- ==================== -->
        <!-- Booking Settings Panel -->
        <!-- ==================== -->
        <div id="vertical-tab-with-border-1" role="tabpanel" aria-labelledby="vertical-tab-with-border-item-1">
          <div class="mb-6">
            <h2 class="text-lg sm:text-xl font-semibold text-gray-900">Booking Settings</h2> 
          </div>
          
          <form id="bookingSettings" data-parsley-errors-messages-disabled> 
            <div class="space-y-6">
              <!-- Minimum Booking Gap -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Minimum Booking Gap (Days)
                  <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup>
                </label>
                <input value="{{$settings->bookinggap}}" 
                       name="booking_gap" 
                       type="number" 
                       class="w-full py-3 px-4 text-sm text-black border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" 
                       placeholder="Enter Gap Days" 
                       required>
              </div>

              <!-- Show Discount Price -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Show Discount Price 
                  <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup>
                </label>
                <div class="relative">
                  <select required 
                          name="showdiscount" 
                          class="w-full py-3 px-4 pr-10 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white transition-colors duration-200" 
                          data-hs-select='{
                            "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-sm items-center\">Select Visibility</span>",
                            "toggleTag": "<button type=\"button\" class=\"w-full\"><span data-title></span></button>",
                            "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-10 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500",
                            "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-lg border border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300",
                            "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100",
                            "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                            "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                          }'>
                    <option value=""></option>
                    @foreach(["Yes","No"] as $type)
                      <option @if (ucfirst($settings->showdiscount) == $type) selected @endif value="{{$type}}">{{$type}}</option>
                    @endforeach
                  </select>
                </div>
              </div>

              <!-- Disabled Booking Dates -->
              <div>
                @php
                  $disabledDates = !empty($settings->disabled_dates)
                    ? json_decode($settings->disabled_dates, true)
                    : [];

                  $disabledDatesFormatted = !empty($disabledDates)
                    ? implode(', ', $disabledDates)
                    : '';
                @endphp
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Disabled Booking Dates
                </label>
                <input value="{{ $disabledDatesFormatted }}" 
                       name="disabled_dates" 
                       id="disabled_dates" 
                       type="text" 
                       readonly 
                       class="w-full py-3 px-4 text-sm text-black bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 cursor-pointer transition-colors duration-200" 
                       placeholder="Select Dates">
              </div>

              <!-- Submit Button -->
              <div class="flex justify-end pt-4">
                <button id="save" 
                        class="bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium px-6 py-2.5 rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                  Save Changes
                </button>
              </div>
            </div>
          </form>
        </div>
        <!-- ==================== -->
        <!-- End Booking Settings Panel -->
        <!-- ==================== -->

        <!-- ==================== -->
        <!-- Payment Settings Panel -->
        <!-- ==================== -->
        <div id="vertical-tab-with-border-2" class="hidden" role="tabpanel" aria-labelledby="vertical-tab-with-border-item-2">
          <div class="mb-6">
            <h2 class="text-lg sm:text-xl font-semibold text-gray-900">Payment Settings</h2> 
             
          </div>
          
          <!-- Payment settings content goes here -->
          <div class="bg-white rounded-xl overflow-hidden">
              <!-- Payment Type Selection -->
              <div class="p-4">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <!-- Full Payment Option -->
                      <div class="payment-option relative">
                          <input type="radio" id="full_payment" name="payment_type" value="full" 
                                 class="custom-checkbox absolute top-4 left-4" {{ $payment_settings->payment_type == 'full' ? 'checked' : ''}}>
                          <label for="full_payment" class="block p-6 pl-12 bg-white border-2 border-blue-200 rounded-lg cursor-pointer transition-all hover:border-blue-300 hover:shadow-md">
                              <div class="flex items-center justify-between">
                                  <div>
                                      <h4 class="font-semibold text-gray-900 mb-1">Full Payment</h4>
                                      <p class="text-xs text-gray-600">Complete payment required.</p>
                                  </div>
                                  <i class="fa-regular fa-credit-card text-2xl text-green-500"></i>
                              </div>
                          </label>
                      </div>
                      
                      <!-- Partial Payment Option -->
                      <div class="payment-option relative">
                          <input type="radio" id="partial_payment" name="payment_type" value="partial" 
                                 class="custom-checkbox absolute top-4 left-4" {{ $payment_settings->payment_type == 'partial' ? 'checked' : ''}}
                                 >
                          <label for="partial_payment" class="block p-6 pl-12 bg-white border-2 border-gray-200 rounded-lg cursor-pointer transition-all hover:border-blue-300 hover:shadow-md">
                              <div class="flex items-center justify-between">
                                  <div>
                                      <h4 class="font-semibold text-gray-900 mb-1">Partial Payment</h4>
                                      <p class="text-xs text-gray-600">Advance payment with conditions</p>
                                  </div> 
                                  <i class="fa-regular fa-file-half-dashed text-2xl text-orange-500"></i>
                              </div>
                          </label>
                      </div>
                  </div>
              </div>
              
              

                      
          </div>
        </div>
        <!-- ==================== -->
        <!-- End Payment Settings Panel -->
        <!-- ==================== -->

        <!-- ==================== -->
        <!-- Sitemap Panel -->
        <!-- ==================== -->
        <div id="vertical-tab-with-border-3" class="hidden" role="tabpanel" aria-labelledby="vertical-tab-with-border-item-3">
          <div class="mb-6">
            <h2 class="text-md sm:text-xl font-semibold text-gray-900">Upload Sitemap</h2> 
          </div>
          
          <form id="sitemapUploadForm">
            <div id="sitemap-upload-container" 
                 class="w-full"
                 data-hs-file-upload='{
                   "url": "/",
                   "allowedExtensions": ["xml"],
                   "maxFileSize": 2,
                   "maxFiles": 1,
                   "extensions": {
                     "default": {
                       "class": "shrink-0 size-5"
                     }
                   }
                 }'>
              
              <!-- File Preview Template -->
              <template data-hs-file-upload-preview="">
                <div class="p-4 bg-white border border-gray-300 rounded-xl">
                  <div class="mb-2 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                    <div class="flex items-center gap-x-3">
                      <span class="size-10 flex justify-center items-center border border-gray-200 text-gray-500 rounded-lg" data-hs-file-upload-file-icon="">
                        <img class="rounded-lg hidden" data-dz-thumbnail="">
                      </span>
                      <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-gray-800">
                          <span class="truncate inline-block max-w-[200px] sm:max-w-[300px] align-bottom" data-hs-file-upload-file-name=""></span>.<span data-hs-file-upload-file-ext=""></span>
                        </p>
                        <p class="text-xs text-gray-500" data-hs-file-upload-file-size=""></p>
                      </div>
                    </div>
                    <div class="flex items-center gap-x-2">
                      <button type="button" 
                              class="text-gray-500 hover:text-gray-800 focus:outline-hidden focus:text-gray-800 p-1" 
                              data-hs-file-upload-remove="">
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

                  <div class="flex items-center gap-x-3">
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

              <!-- Drop Zone -->
              <div class="cursor-pointer p-6 sm:p-4 flex justify-center bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl hover:bg-gray-100 transition-colors duration-200" data-hs-file-upload-trigger="">
                <div class="text-center">
                  <span class="inline-flex justify-center items-center size-16">
                    <svg class="shrink-0 w-8 h-8" width="71" height="51" viewBox="0 0 71 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6.55172 8.74547L17.7131 6.88524V40.7377L12.8018 41.7717C9.51306 42.464 6.29705 40.3203 5.67081 37.0184L1.64319 15.7818C1.01599 12.4748 3.23148 9.29884 6.55172 8.74547Z" stroke="currentColor" stroke-width="2" class="stroke-blue-600"></path>
                      <path d="M64.4483 8.74547L53.2869 6.88524V40.7377L58.1982 41.7717C61.4869 42.464 64.703 40.3203 65.3292 37.0184L69.3568 15.7818C69.984 12.4748 67.7685 9.29884 64.4483 8.74547Z" stroke="currentColor" stroke-width="2" class="stroke-blue-600"></path>
                      <g filter="url(#filter4)">
                        <rect x="17.5656" y="1" width="35.8689" height="42.7541" rx="5" stroke="currentColor" stroke-width="2" class="stroke-blue-600" shape-rendering="crispEdges"></rect>
                      </g>
                      <path d="M39.4826 33.0893C40.2331 33.9529 41.5385 34.0028 42.3537 33.2426L42.5099 33.0796L47.7453 26.976L53.4347 33.0981V38.7544C53.4346 41.5156 51.1959 43.7542 48.4347 43.7544H22.5656C19.8043 43.7544 17.5657 41.5157 17.5656 38.7544V35.2934L29.9728 22.145L39.4826 33.0893Z" class="fill-blue-50 stroke-blue-600" fill="currentColor" stroke="currentColor" stroke-width="2"></path>
                      <circle cx="40.0902" cy="14.3443" r="4.16393" class="fill-blue-50 stroke-blue-600" fill="currentColor" stroke="currentColor" stroke-width="2"></circle>
                      <defs>
                        <filter id="filter4" x="13.5656" y="0" width="43.8689" height="50.7541" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                          <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                          <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix>
                          <feOffset dy="3"></feOffset>
                          <feGaussianBlur stdDeviation="1.5"></feGaussianBlur>
                          <feComposite in2="hardAlpha" operator="out"></feComposite>
                          <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.12 0"></feColorMatrix>
                          <feBlend mode="normal" in2="BackgroundImageFix" result="effect4"></feBlend>
                          <feBlend mode="normal" in="SourceGraphic" in2="effect4" result="shape"></feBlend>
                        </filter>
                      </defs>
                    </svg>
                  </span>

                  <div class="mt-0 flex flex-wrap justify-center text-xs sm:text-xs text-gray-600">
                    <span class="pe-1 font-medium text-gray-800">
                      Drop your file here or
                    </span>
                    <span class="bg-white font-semibold text-blue-600 hover:text-blue-700 rounded-lg decoration-2 hover:underline focus-within:outline-hidden focus-within:ring-2 focus-within:ring-blue-600 focus-within:ring-offset-2 px-1">browse</span>
                  </div>

                  <p class="mt-1 text-xs text-gray-400">
                    Pick an XML file (Max 2MB)
                  </p>
                </div>
              </div>

              <div class="mt-4 space-y-2 empty:mt-0" data-hs-file-upload-previews=""></div>
            </div>
            
            <div class="flex justify-end mt-6">
              <button type="submit" 
                      class="bg-emerald-500 hover:bg-emrald-600 text-white font-medium py-2.5 px-6 text-xs rounded-full transition-colors duration-200 focus:outline-none">
                Upload
              </button>
            </div>
          </form>
        </div>
        <!-- ==================== -->
        <!-- End Sitemap Panel -->
        <!-- ==================== -->
      </div>
    </div>
  </div>
</div>

<style>
.scrollbar-hide {
  -ms-overflow-style: none;   
  scrollbar-width: none;   
}
.scrollbar-hide::-webkit-scrollbar {
  display: none;   
}

@media (max-width: 1024px) {
  button[role="tab"] {
    min-height: 44px;  
  }
}

button:focus-visible {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}
</style>

<!-- JavaScript for mobile tab synchronization -->
<script>
document.addEventListener('DOMContentLoaded', function() { 
  const mobileTabButtons = document.querySelectorAll('[id^="mobile-tab-item-"]');
  const desktopTabButtons = document.querySelectorAll('[id^="vertical-tab-with-border-item-"]');
   
  mobileTabButtons.forEach((mobileBtn, index) => {
    mobileBtn.addEventListener('click', () => {
      if (desktopTabButtons[index]) { 
        desktopTabButtons.forEach(btn => btn.classList.remove('active')); 
        desktopTabButtons[index].classList.add('active');
      }
    });
  });
   
  desktopTabButtons.forEach((desktopBtn, index) => {
    desktopBtn.addEventListener('click', () => {
      if (mobileTabButtons[index]) { 
        mobileTabButtons.forEach(btn => btn.classList.remove('active')); 
        mobileTabButtons[index].classList.add('active');
      }
    });
  });
});
</script>

@endsection
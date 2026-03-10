{{-- <div class="lazy-bg bg-cover bg-center w-full max-h-[85vh] flex items-center justify-center" style="background-image: url({{asset('images/landing.webp')}})">
  <div class="min-h-screen w-full flex items-center justify-center p-4 font-VietanamPro -mt-20">
    <div class="w-full max-w-[50rem]">

      <!-- Tab Navigation -->
      <div class="dark:border-neutral-700">
        <nav class="flex flex-wrap" aria-label="Tabs" role="tablist" aria-orientation="horizontal">
          <!-- Self Drive Car Rental - Full width on mobile -->
          <button type="button" class="hs-tab-active:bg-GoridezRed hs-tab-active:border-b-transparent hs-tab-active:bg-GoridezRed dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-4 px-4 sm:px-8 inline-flex items-center justify-center gap-x-2 bg-GoridezRed text-sm font-medium text-center text-white rounded-tr-lg rounded-tl-lg lg:rounded-tr-none lg:rounded-tl-lg   focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none   dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200 active w-full sm:w-auto" id="card-type-tab-item-1" aria-selected="true" data-hs-tab="#card-type-tab-preview" aria-controls="card-type-tab-preview" role="tab">
            Self Drive Car Rental
          </button>
          
          <!-- Car Rental With Driver - Half width on mobile -->
          <a href="{{route('rentwithdriver')}}" class="hs-tab-active:bg-GoridezRed hs-tab-active:border-b-transparent hs-tab-active:bg-GoridezRed dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-4 px-4 sm:px-8 inline-flex items-center justify-center gap-x-2 bg-white text-xs lg:text-sm font-medium text-center border border-gray-200 text-gray-500 hover:text-gray-700 focus:outline-hidden focus:text-gray-700 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200 w-1/2 sm:w-auto" id="card-type-tab-item-2">
           Rent With Driver
          </a>
          
          <!-- Tempo Traveller - Half width on mobile -->
          <a href="{{route('tempotraveller')}}" class="hs-tab-active:bg-GoridezRed hs-tab-active:border-b-transparent hs-tab-active:bg-GoridezRed dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-4 px-4   sm:px-8 inline-flex items-center justify-center gap-x-2 bg-white text-xs lg:text-sm font-medium text-center border border-gray-200 text-gray-500 lg:rounded-tr-lg hover:text-gray-700 focus:outline-hidden focus:text-gray-700 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200 w-1/2 sm:w-auto">
            Tempo Traveller
          </a>
        </nav>
      </div>
      
      <!-- Tab Content -->
      <div>
        <div id="card-type-tab-preview" role="tabpanel" aria-labelledby="card-type-tab-item-1">
          <form id="searchForm" method="POST">
            <div class="bg-white shadow-lg px-2 lg:py-2 pb-3 flex flex-col sm:flex-row items-start sm:items-center justify-between border border-gray-200 rounded-b-lg">
              
              <!-- Form Fields Container -->
              <div class="flex flex-col md:flex-row items-start md:items-center w-full gap-2 md:gap-0">
                
                <!-- Location -->
                <div class="flex-1 w-full md:w-auto px-2 py-1 rounded-full cursor-pointer transition-colors duration-200">
                  <label for="location" class="flex gap-1 text-xs font-medium text-black mb-0.5 ml-2 mt-4 lg:mt-1">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin-icon lucide-map-pin"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg> Where
                  </label>
                  <select required name="location"
                    data-hs-select='{
                      "placeholder": "<span class=\"inline-flex w-44 font-VietanamPro text-sm text-gray-500 items-center\"> Select Location</span>",
                      "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
                      "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 ps-4 pe-9 flex gap-x-2 text-nowrap w-full md:w-64 cursor-pointer bg-transparent border-none rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                      "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                      "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                      "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                      "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                    }'
                    class="hidden"
                  >
                    <option value="">Select Location</option>
                    @foreach ($locationOptions as $option)
                     <option value="{{ $option->id }}">
                     {{ $option->name }}
                     </option>
                    @endforeach
                  </select>
                </div>
        
                <!-- Vertical Divider (hidden on mobile) -->
                <div class="hidden md:block w-px h-8 bg-gray-200 mx-1"></div>
        
                <!-- Pickup DateTime -->
                <div class="calendar-pair flex flex-col md:flex-row items-start md:items-center gap-2 md:gap-0 w-full md:w-auto">
                  <!-- Pickup DateTime -->
                  <div class="flex-1 w-full md:w-auto px-2 py-1 rounded-full cursor-pointer transition-colors duration-200">
                    <label for="pickup" class="flex gap-1 text-xs font-medium text-black mb-0.5 ml-2">
                     <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-arrow-up-icon lucide-calendar-arrow-up"><path d="m14 18 4-4 4 4"/><path d="M16 2v4"/><path d="M18 22v-8"/><path d="M21 11.343V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h9"/><path d="M3 10h18"/><path d="M8 2v4"/></svg>Start Trip
                    </label>
                    <input
                      class="pickup w-full bg-gray-100 px-4 py-3 lg:py-2 rounded-md mt-1 border-0 text-sm text-gray-900 focus:outline-none cursor-pointer lg:bg-transparent"
                      style="outline: none !important; box-shadow: none !important; border-color: transparent !important; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
                      type="text"
                      placeholder="Select date"
                      name="starttrip"
                      readonly
                      required
                    >
                  </div>
          
                  <!-- Vertical Divider (hidden on mobile) -->
                  <div class="hidden md:block w-px h-8 bg-gray-200 mx-1"></div>
          
                  <!-- Dropoff DateTime -->
                  <div class="flex-1 w-full md:w-auto px-2 py-1 rounded-full cursor-pointer transition-colors duration-200">
                    <label for="dropoff" class="flex gap-1 text-xs font-medium text-black mb-0.5 ml-2">
                      <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-arrow-down-icon lucide-calendar-arrow-down"><path d="m14 18 4 4 4-4"/><path d="M16 2v4"/><path d="M18 14v8"/><path d="M21 11.354V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7.343"/><path d="M3 10h18"/><path d="M8 2v4"/></svg>  End Trip
                    </label>
                    <input
                      class="dropoff w-full bg-gray-100 px-4 py-3 lg:py-2 rounded-md mt-1 border-0 text-sm text-gray-900 focus:outline-none cursor-pointer lg:bg-transparent"
                      style="outline: none !important; box-shadow: none !important; border-color: transparent !important; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
                      type="text"
                      placeholder="Select date"
                      name="endtrip"
                      readonly
                      required
                    >
                  </div>
                </div>
              </div>
        
              <!-- Find Car Button -->
              <button
                id="findcar"
                type="submit"
                class="text-white bg-GoridezRed rounded-full p-3 sm:p-4 mt-4 md:mt-0 transition-all duration-300 shadow-md hover:shadow-lg flex items-center justify-center gap-2 transform hover:scale-105 cursor-pointer text-lg w-full md:w-auto"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg>
                <span class="inline font-Funnel md:hidden">Find Car</span>
              </button>
            </div>
          </form> 
        </div>
        
        <!-- Other tabs (hidden by default) -->
       
      </div>
    </div>
  </div>
</div> --}}


<div class="relative w-full h-[85vh] overflow-hidden">
  <!-- Lazy-loaded background image -->
  <img
    src="{{ asset('images/landing.webp') }}"
    alt="Landing"
    loading="lazy"
    class="w-full h-full object-cover object-center"
  />

  <!-- Overlay content -->
  <div class="absolute inset-0 flex items-center justify-center px-4 font-VietanamPro -mt-20">
    <div class="w-full max-w-[50rem]">

        <!-- Typing Text Effect -->
      <div class="text-center mb-8">
        <h1 class="text-2xl md:text-3xl lg:text-3xl font-bold text-white typing-text">
          <span id="typing-text"></span>
          <span class="typing-cursor text-rose-500 text-4xl">_</span>
        </h1> 
      </div>

      <!-- Tab Navigation -->
      <div class="dark:border-neutral-700">
        <nav class="flex flex-wrap" aria-label="Tabs" role="tablist" aria-orientation="horizontal">
          <!-- Self Drive Car Rental -->
          <button type="button"
            class="hs-tab-active:bg-GoridezRed hs-tab-active:border-b-transparent dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-4 px-4 sm:px-8 inline-flex items-center justify-center gap-x-2 bg-GoridezRed text-sm font-medium text-white rounded-tr-lg rounded-tl-lg lg:rounded-tr-none lg:rounded-tl-lg focus:outline-hidden disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200 active w-full sm:w-auto"
            id="card-type-tab-item-1"
            aria-selected="true"
            data-hs-tab="#card-type-tab-preview"
            aria-controls="card-type-tab-preview"
            role="tab">
            Self Drive Car Rental
          </button>

          <!-- Rent With Driver -->
          <a href="{{ route('rentwithdriver') }}"
            class="hs-tab-active:bg-GoridezRed hs-tab-active:border-b-transparent dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-4 px-4 sm:px-8 inline-flex items-center justify-center gap-x-2 bg-white text-xs lg:text-sm font-medium border border-gray-200 text-gray-500 hover:text-gray-700 focus:outline-hidden w-1/2 sm:w-auto dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200">
            Rent With Driver
          </a>

          <!-- Tempo Traveller -->
          <a href="{{ route('tempotraveller') }}"
            class="hs-tab-active:bg-GoridezRed hs-tab-active:border-b-transparent dark:hs-tab-active:bg-neutral-800 dark:hs-tab-active:border-b-gray-800 dark:hs-tab-active:text-white -mb-px py-4 px-4 sm:px-8 inline-flex items-center justify-center gap-x-2 bg-white text-xs lg:text-sm font-medium border border-gray-200 text-gray-500 lg:rounded-tr-lg hover:text-gray-700 focus:outline-hidden w-1/2 sm:w-auto dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 dark:focus:text-neutral-200">
            Tempo Traveller
          </a>
        </nav>
      </div>

      <!-- Tab Content -->
      <div>
        <div id="card-type-tab-preview" role="tabpanel" aria-labelledby="card-type-tab-item-1">
          <form id="searchForm" method="POST">
            <div class="bg-white shadow-lg px-2 lg:py-2 pb-3 flex flex-col sm:flex-row items-start sm:items-center justify-between border border-gray-200 rounded-b-lg">

              <!-- Location -->
              <div class="flex flex-col md:flex-row items-start md:items-center w-full gap-2 md:gap-0">
                <div class="flex-1 w-full md:w-auto px-2 py-1">
                  <label for="location" class="flex gap-1 text-xs font-medium text-black mb-0.5 ml-2 mt-4 lg:mt-1">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin-icon lucide-map-pin"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>  Where
                  </label>
                  <select required name="location" class="hidden" 
                   data-hs-select='{
                      "placeholder": "<span class=\"inline-flex w-44 font-VietanamPro text-sm text-gray-500 items-center\"> Select Location</span>",
                      "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
                      "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 ps-4 pe-9 flex gap-x-2 text-nowrap w-full md:w-64 cursor-pointer bg-transparent border-none rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
                      "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                      "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                      "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                      "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                    }'
                    >
                    <option value="">Select Location</option>
                    @foreach ($locationOptions as $option)
                      <option value="{{ $option->id }}">{{ $option->name }}</option>
                    @endforeach
                  </select>
                </div>

                <!-- Divider -->
                <div class="hidden md:block w-px h-8 bg-gray-200 mx-1"></div>

                <!-- Pickup Date -->
                <div class="calendar-pair flex flex-col md:flex-row items-start md:items-center gap-2 md:gap-0 w-full md:w-auto">
                  <div class="flex-1 w-full md:w-auto px-2 py-1">
                    <label for="pickup" class="flex gap-1 text-xs font-medium text-black mb-0.5 ml-2">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-arrow-up-icon lucide-calendar-arrow-up"><path d="m14 18 4-4 4 4"/><path d="M16 2v4"/><path d="M18 22v-8"/><path d="M21 11.343V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h9"/><path d="M3 10h18"/><path d="M8 2v4"/></svg> Start Trip
                    </label>
                    <input type="text" name="starttrip" placeholder="Select date" readonly required
                      class="pickup w-full bg-gray-100 px-4 py-3 lg:py-2 rounded-md mt-1 border-0 focus:outline-none text-sm text-gray-900 cursor-pointer lg:bg-transparent"
                        style="outline: none !important; box-shadow: none !important; border-color: transparent !important; -webkit-appearance: none; -moz-appearance: none; appearance: none;"/>
                  </div>

                  <!-- Divider -->
                  <div class="hidden md:block w-px h-8 bg-gray-200 mx-1"></div>

                  <!-- Dropoff Date -->
                  <div class="flex-1 w-full md:w-auto px-2 py-1">
                    <label for="dropoff" class="flex gap-1 text-xs font-medium text-black mb-0.5 ml-2">
                                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-arrow-down-icon lucide-calendar-arrow-down"><path d="m14 18 4 4 4-4"/><path d="M16 2v4"/><path d="M18 14v8"/><path d="M21 11.354V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7.343"/><path d="M3 10h18"/><path d="M8 2v4"/></svg>  End Trip
                    </label>
                    <input type="text" name="endtrip" placeholder="Select date" readonly required
                      class="dropoff w-full bg-gray-100 px-4 py-3 lg:py-2 rounded-md mt-1 border-0 focus:outline-none text-sm text-gray-900 cursor-pointer lg:bg-transparent"
                        style="outline: none !important; box-shadow: none !important; border-color: transparent !important; -webkit-appearance: none; -moz-appearance: none; appearance: none;"/>
                  </div>
                </div>
              </div>

              <!-- Submit Button -->
              <button id="findcar" type="submit"
                class="text-white bg-GoridezRed rounded-full p-3 sm:p-4 mt-4 md:mt-0 shadow-md hover:shadow-lg flex items-center justify-center gap-2 transform hover:scale-105 cursor-pointer text-lg w-full md:w-auto transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg>
                
                <span class="inline font-Funnel md:hidden">Find Car</span>
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

 <!-- Search Card -->
 <form class="hidden md:block inPageSearchForm">
  <div class="bg-white z-50 p-2 flex items-center justify-between border border-gray-200 transition-all duration-300" id="findCar">
    <div class="flex items-center w-full">
      <!-- Location -->
      <div class="flex-1 px-3 py-1 rounded-full cursor-pointer transition-colors duration-200">
        <label for="location" class="block text-xs font-medium text-black mb-0.5 ml-2 mt-1">
          <i class="fa-regular fa-location-dot mr-1"></i> Where
        </label>
        <select id="locationSelect" required name="location"
          data-hs-select='{
            "placeholder": "<span class=\"inline-flex w-44 font-VietanamPro text-sm text-gray-500 items-center\"> Select Location</span>",
            "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
            "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 ps-4 pe-9 flex gap-x-2 text-nowrap w-64 cursor-pointer bg-transparent border-none rounded-lg text-start text-sm focus:outline-none focus:ring-0 focus:ring-gray-200 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-neutral-600",
            "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
            "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
            "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
            "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
          }'
          class="hidden"
        >
          <option value="">Select Location</option>
          @foreach ($locationOptions as $option)
          <option value="{{ $option->id }}" {{ $location->name == $option->name ? 'selected' : '' }}>
              {{ $option->name }}
          </option>
          @endforeach
        </select>
      </div>

      <!-- Vertical Divider -->
      <div class="w-px h-8 bg-gray-200 mx-1"></div>

      <!-- Calendar Pair Container -->
      <div class="calendar-pair flex items-center">
        <!-- Pickup DateTime -->
        <div class="flex-1 px-3 py-1 rounded-full cursor-pointer transition-colors duration-200">
          <label for="pickup" class="block text-xs font-medium text-black mb-0.5">
            <i class="fa-regular fa-suitcase-rolling mr-1"></i> Start Trip
          </label>
          <input
            class="pickup w-full pl-0 ml-0 border-0 bg-transparent text-sm text-gray-900 focus:outline-none cursor-pointer"
            style="outline: none !important; box-shadow: none !important; border-color: transparent !important; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
            type="text"
            placeholder="Select date"
            name="starttrip"
            value="{{$starttrip->format('d-m-Y h:i A')}}"
            readonly
            required
          >
        </div>

        <!-- Vertical Divider -->
        <div class="w-px h-8 bg-gray-200 mx-1"></div>

        <!-- Dropoff DateTime -->
        <div class="flex-1 px-3 py-1 rounded-full cursor-pointer transition-colors duration-200">
          <label for="dropoff" class="block text-xs font-medium text-black mb-0.5">
            <i class="fa-regular fa-hourglass-end mr-1"></i> End Trip
          </label>
          <input
            class="dropoff w-full ml-0 pl-0 bg-transparent border-none text-sm text-gray-900 focus:outline-none cursor-pointer"
            style="outline: none !important; box-shadow: none !important; border-color: transparent !important; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
            type="text"
            placeholder="Select date"
            name="endtrip"
            value="{{$endtrip->format('d-m-Y h:i A')}}"
            readonly
            required
          >
        </div>
      </div>
    </div>

    <!-- Enhanced Find Car Button -->
    <button
      type="submit" 
      class="findcar text-white z-50 rounded-lg bg-[#1f1f1f] px-8 py-4 transition-all duration-300 shadow-md hover:shadow-lg flex items-center gap-2 transform hover:scale-105 cursor-pointer text-sm"
    >
      Search <i class="fa-solid fa-arrow-right-long ml-1"></i>
    </button>
  </div>
</form>
 



  <!-- Mobile: Combined Location + Date card -->
<div class="w-full py-4 md:hidden">

  <div 
    class="flex md:hidden items-center justify-between gap-4 px-10 py-3.5 w-full  rounded-full border-0 cursor-pointer transition-all"
    style="    box-shadow: 0 6px 20px 0 rgba(0, 0, 0, 0.1);"
    data-hs-overlay="#findCar-modal"
    aria-haspopup="dialog"
  >
    <div class="flex flex-col">
      <span class="text-xs text-gray-500">Location</span>
      <span class="text-sm text-gray-900 font-medium showLocationInShort">
        @foreach ($locationOptions as $option)
          @if($location->name == $option->name)
            {{ $option->name }}
          @endif
        @endforeach
      </span>
    </div>

    <span class="text-gray-300">|</span>

    <div class="flex flex-col">
      <span class="text-xs text-gray-500">Dates</span>
      <span class="text-xs text-gray-900 font-medium">
      <span class="showStartTripInShort">   {{ $starttrip->format('M d') }} </span> - <span class="showEndTripInShort">{{ $endtrip->format('M d') }} </span>
      </span>
    </div>
  </div> 
  <div class="hidden md:flex flex-row gap-2 w-full"> 
    <div 
      class="flex-1 p-4 border rounded-lg hover:border-gray-400 cursor-pointer transition-colors"
      data-hs-overlay="#findCar-modal"
      aria-haspopup="dialog"
    >
      <div class="text-xs font-medium text-gray-500">Location</div>
      <div class="text-xs text-gray-900 showLocationInShort">
        @foreach ($locationOptions as $option)
          @if($location->name == $option->name)
            {{ $option->name }}
          @endif
        @endforeach
      </div>
    </div> 
    <div 
      class="flex-1 p-4 border rounded-lg hover:border-gray-400 cursor-pointer transition-colors"
      data-hs-overlay="#findCar-modal"
      aria-haspopup="dialog"
    >
      <div class="text-xs font-medium text-gray-500">Dates</div>
      <div class="text-lg text-gray-900">
    <span class="showStartTripInShort">   {{ $starttrip->format('M d') }} </span> - <span class="showEndTripInShort">{{ $endtrip->format('M d') }} </span>
      </div>
    </div> 
  </div>
</div>


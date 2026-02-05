 {{-- FILTER SIDEBAR START --}}

     <!-- Fixed sidebar -->
     <div id="filter-sidebar" class="w-72 font-VietanamPro   hidden   sticky h-screen top-[4.9rem] bottom-0 left-0  bg-white border-r border-gray-200 transition-all duration-300">
      <div class="p-4 !overflow-y-scroll h-[92vh]  [&::-webkit-scrollbar]:w-1
  [&::-webkit-scrollbar-track]:rounded-full
  [&::-webkit-scrollbar-track]:bg-none
  [&::-webkit-scrollbar-thumb]:rounded-full
  [&::-webkit-scrollbar-thumb]:bg-gray-300">
        <div class="flex justify-between items-center mb-6">
        <h3 class="text-md font-semibold  ">Filter </h3>
        <span class="inline-flex items-center gap-x-1.5 py-1.5 ps-3 pe-2 rounded-full text-xs font-medium bg-gray-100 text-gray-800  cursor-pointer font-VietanamPro">
          Reset
          <button type="button" class="shrink-0 size-4 inline-flex items-center justify-center rounded-full   bg-gray-200   "> 
            <i class="fa-regular fa-xmark"></i>
          </button>
        </span>
      </div>
        <hr class="border-dashed border-gray-300">
        
        <!-- Filter sections -->
        <div class="space-y-4 overflow-y-scroll">
          <!-- Price Range -->
          
          
          <label class="sr-only">Example range</label>
          <div class="relative">
            <div id="hs-range-with-charts-bar-chart-background"></div>
            <div class="absolute top-0 start-0 w-full h-full overflow-hidden">
              <div id="hs-range-with-charts-bar-chart-foreground"></div>
            </div>
          </div>
          <div id="hs-range-with-charts" class="mt-4 --prevent-on-load-init" data-hs-range-slider='{
            "start": [250, 750],
            "range": {
              "min": 0,
              "max": 1000
            },
            "connect": true,
            "formatter": "integer",
            "cssClasses": {
              "target": "relative h-2 rounded-full bg-gray-100",
              "base": "w-full h-full relative z-1",
              "origin": "absolute top-0 end-0 w-full h-full origin-[0_0] rounded-full",
              "handle": "absolute top-1/2 end-0 z-2 w-[1.125rem] h-[1.125rem] bg-white border-4 border-blue-600 rounded-full cursor-pointer translate-x-2/4 -translate-y-2/4",
              "connects": "relative z-0 w-full h-full rounded-full overflow-hidden",
              "connect": "absolute top-0 end-0 z-1 w-full h-full bg-blue-600 origin-[0_0]",
              "touchArea": "absolute -top-1 -bottom-1 -start-1 -end-1"
            }
          }'></div>
          
          <div class="mt-5">
            
            <div class="flex flex-row space-x-4">
              <div class="basis-1/2">
                <input id="hs-pass-charts-values-to-inputs-min-target" class="py-2 border-none px-4 block w-full bg-[#f5f7fb] text-[#47536c] rounded-lg text-xs  disabled:opacity-50 disabled:pointer-events-none" type="number" value="250">
              </div>
              <div class="basis-1/2">
                <input id="hs-pass-charts-values-to-inputs-max-target" class="py-2 px-4 block border-none w-full bg-[#f5f7fb] text-[#47536c] rounded-lg text-xs  disabled:opacity-50 disabled:pointer-events-none" type="number" value="750">
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between   border-b border-dashed border-gray-300 pt-3  pb-5">
            <label for="hs-xs-switch" class="text-sm  ms-3  font-Rubik">Available Now Only</label>

            <input type="checkbox" id="hs-xs-switch" class="relative w-[35px] h-[21px] bg-gray-100 border-transparent text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-0 disabled:opacity-50 disabled:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600   dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-600
          
            before:inline-block before:size-4 before:bg-white checked:before:bg-blue-white before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 dark:before:bg-neutral-400 dark:checked:before:bg-blue-200">
            
          </div>

          <div class="hs-accordion active border-b border-dashed border-gray-300 pt-1 pb-3" id="fuel-accordion-1">
            <!-- Accordion button -->
            <button type="button"
                    class="hs-accordion-toggle group w-full flex items-center justify-between font-medium mb-2 text-sm"
                    aria-controls="fuel-collapse-1"
                    data-hs-accordion-always-open
            >
              <h4 class="font-Rubik text-gray-800">
                <i class="fa-regular fa-gas-pump mr-1"></i> Fuel Type
              </h4>
              <span class="hs-accordion-active:rotate-180 transition-transform duration-200">
                <i class="fa-light fa-angle-down fa-lg"></i>
              </span>
            </button>
          
            <!-- Accordion content -->
            <div id="fuel-collapse-1"
                 class="hs-accordion-content   w-full overflow-hidden transition-[height] duration-300"
                 aria-labelledby="fuel-accordion-1"
            >
              <div class="grid grid-cols-2 gap-4 py-3 px-2">
                <label class="flex items-center">
                  <input type="checkbox"
                         class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                  <span class="ml-2 text-sm text-gray-600">Petrol</span>
                </label>
                <label class="flex items-center">
                  <input type="checkbox"
                         class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                  <span class="ml-2 text-sm text-gray-600">Diesel</span>
                </label>
              </div>
            </div>
          </div>
  
  <!-- Categories Accordion -->
  <div class="hs-accordion active border-b border-dashed border-gray-300 pt-1 pb-2" id="categories-accordion">
    <button type="button"
            class="hs-accordion-toggle group w-full flex items-center justify-between font-medium mb-2 text-sm"
            aria-controls="categories-content">
      <h4 class="font-Rubik text-gray-800">
        <i class="fa-regular fa-code-branch mr-1"></i> Categories
      </h4>
      <span class="hs-accordion-active:rotate-180 transition-transform duration-200">
        <i class="fa-light fa-angle-down fa-lg"></i>
      </span>
    </button>

    <div id="categories-content"
         class="hs-accordion-content   w-full overflow-hidden transition-[height] duration-300">
      <div class="space-y-4 py-3 px-2">
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Hatchback</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Compact SUV</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">MPV</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Sedan</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">SUV</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Automatic</span>
        </label>
        <label class="flex items-center col-span-2">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Compact Sedan</span>
        </label>
      </div>
    </div>
  </div>

  <!-- Seating Capacity Accordion -->
  <div class="hs-accordion active border-b border-dashed border-gray-300 pt-1 pb-2" id="seating-accordion">
    <button type="button"
            class="hs-accordion-toggle group w-full flex items-center justify-between font-medium mb-2 text-sm"
            aria-controls="seating-content">
      <h4 class="font-Rubik text-gray-800">
        <i class="fa-regular fa-loveseat mr-1"></i> Seating Capacity
      </h4>
      <span class="hs-accordion-active:rotate-180 transition-transform duration-200">
        <i class="fa-light fa-angle-down fa-lg"></i>
      </span>
    </button>

    <div id="seating-content"
         class="hs-accordion-content   w-full overflow-hidden transition-[height] duration-300">
      <div class="grid grid-cols-2 gap-4 py-3 px-2">
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">5 Seater</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">7 Seater</span>
        </label>
      </div>
    </div>
  </div>

  <!-- Transmission Accordion -->
  <div class="hs-accordion active border-b border-dashed border-gray-300 pt-1 pb-2" id="transmission-accordion">
    <button type="button"
            class="hs-accordion-toggle group w-full flex items-center justify-between font-medium mb-2 text-sm"
            aria-controls="transmission-content">
      <h4 class="font-Rubik text-gray-800">
        <i class="fa-regular fa-engine mr-1"></i> Transmission
      </h4>
      <span class="hs-accordion-active:rotate-180 transition-transform duration-200">
        <i class="fa-light fa-angle-down fa-lg"></i>
      </span>
    </button>

    <div id="transmission-content"
         class="hs-accordion-content   w-full overflow-hidden transition-[height] duration-300">
      <div class="grid grid-cols-2 gap-4 py-3 px-2">
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Manual</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Automatic</span>
        </label>
      </div>
    </div>
  </div>

  <!-- Manufacturer Accordion -->
  <div class="hs-accordion active pt-1 pb-2 mb-14" id="manufacturer-accordion">
    <button type="button"
            class="hs-accordion-toggle group w-full flex items-center justify-between font-medium mb-2 text-sm"
            aria-controls="manufacturer-content">
      <h4 class="font-Rubik text-gray-800">
        <i class="fa-regular fa-industry-windows mr-1"></i> Manufacturer
      </h4>
      <span class="hs-accordion-active:rotate-180 transition-transform duration-200">
        <i class="fa-light fa-angle-down fa-lg"></i>
      </span>
    </button>

    <div id="manufacturer-content"
         class="hs-accordion-content   w-full overflow-hidden transition-[height] duration-300">
      <div class="grid grid-cols-2 gap-4 py-3 px-2">
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Maruti</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Hyundai</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">KIA</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Toyota</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Mahindra</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Honda</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Audi</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Skoda</span>
        </label>
        <label class="flex items-center">
          <input type="checkbox" 
                 class="rounded shrink-0 mt-0.5 border-gray-200 text-blue-600 focus:ring-blue-500">
          <span class="ml-2 text-sm text-gray-700">Tata</span>
        </label>
      </div>
    </div>
  </div>
 



        </div>
      </div>
    </div>


    {{-- FILTER SIDEBAR END --}}
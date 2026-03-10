<section class=" py-10 md:py-20 relative overflow-hidden">
    <style>
  body { font-family: 'DM Sans', sans-serif; }

  /* Dashed divider line */
  .tear-divider {
    position: absolute;
    left: 160px;
    top: 0; bottom: 0;
    width: 0;
    border-left: 2px dashed #e5e0d8;
    z-index: 2;
  }
  .notch-top {
    position: absolute;
    left: 160px;
    top: -1px;
    transform: translateX(-50%);
    width: 28px;
    height: 14px;
    background: #f3f0eb;
    border-radius: 0 0 100px 100px;
    z-index: 3;
  }

  .notch-bottom {
    position: absolute;
    left: 160px;
    bottom: -1px;
    transform: translateX(-50%);
    width: 28px;
    height: 14px;
    background: #f3f0eb;
    border-radius: 100px 100px 0 0;
    z-index: 3;
  }
 .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }
     
    @media (min-width: 400px) {
        .xs\:flex-row {
            flex-direction: row;
        }
        .xs\:items-center {
            align-items: center;
        }
        .xs\:w-auto {
            width: auto;
        }
    }
     
    @media (max-width: 640px) {
        .tear-divider,
        .notch-top,
        .notch-bottom {
            display: none !important;
        }
         
       
    }
     
    @media (min-width: 641px) {
        .tear-divider {
            position: absolute;
            left: 160px;
            top: 0;
            bottom: 0;
            width: 0;
            border-left: 2px dashed #e5e0d8;
            z-index: 2;
        }
        
        .notch-top {
            position: absolute;
            left: 160px;
            top: -1px;
            transform: translateX(-50%);
            width: 28px;
            height: 14px;
            background: #f3f0eb;
            border-radius: 0 0 100px 100px;
            z-index: 3;
        }

        .notch-bottom {
            position: absolute;
            left: 160px;
            bottom: -1px;
            transform: translateX(-50%);
            width: 28px;
            height: 14px;
            background: #f3f0eb;
            border-radius: 100px 100px 0 0;
            z-index: 3;
        }
    }
</style>
    {{-- Background Image --}}
    <div class="absolute top-0 left-0 w-full h-full opacity-25">
        <img src="{{ asset('images/tunnel.webp') }}" class="h-full w-full object-contain lg:object-cover">
    </div>

    <div class="  mx-auto px-10 relative">
        {{-- Section Title --}}
        <div class="text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4 font-Poppins w-auto heading_title">
                Trending <span class="text-GoridezRed relative offers-text">Offers</span>
            </h2>
        </div>

         <button class="owl-prev-coupon absolute top-[58%] left-4 shadow-lg flex items-center justify-center w-10 h-10 rounded-full bg-white border border-gray-200 hover:bg-gray-50 z-50">
             <svg xmlns="http://www.w3.org/2000/svg" class="-rotate-90 size-4 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-chevron-up-icon lucide-circle-chevron-up"><circle cx="12" cy="12" r="10"/><path d="m8 14 4-4 4 4"/></svg>
             </button>
             <button class="owl-next-coupon absolute top-[58%] right-4 shadow-lg  flex items-center justify-center w-10 h-10 rounded-full bg-white border border-gray-200 hover:bg-gray-50 z-50">
             <svg xmlns="http://www.w3.org/2000/svg" class="rotate-90 size-4 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-chevron-up-icon lucide-circle-chevron-up"><circle cx="12" cy="12" r="10"/><path d="m8 14 4-4 4 4"/></svg>
            </button>


        <div class="owl-trending-offers owl-theme font-VietanamPro">
            @forelse ($coupondata as $index => $data)
                @php 
                    preg_match('/(\d+)%/', $data->description, $matches);
                    $percentage = $matches[1] ?? '20';
                @endphp

               <div class="relative flex flex-col sm:flex-row max-w-[480px] w-full bg-white rounded-2xl overflow-hidden shadow-[0_7px_29px_0_rgba(100,100,111,0.2)] mx-auto">

    <!-- Tear edge elements - hidden on mobile -->
    <div class="tear-divider hidden sm:block"></div>
    <div class="notch-top hidden sm:block"></div>
    <div class="notch-bottom hidden sm:block"></div>

    <!-- LEFT: Image - full width on mobile, fixed width on desktop -->
    <div class="w-full sm:w-[160px] p-3">
        <img src="{{asset('images/coupon-img'.($index + 1).'.jpg')}}" alt="Welcome coupon" class="w-full rounded-xl  h-40 sm:h-44 object-cover block">
    </div>

    <!-- RIGHT: Redesigned content -->
    <div class="flex-1 flex flex-col gap-0 px-4 sm:px-5 py-4 sm:py-[22px] bg-white font-dm">

        <!-- Tag -->
        <div class="inline-flex items-center gap-[5px] bg-orange-50 text-orange-600 text-[9px] sm:text-[10px] font-semibold tracking-widest uppercase px-[8px] sm:px-[10px] py-1 rounded-full w-fit mb-2 sm:mb-[10px]">
            <span class="w-[5px] h-[5px] bg-amber-400 rounded-full animate-pulse2"></span>
            New Offer! FLAT {{ $percentage }}% Off
        </div>

        <!-- Discount -->
        <div class="font-playfair text-2xl sm:text-3xl font-black text-[#1a1714] leading-none tracking-tight mb-[2px]">
            <span class="text-rose-600">{{ $percentage }}<sup class="text-sm sm:text-md font-bold">%</sup></span>
            <span class="text-base sm:text-[18px] font-medium text-[#9e9790] align-baseline tracking-normal ml-1">off</span>
        </div>
        <div class="text-[10px] sm:text-[11px] font-medium text-[#9e9790] tracking-[0.04em] mb-3 sm:mb-4 line-clamp-2 sm:line-clamp-none">
            {{ $data->description }}
        </div>

        <!-- Code box -->
        <div class="p-1 rounded-xl mb-0 shadow-[0_4px_12px_rgba(26,23,20,0.2)] bg-gradient-to-r from-[#1a1714] to-[#2d2825]">
            <div class="rounded-[10px] px-2 sm:px-3 py-1   flex flex-col xs:flex-row items-start xs:items-center justify-between gap-2 bg-gradient-to-r from-[#1e1b18] to-[#2a2420]">
                <div class="flex flex-col gap-[1px]">
                    <span class="text-[8px] sm:text-[9px] font-medium text-[#6b6460] tracking-[0.08em] uppercase">Promo Code</span>
                    <span class="text-sm   font-bold text-[#f5f0ea] tracking-[0.12em]">{{ $data->name }}</span>
                </div>
                <button
                    data-clipboard-text="{{ $data->name }}" title="Copy Code"
                    class="copy-btn flex items-center gap-[5px] text-white text-[9px] sm:text-[10px] font-bold tracking-[0.06em] uppercase px-3 sm:px-3 py-[6px] sm:py-[7px] rounded-lg flex-shrink-0 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 bg-gradient-to-r from-amber-500 to-orange-500 shadow-[0_2px_8px_rgba(245,158,11,0.4)] w-full xs:w-auto justify-center"
                >
                   <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-files-icon lucide-files"><path d="M15 2h-4a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V8"/><path d="M16.706 2.706A2.4 2.4 0 0 0 15 2v5a1 1 0 0 0 1 1h5a2.4 2.4 0 0 0-.706-1.706z"/><path d="M5 7a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h8a2 2 0 0 0 1.732-1"/></svg>
                    
                </button>
            </div>
        </div>

    </div>
</div>
            @empty
              
  
            @endforelse
        </div>
    </div>
</section>
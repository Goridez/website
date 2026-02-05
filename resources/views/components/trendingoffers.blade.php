<section class="py-10 md:py-20 relative overflow-hidden">
    {{-- Background Image --}}
    <div class="absolute top-0 left-0 w-full h-full opacity-25">
        <img src="{{ asset('images/tunnel.webp') }}" class="h-full w-full object-contain lg:object-cover">
    </div>

    <div class="container mx-auto px-4 relative">
        {{-- Section Title --}}
        <div class="text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4 font-Poppins w-auto heading_title">
                Trending <span class="text-GoridezRed relative offers-text">Offers</span>
            </h2>
        </div>

        <div class="owl-trending-offers owl-theme font-VietanamPro">
            @php
                $gradients = [
                    [
                        'container' => 'bg-gradient-to-r from-indigo-500 to-violet-500',
                        'button' => 'bg-violet-600',
                        'code' => 'bg-violet-400',
                    ],
                    [
                        'container' => 'bg-gradient-to-r from-rose-500 to-red-500',
                        'button' => 'bg-red-600',
                        'code' => 'bg-red-400',
                    ],
                    [
                        'container' => 'bg-gradient-to-r from-yellow-400 to-amber-400',
                        'button' => 'bg-orange-400',
                        'code' => 'bg-amber-300',
                    ],
                ];
            @endphp

            @forelse ($coupondata as $index => $data)
                @php
                    // Highlight percentage in description
                    preg_match('/\d+%/', $data->description, $matches);
                    $percentage = $matches[0] ?? null;
                    $highlightedDescription = $percentage
                        ? str_replace($percentage, '<span class="text-yellow-400 font-bold">'.$percentage.'</span>', $data->description)
                        : $data->description;

                    // Rotate gradient
                    $style = $gradients[$index % 3];
                @endphp

                {{-- Coupon Card --}}
                <div class="item">
                    <div class="coupon_cutout container {{ $style['container'] }} text-white p-8 rounded-lg shadow-lg max-w-md mx-auto font-VietanamPro">
                        <div class="text-2xl md:text-3xl font-bold mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/>
                                <path d="m15 9-6 6"/><path d="M9 9h.01"/><path d="M15 15h.01"/>
                            </svg>
                            Special Offer!
                        </div>
                        <div class="text-md md:text-lg mb-4">{!! $highlightedDescription !!}</div>
                        <div class="text-base mb-4">Use coupon code:</div>
                        <div class="{{ $style['code'] }} text-white rounded-lg px-4 py-2 flex items-center justify-between">
                            <span class="text-md md:text-lg font-semibold coupon-code">{{ $data->name }}</span>
                            <button class="{{ $style['button'] }} text-white py-2.5 px-3 rounded copy-btn"
                                data-clipboard-text="{{ $data->name }}" title="Copy Code">
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-files-icon lucide-files"><path d="M20 7h-3a2 2 0 0 1-2-2V2"/><path d="M9 18a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h7l4 4v10a2 2 0 0 1-2 2Z"/><path d="M3 7.6v12.8A1.6 1.6 0 0 0 4.6 22h9.8"/></svg>
                            </button>
                        </div>
                        <div class="text-sm mt-4">
                            <p class="flex gap-2 items-center">
                               <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-range-icon lucide-calendar-range"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4"/><path d="M3 10h18"/><path d="M8 2v4"/><path d="M17 14h-6"/><path d="M13 18H7"/><path d="M7 14h.01"/><path d="M17 18h.01"/></svg>
                                Valid Till {{ \Carbon\Carbon::parse($data->expire)->format('d M, Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                {{-- Fallback "Coming Soon" Cards (3 variations) --}}
                @foreach ($gradients as $i => $style)
                    <div class="item">
                        <div class="coupon_cutout container {{ $style['container'] }} text-white p-8 rounded-lg shadow-lg max-w-md mx-auto font-VietanamPro">
                            <div class="text-2xl md:text-3xl font-bold mb-4">
                                <i class="fa-duotone fa-badge-percent"></i> Special Offer!
                            </div>
                            <div class="text-md md:text-lg mb-4">
                                New <span class="text-yellow-400 font-bold">Offer</span> Is On The Way!
                            </div>
                            <div class="text-base mb-4">Use coupon code:</div>
                            <div class="{{ $style['code'] }} text-white rounded-lg px-4 py-2 flex items-center justify-between">
                                <span class="text-md md:text-lg font-semibold">Coming Soon!</span>
                                <button class="{{ $style['button'] }} text-white px-3 py-1 rounded">
                                   <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-files-icon lucide-files"><path d="M20 7h-3a2 2 0 0 1-2-2V2"/><path d="M9 18a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h7l4 4v10a2 2 0 0 1-2 2Z"/><path d="M3 7.6v12.8A1.6 1.6 0 0 0 4.6 22h9.8"/></svg>
                                </button>
                            </div>
                            <div class="text-sm mt-4">
                                <p><i class="fa-light fa-calendar-days"></i> New Offer Will <span class="font-semibold">Drop</span> Soon!</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

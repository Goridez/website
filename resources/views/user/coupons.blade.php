@extends('user.layouts.main') 
@section('bodyID', 'userCoupon')
@section('content')
@include('user.partials.sidebar') 
@section('customcss')
 <style>
  .sc__container canvas,.sc__container>img{top:0;height:100%;object-fit:cover;left:0}@-webkit-keyframes rotate-scale-up{0%{-webkit-transform:scale(1) rotateZ(0);transform:scale(1) rotateZ(0)}50%{-webkit-transform:scale(2) rotateZ(180deg);transform:scale(2) rotateZ(180deg)}100%{-webkit-transform:scale(1) rotateZ(360deg);transform:scale(1) rotateZ(360deg)}}@keyframes rotate-scale-up{0%{-webkit-transform:scale(1) rotateZ(0);transform:scale(1) rotateZ(0)}50%{-webkit-transform:scale(2) rotateZ(180deg);transform:scale(2) rotateZ(180deg)}100%{-webkit-transform:scale(1) rotateZ(360deg);transform:scale(1) rotateZ(360deg)}}.sc__inner{position:relative;top:0;left:0;width:100%;height:100%}.sc__wrapper{display:block;width:100%;max-height:100%;margin:0 auto}.sc__container{position:relative;height:auto;width:auto}.sc__container>img{position:relative;width:100%;border-radius:24px}.sc__container canvas{position:absolute;width:100%;border-radius:16px}.sc__infos{text-align:center;height:40px;line-height:40px;margin-top:5px;font-weight:700;font-size:18px}.coupon-card{position:relative;overflow:hidden;border-radius:16px;transition:.3s}.coupon-card .shine,.scratch-area,.scratch-overlay{position:absolute;top:0;height:100%}.coupon-card:hover{transform:translateY(-5px);box-shadow:0 10px 20px rgba(0,0,0,.1)}.scratch-overlay{left:0;width:100%;background:#4286f5;display:flex;align-items:center;justify-content:center;cursor:pointer;z-index:10}.scratch-area{left:0;width:100%;z-index:15}.scratch-text{color:#fff;font-weight:600;text-align:center;line-height:1.4}.copy-coupon{z-index:40!important}.coupon-card .shine{z-index:0!important;left:-100%;width:50%;background:linear-gradient(to right,rgba(255,255,255,0) 0,rgba(255,255,255,.3) 50%,rgba(255,255,255,0) 100%);transform:skewX(-25deg);animation:2s infinite shine}@keyframes shine{0%{left:-100%}100%{left:200%}}
</style>

@endsection
<div class="container mx-auto px-0 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-xl md:text-2xl font-bold text-gray-800 font-Funnel"><i class="fa-solid fa-badge-percent" style="color: #B197FC;"></i> Exclusive Offers</h1>
        <div class="text-xs text-gray-600 font-VietanamPro bg-white px-4 py-2 rounded-full shadow-sm">
            <span id="available-count">0</span> Coupons
        </div>
    </div>
    
    <!-- Instruction Card -->
    <div class="bg-blue-50 border border-blue-200 border-dashed rounded-xl p-4 mb-8">
        <div class="flex items-start">
            <div class="flex-shrink-0 mt-1">
                <svg class="w-5 h-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-3 font-VietanamPro">
                <h3 class="text-sm font-medium text-blue-800">How to use</h3>
                <div class="mt-2 text-xs text-blue-700">
                    <p>Scratch the card and reveal the code.Then tap to copy the code and apply in the checkout.</p>
                </div>
            </div>
        </div>
    </div>
 
    
   
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Regular coupon that needs to be scratched -->
    @if(!empty($coupons)) 
    @foreach ($coupons as $coupon)
    <div class="sc__wrapper" 
     data-couponid="{{ $coupon->id }}"
     data-coupon="{{ $coupon->name }}"
     data-discount="{{ $coupon->discount_percentage }}%"
     data-description="{{ $coupon->description }}"
     data-date="{{ \Carbon\Carbon::parse($coupon->expire)->format('M Y') }}"
     {{ $coupon->revealed == "yes" ? "data-revealed='true'" : '' }}  
     >
        <div class="sc__container"> </div> 
    </div>
    @endforeach 
    @endif
    
    {{-- <!-- Already revealed coupon -->
    <div class="sc__wrapper" data-coupon="SAVE100" data-discount="₹100 OFF" data-description="On Orders Above ₹499" data-date="May 30" data-revealed="true">
        <div class="sc__container"></div>
        <div class="sc__infos"></div>
    </div>--}}

   
    {{-- <div class="sc__wrapper" data-coupon="SUMMER25" data-discount="25% OFF" data-description="Summer Special Discount" data-date="June 15" data-revealed="true">
        <div class="sc__container"></div>
        <div class="sc__infos"></div>
    </div>    --}}


</div> 
</div> 
@endsection
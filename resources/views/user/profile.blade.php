@php
$user = Sentinel::check(); 
@endphp 
@extends('user.layouts.main') 
@section('bodyID', 'userDashboard')
@section('content')
@include('user.partials.sidebar')
<div class="flex-1">
  <div class="container mx-auto">
<!-- Card Section -->
<div class="max-w-3xl px-0 py-10 sm:px-6 lg:px-8 lg:py-8 mx-auto">
    <form id="profileForm" autocomplete="off" data-parsley-errors-messages-disabled > 
      <!-- Card -->
      <div class="bg-white rounded-xl shadow-xs">
        <div class="relative h-40 rounded-t-xl bg-[url('https://preline.co/assets/svg/examples/abstract-bg-1.svg')] bg-no-repeat bg-cover bg-center">
           
        </div>
  
        <div class="pt-0 p-4 sm:pt-0 sm:p-7">
          <!-- Grid -->
          <div class="space-y-4 sm:space-y-6">
            <div>
              <label class="sr-only">
                Product photo
              </label>
  
              <div class="flex flex-col sm:flex-row sm:items-center sm:gap-x-5">
                

                @if($user->image)
          
          @if(Str::startsWith($user->image, ['http://', 'https://']))
          
         
          <img class="-mt-8 relative z-10 inline-block size-24 mx-auto sm:mx-0 rounded-full ring-4 ring-white avatar" src="{{ $user->image }}" alt="Avatar">
          
          @else
           
          <img class="-mt-8 relative z-10 inline-block size-24 mx-auto sm:mx-0 rounded-full ring-4 ring-white avatar" src="{{ Storage::url($user->image) }}" alt="Avatar">
          
          @endif
          
          @endif
  
                <div class="mt-4 sm:mt-auto sm:mb-1.5 flex justify-center sm:justify-start gap-2">
                    <input type="file" id="image_upload" name="image" style="display: none;" accept="image/*">
                  <button type="button" class="upload-image-btn  py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none">
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>

                    
                    Upload Image
                  </button> 
                </div>
              </div>
            </div>
            {{--  --}}
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                  <label class="text-gray-800 text-sm block mb-2 font-bold">First Name</label>
                  <div class="relative flex items-center">
                  <input value="{{ $user->first_name }}"  name="firstname" type="text" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="First name" />
                  <i class="fa-light fa-user w-[18px] h-[18px] absolute right-3"></i>
                </div>
                </div>
                <div>
                  <label  class="text-gray-800 text-sm block mb-2 font-bold">Last Name</label>
                  <div class="relative flex items-center">
                  <input value="{{ $user->last_name }}" name="lastname"  type="text" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Last name" />
                  <i class="fa-light fa-user fa-pen-nib w-[18px] h-[18px] absolute right-3"></i>
                </div>
              </div>
              </div>
        
              <!-- Email Field -->
              <div class="mb-6">
                <label class="text-gray-800 text-sm block mb-2 font-bold">Email</label>
                <div class="relative flex items-center">
                  <input  value="{{ $user->email }}"  name="email" type="email" required class=" rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 bg-gray-100 focus:border-gray-300 focus:ring-0 focus:outline-none  pl-4 pr-9 py-3" placeholder="Enter email" />
                  <i class="fa-light fa-envelope-dot w-[18px] h-[18px] absolute right-3"></i>
                </div>
              </div>
        
              <!-- Phone Number with Country Code -->
              <div class="mb-6">
                <label  class="text-gray-800 text-sm block mb-2 font-bold">Phone Number</label>
                 
                    
                    <!-- Phone Input -->
                    <div class="relative flex items-center w-full">
                    <input required  @if(!$user->phone == NULL) value="{{ $user->phone}}" readonly  @endif name="phone" type="text" class="py-3 pl-4 pr-9 pe-11 block w-full border-gray-300 border   rounded-xl text-sm   @if(!$user->phone == NULL) bg-gray-100  @endif  focus:border-gray-300 focus:ring-0 disabled:opacity-50 disabled:pointer-events-none  "  placeholder="Phone number"  >
                    <i class="fa-light fa-phone-rotary w-[18px] h-[18px] absolute right-3"></i> 
                   
                </div>
              </div>
        





           {{--  --}}
          </div>
          <!-- End Grid -->
  
          <div class="mt-5   border-t border-gray-200 border-dashed flex justify-end gap-x-2">
            <button id="save"  class="mt-5 py-2.5 px-6 inline-flex items-center gap-x-2 text-xs font-VietanamPro font-medium rounded-3xl border border-transparent bg-emerald-500 text-white hover:bg-emerald-600 focus:outline-hidden focus:bg-emerald-600 disabled:opacity-50 disabled:pointer-events-none">
              Update Profile
            </button>
          </div>
        </div>
      </div>
      <!-- End Card -->
    </form>
  </div>
  <!-- End Card Section -->



</div>
</div>

@endsection
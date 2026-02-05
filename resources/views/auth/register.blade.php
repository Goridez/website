<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="title" content="Register - Go Ridez">
    <meta name="description" content="Sign up to book self-drive cars easily, track your trips, and enjoy hassle-free travel anytime you need.">
    <title>Register</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">
     <link href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@300..800&display=swap" rel="stylesheet">
   
   
    @vite('resources/css/app.css')
    @routes
    <link href="{{ asset('css/all.css') }}" rel="stylesheet">
</head>
<body id="registrationContainer">

    <div class="bg-white font-Mona">
      <div class="fixed top-6 right-6 z-50">
  <a href="{{route('index')}}" class="flex items-center group group-hover:shadow-lg transition-all duration-300">
    <div class="absolute -inset-1 rounded-full bg-gradient-to-r from-gray-100 to-gray-200 opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
     
    <div class="relative flex items-center bg-white/90 backdrop-blur-md rounded-full px-3 py-1.5 shadow-md border border-gray-100 transition-all duration-300 group-hover:bg-white group-hover:shadow-lg group-hover:-translate-y-0.5">
      
      <div class="relative mr-3">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <i class="fa-solid fa-angle-left text-gray-600 group-hover:text-purple-600 relative z-10 transition-colors duration-300"></i>
      </div>
       
      <span class="text-xs font-medium text-gray-700 group-hover:text-gray-900 font-VietanamPro tracking-wide transition-colors duration-300">
        Go Back
      </span> 
      <div class="ml-3 w-1.5 h-1.5 bg-purple-400 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100"></div>
    </div>
  </a>
</div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 items-center lg:gap-10 gap-4">
          <div class="max-md:order-1 h-screen min-h-full hidden lg:block">
            <img src="{{asset('images/authbackground.jpg')}}" class="w-full h-full object-cover" alt="login-image" />
          </div>
{{-- @php if(Cookie::get('verification_pending')){
$otpclass = 'block';
}else {
 $otpclass = 'hidden';
} 
@endphp --}}
         <form class="w-full max-w-sm sm:max-w-md lg:max-w-lg mx-auto p-4 sm:p-6 mt-20 lg:mt-0 lg:p-6 md:col-span-1 lg:col-span-2  {{ Cookie::get('verification_pending') ? 'block' : 'hidden' }}" id="otpForm">
  <!-- Header Section -->
  <div class="mb-8 sm:mb-10 lg:mb-12">
    <h3 class="text-gray-800 text-2xl sm:text-3xl lg:text-4xl font-extrabold flex items-center">
      <i class="fa-regular fa-badge-check mr-2"></i> Verify Your Account
    </h3>
    <div class="bg-green-100 text-xs sm:text-sm lg:text-xs border border-dashed border-green-400 text-green-700 rounded-lg p-3 font-VietanamPro mt-4 sm:mt-5 lg:mt-6">
      <i class="fa-regular fa-circle-check mr-2"></i> We have sent verification codes to your email.
    </div>
  </div>

  <!-- Email Verification -->
  <div class="mb-6 sm:mb-7 lg:mb-8">
    <div class="flex justify-between items-center mb-3 sm:mb-4 lg:mb-4">
      <label class="text-gray-800 text-xs sm:text-sm lg:text-sm font-medium">
        <i class="fa-light fa-envelope-dot mr-1"></i> Email Verification Code
      </label>
    </div>

    <!-- Email OTP Input -->
    <div
      class="flex gap-x-2 sm:gap-x-3 lg:gap-x-5"
      data-hs-pin-input='{"availableCharsRE": "^[0-9]+$"}'
    >
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
    </div>

    <!-- Resend Code (Commented in Original, Uncommented for Consistency) -->
    {{-- <div class="flex justify-between items-center px-1 mt-2 sm:mt-3 lg:mt-2">
      <button
        type="button"
        class="text-black text-xs sm:text-sm lg:text-xs underline font-semibold hover:underline whitespace-nowrap"
      >
        <i class="fa-regular fa-arrow-rotate-right fa-flip-horizontal"></i> Resend Code
      </button>
      <span class="text-xs sm:text-sm lg:text-xs text-gray-500">Resend After 10:00</span>
    </div>
  </div> --}}

  <!-- Phone Verification (Commented) -->
  {{-- 
  <div class="mb-6 sm:mb-7 lg:mb-8">
    <div class="flex justify-between items-center mb-3 sm:mb-4 lg:mb-4">
      <label class="text-gray-800 text-xs sm:text-sm lg:text-sm font-medium">
        <i class="fa-light fa-phone-rotary mr-1"></i> Phone Verification Code
      </label>
    </div>

    <!-- Phone OTP Input -->
    <div
      class="flex gap-x-2 sm:gap-x-3 lg:gap-x-5"
      data-hs-pin-input='{"availableCharsRE": "^[0-9]+$"}'
    >
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
      <input
        type="text"
        class="block w-12 h-12 sm:w-14 sm:h-14 lg:w-[60px] lg:h-[60px] text-center border-gray-200 rounded-xl text-sm [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
        placeholder="⚬"
        maxlength="1"
        data-hs-pin-input-item
      />
    </div>

    <div class="flex justify-between items-center px-1 mt-2 sm:mt-3 lg:mt-2">
      <button
        type="button"
        class="text-black text-xs sm:text-sm lg:text-xs underline font-semibold hover:underline whitespace-nowrap"
      >
        <i class="fa-regular fa-arrow-rotate-right fa-flip-horizontal"></i> Resend Code
      </button>
      <span class="text-xs sm:text-sm lg:text-xs text-gray-500">Resend After 10:00</span>
    </div>
  </div>
  --}}

  <!-- Verify Button -->
  <div class="mt-6 sm:mt-7 lg:mt-8">
    <button
      type="submit"
      class="font-semibold w-full py-3 sm:py-4 lg:py-4 px-5 text-sm sm:text-base lg:text-sm tracking-wide rounded-full text-white bg-black hover:bg-gray-800 focus:outline-none disabled:opacity-55 transition-colors"
    >
      Verify Account
    </button>
  </div>

  <!-- Back Link -->
  <div class="mt-4 text-center">
    <a
      href="{{route('login')}}"
      class="text-xs sm:text-sm lg:text-sm text-gray-600 hover:text-gray-800 inline-flex items-center group"
    >
      <i
        class="fa-light fa-arrow-left mr-2 transform -translate-x-2 opacity-0 transition-all duration-300 group-hover:translate-x-0 group-hover:opacity-100"
      ></i>
      <span>Back to Sign In</span>
    </a>
  </div>
  </div>
</form>
 
<!-- Optional JavaScript for OTP Input Behavior -->
 

{{-- @php if(!Cookie::get('verification_pending')){
$class = 'block';
}else {
 $class = 'hidden';
} 
@endphp --}}

          <form id="register"  class="lg:col-span-2 max-w-lg w-full p-6 mx-auto {{ Cookie::get('verification_pending') ? 'hidden' : 'block' }}" data-parsley-errors-messages-disabled>
            @csrf
            <div class="mb-12">
              <h3 class="text-gray-800 text-2xl md:text-3xl  font-extrabold flex"><img src="{{asset('images/logo.svg')}}" class="object-cover h-9 w-9 mr-2" > Sign Up</h3>
              <p class="text-gray-800 text-sm mt-5">Already have an account? 
                
                <a href="{{route('login')}}" class="text-black underline font-semibold hover:underline ml-1 whitespace-nowrap">Sign In</a></p>
            </div>
            
            

            <div class="bg-rose-100 text-xs border   border-dashed border-rose-400 text-rose-700 rounded-lg p-3 font-VietanamPro  my-6 hidden" id="errorContainer"> 
              <i class="fa-regular  fa-circle-exclamation mr-2"></i> <span id="errorMsg"></span> 
        </div>
      
            <!-- Name Fields -->
            <div class="grid grid-cols-2 gap-4 mb-6">
              <div>
                <label class="text-gray-800 text-sm block mb-2 font-bold">First Name</label>
                <div class="relative flex items-center">
                <input   name="firstname" type="text" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="First name" />
                <i class="fa-light fa-user w-[18px] h-[18px] absolute right-3"></i>
              </div>
              </div>
              <div>
                <label  class="text-gray-800 text-sm block mb-2 font-bold">Last Name</label>
                <div class="relative flex items-center">
                <input  name="lastname"  type="text" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Last name" />
                <i class="fa-light fa-user fa-pen-nib w-[18px] h-[18px] absolute right-3"></i>
              </div>
            </div>
            </div>
      
            <!-- Email Field -->
            <div class="mb-6">
              <label class="text-gray-800 text-sm block mb-2 font-bold">Email</label>
              <div class="relative flex items-center">
                <input    name="email" type="email" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Enter email" />
                <i class="fa-light fa-envelope-dot w-[18px] h-[18px] absolute right-3"></i>
              </div>
            </div>
      
            <!-- Phone Number with Country Code -->
            <div class="mb-6">
              <label class="text-gray-800 text-sm block mb-2 font-bold">Phone Number</label>
              <div class="relative">
                <div class="flex">
                  <!-- Country Dropdown -->
                  <select name="phonecode" data-hs-select='{
  "hasSearch": true,
  "searchLimit": 5,
  "searchPlaceholder": "Search",
  "searchClasses": "block w-full text-sm border-1 border-gray-400 rounded-lg focus:border-gray-100 focus:ring-0 before:absolute before:inset-0 before:z-[1] py-2 px-3",
  "searchWrapperClasses": "bg-white p-2 -mx-1 sticky top-0",
  "placeholder": "Code",
  "toggleTag": "<button class=\" rounded-l-xl rounded-r-none  border-r-0  \" type=\"button\" aria-expanded=\"false\"><span class=\"me-2\" data-icon></span><span class=\"text-gray-800  \" data-title></span></button>",
  "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-none focus:ring-2 focus:ring-blue-500",
  "dropdownClasses": "mt-2 shadow-lg max-h-72 pb-1 px-1 space-y-0.5 z-20 w-64 bg-white border-none border-gray-50 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300",
  "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100",
  "optionTemplate": "<div><div class=\"flex items-center\"><div class=\"me-2\" data-icon></div><div class=\"text-gray-800\" data-title></div></div></div>",
  "extraMarkup": "<div class=\"absolute top-1/2 end-3    -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
}
'
                  class="hidden ">
                    <option value="">Choose</option>
                    <option value="44">+44</option>
                    <option value="1">+1</option>
                    <option value="213">+213</option>
                    <option value="376">+376</option>
                    <option value="244">+244</option>
                    <option value="1264">+1264</option>
                    <option value="1268">+1268</option>
                    <option value="54">+54</option>
                    <option value="374">+374</option>
                    <option value="297">+297</option>
                    <option value="61">+61</option>
                    <option value="43">+43</option>
                    <option value="994">+994</option>
                    <option value="973">+973</option>
                    <option value="880">+880</option>
                    <option value="375">+375</option>
                    <option value="32">+32</option>
                    <option value="501">+501</option>
                    <option value="229">+229</option>
                    <option value="1441">+1441</option>
                    <option value="975">+975</option>
                    <option value="591">+591</option>
                    <option value="387">+387</option>
                    <option value="267">+267</option>
                    <option value="55">+55</option>
                    <option value="673">+673</option>
                    <option value="359">+359</option>
                    <option value="226">+226</option>
                    <option value="95">+95</option>
                    <option value="257">+257</option>
                    <option value="855">+855</option>
                    <option value="237">+237</option>
                    <option value="1">+1</option>
                    <option value="238">+238</option>
                    <option value="1345">+1345</option>
                    <option value="236">+236</option>
                    <option value="56">+56</option>
                    <option value="86">+86</option>
                    <option value="57">+57</option>
                    <option value="269">+269</option>
                    <option value="242">+242</option>
                    <option value="243">+243</option>
                    <option value="682">+682</option>
                    <option value="506">+506</option>
                    <option value="385">+385</option>
                    <option value="53">+53</option>
                    <option value="357">+357</option>
                    <option value="420">+420</option>
                    <option value="45">+45</option>
                    <option value="253">+253</option>
                    <option value="1767">+1767</option>
                    <option value="1809">+1809</option>
                    <option value="593">+593</option>
                    <option value="20">+20</option>
                    <option value="503">+503</option>
                    <option value="240">+240</option>
                    <option value="291">+291</option>
                    <option value="372">+372</option>
                    <option value="251">+251</option>
                    <option value="500">+500</option>
                    <option value="298">+298</option>
                    <option value="679">+679</option>
                    <option value="358">+358</option>
                    <option value="33">+33</option>
                    <option value="594">+594</option>
                    <option value="689">+689</option>
                    <option value="241">+241</option>
                    <option value="220">+220</option>
                    <option value="995">+995</option>
                    <option value="49">+49</option>
                    <option value="233">+233</option>
                    <option value="350">+350</option>
                    <option value="30">+30</option>
                    <option value="299">+299</option>
                    <option value="1473">+1473</option>
                    <option value="502">+502</option>
                    <option value="224">+224</option>
                    <option value="245">+245</option>
                    <option value="592">+592</option>
                    <option value="509">+509</option>
                    <option value="504">+504</option>
                    <option value="852">+852</option>
                    <option value="36">+36</option>
                    <option value="354">+354</option>
                    <option value="91" selected>+91</option>
                    <option value="62">+62</option>
                    <option value="98">+98</option>
                    <option value="964">+964</option>
                    <option value="353">+353</option>
                    <option value="972">+972</option>
                    <option value="39">+39</option>
                    <option value="1876">+1876</option>
                    <option value="81">+81</option>
                    <option value="962">+962</option>
                    <option value="7">+7</option>
                    <option value="254">+254</option>
                    <option value="686">+686</option>
                    <option value="850">+850</option>
                    <option value="82">+82</option>
                    <option value="965">+965</option>
                    <option value="996">+996</option>
                    <option value="856">+856</option>
                    <option value="371">+371</option>
                    <option value="961">+961</option>
                    <option value="266">+266</option>
                    <option value="231">+231</option>
                    <option value="218">+218</option>
                    <option value="423">+423</option>
                    <option value="370">+370</option>
                    <option value="352">+352</option>
                    <option value="853">+853</option>
                    <option value="389">+389</option>
                    <option value="261">+261</option>
                    <option value="265">+265</option>
                    <option value="60">+60</option>
                    <option value="960">+960</option>
                    <option value="223">+223</option>
                    <option value="356">+356</option>
                    <option value="692">+692</option>
                    <option value="222">+222</option>
                    <option value="230">+230</option>
                    <option value="52">+52</option>
                    <option value="691">+691</option>
                    <option value="373">+373</option>
                    <option value="377">+377</option>
                    <option value="976">+976</option>
                    <option value="382">+382</option>
                    <option value="212">+212</option>
                    <option value="258">+258</option>
                    <option value="95">+95</option>
                    <option value="264">+264</option>
                    <option value="674">+674</option>
                    <option value="977">+977</option>
                    <option value="31">+31</option>
                    <option value="64">+64</option>
                    <option value="505">+505</option>
                    <option value="227">+227</option>
                    <option value="234">+234</option>
                    <option value="683">+683</option>
                    <option value="47">+47</option>
                    <option value="968">+968</option>
                    <option value="92">+92</option>
                    <option value="680">+680</option>
                    <option value="507">+507</option>
                    <option value="675">+675</option>
                    <option value="595">+595</option>
                    <option value="51">+51</option>
                    <option value="63">+63</option>
                    <option value="48">+48</option>
                    <option value="351">+351</option>
                    <option value="974">+974</option>
                    <option value="40">+40</option>
                    <option value="7">+7</option>
                    <option value="250">+250</option>
                    <option value="966">+966</option>
                    <option value="221">+221</option>
                    <option value="381">+381</option>
                    <option value="248">+248</option>
                    <option value="65">+65</option>
                    <option value="421">+421</option>
                    <option value="386">+386</option>
                    <option value="677">+677</option>
                    <option value="27">+27</option>
                    <option value="94">+94</option>
                    <option value="249">+249</option>
                    <option value="597">+597</option>
                    <option value="46">+46</option>
                    <option value="41">+41</option>
                    <option value="963">+963</option>
                    <option value="886">+886</option>
                    <option value="255">+255</option>
                    <option value="66">+66</option>
                    <option value="228">+228</option>
                    <option value="216">+216</option>
                    <option value="90">+90</option>
                    <option value="993">+993</option>
                    <option value="256">+256</option>
                    <option value="380">+380</option>
                    <option value="971">+971</option>
                    <option value="598">+598</option>
                    <option value="998">+998</option>
                    <option value="58">+58</option>
                    <option value="84">+84</option>
                    <option value="967">+967</option>
                    <option value="260">+260</option>
                    <option value="263">+263</option>
                    
                  </select>
                  <!-- Phone Input -->
                  <div class="relative flex items-center w-full">
                  <input    name="phone" type="number" class="py-3 pl-4 pr-9 pe-11 block w-full border-gray-200 border shadow-sm rounded-tr-xl rounded-br-xl text-sm   focus:border-gray-600 focus:ring-0 disabled:opacity-50 disabled:pointer-events-none  "  placeholder="Phone number" required data-parsley-pattern="^\d{10}$"
                  data-parsley-trigger="input">
                  <i class="fa-light fa-phone-rotary w-[18px] h-[18px] absolute right-3"></i> 
                </div>
              </div>
              </div>
            </div>
      
            <!-- Password with Preline UI Strength Checker -->
            <div class="mb-6">
              <label class="text-gray-800 text-sm block mb-2 font-bold">Password</label>
              <div class="relative flex-1">
                <input  name="password" type="password" id="hs-strong-password-with-indicator-and-hint-in-popover" class="py-3 pl-4 pr-9 block w-full border-gray-200 rounded-xl text-sm focus:border-gray-700 focus:ring-0 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900" placeholder="Enter password" required        data-parsley-pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&_])[A-Za-z\d@$!%*?&_]{6,}$"
                data-parsley-trigger="input">
                <button type="button" data-hs-toggle-password='{
                  "target": "#hs-strong-password-with-indicator-and-hint-in-popover"
                }' class="absolute inset-y-0 end-0 flex items-center z-20 px-3 cursor-pointer text-gray-400 rounded-e-md focus:outline-none focus:text-blue-600 dark:text-neutral-600 dark:focus:text-blue-500">
                <svg class="shrink-0 size-[1.1rem]" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                  <path class="hs-password-active:hidden" d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                  <path class="hs-password-active:hidden" d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                  <line class="hs-password-active:hidden" x1="2" x2="22" y1="2" y2="22"></line>
                  <path class="hidden hs-password-active:block" d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                  <circle class="hidden hs-password-active:block" cx="12" cy="12" r="3"></circle>
                </svg>
              </button>

              
                <div id="hs-strong-password-popover" class="hidden absolute z-10 w-full bg-white shadow-md rounded-lg p-4 dark:bg-neutral-800 dark:border dark:border-neutral-700 dark:divide-neutral-700">
                  <div id="hs-strong-password-in-popover" data-hs-strong-password='{
                      "target": "#hs-strong-password-with-indicator-and-hint-in-popover",
                      "hints": "#hs-strong-password-popover",
                      "stripClasses": "hs-strong-password:opacity-100 hs-strong-password-accepted:bg-teal-500 h-1 flex-auto rounded-full bg-blue-500 opacity-50 mx-1",
                      "mode": "popover"
                    }' class="flex mt-2 -mx-1">
                  </div>
          
                  <h4 class="mt-3 text-sm font-semibold text-gray-800 dark:text-white">
                    Your password must contain:
                  </h4>
          
                  <ul class="space-y-1 text-sm text-gray-500 dark:text-neutral-500">
                    <li data-hs-strong-password-hints-rule-text="min-length" class="hs-strong-password-active:text-teal-500 flex items-center gap-x-2">
                      <span class="hidden" data-check="">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                      </span>
                      <span data-uncheck="">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M18 6 6 18"></path>
                          <path d="m6 6 12 12"></path>
                        </svg>
                      </span>
                      Minimum number of characters is 6.
                    </li>
                    <li data-hs-strong-password-hints-rule-text="lowercase" class="hs-strong-password-active:text-teal-500 flex items-center gap-x-2">
                      <span class="hidden" data-check="">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                      </span>
                      <span data-uncheck="">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M18 6 6 18"></path>
                          <path d="m6 6 12 12"></path>
                        </svg>
                      </span>
                      Should contain lowercase.
                    </li>
                    <li data-hs-strong-password-hints-rule-text="uppercase" class="hs-strong-password-active:text-teal-500 flex items-center gap-x-2">
                      <span class="hidden" data-check="">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                      </span>
                      <span data-uncheck="">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M18 6 6 18"></path>
                          <path d="m6 6 12 12"></path>
                        </svg>
                      </span>
                      Should contain uppercase.
                    </li>
                    <li data-hs-strong-password-hints-rule-text="numbers" class="hs-strong-password-active:text-teal-500 flex items-center gap-x-2">
                      <span class="hidden" data-check="">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                      </span>
                      <span data-uncheck="">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M18 6 6 18"></path>
                          <path d="m6 6 12 12"></path>
                        </svg>
                      </span>
                      Should contain numbers.
                    </li>
                    <li data-hs-strong-password-hints-rule-text="special-characters" class="hs-strong-password-active:text-teal-500 flex items-center gap-x-2">
                      <span class="hidden" data-check="">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                      </span>
                      <span data-uncheck="">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M18 6 6 18"></path>
                          <path d="m6 6 12 12"></path>
                        </svg>
                      </span>
                      Should contain special characters.
                    </li>
                  </ul>
                </div>
              </div>
            </div>
      
            <!-- Sign Up Button -->
            <div class="mt-8">
              <button id="save" class="cursor-pointer font-semibold w-full py-4 px-5 text-sm tracking-wide rounded-full text-white bg-GoridezRed focus:outline-none disabled:opacity-50">
                Create Account
              </button>
            </div>
      
            <!-- Divider -->
            <div class="my-4 flex items-center gap-4">
              <hr class="w-full border-gray-300" />
              <p class="text-sm text-gray-800 text-center">OR</p>
              <hr class="w-full border-gray-300" />
            </div>
      
            <!-- Google Sign Up -->
            <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center gap-4 py-2.5 px-5 text-sm tracking-wide text-gray-800 border border-gray-300 rounded-full bg-gray-50 hover:bg-gray-100 focus:outline-none">
              <svg xmlns="http://www.w3.org/2000/svg" width="20px" class="inline" viewBox="0 0 512 512">
                <path fill="#fbbd00" d="M120 256c0-25.367 6.989-49.13 19.131-69.477v-86.308H52.823C18.568 144.703 0 198.922 0 256s18.568 111.297 52.823 155.785h86.308v-86.308C126.989 305.13 120 281.367 120 256z" />
                <path fill="#0f9d58" d="m256 392-60 60 60 60c57.079 0 111.297-18.568 155.785-52.823v-86.216h-86.216C305.044 385.147 281.181 392 256 392z" />
                <path fill="#31aa52" d="m139.131 325.477-86.308 86.308a260.085 260.085 0 0 0 22.158 25.235C123.333 485.371 187.62 512 256 512V392c-49.624 0-93.117-26.72-116.869-66.523z" />
                <path fill="#3c79e6" d="M512 256a258.24 258.24 0 0 0-4.192-46.377l-2.251-12.299H256v120h121.452a135.385 135.385 0 0 1-51.884 55.638l86.216 86.216a260.085 260.085 0 0 0 25.235-22.158C485.371 388.667 512 324.38 512 256z" />
                <path fill="#cf2d48" d="m352.167 159.833 10.606 10.606 84.853-84.852-10.606-10.606C388.668 26.629 324.381 0 256 0l-60 60 60 60c36.326 0 70.479 14.146 96.167 39.833z" />
                <path fill="#eb4132" d="M256 120V0C187.62 0 123.333 26.629 74.98 74.98a259.849 259.849 0 0 0-22.158 25.235l86.308 86.308C162.883 146.72 206.376 120 256 120z" />
              </svg>
              Continue with Google
            </a>
          </form>

        </div>
      </div>
 
    

         
      
            
 @vite('resources/js/app.js')
</body>
</html>
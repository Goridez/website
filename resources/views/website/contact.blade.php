@extends('website.layouts.main') 
@section('title', 'Car Rental Services In Guwahati - Contact Us')
@section('bodyID', 'contactus')
@section('websitecontent') 

@include('website.partials.nav')
 
<section class="wave py-10 relative overflow-hidden"> 
    <img src="{{ asset('images/contactbg.svg') }}" 
         alt="Background wave"
         class="absolute inset-0 w-full h-full object-cover -z-10">
    
    <div class="container mx-auto text-center px-4 relative z-0">
       <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold mb-4 font-Poppins text-white inline-block">
           <i class="fad fa-feather-alt"></i> Get In Touch
       </h1>  
    </div>
</section>
<main class="container mx-auto py-12 px-4 relative mt-10">
    <!-- Decorative SVG Elements -->
    <div class="absolute top-0 end-0 translate-x-20 md:block lg:translate-x-20">
        <svg class="hidden lg:block w-16 h-auto text-rose-500" viewBox="0 0 121 135" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5 16.4754C11.7688 27.4499 21.2452 57.3224 5 89.0164" stroke="currentColor" stroke-width="10" stroke-linecap="round"/>
            <path d="M33.6761 112.104C44.6984 98.1239 74.2618 57.6776 83.4821 5" stroke="currentColor" stroke-width="10" stroke-linecap="round"/>
            <path d="M50.5525 130C68.2064 127.495 110.731 117.541 116 78.0874" stroke="currentColor" stroke-width="10" stroke-linecap="round"/>
        </svg>
    </div>

    <div class="flex flex-col lg:flex-row gap-10 relative">
        <!-- Unified Card Container -->
        <div class="w-full bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.12)]   transition-all duration-300 hover:shadow-3xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 divide-x divide-gray-200/60"> 
                <div class="p-8 lg:p-12">
                   

                    <form class="space-y-6" id="contactForm" data-parsley-errors-messages-disabled>
                        <!-- Name Fields -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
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


              <!-- Email Field -->
              <div class="mb-6">
                <label class="text-gray-800 text-sm block mb-2 font-bold">Your Message</label>
                <div class="relative flex items-center">
                  <textarea  rows="4"  name="message"  required class="resize-none bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Enter Your Message"></textarea>
                </div>
              </div>




        
                        <button 
                        id="save"
                            type="submit" 
                            class="w-full py-3.5 px-6 inline-flex justify-center items-center gap-2 rounded-lg bg-gradient-to-r from-foridez-primary to-foridez-accent bg-rose-500 text-white hover:from-foridez-primary/90 hover:to-foridez-accent/90 transition-all font-semibold shadow-md hover:shadow-lg"
                        >
                            
                            Send Message <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Styled Map Section -->
                <div class="bg-gray-100   ">
                    <div class="h-full rounded-xl overflow-hidden shadow-inner border border-gray-200/50">
                        <div id="hs-grayscale-leaflet" class="h-full w-full hs-leaflet z-10"></div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</main>
 
   
<!-- Map Script -->
 
 
<!-- Icon Blocks -->
<div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto font-VietanamPro">
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 items-center gap-5">
      <!-- Icon Block -->
      <a class="group flex flex-col justify-center bg-gray-50 focus:outline-hidden focus:bg-gray-50 rounded-xl p-4 md:p-7" href="#">
        <div class="flex justify-center items-center size-12 bg-rose-600 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="shrink-0 size-6 text-white">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
            </svg>
        </div>
        <div class="mt-5">
          <h3 class="group-hover:text-gray-600 text-lg font-semibold text-gray-800">Office</h3>
          <p class="mt-1 text-gray-600 text-sm">Kali Mandir, Hengrabari Rd, Hengrabari, Guwahati ,781036</p>
          <span class="mt-2 inline-flex items-center gap-x-1.5 text-xs text-rose-600 decoration-2 group-hover:underline group-focus:underline font-medium">
            Visit Now
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
          </span>
        </div>
      </a>
      <!-- End Icon Block -->
  
      <!-- Icon Block -->
      <span class="group flex flex-col justify-center bg-gray-50 focus:outline-hidden focus:bg-gray-50 rounded-xl p-4 md:p-7"  >
        <div class="flex justify-center items-center size-12 bg-rose-600 rounded-xl">
            <svg class="shrink-0 size-6 text-white" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-split-icon lucide-split"><path d="M16 3h5v5"/><path d="M8 3H3v5"/><path d="M12 22v-8.3a4 4 0 0 0-1.172-2.872L3 3"/><path d="m15 9 6-6"/></svg>
        </div>
        <div class="mt-5">
          <h3 class="group-hover:text-gray-600 text-lg font-semibold text-gray-800">Branch</h3>
          <p class="mt-1 text-gray-600 text-sm">We are also located in Jorhat , Lakkhimpur & Tezpur.</p>
          <span class="mt-2 inline-flex items-center gap-x-2.5 text-xs text-rose-600 decoration-2 g  font-medium">
            <a class="hover:underline" target="_blank" href="https://www.google.com/maps/place/Go+Ridez+Jorhat+%7C+Self+Drive+Car+Rental+Service+in+Jorhat/@26.7470934,94.177607,17z/data=!3m1!4b1!4m6!3m5!1s0x3746c31c0224f0e9:0xaea33a66cf88e5b7!8m2!3d26.7470886!4d94.1801819!16s%2Fg%2F11shjkm57_?entry=ttu&g_ep=EgoyMDI1MDQzMC4xIKXMDSoASAFQAw%3D%3D"><i class="fa-regular fa-location-dot"></i> Jorhat</a>
            <a class="hover:underline" target="_blank" href="https://www.google.com/maps/place/GoRidez+Lakhimpur+Self+Drive+Car+Rental+%7C+Self+Drive+Car+Rental+Service+in+Lakhimpur/@27.235375,94.1030161,17z/data=!4m14!1m7!3m6!1s0x3741373eb48ecbc9:0x42327902f41642de!2sGoRidez+Lakhimpur+Self+Drive+Car+Rental+%7C+Self+Drive+Car+Rental+Service+in+Lakhimpur!8m2!3d27.2353703!4d94.105591!16s%2Fg%2F11l27sksy7!3m5!1s0x3741373eb48ecbc9:0x42327902f41642de!8m2!3d27.2353703!4d94.105591!16s%2Fg%2F11l27sksy7?entry=ttu&g_ep=EgoyMDI1MDQzMC4xIKXMDSoASAFQAw%3D%3D"><i class="fa-regular fa-location-dot"></i> Lakhhinpur</a>
            <a class="hover:underline" target="_blank" href="https://www.google.com/maps/place/GoRidez+Tezpur+Self+Drive+Car+Rental+Service/@26.618322,92.793893,17z/data=!3m1!4b1!4m6!3m5!1s0x3744e9cb9aa9d4e9:0x12af9827078a2c76!8m2!3d26.6183172!4d92.7964679!16s%2Fg%2F11xsnmvs19?entry=ttu&g_ep=EgoyMDI1MDgyNS4wIKXMDSoASAFQAw%3D%3D"><i class="fa-regular fa-location-dot"></i> Tezpur</a>
             
          </span>
        </div>
      </span>
      <!-- End Icon Block -->
  
      <!-- Icon Block -->
      <a class="group flex flex-col justify-center bg-gray-50 focus:outline-hidden focus:bg-gray-50 rounded-xl p-4 md:p-7" href="#">
        <div class="flex justify-center items-center size-12 bg-rose-600 rounded-xl">
          <svg class="shrink-0 size-6 text-white" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        </div>
        <div class="mt-5">
          <h3 class="group-hover:text-gray-600 text-lg font-semibold text-gray-800">Booking</h3>
          <p class="mt-1 text-gray-600 text-sm">For Offline Booking Email Us Or Call Us. Feel Free To Contact.</p>
          <span class="mt-2 inline-flex items-center gap-x-1.5 text-xs text-rose-600 decoration-2 group-hover:underline group-focus:underline font-medium">
            Email Us
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
          </span>
        </div>
      </a>
      <!-- End Icon Block -->
  
      <!-- Icon Block -->
      <a href="tel:+918761080440" class="group flex flex-col justify-center bg-gray-50 focus:outline-hidden focus:bg-gray-50 rounded-xl p-4 md:p-7" href="#">
        <div class="flex justify-center items-center size-12 bg-rose-600 rounded-xl">
          <svg class="shrink-0 size-6 text-white" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 9a2 2 0 0 1-2 2H6l-4 4V4c0-1.1.9-2 2-2h8a2 2 0 0 1 2 2v5Z"/><path d="M18 9h2a2 2 0 0 1 2 2v11l-4-4h-6a2 2 0 0 1-2-2v-1"/></svg>
        </div>
        <div class="mt-5">
          <h3 class="group-hover:text-gray-600 text-lg font-semibold text-gray-800">24/7 Support</h3>
          <p class="mt-1 text-gray-500 text-sm">Contact us 24 hours a day, 7 days a week.</p>
          <span class="mt-2 inline-flex items-center gap-x-1.5 text-xs text-rose-600 decoration-2 group-hover:underline group-focus:underline font-medium">
            Call Us
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
          </span>
        </div>
      </a>
      <!-- End Icon Block -->
    </div>
  </div>  
  <!-- End Icon Blocks --> 
  
@include('website.partials.footer')
 
@endsection
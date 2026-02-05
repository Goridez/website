@extends('admin.layouts.main')

@section('title', 'Dashboard | Create Vendor')

@section('content') 

<div class="container mx-auto ">
  
    <form class="max-w-4xl mx-auto pt-8 px-8 bg-white rounded-2xl shadow-lg font-VietanamPro" id="addNewVendorForm" data-parsley-errors-messages-disabled  method="POST" enctype="multipart/form-data">
        
        
          <div class="mb-2 border-b border-dashed border-gray-200  pb-5">
            <h3 class="text-gray-800 text-lg  font-semibold  font-VietanamPro"><i class="fa-duotone   fa-warehouse mr-1"></i> Create Vendor</h3> 
          </div>
           
          <div class="bg-rose-100 text-xs border   border-dashed border-rose-400 text-rose-700 rounded-lg p-3 font-VietanamPro  my-6 hidden" id="errorContainer"> 
            <i class="fa-regular  fa-circle-exclamation mr-2"></i> <span id="errorMsg"></span> 
      </div>
    
          <!-- Name Fields -->

          <div id="vendor-image" data-hs-file-upload='{
            "url": "/upload",
            "acceptedFiles": "image/*",
            "maxFiles": 1,
            "singleton": true
          }' class="mt-6">
            <template data-hs-file-upload-preview="">
              <div class="size-28">
                <img class="w-full object-contain rounded-full" data-dz-thumbnail="">
              </div>
            </template>
          
            <div class="flex flex-wrap items-center gap-3 sm:gap-5">
              <div class="group" data-hs-file-upload-previews="" data-hs-file-upload-pseudo-trigger="">
                <span class="group-has-[div]:hidden flex shrink-0 justify-center items-center size-20 border-2 border-dotted border-gray-300 text-gray-400 cursor-pointer rounded-full hover:bg-gray-50 dark:border-neutral-700 dark:text-neutral-600 dark:hover:bg-neutral-700/50">
                  <svg class="shrink-0 size-7" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <circle cx="12" cy="10" r="3"></circle>
                    <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"></path>
                  </svg>
                </span>
              </div>
          
              <div class="grow">
                <div class="flex items-center gap-x-2">
                  <button type="button" data-hs-file-upload-trigger=""> 
                  </button>
                  <button type="button" class="cursor-pointer py-2 px-3 inline-flex items-center gap-x-2 text-xs   rounded-lg border border-gray-200 bg-white text-gray-500 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800 font-Poppins" data-hs-file-upload-clear=""><i class="fa-light fa-trash"></i> Remove</button>
                </div>
              </div>
            </div>
          </div>


          <div class="mt-6">
            <label class="text-sm font-medium text-gray-700  block mb-2">Name <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
            <div class="relative flex items-center">
              <input    name="name" type="text" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Enter Vendor Name" />
              <i class="fa-light fa-envelope-dot w-[18px] h-[18px] absolute right-3"></i>
            </div>
          </div>
          
    
          <!-- Email Field -->
          <div class="mt-6">
            <label class="text-sm font-medium text-gray-700  block mb-2">Email <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
            <div class="relative flex items-center">
              <input    name="email" type="email" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Enter email" />
              <i class="fa-light fa-envelope-dot w-[18px] h-[18px] absolute right-3"></i>
            </div>
          </div>
    
          <!-- Phone Number with Country Code -->
          <div class="mt-6">
            <label class="text-sm font-medium text-gray-700  block mb-2">Phone Number <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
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

          <div class="mt-6">
            <label class="text-sm font-medium text-gray-700  block mb-2">Address <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
            <div class="relative flex items-center">
              <textarea name="address"   required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3 resize-none" placeholder="Enter Address"></textarea>
             
            </div>
          </div>


          <div class="grid grid-cols-2 gap-4 mt-6"> 
            
            <div>
              <label class="text-sm font-medium text-gray-700  block mb-2">City <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
              <div class="relative flex items-center">
              <input   name="city" type="text" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Enter City" />
              
              <i class="fa-light fa-location-dot w-[18px] h-[18px] absolute right-3"></i>
            </div>
            </div>
            <div>
              <label  class="text-sm font-medium text-gray-700  block mb-2">Pincode <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
              <div class="relative flex items-center">
              <input  name="pincode"  type="number" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Enter Pin" /> 
              <i class="fa-light fa-mailbox w-[18px] h-[18px] absolute right-3"></i>
            </div>
          </div>
          </div>
    

    
          
             

          <div class="mt-10  border-t border-dashed border-gray-200 py-6 flex items-center justify-end font-Poppins">
             
            <button id="save" class="cursor-pointer   py-3 px-5 text-xs tracking-wide rounded-full text-white bg-black focus:outline-none disabled:opacity-50">
              Create Vendor
            </button>
          </div>
          </div>
    
           

    </form>
</div>
@endsection
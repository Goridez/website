@extends('admin.layouts.main')

@section('title', 'Dashboard | Users')

@section('content')


{{--  --}}
<div id="hs-offcanvas-right" class="hs-overlay hs-overlay-open:translate-x-0 hidden translate-x-full fixed top-0 end-0 transition-all duration-300 transform h-full max-w-md w-full z-[80] bg-white border border-gray-200" role="dialog" tabindex="-1" aria-labelledby="hs-offcanvas-right-label">
    
    <!-- Header -->
    <div class="flex justify-between items-center py-4 px-6 border-b border-gray-200">
        <h3 id="hs-offcanvas-right-label" class="font-semibold text-gray-800 text-lg">
            <i class="fa-light fa-user-circle mr-2 text-blue-600"></i>User Information
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-white text-gray-500 hover:bg-gray-100 hover:text-gray-800 focus:outline-none focus:bg-gray-100 transition-colors" aria-label="Close" data-hs-overlay="#hs-offcanvas-right">
            <span class="sr-only">Close</span>
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18"></path>
                <path d="m6 6 12 12"></path>
            </svg>
        </button>
    </div>
    
    <!-- Loading State -->
    <div id="loading-state" class="p-6 text-center hidden">
        <div class="inline-flex items-center px-4 py-2 text-gray-600">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Loading user details...
        </div>
    </div>
    
    <!-- Content -->
    <div id="user-content" class="flex-1 overflow-y-auto">
        <!-- User Profile Section -->
        <div class="p-6  ">
            <div class="text-center">
                <div class="relative inline-block mb-4">
                    <img id="user-avatar" src="" alt="User Avatar" class="w-30 h-30 rounded-full border-4 border-white shadow-lg object-cover">
                    <div id="status-indicator" class="absolute bottom-1 right-1 w-5 h-5 rounded-full border-2 border-white"></div>
                </div>
                <h4 id="user-name" class="text-xl font-semibold text-gray-800 mb-1"></h4>
                <p id="user-email" class="text-sm text-gray-600 mb-3"></p>
                
                <!-- Status Toggle Button -->
                <button id="status-toggle-btn" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-all focus:outline-none focus:ring-4 focus:ring-opacity-50">
                    <i id="status-icon" class="mr-2"></i>
                    <span id="status-text"></span>
                </button>
            </div>
        </div>
        
        <!-- User Details -->
        <div class="p-6 space-y-6">
            
            <!-- Contact & Verification Info -->
            <div class="space-y-4">
                
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fa-light fa-clock mr-3 text-gray-600"></i>
                            <span class="text-sm text-gray-700">Last Login</span>
                        </div>
                        <span id="last-login" class="text-sm font-medium text-gray-800"></span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fa-light fa-calendar-plus mr-3 text-gray-600"></i>
                            <span class="text-sm text-gray-700">Member Since</span>
                        </div>
                        <span id="member-since" class="text-sm font-medium text-gray-800"></span>
                    </div>
                </div>
            
            
            <!-- Booking Statistics -->
            <div class="space-y-4">
                 
                <!-- Circular Progress for Total Bookings -->
                <div class="flex justify-center mb-6">
                    <div class="relative">
                        <svg class="progress-circle w-32 h-32" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="50" stroke="#e5e7eb" stroke-width="8" fill="none"/>
                            <circle id="progress-circle" cx="60" cy="60" r="50" stroke="#10b981" stroke-width="8" fill="none" 
                                    stroke-dasharray="0 314" stroke-dashoffset="0"/>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span id="total-bookings" class="text-2xl font-bold text-gray-800">0</span>
                            <span class="text-xs text-gray-500 uppercase tracking-wide">Bookings</span>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Statistics -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-green-50 rounded-lg border border-green-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-medium text-green-600 uppercase tracking-wide">Paid</p>
                                <p id="total-paid" class="text-lg font-semibold text-green-800">$0</p>
                            </div>
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                <i class="fa-light fa-check text-white text-sm"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-4 bg-red-50 rounded-lg border border-red-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-medium text-red-600 uppercase tracking-wide">Unpaid</p>
                                <p id="total-unpaid" class="text-lg font-semibold text-red-800">$0</p>
                            </div>
                            <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center">
                                <i class="fa-light fa-clock text-white text-sm"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-blue-600 uppercase tracking-wide">Total Revenue</p>
                            <p id="total-amount" class="text-xl font-bold text-blue-800">$0</p>
                        </div>
                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                            <i class="fa-light fa-dollar-sign text-white text-sm"></i>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
{{--  --}}
<div class="px-2 pt-0"  id="users">
  
<div class="bg-white dark:bg-neutral-900 rounded-2xl p-8"> 

  <div id="editContainer" class="hidden my-8">
  <div class="relative max-h-[calc(100vh-320px)] overflow-hidden rounded-lg border border-gray-200 dark:border-neutral-700">
    <img id="cropperImage" class="max-w-full" src="" alt="Editable Image">
  </div>

  <!-- Tools -->
  <div class="flex justify-center gap-3 mt-4 text-xs font-VietanamPro">
    <button type="button" class="rotateLeft py-2 px-4 bg-gray-200 rounded-lg"><i class="fa-duotone mr-1 fa-rotate-left"></i> Rotate Left</button>
    <button type="button" class="rotateRight py-2 px-4 bg-gray-200 rounded-lg"><i class="fa-duotone mr-1 fa-rotate-right"></i> Rotate Right</button>
    <button type="button" class="saveCrop py-2 px-4 bg-emerald-500 text-white rounded-lg"><i class="fa-regular fa-floppy-disk mr-1"></i> Save</button>
    <button type="button" class="cancelCrop py-2 px-4 bg-rose-500 text-white rounded-lg"><i class="fa-regular fa-times-circle mr-1"></i> Cancel</button>
  </div>
</div>



   
      <div id="users-datatable" class="flex flex-col">
        <div class="flex items-center space-x-2 mb-4">
          <div class="flex-1">
            <div class="relative max-w-xs">
              <label for="hs-table-filter-search" class="sr-only">Search</label>
              <input type="text" autocomplete="off" name="hs-table-filter-search" id="hs-table-filter-search" class="py-2 px-3 ps-9 block w-full font-VietanamPro border-none outline-transparent outline-none  bg-gray-50 shadow-sm rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600  " placeholder="Search for items" data-hs-datatable-search="">
              <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
                <svg class="size-4 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="11" cy="11" r="8"></circle>
                  <path d="m21 21-4.3-4.3"></path>
                </svg>
              </div>
            </div>
          </div>
      
          <div class="flex-1 flex items-center justify-end space-x-2">


               <select class="hidden font-VietanamPro" id="doc-status-filter" data-hs-select='{
              "toggleTag": "<button type=\"button\" aria-expanded=\"false\"><span data-title></span></button>",
              "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 px-3 pe-9 flex text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 before:absolute before:inset-0 before:z-[1] dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800",
              "dropdownClasses": "mt-2 z-50 w-44 max-h-72 p-1 space-y-0.5 bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
              "optionClasses": "py-2 px-3 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-md focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500\" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
              "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
            }'  >
                    <option value="all">All Users</option>
                    <option value="verified">Verified</option>
                    <option value="pending">Pending</option>
                    <option value="denied">Denied</option>
                    <option value="none">No Documents</option>
                </select>

           


            <!-- Select -->
            <select class="hidden" data-hs-select='{
              "toggleTag": "<button type=\"button\" aria-expanded=\"false\"><span data-title></span></button>",
              "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-2 px-3 pe-9 flex text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 before:absolute before:inset-0 before:z-[1] dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800",
              "dropdownClasses": "mt-2 z-50 w-20 max-h-72 p-1 space-y-0.5 bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
              "optionClasses": "py-2 px-3 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-md focus:outline-none focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500\" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
              "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
            }' data-hs-datatable-page-entities="">
              <option value="10" selected="">10</option>
              <option value="15">15</option>
              <option value="20">20</option>
              <option value="25">25</option>
              <option value="50">50</option>
            </select>
            <!-- End Select -->

             
            
       

 <a href="{{route('users.create')}}"  class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-violet-500 text-white  focus:outline-none   ">
              <i class="fa-regular fa-plus"></i> Create User
            </a>

             <div class="hs-dropdown [--placement:bottom-right] relative inline-flex z-10">
  <button id="hs-dropright" type="button" class="hs-dropdown-toggle py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-rose-500 text-white  focus:outline-none  " aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
  <i class="fa-regular fa-database"></i>  Export 
  </button>

  <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-60 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-lg mt-2 dark:bg-neutral-800 dark:border dark:border-neutral-700" role="menu" aria-orientation="vertical" aria-labelledby="hs-dropright">
    <div class="p-1 space-y-0.5 font-Funnel ">
       
      <a class="exportUserPdf flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm  text-gray-700 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300 dark:focus:bg-neutral-700" href="#">
       <i class="fa-regular fa-file-pdf"></i> PDF Export
      </a> 
    </div>
  </div>
</div>
      
             





          </div>
        </div>
      
        <div class="overflow-x-auto h-auto ">
          <div class="min-w-full inline-block align-middle">
            <div class="overflow-hidden">
              <table  class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                <thead class="border-b border-gray-200 dark:border-neutral-700 bg-gray-0 font-VietanamPro ">
                  <tr class="py-10">
                   
      
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Name
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th>
      
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Phone
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th>
      
                    <th scope="col" class="border-gray-200 py-1 group text-start font-normal focus:outline-none border-r dark:border-neutral-700">
                      <div class="py-1 px-2.5 inline-flex items-center border border-transparent text-sm text-gray-500 rounded-md hover:border-gray-200 dark:text-neutral-500 dark:hover:border-neutral-700">
                        Email
                        <svg class="size-3.5 ms-1 -me-0.5 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path class="hs-datatable-ordering-desc:text-blue-600 dark:hs-datatable-ordering-desc:text-blue-500" d="m7 15 5 5 5-5"></path>
                          <path class="hs-datatable-ordering-asc:text-blue-600 dark:hs-datatable-ordering-asc:text-blue-500" d="m7 9 5-5 5 5"></path>
                        </svg>
                      </div>
                    </th>

                    <th scope="col" class="border-gray-200 py-2 px-3 text-start font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500 border-r dark:border-neutral-700">Documents</th>

                    <th scope="col" class="border-gray-200 py-2 px-3 text-start font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500 border-r dark:border-neutral-700">Upload Time</th>


                    <th scope="col" class="border-gray-200 py-2 px-3 text-start font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500 border-r dark:border-neutral-700">Status</th>
      
                    <th scope="col" class="border-gray-200 py-2 px-3 text-end font-normal text-sm text-gray-500 --exclude-from-ordering dark:text-neutral-500">Action</th>
                  </tr>
                </thead>
      
                <tbody class="divide-y divide-gray-200 dark:divide-neutral-700 font-VietanamPro font-[300] ">
                 
                </tbody>
              </table>
            </div>
          </div>
        </div>
      
        <div class="flex items-center mt-4">
          <div class="flex items-center space-x-1  " data-hs-datatable-paging="">
            <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-datatable-paging-prev="">
              <span aria-hidden="true">«</span>
              <span class="sr-only">Previous</span>
            </button>
            <div class="flex items-center space-x-1 [&>.active]:bg-gray-100 dark:[&>.active]:bg-neutral-700" data-hs-datatable-paging-pages=""></div>
            <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-datatable-paging-next="">
              <span class="sr-only">Next</span>
              <span aria-hidden="true">»</span>
            </button>
          </div>
          <div class="text-xs text-gray-500 ms-auto dark:text-neutral-400 font-VietanamPro" data-hs-datatable-info="">
            Showing
            <span data-hs-datatable-info-from=""></span>
            to
            <span data-hs-datatable-info-to=""></span>
            of
            <span data-hs-datatable-info-length=""></span>
            Users
          </div>
        </div>
      </div>
</div>
</div>





<div id="userDoc-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="hs-large-modal-label">
  <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-4xl lg:w-full m-3 lg:mx-auto">
    <div class="flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
       <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="userDoc-modal-label" class="font-bold text-gray-800 dark:text-white">
          User Documents
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#userDoc-modal">
          <span class="sr-only">Close</span>
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
      <div class="p-4 overflow-y-auto" id="userDocuments">
         
      </div>
      <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-neutral-700">
        <button type="button" class="docReject py-2 px-6 inline-flex items-center gap-x-2 text-xs font-medium rounded-3xl   bg-rose-500 text-white   hover:bg-red-600 focus:outline-hidden   disabled:opacity-50 disabled:pointer-events-none ">
          Reject
        </button>
        <button type="button" class="docApprove py-2 px-6 inline-flex items-center gap-x-2 text-xs font-medium rounded-3xl border border-transparent bg-emerald-500 text-white hover:bg-emerald-600 disabled:opacity-50 disabled:pointer-events-none">
          Approve
        </button>
      </div>
    </div>
  </div>
</div>





 


<div id="editUser-modal" class="font-VietanamPro hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="editUser-modal-label">
  <div class="hs-overlay-animation-target hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
    <div class="flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
      <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="editUser-modal-label" class="font-bold text-gray-800 dark:text-white">
          Edit User
        </h3>
        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#editUser-modal">
          <span class="sr-only">Close</span>
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
      <div class="p-4  ">
        <form id="editUserForm" data-parsley-errors-messages-disabled>
          <input type="hidden" name="id" id="edit_user_id">

           <div class="grid grid-cols-2 gap-4 mb-6">
              <div>
                <label class="text-gray-800 text-sm block mb-2 ">First Name</label>
                <div class="relative flex items-center">
                <input   name="firstname" type="text" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="First name" />
                <i class="fa-light fa-user w-[18px] h-[18px] absolute right-3"></i>
              </div>
              </div>
              <div>
                <label  class="text-gray-800 text-sm block mb-2 ">Last Name</label>
                <div class="relative flex items-center">
                <input  name="lastname"  type="text" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Last name" />
                <i class="fa-light fa-user fa-pen-nib w-[18px] h-[18px] absolute right-3"></i>
              </div>
            </div>
            </div>
      
            <!-- Email Field -->
            <div class="mb-6">
              <label class="text-gray-800 text-sm block mb-2 ">Email</label>
              <div class="relative flex items-center">
                <input    name="email" type="email" required class="bg-transparent rounded-xl w-full text-sm text-gray-800 border-b border-gray-300 focus:border-gray-700 focus:outline-none focus:ring-0 pl-4 pr-9 py-3" placeholder="Enter email" />
                <i class="fa-light fa-envelope-dot w-[18px] h-[18px] absolute right-3"></i>
              </div>
            </div>
      
            <!-- Phone Number with Country Code -->
            <div class="mb-6">
              <label class="text-gray-800 text-sm block mb-2 ">Phone Number</label>
              <div class="relative">
                <div class="flex">
                  <!-- Country Dropdown -->
                  <select name="phonecode" id="phonecode" data-hs-select='{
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
                    <option value="91">+91</option>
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
       

        </form> 
      </div>
      <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-neutral-700">
        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#editUser-modal">
          Close
        </button>
        <button form="editUserForm"   class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none cursor-pointer" id="save">
          Save
        </button>
      </div>
    </div>
  </div>
</div>




@endsection

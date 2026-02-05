@extends('admin.layouts.main') 
@section('title', 'Create Blog') 
@section('content') 

<div class="container mx-auto ">
  
  <form class="max-w-7xl mx-auto pt-10 px-8 bg-white rounded-2xl shadow-lg font-VietanamPro pb-10" id="editBlog" data-parsley-errors-messages-disabled  method="POST" enctype="multipart/form-data">



    <div class="mb-7"  id="edit-blog-thumbnail-upload"  data-hs-file-upload='{  
      "url": "/",
      "acceptedFiles": "image/*",
      "maxFiles": 1,
      "singleton": true 
    }'>
                  <template data-hs-file-upload-preview="">
                      <div class="p-3 bg-white border border-solid border-gray-300 rounded-xl">
                          <div class="mb-1 flex justify-between items-center">
                              <div class="flex items-center gap-x-3">
                                  <span class="size-10 flex justify-center items-center border border-gray-200 text-gray-500 rounded-lg" data-hs-file-upload-file-icon="">
                <img class="rounded-lg hidden" data-dz-thumbnail="">
              </span>
                                  <div>
                                      <p class="text-sm font-medium text-gray-800">
                                          <span class="truncate inline-block max-w-75 align-bottom" data-hs-file-upload-file-name=""></span>.<span data-hs-file-upload-file-ext=""></span>
                                      </p>
                                      <p class="text-xs text-gray-500" data-hs-file-upload-file-size=""></p>
                                  </div>
                              </div>
                              <div class="flex items-center gap-x-2">
                                  <button type="button" class="text-gray-500 hover:text-gray-800 focus:outline-hidden focus:text-gray-800" data-hs-file-upload-remove="">
                                      <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                          <path d="M3 6h18"></path>
                                          <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                          <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                          <line x1="10" x2="10" y1="11" y2="17"></line>
                                          <line x1="14" x2="14" y1="11" y2="17"></line>
                                      </svg>
                                  </button>
                              </div>
                          </div>

                          <div class="flex items-center gap-x-3 whitespace-nowrap">
                              <div class="flex w-full h-2 bg-gray-200 rounded-full overflow-hidden" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" data-hs-file-upload-progress-bar="">
                                  <div class="flex flex-col justify-center rounded-full overflow-hidden bg-blue-600 text-xs text-white text-center whitespace-nowrap transition-all duration-500 hs-file-upload-complete:bg-green-500" style="width: 0" data-hs-file-upload-progress-bar-pane=""></div>
                              </div>
                              <div class="w-10 text-end">
                                  <span class="text-sm text-gray-800">
                <span data-hs-file-upload-progress-bar-value="">0</span>%
                                  </span>
                              </div>
                          </div>
                      </div>
                  </template>

                  <div class="cursor-pointer p-6 flex justify-center bg-white border border-dashed border-gray-300 rounded-xl" data-hs-file-upload-trigger="">
                      <div class="text-center">
                          <span class="inline-flex justify-center items-center size-10 bg-gray-100 text-gray-800 rounded-full">
              <i class="fa-regular fa-image"></i>
          </span>

                          <div class="mt-4 flex flex-wrap justify-center   text-gray-500 text-xs">
                              <span class="pe-1 font-medium text-gray-500">
              Choose Blog Thumbnail Image  
            </span>
                              <span class="bg-white font-semibold text-blue-600 hover:text-blue-700 rounded-lg decoration-2 hover:underline focus-within:outline-hidden focus-within:ring-2 focus-within:ring-blue-600 focus-within:ring-offset-2">browse</span>
                          </div>
                      </div>
                  </div>

                  <div class="mt-4 space-y-2 empty:mt-0" data-hs-file-upload-previews=""></div>
              </div>


<input type="hidden" name="id" value="{{$blog->id}}">

            <div class="mt-6">
                <label   class="block text-sm font-medium mb-2">Author <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <input type="text" name="author" required   class="py-3 bg-gray-100 px-4 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none placeholder:text-xs" value="Goridez" readonly>
            </div>


            <div class="mt-6">
                <label   class="block text-sm font-medium mb-2">Title <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <input type="text" value="{{$blog->title}}" name="title" required  placeholder="Enter Blog Title"  class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none placeholder:text-xs">
            </div>

            <div class="mt-6">
                <label   class="block text-sm font-medium mb-2">Tag <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <input value="{{$blog->tag}}" type="text" name="tag" required  placeholder="Enter Simple Tag"  class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none placeholder:text-xs">
            </div>

          <div class="mt-6">
                <label   class="block text-sm font-medium mb-2">Description <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <textarea required name="description" placeholder="Enter Blog Description" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none placeholder:text-xs ">{{$blog->description}}</textarea>
            </div>


            <div class="mt-6">
                <label   class="block text-sm font-medium mb-2">Keywords <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                <input value="{{$blog->keywords}}" type="text"   required  placeholder="Enter Keywords"  name="keywords" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none placeholder:text-xs">
            </div>
  
  
       <div class="mt-6">
        <label   class="block mb-4 text-sm font-medium">Content <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
         <textarea required id="content">{{$blog->content}}</textarea>
       </div>






       <div class="mt-7 grid grid-cols-2 space-x-6">

        
                <div class="relative">
                    <label  class="block text-sm font-medium mb-2">Status <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                    <select id="blogstatus" name="status" required class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select GPS</span>",
                  "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                 "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                 "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                 "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                 "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                 "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
               }'>
                        <option value="">Select option</option> 
                        @foreach(["published","draft"] as $status)
                                    <option  @if ($blog->status == $status)
                                        selected
                                    @endif value="{{$status}}">{{ucfirst($status)}}</option>
                              @endforeach 
                    </select>
                </div>



                <div class="relative">
                    <label  class="block text-sm font-medium mb-2">Featured <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label>
                    <select id="blogfeatured" name="featured" required class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm  disabled:opacity-50 disabled:pointer-events-none" data-hs-select='{
                "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select GPS</span>",
                  "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                 "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                 "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                 "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                 "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                 "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
               }'>
                        <option value="">Select option</option> 
                           @foreach(["yes","no"] as $featured)
                                    <option  @if ($blog->featured == $featured)
                                        selected
                                    @endif value="{{$featured}}">{{ucfirst($featured)}}</option>
                              @endforeach  
                    </select>
                </div>




              </div>
       <div class="flex items-center justify-end mt-10"> <button class="bg-emerald-500 cursor-pointer  text-white text-sm px-7.5 py-2.5 rounded-full">Save</button></div>
  </form> 
</div>


<script src="https://cdn.tiny.cloud/1/pdwbmwteav6dd1uomln3m72gvimrys0y3qb8gosyt46o86x1/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
 

@endsection
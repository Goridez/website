@extends('website.layouts.main')  
@section('bodyID', 'blogpost')
@section('websitecontent')  
@include('website.partials.nav')
  
   

<!-- Main Content -->
<section class="py-16 bg-white">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-18">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Blog Posts -->
            <div class="lg:col-span-2">
                  <article class="bg-white  overflow-hidden">
            <!-- Featured Image -->
            <div class="relative h-120 rounded-2xl">
                
                    <img src="{{ Storage::url($post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover rounded-2xl">
                
                
            </div>

            <!-- Article Header -->
            <div class="py-8">
                <div class="flex flex-wrap items-center gap-4 mb-6 font-Funnel">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ $post->tag }}
                    </span>
                    @if(isset($post->featured) && $post->featured)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                            Featured
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6 font-Funnel leading-tight">
                    {{ $post->title  }}
                </h1>

                <div class="flex items-center justify-between flex-wrap gap-4 mb-8 mt-6 pb-8  border-b border-gray-200">
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                <img src="{{asset('images/logo.svg')}}" class="h-8 w-8" />
                            </div>
                        </div>
                        <div class="font-VietanamPro">
                            <p class="text-gray-900 font-medium font-Funnel text-sm">{{ $post->author}}</p>
                            <p class="text-gray-500 font-VietanamPro text-xs">Car Rental Service Provider In Guwahati</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-6 text-sm text-gray-500">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ isset($post->created_at) ? date('M d, Y', strtotime($post->created_at)) : 'Dec 15, 2024' }}
                        </div>
                         
                    </div>
                </div>

                <!-- Article Content -->
                <div class="prose-custom">
                    {!! $post->content!!}
                </div>

                <!-- Article Footer -->
                <div class="mt-12 pt-8 border-t border-gray-200">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-700 text-sm font-VietanamPro">Share This Article:</span>
                            <div class="flex space-x-3">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ route('blogpost.show', ['post' => $post->slug]) }}" class="text-gray-500 hover:text-blue-500 transition-colors">
                                 <i class="fa-brands fa-facebook fa-lg"></i>
                                </a>
                                <a href="https://x.com/intent/tweet?url={{ route('blogpost.show', ['post' => $post->slug]) }}" class="text-gray-500 hover:text-blue-600 transition-colors">
                                   <i class="fa-brands fa-twitter fa-lg"></i>
                                </a>
                                <a href="https://wa.me/?text={{ route('blogpost.show', ['post' => $post->slug]) }}" class="text-gray-500 hover:text-blue-400 transition-colors">
                                   <i class="fa-brands fa-whatsapp fa-lg"></i>
                                </a>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 font-VietanamPro">
                            <a href="{{route('index')}}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <i class="fa-solid fa-heart text-rose-500 mr-2"></i>
                                Start Booking
                            </a>
                            <a href="{{route('register')}}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                              <i class="fa-regular fa-user-plus mr-2"></i>
                                Join Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </article>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Recent Posts -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8  ">
                    <h3 class="text-md font-bold text-gray-900 mb-4 font-Funnel">Recent Posts</h3>
                    @if($sidebarRecentPosts->isEmpty())
                        <p class="text-gray-500 text-sm font-VietanamPro">No Recent Posts!</p>
                    @else
                        <div class="space-y-4">
                            @foreach($sidebarRecentPosts as $post)
                               <a href="{{ route('blogpost.show', ['post' => $post->slug]) }}" class="inline-block">
                            <div class="flex space-x-3">
                                <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-purple-500 rounded-lg flex-shrink-0">
                                    @if($post->thumbnail)
                                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover rounded-lg">
                                    @endif
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900 mb-1">{{ Str::limit($post->title, 40) }}</h4>
                                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </a>
                            @endforeach
                        </div>
                    @endif
                </div>







                
            </div>
        </div>
    </div>
</section>


@include('website.partials.footer') 
@endsection
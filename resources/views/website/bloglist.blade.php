@extends('website.layouts.main') 
@section('title', 'GoRidez Blog – Tips & Travel Guides')
@section('bodyID', 'Blog')
@section('websitecontent')  
@include('website.partials.nav')
<style>
    .pagination p {
        display:none;
    }
</style>


 <!-- Hero Section -->
   <!-- Hero Section -->
<section
    class="relative bg-no-repeat bg-cover  text-white min-h-85 flex items-center justify-center"
    style="background-image: url('{{ asset('images/bloglanding.webp') }}');"
>
    <!-- Black Overlay -->
    <div class="absolute inset-0 bg-black opacity-20 z-0"></div>

    <!-- Centered Content -->
    <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl md:text-6xl font-bold mb-4 font-Poppins">
            Goridez Blogs
        </h1>
        <button class="bg-white text-blue-600 px-8 py-3 mt-5 text-sm rounded-full font-semibold hover:bg-gray-100 transition duration-300 font-Funnel ">
            Explore Articles <i class="fa-regular fa-circle-caret-down ml-1"></i>
        </button>
    </div>
</section>





<!-- Main Content -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Blog Posts -->
            <div class="lg:col-span-2">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 font-Funnel"><i class="fa-regular mr-1 fa-book-open-reader"></i> Recent Articles</h2>
                </div>

                @if($recentPosts->isEmpty())
                    <article class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow duration-300">
            <!-- Placeholder Image Area -->
            <div class="mb-4 overflow-hidden rounded-lg bg-gradient-to-br from-gray-100 to-gray-200 h-88 flex items-center justify-center relative">
                <div class="text-center">
                    <!-- Decorative Icons -->
                    <div class="flex justify-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-purple-200 rounded-full animate-pulse"></div>
                        <div class="w-6 h-6 bg-indigo-200 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                        <div class="w-10 h-10 bg-purple-300 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                    </div>
                    
                    <!-- Main Icon -->
                    <div class="w-16 h-16 mx-auto mb-4 bg-white rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    
                    <p class="text-blue-600 text-sm font-VietanamPro">No stories to tell... yet</p>
                </div>
                
                <!-- Floating decorative elements -->
                <div class="absolute top-4 right-4 w-3 h-3 bg-purple-200 rounded-full animate-bounce"></div>
                <div class="absolute bottom-6 left-6 w-2 h-2 bg-indigo-200 rounded-full animate-bounce" style="animation-delay: 1s"></div>
            </div>
            
            <!-- Tag and Date Area -->
            <div class="flex items-center mb-4">
                <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded">Coming Soon</span>
                <span class="text-gray-500 text-xs font-Poppins ml-4">Stay tuned</span>
            </div>
            
            <!-- Title -->
            <h3 class="text-xl font-bold text-gray-800 mb-3 font-Funnel">No Posts Available Right Now</h3>
            
            <!-- Description -->
            <p class="text-gray-500 mb-4 text-sm font-VietanamPro">We're working hard to bring you amazing content. Check back soon for inspiring stories, helpful tips, and engaging articles that you'll love to read.</p>
            
            <!-- Author and Action Area -->
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-gradient-to-br from-purple-200 to-indigo-200 rounded-full mr-3 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span class="text-sm text-gray-600 font-Funnel">Content Team</span>
                </div>
                <button class="text-purple-600 hover:text-purple-800 font-medium flex items-center transition-colors duration-300 font-Funnel text-sm cursor-not-allowed">
                    Coming Soon
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </button>
            </div>
        </article>
                @else
                    <div class="space-y-8">
                        @foreach($recentPosts as $post)
                        <article class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow duration-300">
                            @if($post->thumbnail)
                            <div class="mb-4 overflow-hidden rounded-lg">
                                <img 
                                    src="{{ asset('storage/' . $post->thumbnail) }}" 
                                    alt="{{ $post->title }}" 
                                    class="w-full h-88 object-cover hover:scale-105 transition-transform duration-300"
                                >
                            </div>
                            @endif
                            
                            <div class="flex items-center mb-4">
                                <span class="bg-purple-100 font-VietanamPro text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded"><i class="fa-regular fa-location-dot"></i> {{ $post->tag }}</span>
                                <span class="text-gray-500 text-xs font-Poppins ml-4"><i class="fa-regular fa-earth-africa"></i> {{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}</span>
                            </div>
                            
                            <h3 class="text-xl font-bold text-gray-800 mb-3 font-Funnel">{{ $post->title }}</h3>
                            
                            <p class="text-gray-500 mb-4 text-sm font-VietanamPro">{{ Str::limit($post->description, 200) }}</p>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gray-300 rounded-full mr-3"></div>
                                    <span class="text-sm text-gray-600 font-Funnel">{{ $post->author }}</span>
                                </div>
                                <a href="{{ route('blogpost.show', ['post' => $post->slug]) }}"  class="text-purple-600 hover:text-purple-800 font-medium flex items-center transition-colors duration-300 font-Funnel text-sm">
                                    Read More
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 transition-transform duration-300 hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-center mt-12 pagination">
                        {{ $recentPosts->links() }}
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Recent Posts -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8 mt-12">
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







                <!-- Newsletter -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl p-6 text-white">
                    <h3 class="text-lg font-bold mb-4 font-Funnel">Subscribe to Newsletter</h3>
                    <p class="text-blue-100 text-sm mb-4 font-Poppins">Get the latest articles and updates delivered directly to your inbox.</p>
                    <form class="newsletterForm">
                       
                        <div class="space-y-3">
                            <input type="email" name="email" required placeholder="Your Email Address" class="placeholder:text-sm font-Poppins w-full px-4 py-2 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-white">
                            <button type="submit" class="w-full bg-white text-blue-600 py-2 rounded-lg font-semibold hover:bg-gray-100 transition duration-300 font-Funnel">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 

@if(!$featuredPosts->isEmpty())
<!-- Featured Posts -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4 font-Funnel">Featured Posts</h2>
         </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @foreach($featuredPosts as $post)
            <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="h-64 bg-gradient-to-r from-blue-500 to-purple-600">
                    @if($post->thumbnail)
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $post->tag }}</span>
                        <span class="text-gray-500 text-sm ml-4">{{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $post->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($post->description, 150) }}</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-gray-300 rounded-full mr-3"></div>
                            <span class="text-sm text-gray-600">{{ $post->author }}</span>
                        </div>
                        <a  href="{{ route('blogpost.show', ['post' => $post->slug]) }}"  class="text-primary hover:text-blue-700 font-medium">Read More →</a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif --}}


@include('website.partials.footer') 
@endsection
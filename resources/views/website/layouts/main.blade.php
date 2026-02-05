<!DOCTYPE html> <html lang="en"> <head>
    
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <meta 
    http-equiv="X-UA-Compatible" content="ie=edge">
  
@php
    
    $metaData = [ 'index' => [
            'title' => 'Self Drive Car Rental Service in Guwahati', 'description' => 'Looking for a Self Drive 
            Car Rental Service in Guwahati? Go Ridez offers reliable, affordable, and flexible car rentals with 
            a wide range of vehicles to suit your travel needs',
        ], 'tariff' => [
            'title' => 'Self Drive Car Rental Service in Jorhat',
             'description' => 'Book self drive car rental service in Jorhat instantly. Enjoy hassle-free 
        rentals, flexible plans & zero hidden charges. Drive on your terms!', ], 'twowheelertariff' => [
            'title' => 'Bike and Scooty Rental in Guwahati', 'description' => 'Need a two-wheeler on rent? Our 
            Bike and Scooty Rental in Guwahati gives you the best prices. Quick booking, clean rides, and no 
            hidden costs!',
        ], 'rentwithdriver' => [
            'title' => 'Car Rental With Driver in Guwahati', 'description' => 'Book car rental with driver in 
            Guwahati for local or outstation travel. Comfortable rides, professional drivers, and easy booking 
            at great rates!',
        ], 'tempotraveller' => [
            'title' => 'Tempo Traveller Rental Service in Guwahati', 'description' => 'Looking for tempo 
            traveller rental service in Guwahati? Get clean, spacious vehicles with experienced drivers at 
            great rates. Ideal for group travel!',
        ], 'aboutus' => [
            'title' => 'Car Rental Services In Guwahati', 'description' => 'Reliable car rental services in 
            Guwahati, Assam. Choose from a wide range of vehicles at affordable rates. Easy booking, flexible 
            plans!',
        ], 'contactus' => [
            'title' => 'Contact us for Car Rental Service', 'description' => 'Contact us for reliable car 
            rental services in Guwahati, Assam. Choose from a wide range of vehicles at affordable rates. Easy 
            booking, flexible plans!',
        ], 'urbania' => [
            'title' => 'Force Urbania Rental Service in Guwahati', 'description' => 'Reliable and affordable 
            Force Urbania rental service in Guwahati. Book Urbania for local travel, events, or group tours. 
            Comfort and convenience guaranteed!',
        ], 'terms' => [
            'title' => 'GoRidez Terms & Conditions - Self-Drive Car Rental Policies', 'description' => 'Read 
            GoRidez\'s terms and conditions for using our self drive car rental service. Know your rights, 
            responsibilities, and rental agreement details.',
        ], 'privacy' => [
            'title' => 'GoRidez Privacy Policy - Your Data and Information Safety', 'description' => 'Learn how 
            GoRidez protects your personal information. Read our privacy policy covering data usage, 
            collection, and your rights as a self drive car rental user.',
        ], 'refunds' => [
            'title' => 'GoRidez Refunds – Easy, Quick & Transparent Policy', 'description' => 'GoRidez offers 
            smooth, transparent refunds to keep your journeys worry-free and flexible.',
        ], 'faqs' => [
            'title' => 'FAQs - Self Drive Car Rental Service in Guwahati', 'description' => 'Find answers to 
            common questions about GoRidez car rental services in Guwahati. Learn about booking, pricing, 
            policies, and more.',
        ], 'blogs' => [
            'title' => 'GoRidez Blog – Tips & Travel Guides', 'description' => 'Discover expert tips, travel 
            guides, and insights on self-drive car rentals to make your journeys safer, smoother, and more 
            memorable with GoRidez.',
        ]
         
    ];

    
    $currentRoute = Route::currentRouteName();
     
    $defaults = [ 'title' => 'Self Drive Car Rental Service in Guwahati - Go Ridez', 'description' => 'Looking 
        for a Self Drive Car Rental Service in Guwahati? Go Ridez offers reliable, affordable, and flexible car 
        rentals with a wide range of vehicles to suit your travel needs',
    ];
 
       $title = $meta['title'] ?? $metaData[$currentRoute]['title'] ?? $defaults['title']; $description = 
    $meta['description'] ?? $metaData[$currentRoute]['description'] ?? $defaults['description']; $ogImage = 
    $meta['ogImage'] ?? asset('images/logo.png'); $currentRoute = request()->route()->getName(); $parameters = 
    request()->route()->parameters();

    $canonical = route($currentRoute, $parameters);
 


   
    


@endphp

<!-- Primary Meta Tags --> <meta name="title" content=" {{$title}}"> <meta name="description" content="{{ 
$description }}"> <link rel="canonical" href="{{ $canonical }}" />

<!-- Open Graph / Facebook --> <meta property="og:type" content="website" /> <meta property="og:url" 
content="{{ $canonical }}" /> <meta property="og:title" content=" {{$title}}" /> <meta 
property="og:description" content="{{ $description }}" /> <meta property="og:image" content="{{ $ogImage }}" /> 
<meta property="og:site_name" content="GoRidez" />

<!-- Twitter --> <meta name="twitter:card" content="summary_large_image" /> <meta name="twitter:site" 
content="@goridez" /> <meta name="twitter:url" content="{{ $canonical }}" /> <meta name="twitter:title" 
content=" {{$title}}" /> <meta name="twitter:description" content="{{ $description }}" /> <meta 
name="twitter:image" content="{{ $ogImage }}" />

<!-- CSRF Token --> <meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Page Title --> <title>{{$title}}</title>

<!-- Additional Resources --> @if($currentRoute === 'contactus')
    <link href="https://tiles.locationiq.com/v3/libs/leaflet/1.8.0/leaflet.css" rel="stylesheet" 
    type="text/css"/> <script type="text/javascript" 
    src="https://tiles.locationiq.com/v3/libs/leaflet/1.8.0/leaflet.js"></script>
@endif

@if($currentRoute !== 'index') <link href="{{ asset('css/all.css') }}" rel="stylesheet">
@endif

<!-- Common Stylesheets --> <link 
href="https://fonts.googleapis.com/css2?family=Mona+Sans:ital,wght@0,200..900;1,200..900&display=swap" 
rel="stylesheet"> <link 
href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" 
rel="stylesheet"> <link 
href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@300..800&display=swap" rel="stylesheet"> 
<link rel="stylesheet" 
href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"> <link 
rel="stylesheet" 
href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"> <link 
href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" 
rel="stylesheet"> <link href="https://cdn.jsdelivr.net/npm/vanilla-calendar-pro/styles/index.css" 
rel="stylesheet"> <link rel="icon" href="{{asset('favicon.ico')}}" type="image/x-icon">


   
   <script type="application/ld+json"> {
  "@context": "https://schema.org", "@type": "BreadcrumbList", "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.goridez.com"
    },
    { "@type": "ListItem", "position": 2, "name": "Tariff", "item": "https://www.goridez.com/tariff"
    },
     { "@type": "ListItem", "position": 3, "name": "Car Rental With Driver", "item": 
      "https://www.goridez.com/car-rental-with-driver-service-guwahati"
    },
     { "@type": "ListItem", "position": 4, "name": "Tempo Traveller Rental", "item": 
      "https://www.goridez.com/tempo-traveller-rental-service-guwahati"
    },
     { "@type": "ListItem", "position": 5, "name": "Two Wheeler Tariff", "item": 
      "https://www.goridez.com/bike-scooty-rent-guwahati"
    },
    { "@type": "ListItem", "position": 6, "name": "About Us", "item": "https://www.goridez.com/about-us"
    },
    { "@type": "ListItem", "position": 7, "name": "Contact Us", "item": "https://www.goridez.com/contactus"
    }
  ]
}
</script>

<!-- Google tag (gtag.js) --> <script async 
src="https://www.googletagmanager.com/gtag/js?id=G-8L2RN4JVQS"></script> <script>
  window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new 
  Date());

  gtag('config', 'G-8L2RN4JVQS'); </script>
 
    @vite('resources/css/app.css') @routes
   
    @yield('customcss','')

</head>

<body id="@yield('bodyID')"> <button
  type="button" class="fixed bottom-8 right-8 z-50 flex items-center justify-center w-14 h-14 bg-blue-500 p-3 
  text-xs font-medium uppercase leading-tight shadow-xl transition-all duration-300 
  ease-[cubic-bezier(0.4,0,0.2,1)] text-white focus:outline-none rounded-full group" id="contact-popup"> <span 
  class="flex items-center justify-center transform transition-transform duration-300">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide 
  lucide-message-square-more-icon lucide-message-square-more"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 
  2-2h14a2 2 0 0 1 2 2z"/><path d="M8 10h.01"/><path d="M12 10h.01"/><path d="M16 10h.01"/></svg> </span>
  
  <!-- Floating options --> <div id="action-options" class="absolute right-1 bottom-full mb-6 flex-col gap-3 
  opacity-0 invisible translate-y-4 transition-all duration-300 ease-[cubic-bezier(0.4,0,0.2,1)]">
    <a style="box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;" target="_blank" 
      href="https://wa.me/+918761080440" class="w-13 h-13 bg-[#25D366] mb-3 rounded-full flex items-center 
      justify-center transition-all duration-300 hover:-translate-y-1"> <svg class="size-6.5" fill="#ffffff" 
      viewBox="0 0 32.00 32.00" version="1.1" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff" 
      stroke-width="0.48"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" 
      stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>whatsapp</title> 
      <path d="M26.576 5.363c-2.69-2.69-6.406-4.354-10.511-4.354-8.209 0-14.865 6.655-14.865 14.865 0 2.732 
      0.737 5.291 2.022 7.491l-0.038-0.070-2.109 7.702 7.879-2.067c2.051 1.139 4.498 1.809 7.102 
      1.809h0.006c8.209-0.003 14.862-6.659 14.862-14.868 0-4.103-1.662-7.817-4.349-10.507l0 0zM16.062 
      28.228h-0.005c-0 0-0.001 0-0.001 0-2.319 0-4.489-0.64-6.342-1.753l0.056 0.031-0.451-0.267-4.675 1.227 
      1.247-4.559-0.294-0.467c-1.185-1.862-1.889-4.131-1.889-6.565 0-6.822 5.531-12.353 12.353-12.353s12.353 
      5.531 12.353 12.353c0 6.822-5.53 12.353-12.353 12.353h-0zM22.838 
      18.977c-0.371-0.186-2.197-1.083-2.537-1.208-0.341-0.124-0.589-0.185-0.837 0.187-0.246 0.371-0.958 
      1.207-1.175 1.455-0.216 0.249-0.434 0.279-0.805 0.094-1.15-0.466-2.138-1.087-2.997-1.852l0.010 
      0.009c-0.799-0.74-1.484-1.587-2.037-2.521l-0.028-0.052c-0.216-0.371-0.023-0.572 0.162-0.757 0.167-0.166 
      0.372-0.434 0.557-0.65 0.146-0.179 0.271-0.384 0.366-0.604l0.006-0.017c0.043-0.087 0.068-0.188 
      0.068-0.296 0-0.131-0.037-0.253-0.101-0.357l0.002 
      0.003c-0.094-0.186-0.836-2.014-1.145-2.758-0.302-0.724-0.609-0.625-0.836-0.637-0.216-0.010-0.464-0.012-0.712-0.012-0.395 
      0.010-0.746 0.188-0.988 0.463l-0.001 0.002c-0.802 0.761-1.3 1.834-1.3 3.023 0 0.026 0 0.053 0.001 
      0.079l-0-0.004c0.131 1.467 0.681 2.784 1.527 3.857l-0.012-0.015c1.604 2.379 3.742 4.282 6.251 5.564l0.094 
      0.043c0.548 0.248 1.25 0.513 1.968 0.74l0.149 0.041c0.442 0.14 0.951 0.221 1.479 0.221 0.303 0 
      0.601-0.027 0.889-0.078l-0.031 0.004c1.069-0.223 1.956-0.868 2.497-1.749l0.009-0.017c0.165-0.366 
      0.261-0.793 0.261-1.242 0-0.185-0.016-0.366-0.047-0.542l0.003 
      0.019c-0.092-0.155-0.34-0.247-0.712-0.434z"></path> </g></svg>
    </a> <a style="box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;" href="tel:+918761080440" class="w-13 
    h-13 bg-sky-500 rounded-full flex items-center justify-center transition-all duration-300 
    hover:-translate-y-1">
      <svg class="size-6.5 text-white" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 
    24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
    class="lucide lucide-headset-icon lucide-headset"><path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 
    1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z"/><path d="M21 16v2a4 
    4 0 0 1-4 4h-5"/></svg> </a>
  </div> </button>

 
  
 @yield('websitecontent')

  

<script src="https://preline.co/assets/js/hs-apexcharts-helpers.js" defer></script> <script 
src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" defer></script> 
@vite('resources/js/app.js')
 
</body> </html>


<div class="w-full z-20 max-w-md bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.12)] overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
    <!-- Image Container -->
    <div class="relative h-56 overflow-hidden ">
      <img src="{{$image}}" alt="Toyota Innova Crysta" class="w-full h-full bg-white object-cover transition-transform duration-500 ease-in-out hover:scale-105">

      <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/20 blur-xl to-transparent p-4 text-white font-VietanamPro"> 
    </div>
      
      <!-- Price Tag -->
      <div class="text-sm absolute bottom-4 left-4 bg-white bg-opacity-90 text-GoridezRed font-bold py-2 px-4 rounded-xl shadow-md">
        {{$rate}} <span class="text-xs text-gray-500">/day</span>
      </div>
    </div>
    
    <!-- Content Section -->
    <div class="p-6">
      <!-- Header with Title and Rating -->
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold text-gray-800 font-Funnel">{{$name}}</h2>
        
      </div>
       
      <!-- Features Grid -->
      <div class="grid grid-cols-2 gap-3 mb-6 sm:grid-cols-2 font-VietanamPro">
        <!-- Feature 1 -->
        <div class="flex items-center p-2.5 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
          <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 mr-3">
            <i class="fa-regular fa-users"></i>
          </div>
          <div>
            <p class="font-medium text-gray-800 text-sm">{{$seat}} Seater</p>
            <p class="text-[10px] text-gray-500">Spacious interior</p>
          </div>
        </div>
        
        <!-- Feature 2 -->
        <div class="flex items-center p-2.5 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
          <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-green-50 text-green-500 mr-3">
            <i class="fa-regular fa-gas-pump"></i>
          </div>
          <div>
            <p class="font-medium text-gray-800 text-sm">{{$fuel}}</p>
            <p class="text-[10px] text-gray-500">Fuel efficient</p>
          </div>
        </div>
        
        <!-- Feature 3 -->
        <div class="flex items-center p-2.5 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
          <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-cyan-50 text-cyan-500 mr-3">
            <i class="fa-regular fa-snowflake"></i>
          </div>
          <div>
            <p class="font-medium text-gray-800 text-sm">AC</p>
            <p class="text-[10px] text-gray-500">Climate control</p>
          </div>
        </div>
        
        <!-- Feature 4 -->
        <div class="flex items-center p-2.5 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
          <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-violet-50 text-violet-500 mr-3">
            <i class="fa-regular fa-music"></i>
          </div>
          <div>
            <p class="font-medium text-gray-800 text-sm">Music</p>
            <p class="text-[10px] text-gray-500">Premium audio</p>
          </div>
        </div>
      </div>
      
      <!-- Amenities Section -->
      <div class="bg-gray-50 p-4 rounded-2xl mb-6 font-Poppins">
        <h3 class="flex items-center text-gray-700 font-semibold mb-3 text-xs">
          <i class="fa-duotone fa-check-circle text-green-500 mr-2"></i>
          Comfort & Amenities
        </h3>
        
        <div class="grid grid-cols-2 gap-y-2 gap-x-4 ">
          <div class="flex items-center text-green-500 text-xs">
            <i class="fas fa-check mr-2"></i>
            <span class="text-gray-600">Push Back Seats</span>
          </div>
          <div class="flex items-center text-green-500 text-xs">
            <i class="fas fa-check mr-2"></i>
            <span class="text-gray-600">Comfortable Journey</span>
          </div>
          <div class="flex items-center text-green-500 text-xs">
            <i class="fas fa-check mr-2"></i>
            <span class="text-gray-600">Fully Air Conditioned</span>
          </div>
          <div class="flex items-center text-green-500 text-xs">
            <i class="fas fa-check mr-2"></i>
            <span class="text-gray-600">Ample Luggage Space</span>
          </div> 
          
        </div>
      </div>
       
      <!-- Buttons -->
      <div class="flex gap-3">
        <a  class="flex-1 flex items-center justify-center gap-2 bg-rose-50 text-GoridezRed font-medium py-3 px-4 rounded-3xl hover:bg-rose-100 transition-colors text-sm"  aria-haspopup="dialog" aria-expanded="false" aria-controls="{{$detailsID}}-modal" data-hs-overlay="#{{$detailsID}}-modal">
          <i class="fas fa-info-circle"></i>
          <span>Details</span>
        </a>
        <a href="https://wa.me/+918761080440" target="_blank" class="flex-1 flex items-center justify-center gap-2 bg-GoridezRed text-white font-medium py-2 px-4 rounded-3xl  transition-colors text-xs">
          <i class="fas fa-paper-plane"></i>
          <span>Enquire Now</span>
        </a>
      </div>
    </div>
  </div>



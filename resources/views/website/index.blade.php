@extends('website.layouts.main') 

@section('customcss')
<style>
  .container-progress {  
    display: flex; 
    align-items: center;
    justify-content: center;
    min-height:60vh; 

}
@media only screen and (max-width: 600px) {
  .container-progress {
    min-height: 20vh; 
  }
}
.infinite {
    position: relative;
    width: 80%;
    margin:0 auto;
    height: 70px;
    background: #525252;
    transform-origin: bottom;
    transform-style: preserve-3d;
    transform: perspective(500px) rotateX(30deg);
}
.infinite::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    transform: translateY(-50%);
    width: 100%;
    height: 4px;
    background: #f00;
    background: linear-gradient(90deg,#fff 0%, #fff 70%, #525252 70%, #525252 100%);
    background-size: 120px;
    animation: animateroad 1s linear infinite;
}
@keyframes animateroad {
    0% {
        background-position: 0;
    }
    100% {
        background-position: -120px;
    }
}
.infinite::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 10px;
    background: #333;
    bottom: -10px;
    transform-origin: top;
    transform: perspective(500px) rotateX(-25deg);
}
@keyframes move {
            0% { transform: translateX(9rem); opacity: 0; }
            12% {   opacity: 1; }
            92% { opacity: 1; }   
            100% { transform: translateX(65rem); opacity: 0; }
        }

        .animate-move {
            animation: move 7s linear infinite;
        }
 
  
   
        .owl-nav {
    display: none !important; 
}  

@keyframes gradientFlow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    .festival-gradient {
      background: linear-gradient(90deg, #ff9900, #f83600, #fe8c00, #f83600, #ff9900);
      background-size: 300% 300%;
      animation: gradientFlow 8s ease infinite;
    }
    
    @keyframes floating {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-5px); }
      100% { transform: translateY(0px); }
    }
    .floating {
      animation: floating 3s ease-in-out infinite;
    }
    
    .diya-flicker {
      filter: drop-shadow(0 0 5px rgba(255, 223, 0, 0.7));
      animation: flicker 3s ease-in-out infinite;
    }
    
    @keyframes flicker {
      0% { opacity: 1; }
      25% { opacity: 0.8; }
      50% { opacity: 1; }
      75% { opacity: 0.9; }
      100% { opacity: 1; }
    }
    
    .button-shine {
      position: relative;
      overflow: hidden;
    }
    
    .button-shine::after {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
      transform: rotate(30deg);
      animation: shine 4s infinite linear;
    }
    
    @keyframes shine {
      0% { transform: translateX(-100%) rotate(30deg); }
      100% { transform: translateX(100%) rotate(30deg); }
    }

    .heading_title .offers-text {
  position: relative;
  display: inline-block;
  padding-right: 30px; /* Add space for the decoration */
}

.heading_title .offers-text:before {
  content: "";
  position: absolute;
  width: 38px;
  height: 50px;
  right: 16px;
  top: -18px;
  background-image: url("{{ asset('images/tiny.svg') }}");
  background-size: contain;
  background-repeat: no-repeat;
  z-index: 1;
}

.coupon_cutout
{
  /* -webkit-mask-image: radial-gradient(circle at 10px, transparent 10px, red 10.5px);
-webkit-mask-position: -10px;
-webkit-mask-size: 100% 52px; */
-webkit-mask-image: radial-gradient(circle at 20px 20px, transparent 20px, red 20.5px);
-webkit-mask-position: -20px -20px;
}
  .typing-cursor {
            animation: blink 1s infinite;
        }
        
        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }
        
        .typing-text {
            min-height: 3rem;
        }
        
        /* Custom colors for the design */
        .bg-GoridezRed {
            background-color: #dc2626;
        }
        
        .text-GoridezRed {
            color: #dc2626;
        }
</style>
@endsection

@section('bodyID', 'home')
@section('websitecontent')
 
@if(false)
  <div class="festival-gradient relative overflow-hidden py-2">
    <!-- Small decorative elements -->
    <div class="absolute inset-0 flex justify-between items-center pointer-events-none">
      <div class="w-full h-full flex justify-around items-center overflow-hidden opacity-20">
        <!-- Rangoli patterns -->
        <svg viewBox="0 0 100 100" class="h-16 w-16 text-yellow-100 floating" style="animation-delay: 0.2s">
          <circle cx="50" cy="50" r="45" fill="none" stroke="currentColor" stroke-width="2"/>
          <circle cx="50" cy="50" r="35" fill="none" stroke="currentColor" stroke-width="2"/>
          <circle cx="50" cy="50" r="25" fill="none" stroke="currentColor" stroke-width="2"/>
          <path d="M50 5 L50 95 M5 50 L95 50 M15 15 L85 85 M15 85 L85 15" stroke="currentColor" stroke-width="1"/>
        </svg>
        <svg viewBox="0 0 100 100" class="h-12 w-12 text-yellow-100 floating" style="animation-delay: 0.5s">
          <path d="M50 10 L90 50 L50 90 L10 50 Z" fill="none" stroke="currentColor" stroke-width="2"/>
          <path d="M25 25 L75 25 L75 75 L25 75 Z" fill="none" stroke="currentColor" stroke-width="2"/>
          <circle cx="50" cy="50" r="15" fill="none" stroke="currentColor" stroke-width="2"/>
        </svg>
        <svg viewBox="0 0 100 100" class="h-16 w-16 text-yellow-100 floating" style="animation-delay: 0.8s">
          <path d="M50,10 L60,40 L90,50 L60,60 L50,90 L40,60 L10,50 L40,40 Z" fill="none" stroke="currentColor" stroke-width="2"/>
        </svg>
        <svg viewBox="0 0 100 100" class="h-12 w-12 text-yellow-100 floating" style="animation-delay: 1.1s">
          <circle cx="50" cy="50" r="40" fill="none" stroke="currentColor" stroke-width="2"/>
          <path d="M30,30 Q50,10 70,30 Q90,50 70,70 Q50,90 30,70 Q10,50 30,30 Z" fill="none" stroke="currentColor" stroke-width="2"/>
        </svg>
        <svg viewBox="0 0 100 100" class="h-16 w-16 text-yellow-100 floating" style="animation-delay: 1.4s">
          <circle cx="50" cy="50" r="45" fill="none" stroke="currentColor" stroke-width="2"/>
          <circle cx="50" cy="50" r="35" fill="none" stroke="currentColor" stroke-width="2"/>
          <circle cx="50" cy="50" r="25" fill="none" stroke="currentColor" stroke-width="2"/>
          <path d="M50 5 L50 95 M5 50 L95 50 M15 15 L85 85 M15 85 L85 15" stroke="currentColor" stroke-width="1"/>
        </svg>
      </div>
    </div>
    
    <!-- Content container -->
    <div class="container mx-auto px-4 relative z-10 flex items-center justify-between">
      <!-- Left side with offer details and icon -->
      <div class="flex items-center gap-3">
        <!-- Diya icon with glow effect -->
        <div class="hidden sm:flex items-center justify-center   rounded-full p-2 diya-flicker">
          <svg class="w-10 h-10"  version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 483.512 483.512" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <polygon style="fill:#FCB641;" points="475.512,241.691 421.2,289.571 444.016,358.283 372.952,372.267 358.336,443.203 289.76,419.915 241.752,474.131 193.752,419.915 125.168,443.203 110.552,372.259 39.488,358.275 62.312,289.563 8,241.691 62.312,193.819 39.488,125.107 110.56,111.123 125.176,40.187 193.752,63.467 241.752,9.259 289.76,63.475 358.336,40.187 372.952,111.131 444.024,125.115 421.2,193.827 "></polygon> <path style="fill:#732b2b;" d="M241.752,482.131c-2.288,0-4.472-0.984-5.992-2.696l-44.48-50.232l-63.544,21.568 c-2.168,0.728-4.56,0.512-6.544-0.632c-1.992-1.144-3.392-3.08-3.856-5.328l-13.544-65.728l-65.848-12.96 c-2.256-0.44-4.208-1.832-5.368-3.816c-1.16-1.984-1.408-4.368-0.68-6.552l21.152-63.688L2.712,247.699 c-1.72-1.512-2.712-3.704-2.712-6s0.992-4.488,2.712-6l50.336-44.376l-21.152-63.696c-0.72-2.176-0.472-4.568,0.68-6.552 c1.152-1.984,3.112-3.376,5.368-3.816l65.848-12.96l13.544-65.72c0.464-2.248,1.864-4.184,3.856-5.328 c1.992-1.152,4.376-1.376,6.544-0.632l63.536,21.568l44.48-50.232c3.032-3.432,8.944-3.432,11.976,0l44.48,50.232l63.544-21.568 c2.176-0.736,4.552-0.504,6.544,0.632s3.4,3.08,3.856,5.328l13.544,65.728l65.84,12.96c2.248,0.44,4.2,1.832,5.368,3.816 c1.16,1.984,1.4,4.368,0.68,6.552l-21.16,63.696l50.344,44.368c1.76,1.512,2.744,3.704,2.744,6c0,2.296-0.984,4.488-2.712,6 l-50.344,44.368l21.16,63.696c0.72,2.176,0.48,4.568-0.68,6.552c-1.168,1.984-3.12,3.376-5.368,3.816l-65.848,12.96l-13.544,65.72 c-0.464,2.248-1.864,4.184-3.856,5.328s-4.376,1.376-6.544,0.632l-63.536-21.568l-44.48,50.232 C246.224,481.147,244.04,482.131,241.752,482.131z M193.752,411.923c2.248,0,4.448,0.952,5.992,2.696l42.016,47.448l42.016-47.448 c2.144-2.408,5.512-3.312,8.56-2.272l59.992,20.368l12.792-62.056c0.648-3.16,3.136-5.616,6.288-6.232l62.168-12.232l-19.96-60.096 c-1.008-3.04-0.104-6.4,2.304-8.52l47.504-41.872l-47.504-41.872c-2.408-2.12-3.312-5.48-2.304-8.52l19.96-60.096l-62.16-12.232 c-3.16-0.624-5.64-3.08-6.288-6.232l-12.792-62.064l-60,20.368c-3.056,1.048-6.432,0.144-8.56-2.272l-42.024-47.464l-42.016,47.448 c-2.128,2.416-5.512,3.328-8.56,2.272l-60-20.368l-12.792,62.056c-0.656,3.16-3.128,5.616-6.296,6.232l-62.16,12.232l19.96,60.096 c1.008,3.04,0.104,6.4-2.304,8.52L20.08,241.683l47.504,41.864c2.408,2.12,3.32,5.48,2.304,8.52l-19.96,60.096l62.16,12.232 c3.168,0.624,5.64,3.08,6.296,6.232l12.792,62.064l60-20.368C192.016,412.059,192.888,411.923,193.752,411.923z"></path> <circle style="fill:#FDC567;" cx="241.752" cy="244.339" r="133.64"></circle> <path style="fill:#732b2b;" d="M241.752,385.979c-78.104,0-141.64-63.536-141.64-141.64s63.536-141.64,141.64-141.64 s141.64,63.536,141.64,141.64C383.392,322.435,319.856,385.979,241.752,385.979z M241.752,118.699 c-69.28,0-125.64,56.36-125.64,125.64s56.368,125.64,125.64,125.64c69.28,0,125.64-56.36,125.64-125.64 S311.032,118.699,241.752,118.699z"></path> </g></svg>
          {{-- <svg viewBox="0 0 128 128" class="w-12 h-12" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--noto" preserveAspectRatio="xMidYMid meet" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M56.1 81.32c-.6.24-52.2.39-52.2.39s-1.02 6.57 2.98 15.1c2.7 5.75 7.07 13.65 12.75 18.35c3.46 2.86 10.84 9.29 29.55 9.41c20.38.13 28.12-9.18 32.53-13.35s10.61-12.99 15.13-17.4s9.41-7.39 9.77-11.56c.36-4.17-2.74-4.29-2.74-4.29L56.1 81.32z" fill="#891e0d"></path><path d="M48.95 106.82c20.49-.82 27.29-8.1 40.99-16.33c11.74-7.04 16.21-9.65 16.21-11.44s-10.79-5.11-17.04-7.98c-8.82-4.05-21.81-11.8-44.69-11.92c-19.67-.1-40.56 7.87-40.56 23.12c.01 15.49 25.32 25.34 45.09 24.55z" fill="#d75010"></path><path d="M35.79 67.38l-9.91 2.34l-10.66 6.08l-1.17 6.82l1.81 2.98l66.29.96l9.06-6.29s-3.52-1.81-4.16-2.24c-.64-.43-24.3-8.42-24.62-8.31c-.32.11-26.64-2.34-26.64-2.34z" fill="#fe9700"></path><path d="M15.54 86.99s.85-3.75 5.33-7.14c4.37-3.3 11.34-6.55 25.21-5.89c12.77.61 22.32 5.03 26.9 8.02c4.58 2.98 7.99 5.44 7.99 5.44l-13.32 6.82l-16.52 4.16s-23.34-2.34-24.41-3.3c-1.06-.97-11.18-8.11-11.18-8.11z" fill="#d85f11"></path><path d="M26.07 93.72s-.07-.05-.18-.18c-.37-.46-1.24-3.11-.68-5.79c1.19-5.63 6.82-8.71 11.85-9.57c6.13-1.05 11.73-.94 11.73 3.44c0 3.52-4.94 3.18-7.39 3.41c-2.44.23-6.02.91-6.14 3.41c-.12 2.62 4.29 3.76 11.31 2.95c6.15-.71 15.1-3.8 15.1-3.8l3.43 4.37l-.4 3.13s-9.83 2.95-10.34 2.9c-.51-.06-17.84-.11-18.81-.57c-.96-.46-9.48-3.7-9.48-3.7z" fill="#eba961"></path><path d="M48.2 99.26c-2.47 0-5.12-.12-8.02-.37c-13.89-1.2-30.17-8.17-27.98-18.06c1.93-8.72 13.68-14.91 32.82-14.95c20.26-.04 46.25 12.5 47.35 13.01c0 0 1.07.43 1.14 1.11c.07.75-.84 1.42-.84 1.42c-.32.26-8.02 6.39-19.13 11.89c-7.32 3.63-14.47 5.95-25.34 5.95zm-5.01-30.39c-16.75 0-27.39 6.03-27.82 12.4c-.53 7.83 12.67 13.56 25.07 14.63c15.03 1.3 23.03-.95 31.77-5.28c7.57-3.75 13.62-7.88 16.58-10.04c-6.84-2.97-27.61-11.39-43.83-11.7c-.59-.01-1.19-.01-1.77-.01z" fill="#ffe36a"></path><path d="M61.67 87.58s6.38-2.51 10.58-4.5c4.05-1.92 11.45-6.37 11.45-6.37l6.78.81l3.02 2.49s-9.43 6.43-17.4 9.97c-6.61 2.94-12.61 4.2-12.61 4.2s-3.73-.02-3.83-3.17c-.06-2.21 2.01-3.43 2.01-3.43z" fill="#fef499"></path><path d="M4.86 80.61c-.06 1.44 1.22 2.44 3.27 2.33c1.78-.1 3-.93 2.94-2.44c-.06-1.39-1.03-2.34-2.88-2.33c-2.11 0-3.27.98-3.33 2.44z" fill="#ffa821"></path><path d="M15.83 91.57c-1.33-.1-3.22.78-3.11 2.88s2.22 2.55 3.33 2.44c1.21-.12 2.59-.78 2.72-2.5c.11-1.43-.67-2.65-2.94-2.82z" fill="#ffa821"></path><path d="M34.12 99.27c-1.5-.02-3.24.89-3.24 2.68c0 1.62 1.47 2.61 3.49 2.64c1.96.03 3.19-1.14 3.15-2.71c-.02-1.11-.82-2.58-3.4-2.61z" fill="#ffa821"></path><path d="M55.31 99.95c-2.29.22-3.27 1.6-3.17 2.93c.1 1.33 1.29 2.5 3.52 2.28c2.62-.25 3.22-1.39 3.16-2.69s-1.08-2.75-3.51-2.52z" fill="#ffa821"></path><path d="M72.89 94.55c-1.58.72-2.25 2.24-1.5 3.55c.65 1.14 2.66 1.03 3.91.23c1.24-.8 1.92-1.97 1.24-3.31c-.59-1.15-2.15-1.15-3.65-.47z" fill="#ffa821"></path><path d="M85.99 89.64c.98 1.32 2.51.85 3.72-.03c1.18-.86 1.56-2.18.95-3.19c-.62-1.01-2.18-1.01-3.55-.1s-1.87 2.31-1.12 3.32z" fill="#ffa821"></path><path d="M96.81 81.61c.88.95 2.43.9 3.72.07c1.4-.91 1.63-2.22.75-2.84s-2.16-.64-3.42.03c-.73.39-1.96 1.76-1.05 2.74z" fill="#ffa821"></path><path d="M66.15 65.25c-.46 1.21-.26 2.64 2.02 3.19c2.28.55 3.21-.48 3.42-1.47c.26-1.21-.59-2.41-2.18-2.74c-1.6-.31-2.86-.03-3.26 1.02z" fill="#ffa821"></path><path d="M47.5 62.28c-.15 1.19.59 2.31 2.93 2.51s3.29-.63 3.37-2.09c.09-1.69-1.61-2.19-3.1-2.34c-1.57-.16-3.02.47-3.2 1.92z" fill="#ffa821"></path><path d="M30.19 63.49c.09 1.18 1.26 2.08 3.22 1.79c1.96-.29 2.77-1.27 2.56-2.56c-.21-1.28-1.52-1.93-3.07-1.8c-1.6.12-2.82 1.13-2.71 2.57z" fill="#ffa821"></path><path d="M15.81 66.62c-1.59.66-1.92 2.84-.65 3.59s2.97.73 4.2-.23c1.46-1.14 1.31-2.76.2-3.35c-1.19-.64-2.4-.57-3.75-.01z" fill="#ffa821"></path><path d="M8.45 74.38c.34 1.22 1.43 1.83 3.35 1.42c1.75-.37 2.68-1.56 2.43-2.87c-.26-1.31-1.48-2.13-3.45-1.68c-1.92.44-2.65 1.99-2.33 3.13z" fill="#91c354"></path><path d="M6.74 88.08c.08 1.6 1.36 2.56 2.92 2.56c1.63 0 2.95-1 2.91-2.59c-.05-1.71-1.21-2.44-2.93-2.48c-1.2-.02-3 .56-2.9 2.51z" fill="#91c354"></path><path d="M21.19 98.67c-.09 1.87 1.38 2.87 3.17 2.87s2.96-.88 3.05-2.67c.1-1.79-1.36-2.59-3.09-2.62c-1.72-.04-3.05.68-3.13 2.42z" fill="#91c354"></path><path d="M41.68 102.82c.06 1.5 1.38 2.49 3.33 2.55c1.99.07 3.47-.89 3.48-2.78c.01-1.52-1.4-2.55-3.52-2.55c-1.96 0-3.36 1.09-3.29 2.78z" fill="#91c354"></path><path d="M62.07 101.66c.53 1.51 2.22 1.76 4.17 1.08c1.96-.68 2.66-2.35 2.25-3.49c-.52-1.43-2.31-1.73-3.95-1.24c-1.63.49-3.12 1.79-2.47 3.65z" fill="#91c354"></path><path d="M80.37 90.47c-1.23.76-1.92 2.15-1.17 3.36s2.54.91 3.61.16c1.18-.82 1.99-2.18 1.08-3.39c-.98-1.29-2.57-.71-3.52-.13z" fill="#91c354"></path><path d="M92.86 82.66c-1.23.74-1.57 2.15-.78 3.12c.74.91 2.35.69 3.3.04c.95-.65 1.53-2.14.49-3.13c-.77-.74-2.02-.62-3.01-.03z" fill="#91c354"></path><path d="M73.92 67.48c-.72 1.47.26 2.74 1.63 3.26c1.37.52 2.61.03 3.03-.78s.16-2.31-1.6-3c-1.75-.69-2.77-.07-3.06.52z" fill="#91c354"></path><path d="M56.83 63.43c-.23 1.7.9 2.53 2.72 2.76c1.78.22 3.17-.28 3.43-1.86c.26-1.6-1.14-2.44-2.51-2.74c-1.38-.29-3.43.25-3.64 1.84z" fill="#91c354"></path><path d="M38.56 62.39c0 1.4 1.3 2.23 3.11 2.19c1.99-.04 3.07-.77 3.06-2.23c-.01-1.31-1.29-2.26-3.1-2.26c-1.86 0-3.07 1.04-3.07 2.3z" fill="#91c354"></path><path d="M24.1 63.05c-2.37.47-2.23 2.13-1.89 2.98c.39.98 1.75 1.5 3.22 1.19c1.97-.41 2.64-1.83 2.18-2.87c-.54-1.24-1.94-1.61-3.51-1.3z" fill="#91c354"></path><radialGradient id="IconifyId17ecdb2904d178eab7797" cx="93.645" cy="9.376" r="57.576" gradientUnits="userSpaceOnUse"><stop offset=".418" stop-color="#ffcf18"></stop><stop offset=".601" stop-color="#ffcc16"></stop><stop offset=".744" stop-color="#fec212"></stop><stop offset=".873" stop-color="#fdb10a"></stop><stop offset=".982" stop-color="#fc9d00"></stop></radialGradient><path d="M93.71 8.97c-1.34 0-3.48 9.38-5.76 15.94c-2.28 6.56-8.74 23.44-10.58 31.62c-1.21 5.36-1.35 12.63 1.43 16.7c2.29 3.36 7.17 6.67 12.43 7.18c5.6.54 15.62-2.58 17.76-11.42c2.14-8.84-1.07-17.28-3.35-24.79c-1.82-6-5.09-14.74-6.7-20.1c-1.2-3.95-3.89-15.13-5.23-15.13z" fill="url(#IconifyId17ecdb2904d178eab7797)"></path><path d="M87.34 71.14s-.79 1.68-1.53 2.72c-.93 1.31-2.79 3.36-2.79 3.36s.53.57 2.77 1.67c4.57 2.24 8.09 1.54 8.09 1.54s1.57-1.88 2.01-3.02s.22-3.92-3.16-5.61c-3.37-1.69-5.11-1.26-5.39-.66z" fill="#ff7512"></path><path d="M89.36 75.34s2.78-.11 4.09.33S96 76.81 96 76.81s.49-2.83-2.89-5.28s-5.45-.82-5.45-.82s.65 1.04.93 1.96c.28.92.77 2.67.77 2.67z" fill="#ca750f"></path><radialGradient id="IconifyId17ecdb2904d178eab7798" cx="91.377" cy="51.143" r="49.412" gradientTransform="matrix(.0162 -.9999 .741 .012 52.002 141.895)" gradientUnits="userSpaceOnUse"><stop offset=".184" stop-color="#ffd874"></stop><stop offset="1" stop-color="#ffd874" stop-opacity="0"></stop></radialGradient><path d="M53.35 47.45c-1.92 26.39 6.83 55.92 40.17 54.81c33.33-1.11 34.71-27.2 34.3-52.81C127.42 24.33 122.71.99 94.7.32C70.24-.26 55.35 19.88 53.35 47.45z" opacity=".5" fill="url(#IconifyId17ecdb2904d178eab7798)"></path></g></svg> --}}
        </div>
        
        <div>
          <p class="text-xs sm:text-sm font-semibold text-yellow-50 font-VietanamPro">Summer Special Offer</p>
          <p class="text-sm sm:text-base md:text-lg font-bold text-white drop-shadow-md font-VietanamPro">Flat 10% OFF On Every Cars</p>
        </div>
      </div>
      
      <!-- Center with car images scrolling -->
     
      
      <!-- Right side with CTA button -->
      <div class="flex items-center">
        <button type="button" class="button-shine relative inline-flex items-center px-4 py-2 sm:px-6 sm:py-2 overflow-hidden rounded-md bg-gradient-to-r from-yellow-400 via-amber-500 to-orange-500 text-white shadow-lg transition-all hover:shadow-xl hover:scale-105 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:ring-offset-2">
          <span class="relative z-10 flex items-center gap-2">
            <span class="text-xs sm:text-sm font-bold"><i class="fa-duotone fa-tags"></i> Use Coupon</span>
            <span class="hidden sm:inline-flex items-center text-xs px-2 py-0.5 rounded-full bg-white/20 backdrop-blur-sm">
                <i class="fa-duotone fa-badge-percent mr-1"></i> SUMMER10
            </span>
          </span>
        </button>
      </div>
    </div>
  </div>  
  @endif
{{-- 
  <div class="newyear-gradient relative overflow-hidden py-2">
  <!-- Confetti decorative elements -->
  <div class="absolute inset-0 flex justify-between items-center pointer-events-none">
    <div class="w-full h-full flex justify-around items-center overflow-hidden opacity-30">
      <!-- Confetti pieces -->
      <div class="w-3 h-3 rounded-sm bg-yellow-400 floating" style="animation-delay: 0.2s"></div>
      <div class="w-2 h-2 rounded-sm bg-pink-400 floating" style="animation-delay: 0.5s"></div>
      <div class="w-3 h-1 rounded-sm bg-blue-400 floating" style="animation-delay: 0.8s"></div>
      <div class="w-2 h-2 rounded-full bg-purple-400 floating" style="animation-delay: 1.1s"></div>
      <div class="w-3 h-3 rounded-sm bg-green-400 floating" style="animation-delay: 1.4s"></div>
    </div>
  </div>
  
  <!-- Content container -->
  <div class="container mx-auto px-4 relative z-10 flex items-center justify-between">
    <!-- Left side with offer details and icon -->
    <div class="flex items-center gap-3">
      <!-- Champagne icon -->
      <div class="hidden sm:flex items-center text-4xl text-yellow-300 justify-center rounded-full p-2">
        <i class="fa-solid fa-stars"></i>
      </div>
      
      <div>
        <p class="text-xs sm:text-sm font-semibold text-blue-100">New Year Special</p>
        <p class="text-sm sm:text-base md:text-lg font-bold text-white drop-shadow-md">Start Fresh with 30% OFF Everything</p>
      </div>
    </div>
    
    <!-- Countdown timer -->
    <div class="hidden md:flex items-center gap-2 -ml-2">
      <div class="text-center px-3 py-1 bg-black/30 rounded-md backdrop-blur-sm">
        <div class="text-xl font-bold text-white">05</div>
        <div class="text-xs text-blue-100">DAYS</div>
      </div>
      <div class="text-2xl text-white">:</div>
      <div class="text-center px-3 py-1 bg-black/30 rounded-md backdrop-blur-sm">
        <div class="text-xl font-bold text-white">12</div>
        <div class="text-xs text-blue-100">HRS</div>
      </div>
      <div class="text-2xl text-white">:</div>
      <div class="text-center px-3 py-1 bg-black/30 rounded-md backdrop-blur-sm">
        <div class="text-xl font-bold text-white">45</div>
        <div class="text-xs text-blue-100">MIN</div>
      </div>
    </div>
    
    <!-- Right side with CTA button -->
    <div class="flex items-center">
      <button type="button" class="button-shine relative inline-flex items-center px-4 py-2 sm:px-6 sm:py-2 overflow-hidden rounded-md bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 text-white shadow-lg transition-all hover:shadow-xl hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
        <span class="relative z-10 flex items-center gap-2">
          <span class="text-xs sm:text-sm font-bold"><i class="fa-duotone fa-calendar-star mr-1"></i> Shop Now</span>
          <span class="hidden sm:inline-flex items-center text-xs px-2 py-0.5 rounded-full bg-white/20 backdrop-blur-sm">
              <i class="fa-duotone fa-sparkles mr-1"></i> NEWYEAR30
          </span>
        </span>
      </button>
    </div>
  </div>
</div>

<style>
.newyear-gradient {
  background: linear-gradient(90deg, #1e40af 0%, #7e22ce 50%, #ec4899 100%);
}
@keyframes floating {
  0% { transform: translateY(0px) rotate(0deg); }
  50% { transform: translateY(-15px) rotate(10deg); }
  100% { transform: translateY(0px) rotate(0deg); }
}
</style> --}}
@include('website.partials.nav')
<x-landing :locationOptions="$locationOptions" />  



<x-trendingoffers :coupondata="$coupons" />
<x-whygoridez />  
<x-bookingprocess /> 
<x-testimonial />  
<x-faq /> 

{{-- <x-featureblog /> --}}

<x-featurebooking />
@include('website.partials.footer')
@endsection
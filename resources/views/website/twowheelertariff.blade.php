@extends('website.layouts.main') 
@section('title', 'Bike and Scooty Rental in Guwahati')
@section('bodyID', 'twowheelertariff')

@section('customcss')
<style>
.owl-stage {
      margin: 24px;
      overflow: visible;
   }

   .owl-item.active {
      opacity: 1;
   }
   .owl-nav 
   {
    display: none;
   }

.box {
      border-radius: 50%; 
      box-shadow: rgba(17, 17, 26, 0.05) 0px 4px 16px, rgba(17, 17, 26, 0.05) 0px 8px 32px;
      height: 350px;
      width: 350px;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      z-index: 10;
      background: #ffffff;
   }


   .innerBox1 {
      font-size: 16px;
      position: absolute;
      display: flex;
      justify-content: center;
      align-items: center;
      top:  1.5rem;
      right: -1rem;
      height: 120px;
      width: 120px;
      border-radius: 50%;
      box-shadow: rgba(17, 17, 26, 0.1) 0px 0px 16px;
      background: #541554;
      z-index: 9;
      color: #ffffff;
      font-family: 'Poppins',sans-serif;
   }


   .innerBox3 {
      position: absolute;
      display: flex;
      justify-content: center;
      align-items: center;
      bottom: 0rem;
      left: -1rem;
      height: 140px;
      width: 140px;
      border-radius: 50%;
      box-shadow: rgba(17, 17, 26, 0.1) 0px 0px 16px;
      background: #ffffff;
      z-index: 9;
      color: #541554;
      font-weight: bold;
      font-size: 14px;
      font-family: 'Poppins',sans-serif; 
   }



.innerBox4 {
   position: absolute;
   display: flex;
   align-items: center;
   justify-content: center;
   bottom: 0rem;
   right: -1rem;
   height: 110px;
   width: 110px;
   border-radius: 50%; 
   background: rgba(255, 255, 255, 0.2);
   box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
   backdrop-filter: blur(5px);
   -webkit-backdrop-filter: blur(5px);
   border: 1px solid rgba(255, 255, 255, 0.3); 
   z-index: 9; 
   font-weight: bold;
   font-size: 12px;
   font-family: 'Poppins', sans-serif; 
   text-align: center;
}

   .carImg {
      height: 180px;
      width: 100%;
      box-sizing: border-box;
      object-fit: contain;
   }

   .carousel-container {
      position: relative;
      margin-top: 8rem !important;
   }

   .owl-btn {
      height: 50px;
      width: 50px;
      border-radius: 50%;
      box-shadow: rgba(17, 17, 26, 0.1) 0px 0px 16px;
      background: #ffffff;
      border: none;
      display: flex;
      justify-content: center;
      align-items: center;
   }

   .owl-nav-next,
   .type-next {
      position: absolute;
      top: 50%;
      left: 0;
   }

   .owl-nav-prev {
      position: absolute;
      top: 50%;
      right: 0;
   }

   .type-next {
      position: absolute;
      top: 25%;
      left: 0;
   }

   .type-prev {
      position: absolute;
      top: 25%;
      right: 0;
   }

   .cartype-label {
      width: 80%;
      box-shadow: rgba(0, 0, 0, 0.09) 0px 3px 12px 0px;
      border-radius: 8px;
      transition: 0.2s;
      height: 60px;
      display: flex;
      justify-content: center;
      align-items: center;
      cursor: pointer;

   }

   .category-slider {
      margin-top: 5rem;
   }







   p,
   input {
      margin: 0;
   }

   .list {
      overflow-y: scroll !important;
      min-height: 40px;
   }

   /* .col-md-8 {
      width: 60% !important;    
   } */

   .nice-select,
   .list {
      min-width: 100%;
   }

   .col-xs-15,
   .col-sm-15,
   .col-md-15,
   .col-lg-15 {
      position: relative;
      min-height: 1px;
      padding-right: 10px;
      padding-left: 10px;
   }

   .col-xs-15 {
      width: 20%;
      float: left;
      color: black;
   }

   @media (min-width: 768px) {
      .col-sm-15 {
         width: 20%;
         float: left;
         color: black;
      }
   }

   @media (min-width: 992px) {
      .col-md-15 {
         width: 20%;
         float: left;
         color: black;
      }
   }

   @media (min-width: 1200px) {
      .col-lg-15 {
         width: 20%;
         float: left;
         color: black;
      }
   }

   .heading {
      text-align: center;
      color: black;
      font-weight: 500;
   }

   @media screen and (max-width: 991px) {

      .BigScreenContent,
      .BigScreenContentHeading {
         display: none !important;
      }
   }

   @media screen and (min-width: 991px) {
      .SmallScreenContent {
         display: none !important;
      }
   }

   .bend {
      text-align: center;
   }

   .center {
      position: absolute;
      display: inline-block;
      left: 50%;
      transform: translate(-50%, -50%);
   }

   @media screen and (max-width: 767px) {
      .center {
         top: 20%;
      }
   }

   .bodyContent {
      margin-top: 8em;
   }

   .sources {
      font-weight: 600 !important;
   }

   @media screen and (max-width: 768px) {
      .box {
         width: 295px !important;
         height: 320px !important;
      }

      .owl-carousel .owl-item img {
         width: 80%;
      }

      .carname {
         z-index: 99;
         left: 50% !important;
         top: 95% !important;
         background-color: white;
      }

      .arrowimage {
         display: none !important;
      }

      .innerBox1 {
         top: -1.5rem !important;
         height: 120px !important;
         width: 120px !important;
      }

      .innerBox3 {
         height: 120px !important;
         width: 120px !important;
      }
   }

   .owl-carousel .owl-item img {
      width: 80%;
   }

   .carname {
      font-size: 15px;
      padding: 0px 35px;
   }
   
  .gauto-theme-btn.active {
    color: #fff;
    background-color: #ec3323;
    border-color: #ec3323;
  }

   /* Default button style */
 
</style>
@endsection
@section('websitecontent')  
@include('website.partials.nav')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 mt-8 mb-20">
    <div class="border-b border-gray-200">
      <nav class="flex space-x-8 font-Funnel" aria-label="Tabs" role="tablist">
        <button type="button"
          class="hs-tab-active:font-semibold hs-tab-active:border-blue-600 hs-tab-active:text-blue-600 py-4 px-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 active"
          id="tabs-bike-tab" data-hs-tab="#tabs-bike" aria-controls="tabs-bike" role="tab">
          Bikes
        </button>
        <button type="button"
          class="hs-tab-active:font-semibold hs-tab-active:border-blue-600 hs-tab-active:text-blue-600 py-4 px-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300"
          id="tabs-scooty-tab" data-hs-tab="#tabs-scooty" aria-controls="tabs-scooty" role="tab">
          Scooters
        </button>
      </nav>
    </div>
  </div>
  
  <!-- Tab Content -->
  <div class="max-w-[85rem] mx-auto mb-20">
    <!-- Bikes Tab -->
    <div id="tabs-bike" role="tabpanel" aria-labelledby="tabs-bike-tab">
      <div class="tariff-bike-slider owl-theme overflow-hidden">
        <div class="item">
          <div class="box">
            <img src="{{asset('images/twowheeler/fz.png')}}" class="carImg">
            <div class="innerBox1">150cc</div>
            <div class="innerBox3">₹999 /Day</div>
            <div class="innerBox4">Yamaha FZ</div>
          </div>
        </div>
  
        <div class="item">
          <div class="box">
            <img src="{{asset('images/twowheeler/classic.png')}}" class="carImg">
            <div class="innerBox1">350cc</div>
            <div class="innerBox3">₹1199 /Day</div>
            <div class="innerBox4">Royal Enfield Classic</div>
          </div>
        </div>
  
        <div class="item">
          <div class="box">
            <img src="{{asset('images/twowheeler/himalayan.png')}}" class="carImg">
            <div class="innerBox1">441cc</div>
            <div class="innerBox3">₹1399 /Day</div>
            <div class="innerBox4">Royal Enfield Himalayan</div>
          </div>
        </div>
  
        <div class="item">
          <div class="box">
            <img src="{{asset('images/twowheeler/meteor.png')}}" class="carImg">
            <div class="innerBox1">350cc</div>
            <div class="innerBox3">₹1399 /Day</div>
            <div class="innerBox4">Royal Enfield Meteor</div>
          </div>
        </div>
      </div>
    </div>
  
    <!-- Scooters Tab -->
    <div id="tabs-scooty" class="hidden" role="tabpanel" aria-labelledby="tabs-scooty-tab">
      <div class="tariff-scooter-slider owl-theme overflow-hidden">
        <div class="item">
          <div class="box">
            <img src="{{asset('images/twowheeler/activa.png')}}" class="carImg">
            <div class="innerBox1">125cc</div>
            <div class="innerBox3">₹499 /Day</div>
            <div class="innerBox4">Honda Activa</div>
          </div>
        </div>
  
        <div class="item">
          <div class="box">
            <img src="{{asset('images/twowheeler/ntorq.png')}}" class="carImg">
            <div class="innerBox1">125cc</div>
            <div class="innerBox3">₹599 /Day</div>
            <div class="innerBox4">TVS N Torq</div>
          </div>
        </div>
  
        <div class="item">
          <div class="box">
            <img src="{{asset('images/twowheeler/maestro.png')}}" class="carImg">
            <div class="innerBox1">125cc</div>
            <div class="innerBox3">₹499 /Day</div>
            <div class="innerBox4">Hero Maestro</div>
          </div>
        </div>
  
        <div class="item">
          <div class="box">
            <img src="{{asset('images/twowheeler/ola.png')}}" class="carImg">
            <div class="innerBox1">EV</div>
            <div class="innerBox3">₹799 /Day</div>
            <div class="innerBox4">Ola Electric Scooter</div>
          </div>
        </div>
      </div>
    </div>
  </div>
  

{{-- <x-testimonial /> --}}
<x-faq />
<x-featurebooking />
@include('website.partials.footer') 
@endsection
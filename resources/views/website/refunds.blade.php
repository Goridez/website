@extends('website.layouts.main') 
@section('bodyID', 'refunds')
@section('websitecontent') 

@include('website.partials.nav')

  <section class="container mx-auto px-4 py-10 md:px-0">
    
      
              <h2 class="font-Funnel text-2xl font-bold"><i class="fa-regular fa-handshake fa-rotate-by" style="--fa-rotate-angle: -45deg;"></i> Refunds and Cancellation</h2>


               <div class="mt-8 font-VietanamPro text-sm text-gray-800 text-justify lg:text-left">
    <ol>
        <li class="mt-4">
            <i class="fa-regular fa-circle-caret-right mr-1 text-rose-500"></i>
            Bookings made via phone call and paid through advance payment are strictly
            <span class="font-semibold">non-refundable</span>.
        </li>

        <li class="mt-4">
            <i class="fa-regular fa-circle-caret-right mr-1 text-rose-500"></i>
            In case of <span class="font-semibold">partial payment</span>,
            <span class="font-semibold">100% deduction</span> will be applicable. No refund will be provided.
        </li>

        <li class="mt-4">
            <i class="fa-regular fa-circle-caret-right mr-1 text-rose-500"></i>
            For <span class="font-semibold">full payment</span> bookings:
        </li>

        <li class="ml-6 mt-2">
            <i class="fa-regular fa-circle-caret-right mr-1 text-rose-500"></i>
            If the booking is cancelled <span class="font-semibold">more than 72 hours before</span>
            the scheduled pickup time, <span class="font-semibold">25% deduction</span> will be applied.
            The remaining amount will be refunded within 2-3 working days.
        </li>

        <li class="ml-6 mt-2">
            <i class="fa-regular fa-circle-caret-right mr-1 text-rose-500"></i>
            If the booking is cancelled <span class="font-semibold">between 72 to 24 hours before</span>
            the scheduled pickup time, <span class="font-semibold">75% deduction</span> will be applied.
            The remaining amount will be refunded within 2-3 working days.
        </li>

        <li class="ml-6 mt-2">
            <i class="fa-regular fa-circle-caret-right mr-1 text-rose-500"></i>
            If the booking is cancelled <span class="font-semibold">within 24 hours</span> of the pickup time,
            <span class="font-semibold">100% deduction</span> will be applicable. No refund will be issued.
        </li>

        <li class="mt-4">
            <i class="fa-regular fa-circle-caret-right mr-1 text-rose-500"></i>
            If the user fails to appear for the ride or cancels within 2 hours of pickup time,
            it will be treated as a <span class="font-semibold">No Show</span>, and only the security deposit
            (if any) will be refunded.
        </li>

        <li class="mt-4">
            <i class="fa-regular fa-circle-caret-right mr-1 text-rose-500"></i>
            If the ride is cancelled due to failure to present a valid driving license at the time of pickup,
            <span class="font-semibold">80% deduction</span> will be applicable.
        </li>

        <li class="mt-4">
            <i class="fa-regular fa-circle-caret-right mr-1 text-rose-500"></i>
            If a booking is made using a <span class="font-semibold">blocked license</span>, the ride will be
            cancelled with a <span class="font-semibold">25% deduction</span>.
        </li>

        <li class="mt-4">
            <i class="fa-regular fa-circle-caret-right mr-1 text-rose-500"></i>
            Any coupon code applied to a cancelled booking will be marked as
            <span class="font-semibold">used</span> and
            <span class="font-semibold">will not be reissued or reactivated</span>.
        </li>

        <li class="mt-4">
            <i class="fa-regular fa-circle-caret-right mr-1 text-rose-500"></i>
            If a booking is made before account approval and the account remains unapproved due to
            <span class="font-semibold">forged documents</span> (such as license, Aadhaar, PAN, etc.),
            <span class="font-semibold">25% of the transaction amount will be deducted</span>
            (maximum Rs.3000). The user’s account may be withheld and
            <span class="font-semibold">legal action</span> may be taken if necessary.
        </li>
    </ol>
</div>


               <div class="bg-gray-100 px-4.5 py-3.5 mt-10 font-Poppins text-sm rounded-xl"> 
                     Note ~ Declaring False Identity in the form of Expired/Fake Driving License and other Fake ID cards are illegal in the eyes of law and shall be criminally prosecuted in accordance with the local laws. Please make sure that you have a valid driving license and all the documents uploaded in our database are factually correct before booking any vehicle failing which your booking shall be deemed cancelled and only a partial sum will be refunded.
             
               </div>

         
      </section>
      
@include('website.partials.footer') 
@endsection
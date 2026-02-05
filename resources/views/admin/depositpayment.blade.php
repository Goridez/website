@extends('admin.layouts.main')

@section('title', 'Dashboard | Deposit Payment')

@section('content')
<form class="max-w-full mx-auto pt-5 pb-8 px-8 bg-white rounded-2xl shadow-lg font-VietanamPro" id="depositPaymentForm" data-parsley-errors-messages-disabled method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-2 border-b border-dashed border-gray-200 pb-5">
        <h3 class="text-gray-800 text-md font-semibold font-Funnel"><i class="fa-regular fa-credit-card mr-1"></i> Deposit Payment</h3> 
    </div>

    <div>
        <label for="location_id" class="block text-sm font-medium mb-2 mt-3">
            Booking PNR <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup>
        </label>
        <div class="relative">
            <select name="booking_id" required id="partialBookingId"
                class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm disabled:opacity-50 disabled:pointer-events-none"
                data-hs-select='{
                    "hasSearch": true,
                    "placeholder": "<span class=\"inline-flex w-full font-VietanamPro text-gray-500 text-xs items-center\">Select Booking...</span>",
                    "toggleTag": "<button type=\"button\"><span data-title></span></button>",
                    "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                    "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white shadow-md border-0 border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-900 dark:border-neutral-700",
                    "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                    "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 dark:text-blue-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                    "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                }'>
                <option value=""></option>
                @if(count($bookings) > 0)
                    @foreach($bookings as $data)
                        <option value="{{ $data->booking_id }}" data-pnr="{{ $data->booking_pnr }}">{{ $data->booking_pnr }} &nbsp; • &nbsp; {{ $data->first_name }} {{ $data->last_name }} &nbsp; • &nbsp;{{ $data->email }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>

    <!-- Payment Details Section -->
    <div id="paymentDetails" class="hidden mt-6 space-y-4">
        <!-- Total Amount -->
        <div>
            <label for="totalAmount" class="block text-sm font-medium mb-2">Total Amount</label>
            <input type="text" id="totalAmount" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm bg-gray-100" readonly>
        </div>
        
        <!-- Paid Amount -->
        <div>
            <label for="paidAmount" class="block text-sm font-medium mb-2">Amount Paid</label>
            <input type="text" id="paidAmount" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm bg-gray-100" readonly>
        </div>
        
        <!-- Remaining Amount -->
        <div>
            <label for="remainingAmount" class="block text-sm font-medium mb-2">Remaining Amount</label>
            <input type="text" id="remainingAmount" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm bg-gray-100" readonly>
        </div>
        
        <!-- Payment Amount -->
        <div>
            <label for="paymentAmount" class="block text-sm font-medium mb-2">
                Enter Payment Amount <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup>
            </label>
            <input placeholder="Enter Amount" type="number" name="amount" id="paymentAmount" 
                   class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm" 
                   required
                   min="1"
                   data-parsley-max-message="Amount cannot exceed remaining amount">
        </div>
    </div>

    <div class="mt-6 flex justify-end">
        <button type="submit" class="w-auto py-3 px-4 inline-flex justify-center items-center gap-x-2 text-xs font-semibold font-VietanamPro rounded-full border border-transparent bg-emerald-500 text-white hover:bg-emerald-600 disabled:opacity-50 disabled:pointer-events-none">
            Process Payment
        </button>
    </div>
</form>
@endsection
<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingSearchController extends Controller
{ 
    public function search(Request $request)
    {
       
    $query = $request->input('query');

    if (empty($query)) {
        return response()->json(['bookings' => []]);
    }

    try { 
        $bookings = Booking::search($query)
            ->query(function ($query) {
                $query->with(['user', 'location']);  
            })
            ->get(); 
        $formattedBookings = $bookings->map(function ($booking) {
            $user = $booking->user;
                        $userName = $user ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) : 'N/A';
                        
                        return [
                            'id' => $booking->id,
                            'booking_pnr' => $booking->booking_pnr,
                            'location' => ($booking->location)->name ,
                            'user_name' => $userName,
                            'user_email' => $user ? $user->email : 'N/A',
                            'user_phone' => $user ? ($user->phone ?? 'N/A') : 'N/A',
                            'amount' => $booking->amount,
                            'order_id' => $booking->order_id,
                            'payment_id' => $booking->payment_id,
                            'payment_status' => ucfirst($booking->payment_status),
                            'start_date' => $booking->starttrip,
                            'end_date' => $booking->endtrip,
                            'status' => ucfirst($booking->status),
                           'booking_url' => route('admin.singlebooking', $booking->booking_pnr)
                        ];
        });

        return response()->json(['bookings' => $formattedBookings]);
    } catch (\Exception $e) {
        return response()->json(['bookings' => $e->getMessage()]);
    }
}

}

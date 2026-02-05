<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Session;

class UserDashboardController extends Controller
{
  

    public function showDashboard(){

       $user = Sentinel::check();
 

       $booking = DB::table('bookings')
    ->select([
        'bookings.booking_pnr',
        'bookings.starttrip',
        'bookings.endtrip',
        'bookings.amount',
        'bookings.payment_status',
        'vehicle.thumbnail',
        'vehicle.name as name',
        'car_category.name as category',
        'vehicle_details.model_year',
        'pickup_locations.name as pickup_location',
        'dropoff_locations.name as dropoff_location',
        DB::raw("CASE 
            WHEN CURDATE() BETWEEN DATE(starttrip) AND DATE(endtrip) THEN 'live'
            WHEN CURDATE() < DATE(starttrip) THEN 'upcoming'
            ELSE 'past'
        END as booking_status")
    ])
    ->join('users', 'users.id', '=', 'bookings.users_id')
    ->join('vehicle_details', 'vehicle_details.id', '=', 'bookings.vehicle_details_id')
    ->join('vehicle', 'vehicle.id', '=', 'vehicle_details.vehicle_id')
    ->join('car_category', 'car_category.id', '=', 'vehicle.category_id')
    ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
    ->join('pick_drop_location as pickup_locations', 'pickup_locations.id', '=', 'bookings.pickup_location_id')
    ->join('pick_drop_location as dropoff_locations', 'dropoff_locations.id', '=', 'bookings.dropoff_location_id')
    ->where('bookings.users_id', '=', $user->id)
    ->where('bookings.status', 'booked')
    ->where(function($query) { 
        $query->whereRaw('CURDATE() BETWEEN DATE(starttrip) AND DATE(endtrip)') 
              ->orWhereRaw('CURDATE() < DATE(starttrip)');
    })
    ->orderByRaw("
        CASE 
            WHEN CURDATE() BETWEEN DATE(starttrip) AND DATE(endtrip) THEN 0
            ELSE 1
        END, 
        starttrip ASC
    ")  
    ->first();

 

        $stats = DB::table('bookings')
        ->where('users_id', $user->id)
        ->selectRaw('COUNT(*) as total_bookings, SUM(amount) as total_amount')
        ->first();

        $kyc = DB::table('user_doc')
        ->where('users_id', $user->id) 
        ->first();

      return view('user.dashboard', [
        'booking' => $booking,
        'totalBookings' => $stats->total_bookings ?? 0,
        'totalAmount' => $stats->total_amount ?? 0,
        'kyc' => $kyc
       ]);
    }


}

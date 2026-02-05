<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Validation\ValidationException;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;

use App\Events\BookingCancelled;
use App\Notifications\BookingcancelledNotification;

class UserBookingController extends Controller
{
    
public function showLiveBooking()
{
    return view('user.livebooking'); 
}

 public function getLiveBookings()
    {
        $user = Sentinel::check();
        $bookings = DB::table('bookings')
            ->select([
               'bookings.id',
                'bookings.order_id',
                'bookings.booking_pnr', 
                'vehicle.name as car_make',
                'vehicle.seats',
                'variants.name as variant_name',
                'car_model.name as model_name',
                'car_category.name as category_name',
                'bookings.booking_datetime', 
                'bookings.car_status',
                'bookings.starttrip',
                'bookings.endtrip',
                'bookings.mode',
                DB::raw("CONCAT(pick_drop_location.name, ' → ', destination.name) as route"),
                DB::raw("CASE 
                            WHEN bookings.payment_status = 'paid' THEN 'bg-emerald-50 text-[10px] text-emerald-600'
                            ELSE 'bg-red-50 text-red-600 text-[10px]'
                         END as status_class")
            ])
            ->join('users', 'users.id', '=', 'bookings.users_id')
            ->join('vehicle_details', 'vehicle_details.id', '=', 'bookings.vehicle_details_id')
            ->join('vehicle', 'vehicle.id', '=', 'vehicle_details.vehicle_id')
            ->join('car_model', 'car_model.id', '=', 'vehicle.car_model_id')
            ->join('car_category', 'car_category.id', '=', 'vehicle.category_id')
            ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
            ->join('pick_drop_location', 'pick_drop_location.id', '=', 'bookings.pickup_location_id')
            ->join('destination', 'destination.id', '=', 'bookings.destination_id')
            ->where('bookings.status','booked')
            ->where('bookings.users_id',$user->id)
            ->where(function($query) {
                $query->whereBetween(DB::raw('CURDATE()'), [
                    DB::raw('DATE(starttrip)'),
                    DB::raw('DATE(endtrip)')
                ]);
            });
    
        

        return DataTables::of($bookings)
         ->addColumn('trip_duration', function($booking) { 
                $startTrip = Carbon::parse($booking->starttrip);
                $endTrip = Carbon::parse($booking->endtrip); 
                $diffInMinutes = $startTrip->diffInMinutes($endTrip);
                $totalHours = $diffInMinutes / 60; 
                $days = floor($totalHours / 24);
                $hours = $totalHours % 24;
                $tripDuration = $days . ' day' . ($days != 1 ? 's' : '') . ' ' . $hours . ' hour' . ($hours != 1 ? 's' : ''); 
                return $tripDuration;

            }) 
          
            ->addColumn('car_make', function($booking) {
                return $booking->car_make;
            }) 
            ->editColumn('booking_datetime', function($booking) {
                return Carbon::parse($booking->booking_datetime)
                    ->format('d M Y g:i a');  
            }) 

            ->addColumn('action', function($booking) {
                return '<div class="flex items-center gap-1">
                            <button id="'.$booking->id.'" class="user-view-live-booking p-2 bg-emerald-500 text-white text-xs rounded-sm" 
                                    >
                                <i class="fa-duotone fa-telescope mr-1"></i>View
                            </button>
                             '.($booking->car_status !== 'stock' ? 
                    '<button class="p-2 bg-blue-500 text-white opacity-70 cursor-not-allowed text-xs rounded-md" disabled>
                        <i class="fa-solid fa-check-circle mr-1"></i> Car Recieved
                    </button>' : 
                    '<button class="p-2 bg-amber-500  text-white text-xs rounded-md" 
                             >
                        <i class="fa-solid fa-timer mr-1"></i>Car Pending
                    </button>'
                ).'       
            </div>';
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }








public function showUpcomingBooking()
{
    return view('user.upcomingbooking'); 
}


 public function getUpcomingBookings()
    {
        $user = Sentinel::check();
        $bookings = DB::table('bookings')
            ->select([
               'bookings.id',
                'bookings.order_id',
                'bookings.booking_pnr', 
                'vehicle.name as car_make',
                'vehicle.seats',
                'variants.name as variant_name',
                'car_model.name as model_name',
                'car_category.name as category_name',
                'bookings.booking_datetime', 
                'bookings.payment_status',
                'bookings.starttrip',
                'bookings.endtrip',
                'bookings.mode',
                'bookings.cancelled_time',
                DB::raw("CONCAT(pick_drop_location.name, ' → ', destination.name) as route"),
                DB::raw("CASE 
                            WHEN bookings.payment_status = 'paid' THEN 'bg-emerald-50 text-[10px] text-emerald-600'
                            ELSE 'bg-red-50 text-red-600 text-[10px]'
                         END as status_class")
            ])
            ->join('users', 'users.id', '=', 'bookings.users_id')
            ->join('vehicle_details', 'vehicle_details.id', '=', 'bookings.vehicle_details_id')
            ->join('vehicle', 'vehicle.id', '=', 'vehicle_details.vehicle_id')
            ->join('car_model', 'car_model.id', '=', 'vehicle.car_model_id')
            ->join('car_category', 'car_category.id', '=', 'vehicle.category_id')
            ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
            ->join('pick_drop_location', 'pick_drop_location.id', '=', 'bookings.pickup_location_id')
            ->join('destination', 'destination.id', '=', 'bookings.destination_id')
            ->where('bookings.status','booked')
            ->where('bookings.users_id',$user->id)
            ->where(function($query) { 
                $query->whereRaw('CURDATE() < DATE(starttrip)');
            })
            ->orderBy('starttrip', 'asc'); 
    
        

        return DataTables::of($bookings)
        ->editColumn('payment_status', function($booking) {
            return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium '.$booking->status_class.'">
                            '.ucfirst($booking->payment_status).'
                        </span>';
        })
          
            ->addColumn('car_make', function($booking) {
                return $booking->car_make;
            }) 
            ->editColumn('starting_datetime', function($booking) {
                return Carbon::parse($booking->starttrip)
                    ->format('d M Y g:i a');  
            }) 
           

            ->addColumn('action', function($booking) {
 
                return '<div class="flex items-center gap-1">
                            <button id="'.$booking->id.'" class="user-view-live-booking p-2 bg-emerald-500 text-white text-xs rounded-sm" 
                                    >
                                <i class="fa-duotone fa-telescope mr-1"></i>View
                            </button>
                             
                         <button id="'.$booking->id.'" class="user-cancel-booking p-2 bg-rose-500 text-white text-xs rounded-sm" 
                                     >
                               <i class="fa-solid fa-ban mr-1"></i>Cancel
                            </button> 
                      
            </div>';
            })
            ->rawColumns(['payment_status', 'action'])
            ->make(true);
    }





public function showCompletedBooking()
{
    return view('user.completedbooking'); 
}


 public function getCompletedBookings()
    {
        $user = Sentinel::check();
        $bookings = DB::table('bookings')
            ->select([
               'bookings.id',
                'bookings.amount',
                'bookings.booking_pnr', 
                'vehicle.name as car_make',
                'vehicle.seats',
                'variants.name as variant_name',
                'car_model.name as model_name',
                'car_category.name as category_name',
                'bookings.booking_datetime', 
                'bookings.payment_status',
                'bookings.starttrip',
                'bookings.endtrip',
                'bookings.mode',
                DB::raw("CONCAT(pick_drop_location.name, ' → ', destination.name) as route"),
                DB::raw("CASE 
                            WHEN bookings.payment_status = 'paid' THEN 'bg-emerald-50 text-[10px] text-emerald-600'
                            ELSE 'bg-red-50 text-red-600 text-[10px]'
                         END as status_class")
            ])
            ->join('users', 'users.id', '=', 'bookings.users_id')
            ->join('vehicle_details', 'vehicle_details.id', '=', 'bookings.vehicle_details_id')
            ->join('vehicle', 'vehicle.id', '=', 'vehicle_details.vehicle_id')
            ->join('car_model', 'car_model.id', '=', 'vehicle.car_model_id')
            ->join('car_category', 'car_category.id', '=', 'vehicle.category_id')
            ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
            ->join('pick_drop_location', 'pick_drop_location.id', '=', 'bookings.pickup_location_id')
            ->join('destination', 'destination.id', '=', 'bookings.destination_id')
            ->where('bookings.status','completed')
            ->where('bookings.users_id',$user->id) 
            ->orderBy('starttrip', 'asc'); 
    
        

        return DataTables::of($bookings)
        ->editColumn('payment_status', function($booking) {
            return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium '.$booking->status_class.'">
                            '.ucfirst($booking->payment_status).'
                        </span>';
        })
          
            ->addColumn('car_make', function($booking) {
                return $booking->car_make;
            }) 
            ->editColumn('endtrip_datetime', function($booking) {
                return Carbon::parse($booking->endtrip)
                    ->format('d M Y g:i a');  
            }) 

            ->addColumn('action', function($booking) {
 
                return '<div class="flex items-center gap-1">
                            <button id="'.$booking->id.'" class="user-view-live-booking p-2 bg-emerald-500 text-white text-xs rounded-sm" 
                                    >
                                <i class="fa-duotone fa-telescope mr-1"></i>View
                            </button> 
                      
            </div>';
            })
            ->rawColumns(['payment_status', 'action'])
            ->make(true);
    }


public function showCancelledBooking()
{
    return view('user.cancelledbooking'); 
}

 public function getCancelledBookings()
    {
        $user = Sentinel::check();
        $bookings = DB::table('bookings')
            ->select([
               'bookings.id',
                'bookings.amount',
                'bookings.booking_pnr', 
                'vehicle.name as car_make',
                'vehicle.seats',
                'variants.name as variant_name',
                'car_model.name as model_name',
                'car_category.name as category_name',
                'bookings.booking_datetime', 
                'bookings.payment_status',
                'bookings.refund_status', 
                'bookings.cancelled_time',
                'bookings.starttrip',
                'bookings.endtrip',
                'bookings.mode',
                DB::raw("CONCAT(pick_drop_location.name, ' → ', destination.name) as route"),
                DB::raw("CASE 
                            WHEN bookings.payment_status = 'paid' THEN 'bg-emerald-50 text-[10px] text-emerald-600'
                            ELSE 'bg-red-50 text-red-600 text-[10px]'
                         END as status_class")
            ])
            ->join('users', 'users.id', '=', 'bookings.users_id')
            ->join('vehicle_details', 'vehicle_details.id', '=', 'bookings.vehicle_details_id')
            ->join('vehicle', 'vehicle.id', '=', 'vehicle_details.vehicle_id')
            ->join('car_model', 'car_model.id', '=', 'vehicle.car_model_id')
            ->join('car_category', 'car_category.id', '=', 'vehicle.category_id')
            ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
            ->join('pick_drop_location', 'pick_drop_location.id', '=', 'bookings.pickup_location_id')
            ->join('destination', 'destination.id', '=', 'bookings.destination_id')
            ->where('bookings.status','cancelled')
            ->where('bookings.users_id',$user->id) 
            ->orderBy('starttrip', 'asc'); 
    
        

        return DataTables::of($bookings)
        ->editColumn('payment_status', function($booking) {
            return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium '.$booking->status_class.'">
                            '.ucfirst($booking->payment_status).'
                        </span>';
        })
        ->editColumn('refund_status', function($booking) {

              if ($booking->cancelled_time && $booking->starttrip) {
                 $cancelledTime = Carbon::parse($booking->cancelled_time);
                 $pickupTime = Carbon::parse($booking->starttrip);
                 $hoursBeforePickup = $cancelledTime->diffInHours($pickupTime, false); 
                if ($hoursBeforePickup > 72) { 
                    $refundableAmount = $booking->amount * 0.75;
                } elseif ($hoursBeforePickup > 24) { 
                   $refundableAmount = $booking->amount * 0.25;
                } else { 
                  $refundableAmount = 0; 
               }
            }

              $refundBadge = match($booking->refund_status) {
                   'required' => '<span  class="font-VietanamPro p-2 bg-blue-800 text-white text-xs rounded-md" 
                          >
                      <i class="fa-solid fa-exclamation-circle mr-1"></i> Refundable  ₹'.number_format(round($refundableAmount),2).' 
                   </span>',
                   'initiated' => '<span  class="font-VietanamPro p-2 bg-amber-500 text-white text-xs rounded-md"
                       >
                       <i class="fa-duotone fa-spinner-third mr-1"></i>Refund Initiated
                    </span>',
                    'refunded' => '<span  class="font-VietanamPro p-2 bg-blue-500 text-white text-xs rounded-md"
                       >
                       <i class="fa-solid fa-check-circle mr-1"></i> Refunded
                    </span>', 
        default => '<span  class="font-VietanamPro p-2 bg-rose-500 text-white text-xs rounded-md" 
                          >
                      <i class="fa-solid fa-exclamation-circle mr-1"></i> Not Eligible
                   </span>',
      };

      return $refundBadge;


        })
          
            ->addColumn('car_make', function($booking) {
                return $booking->car_make;
            }) 
             ->editColumn('booking_datetime', function($booking) {
                return Carbon::parse($booking->booking_datetime)
                    ->format('d M Y g:i a');  
            }) 
            ->editColumn('cancelled_time', function($booking) {
                return Carbon::parse($booking->cancelled_time)
                    ->format('d M Y g:i a');  
            }) 
            
            ->editColumn('endtrip_datetime', function($booking) {
                return Carbon::parse($booking->endtrip)
                    ->format('d M Y g:i a');  
            }) 

            ->addColumn('action', function($booking) {
 
                return '<div class="flex items-center gap-1">
                            <button id="'.$booking->id.'" class="user-view-live-booking p-2 bg-emerald-500 text-white text-xs rounded-sm" 
                                    >
                                <i class="fa-duotone fa-telescope mr-1"></i>View
                            </button> 
                      
            </div>';
            })
            ->rawColumns(['refund_status','payment_status', 'action'])
            ->make(true);
    }




 public function cancelBooking(Request $request){
        $bookingDetails = DB::table('bookings')->where('id', $request->id)->first();

$bookingPayments = DB::table('bookings_payments')
    ->where('booking_id', $request->id)
    ->sum('recieved_amount');
 
if ($bookingPayments >= $bookingDetails->amount) {
 
        $cancelledTime = Carbon::parse(now());
        $pickupTime = Carbon::parse($bookingDetails->starttrip);
        $hoursBeforePickup = $cancelledTime->diffInHours($pickupTime, false); 
        if ($hoursBeforePickup > 24) { 
            DB::table('bookings')
                 ->where('id', $request->id)
                 ->update([
               'car_status' => 'stock',
               'status' => 'cancelled',
               'refund_status' => 'required',
               'cancelled_time' => now()
            ]);
        
        }
        else
        {

             DB::table('bookings')
                 ->where('id', $request->id)
                 ->update([
               'car_status' => 'stock',
               'status' => 'cancelled',
               'refund_status' => 'required',
               'cancelled_time' => now()
            ]);

        } 

    } else {
    DB::table('bookings')
        ->where('id', $request->id)
        ->update([
            'car_status' => 'stock',
            'status' => 'cancelled'
        ]);
}


$user = Sentinel::check();

   $bookingData = [
        'booking_pnr' => $bookingDetails->booking_pnr
    ]; 

    $userInfo = (object)[   
        'first_name' => $user->first_name,
        'last_name' => $user->last_name,
        'email' => $user->email
    ];  

      event(new BookingCancelled($bookingData, $userInfo));

       $adminRole = Sentinel::findRoleBySlug('admin');
         $admins = $adminRole->users()->get();
         foreach ($admins as $admin) { 
            $admin->notify(new BookingcancelledNotification([
                 'booking' => [
            'pnr' => $bookingDetails->booking_pnr
        ],
        'user' => [
             'first_name' => $user->first_name,
             'last_name' => $user->last_name,
             'email' => $user->email
        ]
            ]));   
         } 


return response()->json([
    'success' => "success",
    'message' => "Booking Cancelled"
]);

 }




}

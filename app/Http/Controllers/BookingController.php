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
use App\Models\Booking;
use App\Exports\BookingsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;


class BookingController extends Controller
{
    public function getLiveBookings(Request $request)
    {
        $bookings = DB::table('bookings')
            ->select([
                'bookings.id',
                'bookings.order_id',
                'bookings.booking_pnr',
                'users.first_name',
                'users.last_name',
                'users.phone_code',
                'users.phone',
                'users.email',
                'vehicle.name as car_make',
                'variants.name as variant_name',
                'bookings.booking_datetime',
                'bookings.payment_status',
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
            ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
            ->join('pick_drop_location', 'pick_drop_location.id', '=', 'bookings.pickup_location_id')
            ->join('destination', 'destination.id', '=', 'bookings.destination_id')
            ->where('bookings.status','booked')
           ->where(function($query) {
               $query->where(DB::raw('NOW()'), '>=', DB::raw('starttrip'))
                     ->where(DB::raw('NOW()'), '<=', DB::raw('endtrip'));
           });


            if ($request->location && $request->location !== 'all') {
                  $bookings->where('bookings.location_id', $request->location);
                }

           if ($request->payment && $request->payment !== 'all') {
                $bookings->where('bookings.payment_status', $request->payment);
                }

           if ($request->mode && $request->mode !== 'all') {
                 $bookings->where('bookings.mode', $request->mode);
                }
    
        

        return DataTables::of($bookings)
         ->editColumn('booking_pnr', function($booking) {
    $badgeClass = $booking->mode === 'online' ? 
        'bg-purple-100 text-purple-600' : 'bg-pink-100 text-pink-500';
    $badgeText = $booking->mode === 'online' ? 'Online' : 'Offline';
    
    return '<div class="flex items-center">
        <span>'.$booking->booking_pnr.'</span>
        <span class="ml-2 px-3 py-1 text-[10px] font-VietanamPro rounded-full '.$badgeClass.'"><i class="fa-regular fa-dot-circle"></i> '.$badgeText.'</span>
    </div>';
})
            ->addColumn('car_make', function($booking) {
                return $booking->car_make;
            })
            ->addColumn('user', function($booking) {
                return $booking->first_name;
            })
            ->addColumn('phone', function($booking) {
                return '+'.$booking->phone_code.' '.$booking->phone;
            })
            ->editColumn('starttrip', function($booking) {
                return Carbon::parse($booking->starttrip)
                    ->format('d M Y g:i a');  
            })
            ->addColumn('status_badge', function($booking) {
                return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium '.$booking->status_class.'">
                            '.ucfirst($booking->payment_status).'
                        </span>';
            })
            ->addColumn('action', function($booking) {
                return '<div class="flex items-center gap-1">
                            <a class="p-2 bg-emerald-500 text-white text-xs rounded-sm" 
                                    href="'.route('admin.singlebooking', $booking->booking_pnr).'">
                                <i class="fa-duotone fa-telescope mr-1"></i>View
                            </a>
                             '.($booking->car_status !== 'stock' ? 
                    '<button class="p-2 bg-blue-500 text-white opacity-70 cursor-not-allowed text-xs rounded-md" disabled>
                        <i class="fa-solid fa-timer mr-1"></i> Dropped
                    </button>' : 
                    '<button class="car-drop p-2 bg-amber-500  text-white text-xs rounded-md" 
                            data-cardrop-id="'.$booking->id.'">
                        <i class="fa-solid fa-timer mr-1"></i> Drop
                    </button>'
                ).'
 
                          
                            <button id="'.$booking->id.'" class="cancel-booking p-2 bg-red-500 hover:bg-red-600 text-white text-xs rounded-sm" 
                                     >
                        <i class="fa-solid fa-ban mr-0.5"></i>Cancel
                     </button>
                        </div>';
            })
             ->rawColumns(['booking_pnr','status_badge', 'action'])
            ->make(true);
    }

      //  <button data-starttrip="'.Carbon::parse($booking->starttrip)->format('Y-m-d').'" class="endtrip p-2 bg-rose-500 text-white text-xs rounded-md" 
                            //       data-booking-pnr="'.$booking->booking_pnr.'"  data-endtrip-id="'.$booking->id.'">
                            //     <i class="fas fa-hourglass-half mr-1"></i> End Trip
                            // </button>

    public function cardrop(Request $request)
    {
        DB::table('bookings')
            ->where('id', $request->id)
            ->update(['car_status' => 'dropped']);
        return response()->json([
            'success' => "success",
            'message' => "Car Dropped"
        ]);
    }






    public function calculateExtendTripAmount(Request $request)
{
    try {
        $request->validate([
            'id' => 'required|integer|exists:bookings,id',
            'ending_datetime' => 'required|string'
        ]);

        $booking = DB::table('bookings')
            ->join('vehicle_details', 'bookings.vehicle_details_id', '=', 'vehicle_details.id')
            ->join('variants', 'vehicle_details.variant_id', '=', 'variants.id')
            ->select(
                'bookings.starttrip', 
                'bookings.endtrip',
                'variants.weekday_hourly_rate'
            )
            ->where('bookings.id', $request->id)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }

        try {
            $startTrip   = Carbon::parse($booking->starttrip);  
            $oldEndTrip  = Carbon::parse($booking->endtrip);  
            $newEndTrip  = Carbon::createFromFormat('d-m-Y h:i A', $request->ending_datetime);
        } catch (\Exception $dateException) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid date format. Error: ' . $dateException->getMessage()
            ], 400);
        }

        if ($newEndTrip->lte($oldEndTrip)) {
            return response()->json([
                'success' => false,
                'message' => 'New ending time must be after current trip end time'
            ], 400);
        }
 
        $fullTrip = $this->calculateTripPrice($startTrip, $newEndTrip, $booking->weekday_hourly_rate);
 
        $oldTrip  = $this->calculateTripPrice($startTrip, $oldEndTrip, $booking->weekday_hourly_rate);
 
       $extendedAmount = $fullTrip['base_price'] - $oldTrip['base_price'];


        return response()->json([
            'success' => true,
            'amount' => round($extendedAmount),
            'message' => 'Extended trip amount calculated successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error calculating extended trip amount: ' . $e->getMessage()
        ], 500);
    }
}


   public function endTrip(Request $request)
{
    $validator = Validator::make($request->all(), [
        'booking_id' => 'unique:end_booking',
        'fuel_charges' => 'nullable|numeric',
        'late_delhivery_charges' => 'nullable|numeric',
        'cleaning_charges' => 'nullable|numeric',
        'damage_charges' => 'nullable|numeric',
        'fasttag_charges' => 'nullable|numeric',
        'returned_amount' => 'nullable|numeric'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation error',
            'errors' => $validator->errors()
        ]);
    }

    DB::beginTransaction();
    try {
        $isExtended = $request->filled('extended_trip_price');

        $data = [
            'booking_id'           => $request->id,
            'is_extended'          => $isExtended ? 'yes' : 'no',
            'extended_charge'      => $isExtended ? $request->extended_trip_price : 0.00,
            'ended_time'           => $isExtended 
                                        ? Carbon::createFromFormat('d-m-Y h:i A', $request->ending_datetime)->format('Y-m-d H:i:s') 
                                        : NULL,
            'fuel_charges'         => $request->fuel_charges ?? 0.00,
            'late_delhivery_charges'=> $request->late_delhivery_charges ?? 0.00,
            'cleaning_charges'     => $request->cleaning_charges ?? 0.00,
            'damage_charges'       => $request->damage_charges ?? 0.00,
            'fasttag_charges'      => $request->fasttag_charges ?? 0.00,
            'returned_amount'      => $request->returned_amount ?? 0.00
        ];

        DB::table('end_booking')->insert($data);
 
        $booking = DB::table('bookings')->where('id', $request->id)->first();

        $updateData = [
            'status'     => 'completed',
            'car_status' => 'returned'
        ];
 
        if ($isExtended) {
            $updateData['amount'] = $booking->amount + $request->extended_trip_price;

            if ($booking->payment_status === 'paid') {
                $updateData['payment_status'] = 'partial';
            }
        }

        DB::table('bookings')
            ->where('id', $request->id)
            ->update($updateData);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Trip ended successfully'
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Failed to end trip',
            'error'   => $e->getMessage()
        ]);
    }
}



 

    public function getUpcomingBookings(Request $request)
    {
        $bookings = DB::table('bookings')
            ->select([
                'bookings.id',
                'bookings.order_id',
                'bookings.booking_pnr',
                'users.first_name',
                'users.last_name',
                'users.phone_code',
                'users.phone',
                'users.email',
                'vehicle.name as car_make',
                'variants.name as variant_name',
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
            ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
            ->join('pick_drop_location', 'pick_drop_location.id', '=', 'bookings.pickup_location_id')
            ->join('destination', 'destination.id', '=', 'bookings.destination_id')
            ->where('bookings.status','booked')
            ->where(function($query) { 
                $query->where(DB::raw('NOW()'), '<', DB::raw('starttrip'));
            })
            ->orderBy('starttrip', 'asc'); 

            if ($request->location && $request->location !== 'all') {
                  $bookings->where('bookings.location_id', $request->location);
                }

           if ($request->payment && $request->payment !== 'all') {
                $bookings->where('bookings.payment_status', $request->payment);
                }

           if ($request->mode && $request->mode !== 'all') {
                 $bookings->where('bookings.mode', $request->mode);
                }
    
        

        return DataTables::of($bookings)
         ->editColumn('booking_pnr', function($booking) {
    $badgeClass = $booking->mode === 'online' ? 
        'bg-purple-100 text-purple-600' : 'bg-pink-100 text-pink-500';
    $badgeText = $booking->mode === 'online' ? 'Online' : 'Offline';
    
    return '<div class="flex items-center">
        <span>'.$booking->booking_pnr.'</span>
        <span class="ml-2 px-3 py-1 text-[10px] font-VietanamPro rounded-full '.$badgeClass.'"><i class="fa-regular fa-dot-circle"></i> '.$badgeText.'</span>
    </div>';
})
 
            ->addColumn('car_make', function($booking) {
                return $booking->car_make;
            })
            ->addColumn('user', function($booking) {
                return $booking->first_name;
            })
            ->addColumn('phone', function($booking) {
                return '+'.$booking->phone_code.' '.$booking->phone;
            })
            ->editColumn('starttrip', function($booking) {
                return Carbon::parse($booking->starttrip)
                    ->format('d M Y g:i a');  
            })
            ->addColumn('status_badge', function($booking) {
                return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium '.$booking->status_class.'">
                            '.ucfirst($booking->payment_status).'
                        </span>';
            })
            ->addColumn('action', function($booking) {
                return '<div class="flex items-center gap-1">
                            <a href="'.route('admin.singlebooking', $booking->booking_pnr).'" class="p-2 bg-emerald-500 text-white text-xs rounded-sm" 
                                     >
                                <i class="fa-duotone fa-telescope mr-1"></i>View
                            </a>  

                         <button id="'.$booking->id.'" class="cancel-booking p-2 bg-red-500 hover:bg-red-600 text-white text-xs rounded-sm" 
                                     >
                               <i class="fa-solid fa-ban mr-1"></i>Cancel
                            </button>  
                        </div>';
            })
            ->rawColumns(['booking_pnr','status_badge', 'action'])
            ->make(true);
    }





    public function getCompletedBookings(Request $request)
    {
       $bookings = DB::table('bookings')
    ->select([
        'bookings.id',
        'bookings.order_id',
        'bookings.booking_pnr',
        'users.first_name',
        'users.last_name',
        'users.phone_code',
        'users.phone',
        'users.email',
        'vehicle.name as car_make',
        'variants.name as variant_name',
        'bookings.booking_datetime',
        'bookings.payment_status',
        'bookings.starttrip',
        'bookings.endtrip',
        'bookings.mode',
        'bookings.car_status',
        DB::raw("CONCAT(pick_drop_location.name, ' → ', destination.name) as route"),
        DB::raw("CASE 
                    WHEN bookings.payment_status = 'paid' THEN 'bg-emerald-50 text-[10px] text-emerald-600'
                    ELSE 'bg-red-50 text-red-600 text-[10px]'
                 END as status_class")
    ])
    ->join('users', 'users.id', '=', 'bookings.users_id')
    ->join('vehicle_details', 'vehicle_details.id', '=', 'bookings.vehicle_details_id')
    ->join('vehicle', 'vehicle.id', '=', 'vehicle_details.vehicle_id')
    ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
    ->join('pick_drop_location', 'pick_drop_location.id', '=', 'bookings.pickup_location_id')
    ->join('destination', 'destination.id', '=', 'bookings.destination_id')
    ->where(function ($query) {
    $query->where('bookings.status', '=', 'completed')
          ->orWhere(function ($q) {
              $q->where(DB::raw('CURDATE()'), '>', DB::raw('DATE(starttrip)'))
                ->where(DB::raw('CURDATE()'), '>', DB::raw('DATE(endtrip)'));
          });
     })
     ->where('bookings.status', '!=', 'cancelled');


     if ($request->location && $request->location !== 'all') {
                  $bookings->where('bookings.location_id', $request->location);
                }

           if ($request->payment && $request->payment !== 'all') {
                $bookings->where('bookings.payment_status', $request->payment);
                }

           if ($request->mode && $request->mode !== 'all') {
                 $bookings->where('bookings.mode', $request->mode);
                }

        

        return DataTables::of($bookings)
         ->editColumn('booking_pnr', function($booking) {
    $badgeClass = $booking->mode === 'online' ? 
        'bg-purple-100 text-purple-600' : 'bg-pink-100 text-pink-500';
    $badgeText = $booking->mode === 'online' ? 'Online' : 'Offline';
    
    return '<div class="flex items-center">
        <span>'.$booking->booking_pnr.'</span>
        <span class="ml-2 px-3 py-1 text-[10px] font-VietanamPro rounded-full '.$badgeClass.'"><i class="fa-regular fa-dot-circle"></i> '.$badgeText.'</span>
    </div>';
})
            ->addColumn('car_make', function($booking) {
                return $booking->car_make;
            })
            ->addColumn('user', function($booking) {
                return $booking->first_name;
            })
            ->addColumn('phone', function($booking) {
                return '+'.$booking->phone_code.' '.$booking->phone;
            })
            ->editColumn('starttrip', function($booking) {
                return Carbon::parse($booking->starttrip)
                    ->format('d M Y g:i a');  
            })
            ->addColumn('status_badge', function($booking) {
                return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium '.$booking->status_class.'">
                            '.ucfirst($booking->payment_status).'
                        </span>';
            })
          ->addColumn('action', function($booking) {
    $buttons = '<div class="flex items-center gap-1 font-semibold font-VietanamPro">
        <a href="'.route('admin.singlebooking', $booking->booking_pnr).'" class="p-2 bg-emerald-500 text-white text-xs rounded-md">
            <i class="fa-duotone fa-telescope mr-1"></i>View
        </a>';

    if ($booking->car_status == 'stock') {
        $buttons .= '<button id="'.$booking->id.'" class="cancel-booking p-2 bg-red-500 hover:bg-red-600 text-white text-xs rounded-sm" 
                                     >
            <i class="fa-solid fa-ban mr-1"></i>Cancel
        </button>';
    } elseif ($booking->car_status == 'dropped') {
        $buttons .= '<button data-starttrip="'.Carbon::parse($booking->starttrip)->format('Y-m-d').'" class="endtrip p-2 bg-rose-500 text-white text-xs rounded-md" 
                                  data-booking-pnr="'.$booking->booking_pnr.'"  data-endtrip-id="'.$booking->id.'">
                                <i class="fas fa-hourglass-half mr-1"></i> End Trip
                            </button>';
    } else {
       $btnInnerText = '<svg class="size-4.5 shrink-0" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" fill="currentColor">
    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
    <g id="SVGRepo_iconCarrier">
        <path style="fill:#E2E5E7;" d="M128,0c-17.6,0-32,14.4-32,32v448c0,17.6,14.4,32,32,32h320c17.6,0,32-14.4,32-32V128L352,0H128z"></path>
        <path style="fill:#B0B7BD;" d="M384,128h96L352,0v96C352,113.6,366.4,128,384,128z"></path>
        <polygon style="fill:#CAD1D8;" points="480,224 384,128 480,128"></polygon>
        <path style="fill:#F15642;" d="M416,416c0,8.8-7.2,16-16,16H48c-8.8,0-16-7.2-16-16V256c0-8.8,7.2-16,16-16h352c8.8,0,16,7.2,16,16V416z"></path>
        <g>
            <path style="fill:#FFFFFF;" d="M101.744,303.152c0-4.224,3.328-8.832,8.688-8.832h29.552c16.64,0,31.616,11.136,31.616,32.48c0,20.224-14.976,31.488-31.616,31.488h-21.36v16.896c0,5.632-3.584,8.816-8.192,8.816c-4.224,0-8.688-3.184-8.688-8.816V303.152zM118.624,310.432v31.872h21.36c8.576,0,15.36-7.568,15.36-15.504c0-8.944-6.784-16.368-15.36-16.368H118.624z"></path>
            <path style="fill:#FFFFFF;" d="M196.656,384c-4.224,0-8.832-2.304-8.832-7.92v-72.672c0-4.592,4.608-7.936,8.832-7.936h29.296c58.464,0,57.184,88.528,1.152,88.528H196.656zM204.72,311.088V368.4h21.232c34.544,0,36.08-57.312,0-57.312H204.72z"></path>
            <path style="fill:#FFFFFF;" d="M303.872,312.112v20.336h32.624c4.608,0,9.216,4.608,9.216,9.072c0,4.224-4.608,7.68-9.216,7.68h-32.624v26.864c0,4.48-3.184,7.92-7.664,7.92c-5.632,0-9.072-3.44-9.072-7.92v-72.672c0-4.592,3.456-7.936,9.072-7.936h44.912c5.632,0,8.96,3.344,8.96,7.936c0,4.096-3.328,8.704-8.96,8.704h-37.248V312.112z"></path>
        </g>
        <path style="fill:#CAD1D8;" d="M400,432H96v16h304c8.8,0,16-7.2,16-16v-16C416,424.8,408.8,432,400,432z"></path>
    </g>
</svg> Invoice';

$buttons .= '<button id="'.$booking->booking_pnr.'" data-text="'.htmlspecialchars($btnInnerText, ENT_QUOTES).'" class="downloadCompleteBill py-2 px-2 inline-flex items-center gap-x-2 text-xs font-medium rounded-md border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700">
    '.$btnInnerText.'
</button>';
    }

    $buttons .= '</div>';
    return $buttons;
})
             ->rawColumns(['booking_pnr','status_badge', 'action'])
            ->make(true);
    }

    public function getCancelledBookings(Request $request)
    {
        $bookings = DB::table('bookings')
            ->select([
                'bookings.id',
                'bookings.payment_id',
                'bookings.order_id',
                'bookings.booking_pnr',
                'bookings.amount',
                'users.first_name',
                'users.last_name',
                'users.phone_code',
                'users.phone',
                'users.email',
                'vehicle.name as car_make',
                'variants.name as variant_name',
                'bookings.booking_datetime',
                'bookings.payment_status',
                'bookings.starttrip',
                'bookings.endtrip',
                'bookings.refund_status',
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
            ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
            ->join('pick_drop_location', 'pick_drop_location.id', '=', 'bookings.pickup_location_id')
            ->join('destination', 'destination.id', '=', 'bookings.destination_id')
            ->where('bookings.status','cancelled');

            if ($request->location && $request->location !== 'all') {
                  $bookings->where('bookings.location_id', $request->location);
                }

           if ($request->payment && $request->payment !== 'all') {
                $bookings->where('bookings.payment_status', $request->payment);
                }

           if ($request->mode && $request->mode !== 'all') {
                 $bookings->where('bookings.mode', $request->mode);
                }
    
        

        return DataTables::of($bookings)
         ->editColumn('booking_pnr', function($booking) {
    $badgeClass = $booking->mode === 'online' ? 
        'bg-purple-100 text-purple-600' : 'bg-pink-100 text-pink-500';
    $badgeText = $booking->mode === 'online' ? 'Online' : 'Offline';
    
    return '<div class="flex items-center">
        <span>'.$booking->booking_pnr.'</span>
        <span class="ml-2 px-3 py-1 text-[10px] font-VietanamPro rounded-full '.$badgeClass.'"><i class="fa-regular fa-dot-circle"></i> '.$badgeText.'</span>
    </div>';
})
            ->addColumn('car_make', function($booking) {
                return $booking->car_make;
            })
            ->addColumn('user', function($booking) {
                return $booking->first_name;
            })
            ->addColumn('phone', function($booking) {
                return '+'.$booking->phone_code.' '.$booking->phone;
            })
            ->editColumn('starttrip', function($booking) {
                return Carbon::parse($booking->starttrip)
                    ->format('d M Y g:i a');  
            })
            ->addColumn('status_badge', function($booking) {
                return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium '.$booking->status_class.'">
                            '.ucfirst($booking->payment_status).'
                        </span>';
            })
            ->addColumn('action', function($booking) {
            $refundableAmount = 0;
            $showRefundButton = true;
     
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
            $showRefundButton = false;
        }
    }
    
    $refundButton = match($booking->refund_status) {
        'required' => '<button id="'.$booking->id.'" class="refund-required-btn p-2 bg-blue-800 text-white text-xs rounded-md" 
                      data-paymentid="'.$booking->payment_id.'" data-refundable="'.round($refundableAmount).'">
                      <i class="fa-solid fa-exclamation-circle mr-1"></i> Refund Required
                   </button>',
        'initiated' => '<button id="'.$booking->id.'"  class="refund-initiated-btn p-2 bg-amber-500 text-white text-xs rounded-md"
                       >
                       <i class="fa-duotone fa-spinner-third mr-1"></i>Refund Initiated
                    </button>',
        'refunded' => '<button id="'.$booking->id.'"  class="refund-complete-btn p-2 bg-blue-500 text-white text-xs rounded-md"
                       >
                       <i class="fa-solid fa-check-circle mr-1"></i> Refunded
                    </button>', 
        default => '',
    };
     
    if (!$showRefundButton && in_array($booking->refund_status, ['required', 'initiated'])) {
        $refundButton = '<span class="bg-red-100 text-red-500 p-2 rounded-md font-VietanamPro font-semibold text-xs"><i class="fa-duotone mr-1 fa-circle-minus"></i> 100% Deduction</span>';
    }
    
    return '<div class="flex items-center gap-1">
                <a class="p-2  bg-emerald-500 text-white text-xs rounded-sm" 
                        href="'.route('admin.singlebooking', $booking->booking_pnr).'">
                    <i class="fa-duotone fa-telescope mr-1"></i>View
                </a> 
                '.$refundButton.'
            </div>';
})

             ->rawColumns(['booking_pnr','status_badge', 'action'])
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

return response()->json([
    'success' => "success",
    'message' => "Booking Cancelled"
]);

 }












    public function viewSingleBooking($bookingpnr)
    {
       if (!$bookingpnr) {
            
            abort(404);
        }

      $bookingDetails = DB::table('bookings')
    ->select([
        'bookings.id',
        'bookings.booking_pnr', 
        'bookings.toairport', 
        'bookings.fromairport', 
        'bookings.amount',
        'bookings.payment_status',
        'bookings.discounted_amount',
        'bookings.order_id',
        'bookings.payment_id',
        'bookings.mode',
        'bookings.starttrip',
        'bookings.endtrip',
        'bookings.booking_datetime',
        'bookings.manual_destination',
        'bookings.status',
        'bookings.refund_status',
        'bookings.car_status', 
        'bookings.payment_link', 

        'users.image as userimage',
        'users.first_name',
        'users.last_name',
        'users.phone_code',
        'users.phone',
        'users.email',

        'vehicle.thumbnail as vehicle_thumbnail',
        'vehicle.name as vehicle_name',
        'vehicle.fuel_type',
        'vehicle.transmission', 
        
        'variants.name as variant_name',
        'variants.weekday_hourly_rate',

        'end_booking.is_extended',
        'end_booking.extended_charge',
        'end_booking.ended_time',
        'end_booking.fuel_charges',
        'end_booking.late_delhivery_charges',
        'end_booking.cleaning_charges',
        'end_booking.damage_charges',
        'end_booking.fasttag_charges',
        'end_booking.returned_amount',

        'pickup_location.name as pickup_location_name',
        'dropoff_location.name as dropoff_location_name',
        'destination.name as destination'
    ])
    ->join('users', 'users.id', '=', 'bookings.users_id')
    ->join('vehicle_details', 'vehicle_details.id', '=', 'bookings.vehicle_details_id')
    ->join('vehicle', 'vehicle.id', '=', 'vehicle_details.vehicle_id')
    ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
    ->join('destination', 'destination.id', '=', 'bookings.destination_id')
    ->join('pick_drop_location as pickup_location', 'pickup_location.id', '=', 'bookings.pickup_location_id')
    ->join('pick_drop_location as dropoff_location', 'dropoff_location.id', '=', 'bookings.dropoff_location_id')
    ->leftJoin('end_booking', 'end_booking.booking_id', '=', 'bookings.id')
    ->where('bookings.booking_pnr', $bookingpnr)
    ->first();

    $paymentHistory = DB::table('bookings_payments')->where('bookings_payments.booking_id', $bookingDetails->id)->get();
   

       return view('admin.singlebooking',compact('bookingDetails','paymentHistory'));
    }
 



    public function showInstantBooking(){


        $locations = DB::table('location')
        ->orderBy('id', 'asc')
        ->get();

        $users = DB::table('users')
        ->select(['users.id','users.image','users.first_name','users.last_name','users.email','users.phone_code','users.phone'])
        ->rightjoin('user_doc','user_doc.users_id','=','users.id')
        ->where('user_doc.status','verified')
        ->get();

        return view('admin.instantbooking', compact('users','locations'));
    }



public function getAvailableVehicles(Request $request)
{
    $locationId = $request->location_id;
    $startTrip =  Carbon::createFromFormat('d-m-Y-h-i-A',$request->starttrip);
    $endTrip = Carbon::createFromFormat('d-m-Y-h-i-A',$request->endtrip);
    
     
    if (!$locationId || !$startTrip || !$endTrip) {
        return response()->json(['error' => 'Missing required parameters'], 400);
    }
    
     
    $location = DB::table('location')->where('id', $locationId)->first();
    if (!$location) {
        return response()->json(['error' => 'Location not found'], 404);
    }
      
     
    $vehicles = DB::table('vehicle')
        ->where('vehicle.status', 'active')
        ->select(
            'vehicle.id',
            'vehicle.thumbnail',
            'vehicle.name',
            'vehicle.fuel_type',
            'vehicle.transmission',
            'vehicle.drive',
            'vehicle.seats'
        )
        ->whereExists(function ($query) use ($locationId, $startTrip, $endTrip) {
            $query->select(DB::raw(1))
                ->from('vehicle_details')
                ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
                ->where('vehicle_details.status', 'active')
                ->where('vehicle_details.location_id', $locationId)
                ->where('vehicle_details.vehicle_id', DB::raw('vehicle.id'))
                ->whereNotExists(function ($bookingQuery) use ($startTrip, $endTrip) {
                    $bookingQuery->select(DB::raw(1))
                        ->from('bookings')
                        ->where('bookings.vehicle_details_id', DB::raw('vehicle_details.id'))
                        ->where('bookings.status', '=', 'booked')
                        ->where(function ($dateQuery) use ($startTrip, $endTrip) {
                             
                            $dateQuery->where(function ($q) use ($startTrip) {
                                $q->where('starttrip', '<=', $startTrip)
                                    ->where('endtrip', '>=', $startTrip);
                            })
                            ->orWhere(function ($q) use ($endTrip) {
                                $q->where('starttrip', '<=', $endTrip)
                                    ->where('endtrip', '>=', $endTrip);
                            })
                            ->orWhere(function ($q) use ($startTrip, $endTrip) {
                                $q->where('starttrip', '>=', $startTrip)
                                    ->where('endtrip', '<=', $endTrip);
                            });
                        });
                });
        })
        ->get();
     
    $formattedVehicles = $vehicles->map(function($vehicle) {
        return [
            'id' => $vehicle->id,
            'name' => $vehicle->name,
            'thumbnail' => $vehicle->thumbnail,
            'fuel_type' => $vehicle->fuel_type,
            'transmission' => ucfirst($vehicle->transmission),
            'drive' => $vehicle->drive,
            'seats' => $vehicle->seats
        ];
    });
    
    return response()->json($formattedVehicles);
}



public function getVehicleVariants(Request $request)
{
    $vehicleId = $request->vehicle_id;
    $locationId = $request->location_id;
    $startTrip =  Carbon::createFromFormat('d-m-Y-h-i-A',$request->starttrip);
    $endTrip = Carbon::createFromFormat('d-m-Y-h-i-A',$request->endtrip);
    $totalHours = $startTrip->diffInHours($endTrip);
    
    // Validate inputs
    if (!$vehicleId || !$locationId || !$startTrip || !$endTrip) {
        return response()->json(['error' => 'Missing required parameters'], 400);
    }
    
    // Calculate total hours
    // $startDateTime = new \DateTime($startTrip);
    // $endDateTime = new \DateTime($endTrip);
    // $interval = $startDateTime->diff($endDateTime);
    // $totalHours = ($interval->days * 24) + $interval->h;
    
    // Get variants for this vehicle
    $variants = DB::table('variants')
        ->join('vehicle_details', 'variants.id', '=', 'vehicle_details.variant_id')
        ->where('vehicle_details.vehicle_id', $vehicleId)
        ->where('vehicle_details.status', 'active')
        ->where('vehicle_details.location_id', $locationId)
        ->select(
            'variants.id as variant_id',
            'variants.name as variant_name',
            'variants.weekday_hourly_rate',
            DB::raw('COUNT(vehicle_details.id) as total_vehicles'),
            DB::raw('MAX(vehicle_details.model_year) as model_year'),
            DB::raw('MAX(vehicle_details.ac) as ac'),
            DB::raw('MAX(vehicle_details.music_system) as music_system'),
            DB::raw('MAX(vehicle_details.sunroof) as sunroof')
        )
        ->groupBy('variants.id', 'variants.name', 'variants.weekday_hourly_rate')
        ->get();
    
    $result = [];
    
    foreach ($variants as $variant) { 
        $bookedCount = DB::table('bookings')
            ->join('vehicle_details', 'bookings.vehicle_details_id', '=', 'vehicle_details.id')
            ->where('vehicle_details.vehicle_id', $vehicleId)
            ->where('vehicle_details.variant_id', $variant->variant_id)
            ->where('vehicle_details.location_id', $locationId)
            ->where('bookings.status', '=', 'booked')
            ->where(function ($query) use ($startTrip, $endTrip) { 
                $query->where(function ($q) use ($startTrip) {
                    $q->where('starttrip', '<=', $startTrip)
                        ->where('endtrip', '>=', $startTrip);
                }) 
                ->orWhere(function ($q) use ($endTrip) {
                    $q->where('starttrip', '<=', $endTrip)
                        ->where('endtrip', '>=', $endTrip);
                }) 
                ->orWhere(function ($q) use ($startTrip, $endTrip) {
                    $q->where('starttrip', '>=', $startTrip)
                        ->where('endtrip', '<=', $endTrip);
                });
            })
            ->count();
         
        $availableCount = $variant->total_vehicles - $bookedCount;
        $isAvailable = $availableCount > 0;
         
        $vehicleDetailId = null;
        if ($isAvailable) {
            $availableVehicleDetail = DB::table('vehicle_details')
                ->where('vehicle_details.vehicle_id', $vehicleId)
                ->where('vehicle_details.variant_id', $variant->variant_id)
                ->where('vehicle_details.location_id', $locationId)
                ->where('vehicle_details.status', 'active')
                ->whereNotIn('vehicle_details.id', function($query) use ($startTrip, $endTrip) {
                    $query->select('bookings.vehicle_details_id')
                        ->from('bookings')
                        ->where('bookings.status', '!=', 'cancelled')
                        ->where(function ($q) use ($startTrip, $endTrip) { 
                            $q->where(function ($q1) use ($startTrip) {
                                $q1->where('starttrip', '<=', $startTrip)
                                    ->where('endtrip', '>=', $startTrip);
                            }) 
                            ->orWhere(function ($q1) use ($endTrip) {
                                $q1->where('starttrip', '<=', $endTrip)
                                    ->where('endtrip', '>=', $endTrip);
                            }) 
                            ->orWhere(function ($q1) use ($startTrip, $endTrip) {
                                $q1->where('starttrip', '>=', $startTrip)
                                    ->where('endtrip', '<=', $endTrip);
                            });
                        });
                })
                ->first();
            
            if ($availableVehicleDetail) {
                $vehicleDetailId = $availableVehicleDetail->id;
            }
        }
         $pricingData = $this->calculateTripPrice($startTrip, $endTrip, $variant->weekday_hourly_rate);
   
         
        $totalPrice = round($pricingData['base_price']);
        $taxAmount = round($pricingData['tax_amount']);
         
        if ($isAvailable) {
            $result[] = [
                'id' => $variant->variant_id,
                'vehicle_detail_id' => $vehicleDetailId,
                'name' => $variant->variant_name,
                'model_year' => $variant->model_year,
                'ac' => $variant->ac,
                'music_system' => $variant->music_system,
                'sunroof' => $variant->sunroof,
                'hourly_rate' => $variant->weekday_hourly_rate,
                'total_price' => round($totalPrice),
                'tax_amount' => $taxAmount,
                'available_count' => $availableCount,
                'total_count' => $variant->total_vehicles
            ];
        }
    }
    
    return response()->json($result);
}


function calculateTripPrice($startTrip, $endTrip, $hourlyRate)
{ 
    $totalHours = $startTrip->diffInHours($endTrip);
     
     
    $baseDayRate = $hourlyRate * 24;
    
    $totalPrice = 0;
    $breakdown = [];
    
    if ($totalHours <= 24) { 
        $totalPrice = $hourlyRate * $totalHours;
        $breakdown[] = [
            'period' => "First {$totalHours} hours",
            'rate' => $hourlyRate,
            'hours' => $totalHours,
            'amount' => $totalPrice
        ];
    } else { 
        $totalPrice += $baseDayRate;
        $breakdown[] = [
            'period' => 'First 24 hours',
            'rate' => $hourlyRate,
            'hours' => 24,
            'amount' => $baseDayRate
        ];
        
        $remainingHours = $totalHours - 24;
        $currentHour = 24;
        
        while ($remainingHours > 0) {
            $dayNumber = floor($currentHour / 24) + 1;
            $extraHourRate = $baseDayRate * 0.10;  
            
            if ($remainingHours <= 10) { 
                $extraAmount = $remainingHours * $extraHourRate;
                $totalPrice += $extraAmount;
                
                $breakdown[] = [
                    'period' => "Extra {$remainingHours} hours (Day {$dayNumber})",
                    'rate' => $extraHourRate,
                    'hours' => $remainingHours,
                    'amount' => $extraAmount
                ];
                
                $remainingHours = 0;
            } elseif ($remainingHours <= 24) { 
                $extraAmount = 10 * $extraHourRate;
                $totalPrice += $extraAmount;
                
                $breakdown[] = [
                    'period' => "Extra 10 hours + " . ($remainingHours - 10) . " free hours (Day {$dayNumber})",
                    'rate' => $extraHourRate,
                    'hours' => 10,
                    'amount' => $extraAmount
                ];
                
                $remainingHours = 0;
            } else { 
                $extraAmount = 10 * $extraHourRate;
                $totalPrice += $extraAmount;
                
                $freeHours = 24 - 10;  
                
                $breakdown[] = [
                    'period' => "Extra 10 hours + {$freeHours} free hours (Day {$dayNumber})",
                    'rate' => $extraHourRate,
                    'hours' => 10,
                    'amount' => $extraAmount
                ];
                
                $remainingHours -= 24; 
                $currentHour += 24;
            }
        }
    }
     
    $taxAmount = round($totalPrice * 18 / 100);
    $finalAmount = $totalPrice + $taxAmount;
    
    return [
        'total_hours' => $totalHours,
        'base_price' => $totalPrice,
        'tax_amount' => $taxAmount,
        'final_amount' => $finalAmount,
        'breakdown' => $breakdown
    ];
}

  

public function fetchPickDrop(Request $request)
{
    $pickDropLocations = DB::table('pick_drop_location')
        ->where('location_id', $request->location_id)
        ->get();

    $destinations = DB::table('destination')
        ->where('location_id', $request->location_id)
        ->get();

    return response()->json([
        'pickDropLocations' => $pickDropLocations,
        'destinations' => $destinations 
    ]);
}
 

public function instantBooking(Request $request)
{ 
    $user = Sentinel::getUser();
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized access'
        ]);
    }

 
    $validator = Validator::make($request->all(), [
        'location_id' => 'required|exists:location,id',
        'starttrip' => 'required|date',
        'endtrip' => 'required|date|after:starttrip',
        'user' => 'required|exists:users,id', 
        'totalPayable' => 'required|numeric|min:0', 
        'discountedamount' => 'nullable|numeric|min:0'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation errors',
            'errors' => $validator->errors()
        ]);
    }

  $totalPayable =  $request->totalPayable;
  $discountedamount = !empty($request->discountedamount) ?  $request->discountedamount : 0;
  $totalPayment = max(0, $totalPayable - $discountedamount);
 

    $acceptPartial = false;
    $firstMinPartialAmount = 0;

   if ($totalPayment > 2000) {
      $acceptPartial = true;
      $firstMinPartialAmount = 2000 * 100; 
    } elseif ($totalPayment > 1000) {
      $acceptPartial = true;
      $firstMinPartialAmount = 1000 * 100;  
    }

    

    DB::beginTransaction();
    try { 
        $customer = Sentinel::findById($request->user);
        if (!$customer) {
            throw new \Exception('User not found');
        }
 
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        
          $endTripDate = Carbon::createFromFormat('d-m-Y h:i A', $request->endtrip);
          $expireDate = $endTripDate->addDays(15);
          $expireBy = $expireDate->timestamp;
          $bookingPNR = 'GR' . Str::upper(Str::random(8)); 

          if($request->payment_mode == 'razorpay')
{
    $paymentLinkData = [
          'amount' => $totalPayment * 100,
          'currency' => 'INR', 
          'accept_partial' => $acceptPartial,
          'description' => 'Payment For Booking  #' . $bookingPNR,
          'customer' => [
              'name' => $customer->first_name . ' ' . $customer->last_name,
              'email' => $customer->email,
            //  'contact' => '+' . $customer->phone_code . $customer->phone
           ],
          'notify' => [
              'sms' => true,
              'email' => true
          ],
          'reminder_enable' => true,
          'expire_by' => $expireBy,
          'reference_id' => 'BOOKING_' . time() . '_' . $user->id,
          'callback_url' => route('dashboard'),  
          'callback_method' => 'get', 
        ];
 
      if ($acceptPartial) {
          $paymentLinkData['first_min_partial_amount'] = $firstMinPartialAmount;
       }

       $paymentLink = $api->paymentLink->create($paymentLinkData);

    }
    else
    {
        $paymentLink = NULL;
    }



        $startTrip =  Carbon::parse($request->starttrip);
        $endTrip = Carbon::parse($request->endtrip);

        $availableVehicleDetail = DB::table('vehicle_details')
        ->where('vehicle_details.vehicle_id', $request->vehicleSelect)
        ->where('vehicle_details.variant_id', $request->variantSelect)
        ->where('vehicle_details.location_id', $request->location_id)
        ->where('vehicle_details.status', 'active')
        ->whereNotIn('vehicle_details.id', function($query) use ($startTrip, $endTrip) {
            $query->select('bookings.vehicle_details_id')
                ->from('bookings')
                ->where('bookings.status', '!=', 'cancelled')
                ->where(function ($q) use ($startTrip, $endTrip) { 
                    $q->where(function ($q1) use ($startTrip) {
                        $q1->where('starttrip', '<=', $startTrip)
                            ->where('endtrip', '>=', $startTrip);
                    }) 
                    ->orWhere(function ($q1) use ($endTrip) {
                        $q1->where('starttrip', '<=', $endTrip)
                            ->where('endtrip', '>=', $endTrip);
                    })  
                    ->orWhere(function ($q1) use ($startTrip, $endTrip) {
                        $q1->where('starttrip', '>=', $startTrip)
                            ->where('endtrip', '<=', $endTrip);
                    });
                });
        })
        ->first();


         if($request->has('manual_destination'))
        {
           $manual_destination = $request->manual_destination;
        }
        else{
           $manual_destination = NULL; 
         }


        

        $bookingInstance =  Booking::create([
            'booking_pnr' => $bookingPNR,
            'users_id' => $customer->id,
            'vehicle_details_id' => $availableVehicleDetail->id,
            'location_id' => $request->location_id,
            'pickup_location_id' => $request->instantPickupSelect,
            'dropoff_location_id' => $request->instantDropoffSelect,
            'destination_id' => $request->instantDestinationSelect,
            'manual_destination' => $manual_destination,
            'toairport' => $request->toairport,
            'fromairport' => $request->fromairport,
            'amount' => $request->totalPayable, 
            'discounted_amount' => $discountedamount,
            'payment_status' => 'unpaid',
            'payment_id' => $request->payment_mode == 'offline' ? NULL : $paymentLink->id, 
            'mode' => 'offline',
            'payment_mode' => $request->payment_mode,
            'starttrip' => $startTrip,
            'endtrip' => $endTrip, 
            'status' => 'booked',
            'payment_link' =>  $request->payment_mode == 'offline' ? NULL : $paymentLink->short_url
        ]); 
        DB::commit();
        $bookingInstance->searchable(); 
  
        return response()->json([
            'success' => true,
            'pnr' => $bookingPNR,
            'amount' => $totalPayment,
            'payment_link' => $request->payment_mode == 'offline' ? NULL : $paymentLink->short_url,
            'url' => route('admin.singlebooking',['bookingpnr' => $bookingPNR])
        ]);

    } catch (\Throwable $e) { 
        DB::rollback();
        return response()->json([
            'success' => false,
            'message' => 'Payment initialization failed: ' . $e->getMessage()
        ], 500);
    }
}

public function issueRefund(Request $request)
{
       $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

         
        try { 
            $refund = $api->payment
                ->fetch($request->payment_id)
                ->refund([
                    'amount' => $request->amount * 100,
                    'speed' => $request->type, 
                    'notes' => [
                        'reason' => $request->reason ?? 'Customer request',
                    ],
                ]);

            DB::table('bookings')
            ->where('id', $request->booking_id)
            ->update(['refund_status' => 'initiated']);

            DB::table('bookings')
            ->where('id', $request->booking_id)
            ->update(['refund_status' => 'initiated']);

            DB::table('bookings_refund')
            ->insert([
                 'booking_id' => $request->booking_id,
                 'refund_id' => $refund->id,
                 'refund_type' => $request->type,
                 'refunded_amount' => $request->amount,
                 'status' => $refund->status 
            ]);
                
                
            return response()->json([
                'success' => true, 
                'data' => $refund->toArray(),
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 400);
        } 


}




public function fetchRefundStatus(Request $request)
{
    try { 
        $request->validate([
            'id' => 'required|exists:bookings_refund,booking_id'
        ]);
 
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
 
        $refundData = DB::table('bookings_refund')
            ->where('booking_id', $request->id)
            ->first();

        if (!$refundData) {
            return response()->json([
                'success' => false,
                'message' => 'Refund record not found'
            ], 404);
        } 

        $razorpayRefund = $api->refund->fetch($refundData->refund_id);
 
        $statusColor = [
            'processed' => 'bg-green-100 text-green-800',
            'failed' => 'bg-red-100 text-red-800',
            'pending' => 'bg-yellow-100 text-yellow-800'
        ][$razorpayRefund->status] ?? 'bg-gray-100 text-gray-800';
 
        $createdAt = date('d M Y, h:i A', $razorpayRefund->created_at);

        $refundStatus = ucfirst($razorpayRefund->status);
        $refundAmount = number_format($razorpayRefund->amount / 100,2);
        $speedProcessed = ucfirst($razorpayRefund->speed_processed) ?? 'Normal';
 
        $html = <<<HTML
    <div class="   mx-auto">
        <div class="bg-white   overflow-hidden ">
            
            <div class="bg-gradient-to-r from-rose-500 to-pink-500 p-5 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-bold"><i class="fa-light fa-calendar-edit mr-1"></i> Details</h2> 
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {$statusColor} font-VietanamPro">
                        {$refundStatus}
                    </span>
                </div>
            </div>

            <!-- Body -->
            <div class="p-5">
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Refund Amount</p>
                            <p>{$refundAmount}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6 pt-3 border-t border-gray-100 font-VietanamPro">
                        <div>
                            <p class="text-sm text-gray-500">Payment ID</p>
                            <p class="font-medium text-xs truncate mt-2">{$razorpayRefund->payment_id}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Refund ID</p>
                            <p class="font-medium text-xs truncate mt-2">{$razorpayRefund->id}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-3 border-t border-gray-100 font-VietanamPro">
                        <div>
                            <p class="text-sm text-gray-500">Initiated On</p>
                            <p class="font-medium text-xs mt-2">{$createdAt}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Speed</p>
                             <p class="font-medium text-xs mt-2">{$speedProcessed}</p>
                             
                        </div>
                    </div> 

                    <div class="mt-2 bg-blue-100  font-VietanamPro border border-blue-200 text-sm text-blue-800 rounded-lg p-4 dark:bg-blue-800/10 dark:border-blue-900 dark:text-blue-500" role="alert" tabindex="-1" aria-labelledby="hs-soft-color-info-label">
                   <span id="hs-soft-color-info-label" class="font-bold">NOTE</span> It Can take 5-7 Business Days To Refund.
                   </div>
                </div>

                 
            </div>
        </div>
    </div>
HTML;

         return response()->json([
            'success' => true, 
            'template' => $html
        ]);

    } catch (\Razorpay\Api\Errors\BadRequestError $e) {
        return response()->json([
            'success' => false,
            'message' => 'Razorpay API Error: ' . $e->getMessage()
        ], 400);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error fetching refund status: ' . $e->getMessage()
        ], 500);
    }
}



  public function exportbookings()
  {
    $filename = 'bookings_' . date('Y-m-d') . '.xlsx';
    $path = 'exports/' . $filename; 
    Excel::store(new BookingsExport(), $path, 'public');  
    return response()->json([
      'download_url' => asset('storage/' . $path)
     ]);
  }

public function depositPaymentShow()
{
    // Fetch booking details with user information
    $bookings = DB::table('bookings')
        ->join('users', 'bookings.users_id', '=', 'users.id')
        ->select(
            'bookings.id as booking_id',
            'bookings.booking_pnr',
            'users.first_name',
            'users.last_name',
            'users.email',
            'bookings.amount', 
            'bookings.payment_status'
        )
        ->where('bookings.payment_status', '<>', 'paid')  
        ->orderBy('booking_id', 'desc')
        ->get();

    return view('admin.depositpayment', compact('bookings'));
}


public function getPaymentDetails(Request $request)
{
   
    $booking = DB::table('bookings')
        ->where('bookings.id', $request->id)
        ->first();

    if (!$booking) {
        return response()->json(['error' => 'Booking not found'], 404);
    }

    $totalPaid = DB::table('bookings_payments')
        ->where('booking_id', $booking->id)
        ->sum('recieved_amount');

    $remainingAmount = $booking->amount - $totalPaid;

    return response()->json([
        'total_amount' => $booking->amount,
        'paid_amount' => $totalPaid,
        'remaining_amount' => $remainingAmount
    ]);
}


public function processPayment(Request $request)
{
    $validated = $request->validate([
        'booking_id' => 'required|exists:bookings,id',
        'amount' => 'required|numeric|min:1'
    ]);

    DB::beginTransaction();
    try {
         
        $booking = DB::table('bookings')
            ->where('id', $validated['booking_id'])
            ->first();
        
        if (!$booking) {
            throw new \Exception('Booking not found');
        }
 
        $totalPaid = DB::table('bookings_payments')
            ->where('booking_id', $validated['booking_id'])
            ->sum('recieved_amount') + $validated['amount'];
        
        $remainingAmount = $booking->amount - $totalPaid;
        
 
        $updateData = [];
        
        $fullypaidStatus = false;
        if ($remainingAmount <= 0) {
            $fullypaidStatus = true;
            $updateData['payment_status'] = 'paid';
             DB::table('bookings')
            ->where('id', $validated['booking_id'])
            ->update($updateData);

            $message = 'Payment completed successfully!';
        } else {
            $message = 'Partial payment received. ₹' . number_format($remainingAmount, 2) . ' remaining.';
        }
        
       
         
        DB::table('bookings_payments')->insert([
            'booking_id' => $validated['booking_id'],
            'recieved_amount' => $validated['amount']
        ]);
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'id' => $validated['booking_id'], 
            'fully_paid' => $fullypaidStatus,
            'amount' =>  $validated['amount'],
            'message' => $message
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Payment processing failed: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Payment processing failed: ' . $e->getMessage()
        ], 500);
    }
}







}

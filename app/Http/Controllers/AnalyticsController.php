<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;    
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon; 
use Illuminate\Support\Facades\Log;

use App\Models\Booking;
use App\Models\Location;


class AnalyticsController extends Controller
{

   public function viewDashboard(){

    $currentMonth = Carbon::now()->month;
    $currentYear = Carbon::now()->year;
    
  
    $locations = DB::table('bookings')
        ->join('location', 'bookings.location_id', '=', 'location.id')
        ->select(
            'location.id',
            'location.name as location_name',
            DB::raw('COUNT(bookings.id) as total_bookings')
        )
        ->whereMonth('bookings.booking_datetime', $currentMonth)
        ->whereYear('bookings.booking_datetime', $currentYear)
        ->groupBy('location.id', 'location.name')
        ->orderByDesc('total_bookings')
        ->get();
        

    $statusCounts = DB::table('bookings')
        ->join('location', 'bookings.location_id', '=', 'location.id')
        ->select(
            'location.id',
            'bookings.status',
            DB::raw('COUNT(bookings.id) as count')
        )
        ->whereMonth('bookings.booking_datetime', $currentMonth)
        ->whereYear('bookings.booking_datetime', $currentYear)
        ->whereIn('bookings.status', ['completed', 'cancelled', 'booked'])
        ->groupBy('location.id', 'bookings.status')
        ->get()
        ->groupBy('id');
        
     
    $locations->transform(function ($location) use ($statusCounts) {
        $statusData = $statusCounts->get($location->id, collect());
        
        $location->completed = $statusData->where('status', 'completed')->first()->count ?? 0;
        $location->cancelled = $statusData->where('status', 'cancelled')->first()->count ?? 0;
        $location->booked = $statusData->where('status', 'booked')->first()->count ?? 0;
        
        return $location;
    });
        
    $totalLocations = $locations->count();
    $totalBookings = $locations->sum('total_bookings');
  


    $currentMonth = now()->month;
    $currentYear = now()->year;
 
    $totalReceivedPayments = DB::table('bookings_payments')
        ->join('bookings', 'bookings_payments.booking_id', '=', 'bookings.id')
        ->where('bookings.status', '!=', 'cancelled')
        ->sum('bookings_payments.recieved_amount') ?? 0;
 
    $totalBookingAmounts = DB::table('bookings')
        ->where('status', '!=', 'cancelled')
        ->sum('amount') ?? 0;
 
    $totalDuePayments = $totalBookingAmounts - $totalReceivedPayments;

 
    $thisMonthRevenue = DB::table('bookings_payments')
        ->join('bookings', 'bookings_payments.booking_id', '=', 'bookings.id')
        ->where('bookings.refund_status', '!=', 'initiated')
        ->where('bookings.refund_status', '!=', 'refunded')
        ->whereMonth('bookings_payments.created', $currentMonth)
        ->whereYear('bookings_payments.created', $currentYear)
        ->sum('bookings_payments.recieved_amount') ?? 0;
 
    $paidTransactions = DB::table('bookings')
        ->where('payment_status', 'paid')
        ->where('status', '!=', 'cancelled')
        ->count();

    $partialTransactions = DB::table('bookings')
        ->where('payment_status', 'partial')
        ->where('status', '!=', 'cancelled')
        ->count();

    $unpaidTransactions = DB::table('bookings')
        ->where('payment_status', 'unpaid')
        ->where('status', '!=', 'cancelled')
        ->count();

    $metrics = [
        'totalUsers' => DB::table('users')
              ->join('role_users', 'users.id', '=', 'role_users.user_id') 
              ->join('roles', 'role_users.role_id', '=', 'roles.id') 
              ->where('roles.slug', 'user') 
              ->count(),

        'totalSuccessBookings' => DB::table('bookings') 
              ->count(),

        'receivedPayments' => $totalReceivedPayments,

        'duePayments' => max(0, $totalDuePayments),  

        'totalRefunds' => DB::table('bookings_refund')
            ->join('bookings', 'bookings_refund.booking_id', '=', 'bookings.id')
            ->where('bookings_refund.status', 'processed')
            ->sum('bookings_refund.refunded_amount') ?? 0,

        'thisMonthRevenue' => $thisMonthRevenue,

        'completedBookings' => DB::table('bookings')
            ->where('status', 'completed')
            ->count(),

        'totalBookings' => DB::table('bookings')
            ->where('status', '!=', 'cancelled')
            ->count(),

        'activeInvoices' => DB::table('bookings')
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->where('status', '!=', 'cancelled')
            ->count(),

        'paidTransactions' => $paidTransactions,

        'dueTransactions' => $unpaidTransactions + $partialTransactions,

        'partialTransactions' => $partialTransactions,

        'refundTransactions' => DB::table('bookings_refund')
            ->where('status', 'processed')
            ->count(),
    ];

    
    $metrics['totalBalance'] = $metrics['receivedPayments'] - $metrics['totalRefunds'];
    $metrics['successRate'] = $metrics['totalBookings'] > 0 
        ? round(($metrics['completedBookings'] / $metrics['totalBookings']) * 100, 1)
        : 0;

    $totalPayments = $metrics['receivedPayments'] + $metrics['duePayments'];
    $metrics['receivedPercentage'] = $totalPayments > 0 
        ? round(($metrics['receivedPayments'] / $totalPayments) * 100)
        : 0;
    $metrics['duePercentage'] = $totalPayments > 0 
        ? round(($metrics['duePayments'] / $totalPayments) * 100)
        : 0;
    $metrics['refundPercentage'] = $metrics['receivedPayments'] > 0 
        ? round(($metrics['totalRefunds'] / $metrics['receivedPayments']) * 100)
        : 0;

    return view('admin.dashboard', [
        'metrics' => $metrics,
        'currentDate' => now()->format('F j, Y'),
        'locations' => $locations, 
        'totalLocations' => $totalLocations, 
        'totalBookings' => $totalBookings
    ]);
}
    
public function getBookingStats()
{
    $currentYear = date('Y');
    
    $onlineBookings = DB::table('bookings')
        ->select(DB::raw('MONTH(booking_datetime) as month'), DB::raw('COUNT(*) as count'))
        ->where('mode', 'online')
        ->whereYear('booking_datetime', $currentYear)
        ->groupBy('month')
        ->get()
        ->pluck('count', 'month')
        ->toArray();
    
    $offlineBookings = DB::table('bookings')
        ->select(DB::raw('MONTH(booking_datetime) as month'), DB::raw('COUNT(*) as count'))
        ->where('mode', 'offline')
        ->whereYear('booking_datetime', $currentYear)
        ->groupBy('month')
        ->get()
        ->pluck('count', 'month')
        ->toArray();
     
    $onlineData = array_fill(1, 12, 0);
    $offlineData = array_fill(1, 12, 0);
     
    foreach ($onlineBookings as $month => $count) {
        $onlineData[$month] = (int)$count;
    }
    
    foreach ($offlineBookings as $month => $count) {
        $offlineData[$month] = (int)$count;
    }
    
    return response()->json([
        'online' => array_values($onlineData),
        'offline' => array_values($offlineData)
    ]);
}



 
public function getMostBookedVehicles()
{
    $mostBooked = DB::table('bookings')
        ->select(
            'vehicle.name as vehicle_name',
            'vehicle.thumbnail as vehicle_thumbnail',
            'vehicle_details.id as vehicle_detail_id',
            DB::raw('COUNT(bookings.id) as booking_count')
        )
        ->join('vehicle_details', 'bookings.vehicle_details_id', '=', 'vehicle_details.id')
        ->join('vehicle', 'vehicle_details.vehicle_id', '=', 'vehicle.id')
        ->groupBy('vehicle_details.id', 'vehicle.name', 'vehicle.thumbnail')
        ->orderByDesc('booking_count')
        ->limit(6)  
        ->get();

    return response()->json([
        'status' => 'success',
        'vehicles' => $mostBooked->map(function($item) {
            return [
                'name' => $item->vehicle_name,
                'image' => Storage::url($item->vehicle_thumbnail),  
                'booking_count' => $item->booking_count
            ];
        })
    ]);
}




  public function getLocationBookingStats()
    {
       
        $locationData = DB::table('bookings')
            ->join('location', 'bookings.location_id', '=', 'location.id')
            ->select(
                'location.id',
                'location.name',
                DB::raw('COUNT(bookings.id) as count')
            )
            ->groupBy('location.id', 'location.name')
            ->get();
         
        $totalLocationBookings = $locationData->sum('count');
        $locationData = $locationData->map(function($item) use ($totalLocationBookings) {
            $item->percentage = $totalLocationBookings > 0 
                ? round(($item->count / $totalLocationBookings) * 100, 1) 
                : 0;
            return $item;
        });
         
        $statusData = [
            'booked' => [
                'count' => DB::table('bookings')->where('status', 'booked')->count(),
                'percentage' => 0
            ],
            'completed' => [
                'count' => DB::table('bookings')->where('status', 'completed')->count(),
                'percentage' => 0
            ],
            'cancelled' => [
                'count' => DB::table('bookings')->where('status', 'cancelled')->count(),
                'percentage' => 0
            ]
        ];
         
        $totalBookings = array_sum(array_map(function($item) {
            return $item['count'];
        }, $statusData));
        
        if ($totalBookings > 0) {
            foreach ($statusData as $status => $data) {
                $statusData[$status]['percentage'] = round(($data['count'] / $totalBookings) * 100, 1);
            }
        }
        
        return response()->json([
            'locationData' => $locationData,
            'statusData' => $statusData,
            'totalBookings' => $totalBookings
        ]);
    }






    // public function getBookings()
    // {
    //     $currentMonthStart = Carbon::now()->startOfMonth();
    //     $currentMonthEnd = Carbon::now()->endOfMonth();

    //     $bookings = DB::table('bookings')
    //         ->join('vehicle_details', 'bookings.vehicle_details_id', '=', 'vehicle_details.id')
    //         ->join('vehicle', 'vehicle_details.vehicle_id', '=', 'vehicle.id')
    //         ->join('users', 'bookings.users_id', '=', 'users.id')
    //         ->select(
    //             'bookings.id',
    //             'bookings.starttrip',
    //             'bookings.endtrip',
    //             'bookings.status',
    //             'vehicle.name as vehicle_name',
    //             'users.first_name as customer_name',
    //             'vehicle_details.number'
    //         )
    //         ->whereBetween('bookings.starttrip', [$currentMonthStart, $currentMonthEnd])
    //         ->orWhereBetween('bookings.endtrip', [$currentMonthStart, $currentMonthEnd])
    //         ->get()
    //         ->map(function ($booking) {
    //             $endDate = Carbon::parse($booking->endtrip)->addDay()->format('Y-m-d');
                
    //             return [
    //                 'id' => $booking->id,
    //                 'title' => $booking->vehicle_name . ' (' . $booking->number . ')',
    //                 'start' => $booking->starttrip,
    //                 'end' => $endDate,
    //                 'color' => $this->getStatusColor($booking->status),
    //                 'extendedProps' => [
    //                     'status' => $booking->status,
    //                     'customer' => $booking->customer_name,
    //                     'reg_number' => $booking->number
    //                 ]
    //             ];
    //         });

    //     return response()->json($bookings);
    // }

    // private function getStatusColor($status)
    // {
    //     return match($status) {
    //         'confirmed' => '#4CAF50',  
    //         'pending' => '#FFC107',   
    //         'cancelled' => '#F44336',  
    //         'completed' => '#2196F3',  
    //         'maintenance' => '#9C27B0', 
    //         default => '#9E9E9E',     
    //     };
    // }



}

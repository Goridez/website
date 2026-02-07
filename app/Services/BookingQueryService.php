<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class BookingQueryService
{
    /**
     * Base booking query with all necessary joins
     * 
     * @param array $selectColumns Additional columns to select
     * @return \Illuminate\Database\Query\Builder
     */
    public static function baseQuery(array $selectColumns = [])
    {
        $defaultColumns = [
            'bookings.id',
            'bookings.order_id',
            'bookings.booking_pnr',
            'bookings.booking_datetime',
            'bookings.payment_status',
            'bookings.starttrip',
            'bookings.endtrip',
            'bookings.mode',
            'vehicle.name as car_make',
            'variants.name as variant_name',
            DB::raw("CONCAT(pick_drop_location.name, ' → ', destination.name) as route"),
            DB::raw("CASE 
                        WHEN bookings.payment_status = 'paid' THEN 'bg-emerald-50 text-[10px] text-emerald-600'
                        ELSE 'bg-red-50 text-red-600 text-[10px]'
                     END as status_class")
        ];

        $columns = array_merge($defaultColumns, $selectColumns);

        return DB::table('bookings')
            ->select($columns)
            ->join('users', 'users.id', '=', 'bookings.users_id')
            ->join('vehicle_details', 'vehicle_details.id', '=', 'bookings.vehicle_details_id')
            ->join('vehicle', 'vehicle.id', '=', 'vehicle_details.vehicle_id')
            ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
            ->join('pick_drop_location', 'pick_drop_location.id', '=', 'bookings.pickup_location_id')
            ->join('destination', 'destination.id', '=', 'bookings.destination_id');
    }

    /**
     * Query for user's live bookings (currently ongoing)
     * 
     * @param int $userId
     * @return \Illuminate\Database\Query\Builder
     */
    public static function userLiveBookings($userId)
    {
        return self::baseQuery([
            'vehicle.seats',
            'car_model.name as model_name',
            'car_category.name as category_name',
            'bookings.car_status'
        ])
            ->join('car_model', 'car_model.id', '=', 'vehicle.car_model_id')
            ->join('car_category', 'car_category.id', '=', 'vehicle.category_id')
            ->where('bookings.status', 'booked')
            ->where('bookings.users_id', $userId)
            ->where(function($query) {
                $query->whereBetween(DB::raw('CURDATE()'), [
                    DB::raw('DATE(starttrip)'),
                    DB::raw('DATE(endtrip)')
                ]);
            });
    }

    /**
     * Query for user's upcoming bookings
     * 
     * @param int $userId
     * @return \Illuminate\Database\Query\Builder
     */
    public static function userUpcomingBookings($userId)
    {
        return self::baseQuery([
            'vehicle.seats',
            'car_model.name as model_name',
            'car_category.name as category_name',
            'bookings.cancelled_time'
        ])
            ->join('car_model', 'car_model.id', '=', 'vehicle.car_model_id')
            ->join('car_category', 'car_category.id', '=', 'vehicle.category_id')
            ->where('bookings.status', 'booked')
            ->where('bookings.users_id', $userId)
            ->where(function($query) { 
                $query->whereRaw('CURDATE() < DATE(starttrip)');
            })
            ->orderBy('starttrip', 'asc');
    }

    /**
     * Query for user's completed bookings
     * 
     * @param int $userId
     * @return \Illuminate\Database\Query\Builder
     */
    public static function userCompletedBookings($userId)
    {
        return self::baseQuery([
            'bookings.amount',
            'vehicle.seats',
            'car_model.name as model_name',
            'car_category.name as category_name'
        ])
            ->join('car_model', 'car_model.id', '=', 'vehicle.car_model_id')
            ->join('car_category', 'car_category.id', '=', 'vehicle.category_id')
            ->where('bookings.status', 'completed')
            ->where('bookings.users_id', $userId) 
            ->orderBy('starttrip', 'asc');
    }

    /**
     * Query for user's cancelled bookings
     * 
     * @param int $userId
     * @return \Illuminate\Database\Query\Builder
     */
    public static function userCancelledBookings($userId)
    {
        return self::baseQuery([
            'bookings.amount',
            'vehicle.seats',
            'car_model.name as model_name',
            'car_category.name as category_name',
            'bookings.refund_status',
            'bookings.cancelled_time'
        ])
            ->join('car_model', 'car_model.id', '=', 'vehicle.car_model_id')
            ->join('car_category', 'car_category.id', '=', 'vehicle.category_id')
            ->where('bookings.status', 'cancelled')
            ->where('bookings.users_id', $userId)
            ->orderBy('starttrip', 'asc');
    }

    /**
     * Query for admin live bookings (currently ongoing)
     * 
     * @return \Illuminate\Database\Query\Builder
     */
    public static function adminLiveBookings()
    {
        return self::baseQuery([
            'users.first_name',
            'users.last_name',
            'users.phone_code',
            'users.phone',
            'users.email',
            'bookings.car_status'
        ])
            ->where('bookings.status', 'booked')
            ->where(function($query) {
                $query->where(DB::raw('NOW()'), '>=', DB::raw('starttrip'))
                      ->where(DB::raw('NOW()'), '<=', DB::raw('endtrip'));
            });
    }

    /**
     * Query for admin upcoming bookings
     * 
     * @return \Illuminate\Database\Query\Builder
     */
    public static function adminUpcomingBookings()
    {
        return self::baseQuery([
            'users.first_name',
            'users.last_name',
            'users.phone_code',
            'users.phone',
            'users.email'
        ])
            ->where('bookings.status', 'booked')
            ->where(function($query) { 
                $query->where(DB::raw('NOW()'), '<', DB::raw('starttrip'));
            })
            ->orderBy('starttrip', 'asc');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Location;
use Laravel\Scout\Searchable;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

class Booking extends Model
{
    use Searchable;

    protected $table = 'bookings';
    public $timestamps = false;

    protected $fillable = [
        'booking_pnr',
         'users_id',
         'vehicle_details_id',
         'location_id',
         'pickup_location_id',
         'dropoff_location_id',
         'destination_id',
         'manual_destination',
         'toairport',
         'fromairport',
         'amount',
         'coupon_id',
         'discounted_amount',
         'payment_status',
         'order_id',
         'payment_id',
         'mode',
         'payment_mode',
         'starttrip',
         'endtrip',
         'booking_datetime',
         'status',
         'refund_status',
         'car_status',
         'payment_link'
    ];

    public function toSearchableArray()
    {
        $array = $this->toArray();
        
       
        $user = $this->user;
         
        $array['user'] = $user ? [
            'first_name' => $user->first_name ?? '',
            'last_name' => $user->last_name ?? '',
            'email' => $user->email ?? '',
            'phone' => $user->phone ?? '',  
            'full_name' => ($user->first_name ?? '') . ' ' . ($user->last_name ?? '')
        ] : null;
        
        $array['location_name'] = $this->location->name;

        return $array;
    }

    public function user()
    {
         
        return $this->belongsTo(\Cartalyst\Sentinel\Users\EloquentUser::class, 'users_id', 'id');
    }

    public function location()
    { 
        return $this->belongsTo(Location::class);
    }

}

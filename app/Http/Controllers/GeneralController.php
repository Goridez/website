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
use Illuminate\Support\Facades\Notification;
use App\Notifications\InvoicePaid; 

class GeneralController extends Controller
{
    public function showHomePage()
    {
        $locationOptions = DB::table('location')
        ->orderBy('id', 'asc')
        ->get();



       $today = Carbon::today();

       $coupons = DB::table('coupons')
       ->where('type' , 'all')
       ->where('expire', '>', $today)
       ->orderBy('id', 'desc')
       ->get(); 


        return view('website.index',compact('locationOptions','coupons'));
    }



   
    public function processSearch(Request $request)
    {  
        try {
            $validated = $request->validate([
                'location' => 'required|exists:location,id',
                'starttrip' => 'required|date_format:d-m-Y h:i A',
                'endtrip' => 'required|date_format:d-m-Y h:i A|after:starttrip'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ]);
        }
    
        $start = str_replace([' ', ':'], '-', $validated['starttrip']); 
        $end = str_replace([' ', ':'], '-', $validated['endtrip']);

        $location = DB::table('location')->where('id', $validated['location'])->first();
    
        $url = route('searchresults', [
            'location' =>  $location->name,
            'start' => $start,
            'end' => $end
        ]);

         $startTrip = Carbon::createFromFormat('d-m-Y-h-i-A', $start);
         $endTrip = Carbon::createFromFormat('d-m-Y-h-i-A', $end);
         $totalHours = $startTrip->diffInHours($endTrip);
          $vehicles = DB::table('vehicle')
           ->where('vehicle.status', 'active')
           ->select(
               'vehicle.id',
                DB::raw('CONCAT("' . Storage::url('') . '", vehicle.thumbnail) as thumbnail'),
               'vehicle.name',
               'vehicle.fuel_type',
               'vehicle.transmission',
               'vehicle.drive',
               'vehicle.seats'
           )
           ->get();
   
       $result = [];
   
       foreach ($vehicles as $vehicle) {
         
           $variants = DB::table('variants')
               ->join('vehicle_details', 'variants.id', '=', 'vehicle_details.variant_id')
               ->where('vehicle_details.vehicle_id', $vehicle->id)
               ->where('vehicle_details.status', 'active')
               ->where('vehicle_details.location_id', $location->id)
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
   
           if ($variants->isEmpty()) {
               continue;  
           }
    
           $vehicleData = (array)$vehicle;
           $vehicleData['starttrip'] = $startTrip;
           $vehicleData['endtrip'] = $endTrip;
           $vehicleData['locationid'] =  $location;
           $vehicleData['variants'] = [];
           $lowestRate = PHP_FLOAT_MAX;
           $defaultVariantIndex = 0;
           
           foreach ($variants as $index => $variant) { 
               $bookedCount = DB::table('bookings')
                   ->join('vehicle_details', 'bookings.vehicle_details_id', '=', 'vehicle_details.id')
                   ->where('vehicle_details.vehicle_id', $vehicle->id)
                   ->where('vehicle_details.variant_id', $variant->variant_id)
                   ->where('vehicle_details.location_id', $location->id)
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
                       ->where('vehicle_details.vehicle_id', $vehicle->id)
                       ->where('vehicle_details.variant_id', $variant->variant_id)
                       ->where('vehicle_details.location_id', $location->id)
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
   
               $variantData = [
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
                   'is_available' => $isAvailable,
                   'available_count' => $availableCount,
                   'total_count' => $variant->total_vehicles
               ];
               
               $vehicleData['variants'][] = $variantData;
                
               if ($isAvailable && $variant->weekday_hourly_rate < $lowestRate) {
                   $lowestRate = $variant->weekday_hourly_rate;
                   $defaultVariantIndex = $index;
               }
           } 
           $vehicleData['default_variant_index'] = $defaultVariantIndex;
           $vehicleData['has_available_variants'] = collect($vehicleData['variants'])->contains('is_available', true);
           $vehicleData['lowest_price'] = $vehicleData['variants'][$defaultVariantIndex]['total_price']; 
           if ($vehicleData['has_available_variants']) {
               $result[] = (object)$vehicleData;
           }
       }
        usort($result, function($a, $b) { 
                return $a->lowest_price <=> $b->lowest_price;
        });
   
 
        return response()->json([
            'success' => true, 
            'vehicles' => $result,
            'locationid' =>  $location->id,
            'locationname' =>  $location->name,
            'start' => $startTrip,
            'end' => $endTrip,
            'url' => $url
        ]);
    }
    
 
   public function showSearchResults($locationSlug, $start, $end)
   { 


       $startTrip = Carbon::createFromFormat('d-m-Y-h-i-A', $start);
       $endTrip = Carbon::createFromFormat('d-m-Y-h-i-A', $end); 
      if (Carbon::parse($endTrip) <= Carbon::parse($startTrip)) {
        abort(404);
      }  
         
       $locationOptions = DB::table('location')
           ->orderBy('id', 'asc')
           ->get();

           $manufacturers = DB::table('car_manufacturer')
           ->orderBy('id', 'asc')
           ->get();

            $categories = DB::table('car_category')
           ->orderBy('id', 'asc')
           ->get(); 
            
      
        
       $location = DB::table('location')
           ->where('name', $locationSlug)
           ->first();
           
       if (!$location) {
           return redirect()->route('home')->with('error', 'Location not found');
       }
        
       $totalHours = $startTrip->diffInHours($endTrip);
        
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
           ->get();
   
       $result = [];
   
       foreach ($vehicles as $vehicle) {
           
           $variants = DB::table('variants')
               ->join('vehicle_details', 'variants.id', '=', 'vehicle_details.variant_id')
               ->where('vehicle_details.vehicle_id', $vehicle->id)
               ->where('vehicle_details.status', 'active')
               ->where('vehicle_details.location_id', $location->id)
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
   
           if ($variants->isEmpty()) {
               continue;  
           }
    
           $vehicleData = (array)$vehicle;
           $vehicleData['variants'] = [];
           $lowestRate = PHP_FLOAT_MAX;
           $defaultVariantIndex = 0;
           
           foreach ($variants as $index => $variant) { 
               $bookedCount = DB::table('bookings')
                   ->join('vehicle_details', 'bookings.vehicle_details_id', '=', 'vehicle_details.id')
                   ->where('vehicle_details.vehicle_id', $vehicle->id)
                   ->where('vehicle_details.variant_id', $variant->variant_id)
                   ->where('vehicle_details.location_id', $location->id)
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
                       ->where('vehicle_details.vehicle_id', $vehicle->id)
                       ->where('vehicle_details.variant_id', $variant->variant_id)
                       ->where('vehicle_details.location_id', $location->id)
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
   
               $variantData = [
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
                   'is_available' => $isAvailable,
                   'available_count' => $availableCount,
                   'total_count' => $variant->total_vehicles
               ];
               
               $vehicleData['variants'][] = $variantData;
                
               if ($isAvailable && $variant->weekday_hourly_rate < $lowestRate) {
                   $lowestRate = $variant->weekday_hourly_rate;
                   $defaultVariantIndex = $index;
               }
           }
            
           $vehicleData['rate'] = $variant->weekday_hourly_rate;
           $vehicleData['default_variant_index'] = $defaultVariantIndex;
           $vehicleData['has_available_variants'] = collect($vehicleData['variants'])->contains('is_available', true);
           $vehicleData['lowest_price'] = $vehicleData['variants'][$defaultVariantIndex]['total_price'];
           
           if ($vehicleData['has_available_variants']) {
               $result[] = (object)$vehicleData;
           }
       }
        usort($result, function($a, $b) { 
                return $a->lowest_price <=> $b->lowest_price;
        });
   
       return view('website.search-results', [
           'locationOptions' => $locationOptions,
           'availableCars' => $result,
           'start' => $startTrip,
           'end' => $endTrip,
           'location' => $location,
           'totalHours' => $totalHours,
           'manufacturers' => $manufacturers,
           'categories' => $categories, 
       ]);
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

   
 


    public function createCheckoutSession(Request $request){
 
        if( Sentinel::check() && Sentinel::getUser()->roles()->first()->slug == 'user') {
          
            $user = Sentinel::check(); 
            $isVerified = DB::table('user_doc')
            ->where('users_id', $user->id) 
            ->whereNotNull('license')
            ->where('status', 'verified')
            ->exists();
            if (!$isVerified) {
                return response()->json([
                   'success' => false,
                   'message' => "Please Verify Your KYC Documents!"
                ]);
            }
            else
            {

                $validated = $request->validate([
                    'vehicle_id' => 'required|integer|exists:vehicle,id', 
                    'variant_id' => 'required|integer|exists:variants,id',
                    'starttrip' => 'required|date',
                    'endtrip' => 'required|date|after:starttrip',
                    'location' => 'required',
                ]);
                
               
                $carDetails = DB::table('vehicle')
                    ->join('car_category', 'vehicle.category_id', '=', 'car_category.id')
                    ->join('vehicle_details', 'vehicle.id', '=', 'vehicle_details.vehicle_id')
                    ->join('variants', 'variants.id', '=', 'vehicle_details.variant_id')
                    ->where('vehicle.id', $validated['vehicle_id']) 
                    ->where('variants.id', $validated['variant_id'])
                    ->select(
                        'vehicle.id',
                        'vehicle.thumbnail',
                        'vehicle.name',
                        'vehicle.transmission',
                        'vehicle.seats',
                        'vehicle.fuel_type',
                        'car_category.name as categoryname',
                        'vehicle_details.id as vehicle_detail_id',
                        'variants.id as variant_id',
                        'variants.name as variant_name',
                        'variants.weekday_hourly_rate'
                    )
                    ->first();
                
                if (!$carDetails) {
                    return response()->json(['success' => false, 'message' => 'Invalid car selection']);
                }
                
                
                $startTrip = Carbon::parse($validated['starttrip']);
                $endTrip = Carbon::parse($validated['endtrip']);

                $diffInMinutes = $startTrip->diffInMinutes($endTrip);
                $totalHours = $diffInMinutes / 60; 


                 

                $days = floor($totalHours / 24);
                $hours = $totalHours % 24;
                $tripDuration = $days . ' day' . ($days != 1 ? 's' : '') . ' ' . $hours . ' hour' . ($hours != 1 ? 's' : ''); 

                 $pricingData = $this->calculateTripPrice($startTrip, $endTrip, $carDetails->weekday_hourly_rate);
   
                 
                $price = round($pricingData['base_price']);
                $taxes = round($pricingData['tax_amount']);  
                 
                $request->session()->put('selected_car', [
                    'thumbnail' => $carDetails->thumbnail,
                    'car_id' => $carDetails->id,
                    'car_name' => $carDetails->name, 
                    'variant_id' => $carDetails->variant_id,
                    'variant_name' => $carDetails->variant_name,
                    'category' => $carDetails->categoryname,
                    'seats' => $carDetails->seats,
                    'transmission' => $carDetails->transmission,
                    'fuel_type' => $carDetails->fuel_type,
                    'price' => $price,
                    'taxes' => $taxes,
                    'total' => $price + $taxes,
                    'hourly_rate' => $carDetails->weekday_hourly_rate,
                    'start_trip' => $validated['starttrip'],
                    'end_trip' => $validated['endtrip'],
                    'location' => $validated['location'],
                    'total_hours' => $totalHours,
                    'tripDuration' => $tripDuration
                ]); 

                return response()->json([
                    'success' => true
                 ]); 
            } 
                 
        } 
        else
        {

        $start = Carbon::parse($request->starttrip);
        $end = Carbon::parse($request->endtrip); 
        $url = route('searchresults', [
              'location' => $request->location,
              'start' => $start->format('d-m-Y-h-i-A'),  
              'end' => $end->format('d-m-Y-h-i-A')    
             ]);
            session(['last_search_url' => $url]);
            return response()->json([
                'success' => false,
                'url' => $url
                ]); 
        }

    }

    
 

    public function showCheckout()
    {

   if (Session::has('selected_car')) {  
     
      
      $selectedCar = Session::get('selected_car');

      $pickdropOptions = DB::table('pick_drop_location')
      ->join('location', 'pick_drop_location.location_id', '=', 'location.id')
       ->where('location.name', $selectedCar["location"])
       ->select('pick_drop_location.id','pick_drop_location.name')
       ->get();

       $destinationOptions =  DB::table('destination')
        ->join('location', 'destination.location_id', '=', 'location.id')
        ->where('location.name', $selectedCar["location"])
        ->select('destination.id','destination.name')
        ->get();


        $paymentOption =  DB::table('payment_settings')  
        ->select('payment_type')
        ->first();




        if(Sentinel::check())
        {
            return view('website.checkout',compact('selectedCar','pickdropOptions','destinationOptions','paymentOption'));
        }
        else
        {
            return redirect()->route('login')->with('error', 'Please Login To Continue');
        }

     
    }
    else
    {
        abort('404');
    }
        
    }

   public function applyCoupon(Request $request)
{
    if (!Sentinel::check() || Sentinel::getUser()->roles()->first()->slug != 'user') {
        return response()->json([
            'success' => false,
            'message' => 'Please log in as a user to apply coupons'
        ]);
    }

    $user = Sentinel::getUser();
    
    try {
        $validated = $request->validate([
            'coupon_code' => 'required|string'
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Please enter a valid coupon code'
        ]);
    }

    $selectedCar = $request->session()->get('selected_car');
    if (!$selectedCar) {
        return response()->json([
            'success' => false,
            'message' => 'No active booking session found'
        ]);
    }

    // First check if coupon exists at all
    $coupon = DB::table('coupons')
        ->where('name', $validated['coupon_code'])
        ->first();

    if (!$coupon) {
        return response()->json([
            'success' => false,
            'message' => 'The coupon code you entered is invalid'
        ]);
    }

    // Then check if it's expired
    if (Carbon::parse($coupon->expire)->lt(Carbon::now())) {
        return response()->json([
            'success' => false,
            'message' => 'This coupon has expired'
        ]);
    }

    // Check if trip end date is after coupon expiration
    $tripEndDate = Carbon::parse($selectedCar['end_trip']);
    $couponExpireDate = Carbon::parse($coupon->expire);
    
    if ($tripEndDate->gt($couponExpireDate)) {
        return response()->json([
            'success' => false,
            'message' => 'This coupon is not valid for trips extending beyond ' . $couponExpireDate->format('jS F, Y')
        ]);
    }

    if ($coupon->type == 'specific' && $coupon->users_id != $user->id) {
        return response()->json([
            'success' => false,
            'message' => 'This coupon is not applicable to you'
        ]);
    }

    $couponUsed = DB::table('coupon_used')
        ->where('coupon_id', $coupon->id)
        ->where('users_id', $user->id)
        ->exists();

    if ($couponUsed) {
        return response()->json([
            'success' => false,
            'message' => 'This coupon has already been used'
        ]);
    } elseif (!empty($selectedCar['coupon']['coupon_code']) && $selectedCar['coupon']['coupon_code'] === $coupon->name) {
        return response()->json([
            'success' => false,
            'message' => 'This coupon has already been applied'
        ]);
    }

    // ============ NEW CONDITIONS ============
    
    // Condition 1: Check for WELCOME5 coupon - user must have no previous bookings
    if ($coupon->name === 'WELCOME5') {
        $hasPreviousBookings = DB::table('bookings')
            ->where('users_id', $user->id)
            ->exists();
        
        if ($hasPreviousBookings) {
            return response()->json([
                'success' => false,
                'message' => 'WELCOME5 coupon is only for first-time customers'
            ]);
        }
    }
    
    // Condition 2: Check for GORIDEZ10 coupon - minimum 4 days trip duration
    if ($coupon->name === 'GORIDEZ10') {
        $tripDuration = $selectedCar['tripDuration'] ?? 0;
        
        if ($tripDuration < 4) {
            return response()->json([
                'success' => false,
                'message' => 'GORIDEZ10 coupon requires minimum 4 days trip duration. Your trip is only ' . $tripDuration . ' days.'
            ]);
        }
    }
    
    // Condition 3: Check for GORIDEZ15 coupon - minimum 7 days trip duration
    if ($coupon->name === 'GORIDEZ15') {
        $tripDuration = $selectedCar['tripDuration'] ?? 0;
        
        if ($tripDuration < 7) {
            return response()->json([
                'success' => false,
                'message' => 'GORIDEZ15 coupon requires minimum 7 days trip duration. Your trip is only ' . $tripDuration . ' days.'
            ]);
        }
    }
    
    // ============ END NEW CONDITIONS ============

    $discount = round($selectedCar['total'] * ($coupon->discount_percentage / 100));
    $couponDetails = [
        'coupon_id' => $coupon->id,
        'coupon_code' => $coupon->name,
        'discount_percentage' => $coupon->discount_percentage,
        'discount_amount' => $discount
    ];

    $selectedCar['discount'] = $discount;
    $selectedCar['discounted_total'] = $selectedCar['total'] - $discount;
    $selectedCar['coupon'] = $couponDetails;

    $request->session()->put('selected_car', $selectedCar);

    return response()->json([
        'success' => true,
        'data' => $selectedCar,
        'message' => 'Coupon applied successfully'
    ]);
}


    


public function showUrbania()
{
    return view('website.urbania');  
}

public function showContactus()
{
    return view('website.contact');  
}

public function showAboutus()
{
    return view('website.about'); 
}
public function showTariff()
{ 
    $locationOptions = DB::table('location')
        ->orderBy('id', 'asc')
        ->get();
 
    $categories = DB::table('car_category') 
        ->get();
 
    return view('website.tariff', compact('categories', 'locationOptions'));
}





 public function getTariffData(Request $request)
{
     
    try {
        
        if (!$request->has(['location', 'category'])) {
            return response()->json([
                'success' => false,
                'message' => 'Location and category parameters are required'
            ], 400);
        }

        
        $getVehicles = DB::table('vehicle')
            ->select([
                'vehicle.id',
                DB::raw('CONCAT("' . Storage::url('') . '", vehicle.thumbnail) as thumbnail'),
                'vehicle.name',
                'vehicle.fuel_type',
                'vehicle.transmission',
                'vehicle.seats',
                'car_category.name as categoryname',
                DB::raw('(SELECT MIN(rate_per_day) FROM variants WHERE variants.vehicle_id = vehicle.id) as min_rate'),
                DB::raw('(SELECT MIN(over_rate) FROM variants WHERE variants.vehicle_id = vehicle.id) as over_rate'),
                DB::raw('GROUP_CONCAT(DISTINCT vehicle_details.model_year ORDER BY vehicle_details.model_year DESC) as model_years')
            ])
            ->join('car_category', 'car_category.id', '=', 'vehicle.category_id')
            ->join('vehicle_details', 'vehicle_details.vehicle_id', '=', 'vehicle.id')
            ->where('vehicle_details.location_id', $request->location);

         
        if (!empty($request->category)) {
            $getVehicles->where('vehicle.category_id', $request->category);
        }
 
        $vehicles = $getVehicles
            ->groupBy(
                'vehicle.id',
                'vehicle.thumbnail',
                'vehicle.name',
                'vehicle.fuel_type',
                'vehicle.transmission',
                'vehicle.seats',
                'car_category.name'
            )
            ->get()
            ->map(function ($vehicle) {
                $vehicle->model_years = $vehicle->model_years 
                    ? explode(',', $vehicle->model_years) 
                    : [];
                return $vehicle;
            })
            ->sortBy('min_rate')
            ->values()
            ->toArray();

        $settings = DB::table('settings')->first();

        return response()->json([
            'success' => true,
            'data' => $vehicles,
            'showdiscount' => $settings->showdiscount
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

 





public function showTwoWheelerTariff()
{
    return view('website.twowheelertariff'); 
}

public function showPrivacyPolicy()
{
    return view('website.privacy'); 
}

public function showTerms()
{
    return view('website.terms'); 
}

public function showRefunds()
{
    return view('website.refunds'); 
}


public function showRentWithDriver()
{
    return view('website.rentwithdriver'); 
}

public function showTempoTraveller()
{
    return view('website.tempotraveller'); 
}

public function getBookingGap()
{
    try { 
        $setting = DB::table('settings') 
                    ->select('bookinggap', 'disabled_dates')
                    ->first();

        $minDateRange = $setting ? (int)$setting->bookinggap : 1;
        $disabledDates = $setting ? $setting->disabled_dates : null;

        return response()->json([
            'minDateRange' => $minDateRange,
            'disabled_dates' => $disabledDates
        ]);

    } catch (\Exception $e) { 
        return response()->json([
            'minDateRange' => 1,
            'disabled_dates' => null
        ]);
    }
}





     public function filterVehicles(Request $request)
    {
         
        $locationId = $request->input('location_id');
        $startTrip = $request->input('start_trip');
        $endTrip = $request->input('end_trip');
        $seats = $request->input('seats', []);
        $fuelTypes = $request->input('fuel_types', []);
        $manufacturers = $request->input('manufacturers', []);
        $transmissions = $request->input('transmissions', []);
        $sort = $request->input('sort', 'low_to_high');  
 
        $start = Carbon::parse($startTrip);
        $end = Carbon::parse($endTrip);
        $totalHours = $start->diffInHours($end);

        $query = DB::table('vehicle')
            ->where('vehicle.status', 'active')
            ->select(
                'vehicle.id',
                DB::raw('CONCAT("' . Storage::url('') . '", vehicle.thumbnail) as thumbnail'),
                'vehicle.name',
                'vehicle.fuel_type',
                'vehicle.transmission',
                'vehicle.drive',
                'vehicle.seats',
                'vehicle.manufacturer_id'
            );
 
        if (!empty($seats)) {
            $query->whereIn('vehicle.seats', $seats);
        }

        if (!empty($fuelTypes)) {
            $query->whereIn('vehicle.fuel_type', $fuelTypes);
        }

        if (!empty($manufacturers)) {
            $query->whereIn('vehicle.manufacturer_id', $manufacturers);
        }

        if (!empty($transmissions)) {
            $query->whereIn('vehicle.transmission', $transmissions);
        }

        $vehicles = $query->get();
        $result = [];

        foreach ($vehicles as $vehicle) {
            $variants = DB::table('variants')
                ->join('vehicle_details', 'variants.id', '=', 'vehicle_details.variant_id')
                ->where('vehicle_details.vehicle_id', $vehicle->id)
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

            if ($variants->isEmpty()) {
                continue;
            }
            $location = DB::table('location')->where('id', $locationId)->first();
            $vehicleData = (array)$vehicle;
            $vehicleData['starttrip'] = $startTrip;
            $vehicleData['endtrip'] = $endTrip;
            $vehicleData['locationid'] =  $location->name;

            $vehicleData['variants'] = [];
            $lowestRate = PHP_FLOAT_MAX;
            $defaultVariantIndex = 0;

            foreach ($variants as $index => $variant) {
                $bookedCount = DB::table('bookings')
                    ->join('vehicle_details', 'bookings.vehicle_details_id', '=', 'vehicle_details.id')
                    ->where('vehicle_details.vehicle_id', $vehicle->id)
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
                        ->where('vehicle_details.vehicle_id', $vehicle->id)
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

               $pricingData = $this->calculateTripPrice(Carbon::Parse($startTrip), Carbon::Parse($endTrip), $variant->weekday_hourly_rate);
   
         
               $totalPrice = round($pricingData['base_price']);
               $taxAmount = round($pricingData['tax_amount']);



                $variantData = [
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
                    'is_available' => $isAvailable,
                    'available_count' => $availableCount,
                    'total_count' => $variant->total_vehicles
                ];

                $vehicleData['variants'][] = $variantData;

                if ($isAvailable && $variant->weekday_hourly_rate < $lowestRate) {
                    $lowestRate = $variant->weekday_hourly_rate;
                    $defaultVariantIndex = $index;
                }
            }

            $vehicleData['default_variant_index'] = $defaultVariantIndex;
            $vehicleData['has_available_variants'] = collect($vehicleData['variants'])->contains('is_available', true);
            $vehicleData['lowest_price'] = $vehicleData['variants'][$defaultVariantIndex]['total_price'];

            if ($vehicleData['has_available_variants']) {
                $result[] = (object)$vehicleData;
            }
        }

        
        usort($result, function($a, $b) use ($sort) {
            if ($sort === 'low_to_high') {
                return $a->lowest_price <=> $b->lowest_price;
            } else {
                return $b->lowest_price <=> $a->lowest_price;
            }
        });

        return response()->json([
            'success' => true,
            'vehicles' => $result,
            'total_vehicles' => count($result)
        ]);
    }



 

public function showFaqs()
{
    return view('website.faqs'); 
}






}

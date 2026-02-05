<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessBookingNotifications;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Str; 
use App\Models\Booking;
use Illuminate\Support\Facades\Log;

use App\Events\PaymentlinkCaptured;
use App\Events\RefundProcessed;
use App\Notifications\PaymentcapturedNotification;
use App\Notifications\RefundprocessedNotification;

class PaymentController extends Controller
{
    
    public function createPayment(Request $request)
    {
       
       if (!Sentinel::check()) {
    return response()->json([
        'success' => false,
        'message' => 'Please Login To Checkout!'
    ]);
}

$selectedCar = $request->session()->get('selected_car');

if (!$selectedCar) {
    return response()->json([
        'success' => false,
        'message' => 'Session Expired!'
    ]);
}

$user = Sentinel::check();
 
if ($request->has('phonecode') && $request->has('phone')) { 
    Sentinel::update($user, [
        'phone_code' => $request->phonecode,
        'phone' => $request->phone
    ]);
     
    $user = Sentinel::getUser();
}

$moreDetails = [
    'user_id' => $user->id,
    'first_name' => $user->first_name,
    'last_name' => $user->last_name,
    'email' => $user->email,
    'phone_code' => $user->phone_code,
    'phone' => $user->phone,
    'pickup_location_id' => $request->pickupSelect,
    'dropoff_location_id' => $request->dropoffSelect,
    'destination_id' => $request->destinationSelect,
];
      
        $selectedCar = array_merge($selectedCar, $moreDetails);
        $request->session()->put('selected_car', $selectedCar);
 
        $additionalCharges = 0;
        $selectedCar['airportpick'] = 'no';
        $selectedCar['airportdrop'] = 'no';

        if ($request->has('airportpick')) {
            $additionalCharges += 600;
            $selectedCar['airportpick'] = 'yes';
        }
        
        if ($request->has('airportdrop')) {
            $additionalCharges += 600;
             $selectedCar['airportdrop'] = 'yes';
        }

        if($request->has('manual_destination'))
        {
           $selectedCar['manual_destination'] = $request->manual_destination;
        }
        else{
           $selectedCar['manual_destination'] = NULL; 
         }
 
        $selectedCar['additional_charges'] = $additionalCharges;

        if(isset($selectedCar['coupon']))
        {
            
               $selectedCar['final_total'] = $selectedCar['discounted_total'] + $additionalCharges;
        }
        else
        {
          
               $selectedCar['final_total'] = $selectedCar['total'] + $additionalCharges;
        }

      


        $request->session()->put('selected_car', $selectedCar);
 
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {


            $paymentSetting = DB::table('payment_settings')->first();
     
       if ($paymentSetting && $paymentSetting->payment_type === 'partial') { 
           $amount = ($selectedCar['final_total'] > 2000) ? 2000 : 1000;  
           } else { 
           $amount = $selectedCar['final_total'];
          }
        
           
            $order = $api->order->create([
                'amount'   => $amount * 100,
                'currency' => 'INR',
                'receipt'  => 'order_'.time(),
                'notes'    => [
                    'user_id' => $user->id,
                    'car_id' => $selectedCar['car_id']
                ]
            ]);

            Session::put('razorpay_order_id', $order->id);

            return response()->json([
                'success'    => true,
                'order_id'  => $order->id,
                'amount'    => $order->amount,
                'name'       => $user->first_name.' '.$user->last_name,
                'email'      => $user->email,
                'contact'    => $user->phone_code.$user->phone
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment initialization failed: ' . $e->getMessage()
            ]);
        }
    }

 

public function handleCallback(Request $request)
{
    $razorpayPaymentId = $request->input('razorpay_payment_id');
    $razorpayOrderId = $request->input('razorpay_order_id');
    $razorpaySignature = $request->input('razorpay_signature');
    $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

    try {
        $attributes = [
            'razorpay_order_id' => $razorpayOrderId,
            'razorpay_payment_id' => $razorpayPaymentId,
            'razorpay_signature' => $razorpaySignature
        ];
        $api->utility->verifyPaymentSignature($attributes);

        $payment = $api->payment->fetch($razorpayPaymentId);
        $paidAmount = $payment->amount / 100; // Convert to rupees

        $bookingData = $request->session()->get('selected_car');
        $finalTotal = $bookingData['final_total'];
        
        // Determine payment status
        $paymentStatus = ($paidAmount >= $finalTotal) ? 'paid' : 'partial';
        $isFullPayment = ($paymentStatus === 'paid');


        $bookingData = $request->session()->get('selected_car');
        $bookingData['booking_pnr'] = 'GR' . Str::upper(Str::random(8));
 
        $vehicleDetails = DB::table('vehicle_details')
            ->where('vehicle_id', $bookingData['car_id'])
            ->where('variant_id', $bookingData['variant_id'])
            ->where('status', 'active')
            ->where('booking_status', 'available')
            ->first();

        if (!$vehicleDetails) {
            throw new \Exception('No available vehicle found matching the criteria');
        } 
        $vehicle = DB::table('vehicle')
            ->where('id', $bookingData['car_id'])
            ->first();

        $variant = DB::table('variants')
            ->where('id', $bookingData['variant_id'])
            ->first();
 
        $bookingData['vehicle_name'] = $vehicle->name ?? 'Unknown Vehicle';
        $bookingData['variant_name'] = $variant->name ?? '';

        $pickupLocation = DB::table('pick_drop_location')
            ->where('id', $bookingData['pickup_location_id'])
            ->first();

        if (!$pickupLocation) {
            throw new \Exception('Invalid pickup location specified');
        }

        $locationID = $pickupLocation->location_id;

    if(isset($bookingData['coupon']))
    { 
       $couponID = $bookingData['coupon']['coupon_id'];
       $discount = $bookingData['coupon']['discount_amount'];

       DB::table('coupon_used')->insert([
        'coupon_id' => $couponID ,
        'users_id' => $bookingData['user_id']
       ]); 
    }
    else
    {
       $couponID = NULL;
       $discount = 0.00;
    }

     
        
      $bookingInstance =  Booking::create([
            'booking_pnr' => $bookingData['booking_pnr'],
            'users_id' => $bookingData['user_id'],
            'vehicle_details_id' => $vehicleDetails->id,
            'location_id' => $locationID,
            'pickup_location_id' => $bookingData['pickup_location_id'],
            'dropoff_location_id' => $bookingData['dropoff_location_id'],
            'destination_id' => $bookingData['destination_id'],
            'manual_destination' => $bookingData['manual_destination'],
            'toairport' => $bookingData['airportpick'],
            'fromairport'=> $bookingData['airportdrop'],
            'amount' => $bookingData['final_total'],
            'coupon_id' => $couponID ,
            'discounted_amount' => $discount,
            'payment_status' => $paymentStatus,
            'order_id' => $razorpayOrderId,
            'payment_id' => $razorpayPaymentId, 
            'mode' => 'online',
            'starttrip' => $bookingData['start_trip'],
            'endtrip' => $bookingData['end_trip'],
            'status' => 'booked',
            'refund_status' => 'notrequired',
            'car_status' => 'stock'
        ]);
        $bookingInstance->searchable();
 
       DB::table('bookings_payments')->insert([
        'booking_id' => $bookingInstance->id,
        'recieved_amount' => $paidAmount
       ]); 

        $paymentTime = Carbon::now()->format('d M Y • g:i A');
 
  
        $userInfo = [
            'first_name' => $bookingData['first_name'],
            'last_name' => $bookingData['last_name'],
            'email' => $bookingData['email']
        ];  
        ProcessBookingNotifications::dispatch(
                        $bookingData,
                        $userInfo,
                        $razorpayOrderId,
                        $paidAmount
                    )->afterCommit();
 
        $request->session()->forget('selected_car');

        return response()->json([
            'success' => true,
            'totalamount' => $paidAmount,
            'pnr' => $bookingData['booking_pnr'],
            'orderid' => $razorpayOrderId,
            'useremail' => $bookingData['email'],
            'datetime' => $paymentTime
        ]);

    } catch (\Exception $e) {
        \Log::error('Payment failed: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}





 public function handlePaymentCapture(Request $request)
    {

    Log::error('Incoming Webhook');
 
        $webhookSecret = "rsK21m09b4";
        $signature = $request->header('X-Razorpay-Signature');

        try {
            $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));


            $api->utility->verifyWebhookSignature(
                $request->getContent(),
                $signature,
                $webhookSecret
            );

          
            $event = $request->input('event');
            $payload = $request->input('payload');

            if ($event === 'payment_link.paid' || $event === 'payment_link.partially_paid' ) {
                $this->handlePaymentLinkPaid($payload);
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('Razorpay Webhook Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
 
protected function handlePaymentLinkPaid(array $payload) 
{
    $paymentLinkId = $payload['payment_link']['entity']['id'];
    $paymentId = $payload['payment']['entity']['id'];
    
    $booking = DB::table('bookings')
        ->where('payment_id', $paymentLinkId)
        ->first();
    
    if ($booking) {
         
        DB::table('bookings_payments')->insert([
            'booking_id' => $booking->id,
            'recieved_amount' => $payload['payment']['entity']['amount'] / 100
        ]);
         
         
        $totalReceivedAmount = DB::table('bookings_payments')
            ->where('booking_id', $booking->id)
            ->sum('recieved_amount');

        $totalReceivedAmount = $totalReceivedAmount + $payload['payment']['entity']['amount'] / 100;
        
        
        $bookingAmount = $booking->amount;  
        
        
        if ($totalReceivedAmount >= $bookingAmount) {
          
            DB::table('bookings')
                ->where('id', $booking->id)
                ->update([
                    'payment_status' => 'paid',
                    'payment_link' => NULL,
                    'order_id' => $payload['payment']['entity']['order_id'],
                    'payment_id' => $paymentId  
                ]);
        } else {
            
            DB::table('bookings')
                ->where('id', $booking->id)
                ->update([
                    'payment_status' => 'partial',
                    'order_id' => $payload['payment']['entity']['order_id'], 
                ]);
        }

       
        $user = Sentinel::findById($booking->users_id);
        $bookingData = [
            'booking_pnr' => $booking->booking_pnr,
            'amount' => $payload['payment']['entity']['amount'] / 100
        ]; 

        $userInfo = (object)[   
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'email' => $user->email 
        ]; 
        
        event(new PaymentlinkCaptured($bookingData, $userInfo)); 

        $notificationData = [
            'booking' => [
                'pnr' => $booking->booking_pnr, 
                'amount' => $payload['payment']['entity']['amount'] / 100 
            ],
            'user' => [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email
            ]
        ];

        $adminRole = Sentinel::findRoleBySlug('admin');
        $admins = $adminRole->users()->get();
        foreach ($admins as $admin) {  
            $admin->notify(new PaymentcapturedNotification($notificationData));   
        } 
    }
}

 
  
 
 public function handleRefund(Request $request)
{
    Log::error('Incoming Webhook');
 
    $webhookSecret = "rsK21m09b4";
    $webhookSignature = $request->header('X-Razorpay-Signature');
    $payload = $request->getContent();
    
    if (!hash_equals(hash_hmac('sha256', $payload, $webhookSecret), $webhookSignature)) {
        Log::error('Invalid webhook signature', [
            'received' => $webhookSignature,
            'payload' => $payload
        ]);
        return response()->json(['error' => 'Invalid signature'], 401);
    }

    $event = $request->input('event');
    $payload = $request->input('payload.refund') ?? $request->input('payload.payment.refund');

    if (strpos($event, 'refund.') === 0) {
        return $this->handleRefundEvent($event, $payload['entity'] ?? $payload);
    }

    return response()->json(['status' => 'ignored']);
}

protected function handleRefundEvent($event, $refundData)
{
    try {
        $refundRecord = DB::table('bookings_refund')
            ->where('refund_id', $refundData['id'])
            ->first();

        if (!$refundRecord) {
            return response()->json(['error' => 'Refund not found'], 404);
        }

        switch ($event) {
            case 'refund.created':
                $updateData = ['status' => 'created'];
                break;
                
            case 'refund.processed':
                $updateData = ['status' => 'processed','refunded_date' => now()];
                DB::table('bookings')
                    ->where('id', $refundRecord->booking_id)
                    ->update([
                        'refund_status' => 'refunded'
                        
                    ]);
                break;
                
            case 'refund.failed':
                $updateData = [
                    'status' => 'failed',
                    'failure_reason' => $refundData['status_error_reason'] ?? null
                ];
                break;
                
            default:
                return response()->json(['status' => 'unhandled_event']);
        }

        DB::table('bookings_refund')
            ->where('refund_id', $refundData['id'])
            ->update($updateData);
 
        if ($event === 'refund.processed') {
            $booking = DB::table('bookings')->where('id', $refundRecord->booking_id)->first();
            $user = Sentinel::findById($booking->users_id);
            
            event(new RefundProcessed(
                ['booking_pnr' => $booking->booking_pnr],
                (object)[
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email
                ]
            ));

             $notificationData = [
                   'booking' => [
                   'pnr' => $booking->booking_pnr, 
                   'amount' => $refundData['amount'] / 100,  
                ],
                    'user' => [
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email
                ]
               ];
 
            $admins = Sentinel::findRoleBySlug('admin')->users()->get();
            foreach ($admins as $admin) {
                $admin->notify(new RefundprocessedNotification($notificationData));
            }
        }

        return response()->json(['status' => 'success']);

    } catch (\Exception $e) {
        Log::error('Refund processing error: ' . $e->getMessage());
        return response()->json(['error' => 'Server error'], 500);
    }
}

 










}

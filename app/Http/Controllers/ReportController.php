<?php

namespace App\Http\Controllers;


use App\Jobs\GeneratePaymentReportJob;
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
use Spatie\Browsershot\Browsershot;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\Enums\Orientation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function fetchPaymentsAndGeneratePdf(Request $request)
    {
          $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        try {

             GeneratePaymentReportJob::dispatch(
                $request->start_date,
                $request->end_date
            ); 

           return response()->json([
                'success' => true
            ]);

        } catch (\Exception $e) {
            Log::error('Error in fetchPaymentsAndGeneratePdf: ' . $e->getMessage());
             
        }
    }

 public function exportUserPDF(){
    $users = DB::table('users')
    ->select([
        'users.id',
        'users.image',
        'users.first_name',
        'users.last_name',
        DB::raw("CONCAT('+',users.phone_code, ' ', users.phone) as phone"),
        'users.email',
        'users.status',
        'users.created_at',
        'user_doc.status as doc_status'
    ])
    ->join('role_users', 'users.id', '=', 'role_users.user_id') 
    ->join('roles', 'role_users.role_id', '=', 'roles.id') 
    ->leftJoin('user_doc', 'user_doc.users_id', '=', 'users.id') 
    ->where('roles.slug', 'user')
    ->orderBy('users.id', 'desc')
    ->get();

    $filename = 'UserDetails_' . now()->format('Ymd_His') . '.pdf';
    $filePath = storage_path('app/public/reports/' . $filename);

    Pdf::view('pdf.userdata', ['users' => $users])
        ->orientation(Orientation::Landscape)
        ->withBrowsershot(function (Browsershot $browsershot) { 
            $browsershot->setOption('args', ['--disable-web-security']);
            $browsershot->ignoreHttpsErrors();
            $browsershot->noSandbox();
            $browsershot->setCustomTempPath('/home/www-data/browsershot-html');
            $browsershot->addChromiumArguments([
                'lang' => "en-US,en;q=0.9",
                'hide-scrollbars',
                'enable-font-antialiasing',
                'force-device-scale-factor' => 1,
                'font-render-hinting' => 'none',
                'user-data-dir' => '/home/www-data/user-data',
                'disk-cache-dir' => '/home/www-data/user-data/Default/Cache',
            ]);
            $browsershot->setChromePath("/home/www-data/.cache/puppeteer/chrome/linux-137.0.7151.119/chrome-linux64/chrome");
            $browsershot->newHeadless();
                 })
        ->save($filePath); 

        return Response::download($filePath, $filename, [
              'Cache-Control' => 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0',
              'Pragma' => 'no-cache'
        ])->deleteFileAfterSend(true);
 }

public function exportVehiclePDF()
{ 
    $vehicles = DB::table('vehicle_details')
        ->join('vehicle', 'vehicle_details.vehicle_id', '=', 'vehicle.id')
        ->join('location', 'vehicle_details.location_id', '=', 'location.id')
        ->join('variants', 'vehicle_details.variant_id', '=', 'variants.id')
        ->select(
            'vehicle.name as vehicle_name',
            'vehicle.fuel_type',
            'vehicle.transmission',
            'location.name as location_name', 
            'vehicle_details.number',
            'vehicle_details.model_year',
            'variants.name as variant_name',
            'variants.rate_per_day as rate'
        )
        ->get();

    $filename = 'VehicleDetails_' . now()->format('Ymd_His') . '.pdf';
    $filePath = storage_path('app/public/reports/' . $filename);

    Pdf::view('pdf.vehicles', ['vehicles' => $vehicles])
        ->orientation(Orientation::Landscape)
        ->withBrowsershot(function (Browsershot $browsershot) { 
            $browsershot->setOption('args', ['--disable-web-security']);
            $browsershot->ignoreHttpsErrors();
            $browsershot->noSandbox();
            $browsershot->setCustomTempPath('/home/www-data/browsershot-html');
            $browsershot->addChromiumArguments([
                'lang' => "en-US,en;q=0.9",
                'hide-scrollbars',
                'enable-font-antialiasing',
                'force-device-scale-factor' => 1,
                'font-render-hinting' => 'none',
                'user-data-dir' => '/home/www-data/user-data',
                'disk-cache-dir' => '/home/www-data/user-data/Default/Cache',
            ]);
            $browsershot->setChromePath("/home/www-data/.cache/puppeteer/chrome/linux-137.0.7151.119/chrome-linux64/chrome");
            $browsershot->newHeadless();
                 })
        ->save($filePath); 

        return Response::download($filePath, $filename, [
              'Cache-Control' => 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0',
              'Pragma' => 'no-cache'
        ])->deleteFileAfterSend(true);


}

 

public function generateInvoice(Request $request)
    {
        $bookingPnr = $request->pnr;
        try {
             
            $bookingDetails = $this->getBookingDetails($bookingPnr);
            
            if (!$bookingDetails) {
                return response()->json(['error' => 'Booking not found'], 404);
            }
 
              $paymentHistory = $this->getPaymentHistory($bookingDetails->id);
 
              $invoiceData = $this->calculateInvoiceData($bookingDetails, $paymentHistory);

                 $filename = 'INVOICE.pdf';
                 $filePath = storage_path('app/public/reports/' . $filename);
 
              PDF::view('pdf.completebill', compact('bookingDetails', 'paymentHistory', 'invoiceData'))
              ->withBrowsershot(function (Browsershot $browsershot) { 
            $browsershot->setOption('args', ['--disable-web-security']);
            $browsershot->ignoreHttpsErrors();
            $browsershot->noSandbox();
            $browsershot->setCustomTempPath('/home/www-data/browsershot-html');
            $browsershot->addChromiumArguments([
                'lang' => "en-US,en;q=0.9",
                'hide-scrollbars',
                'enable-font-antialiasing',
                'force-device-scale-factor' => 1,
                'font-render-hinting' => 'none',
                'user-data-dir' => '/home/www-data/user-data',
                'disk-cache-dir' => '/home/www-data/user-data/Default/Cache',
            ]);
            $browsershot->setChromePath("/home/www-data/.cache/puppeteer/chrome/linux-137.0.7151.119/chrome-linux64/chrome");
            $browsershot->newHeadless();
                 })
              ->save($filePath);

               return Response::download($filePath, $filename, [
              'Cache-Control' => 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0',
              'Pragma' => 'no-cache'
             ])->deleteFileAfterSend(true);
         
            
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to generate invoice: ' . $e->getMessage()], 500);
        }
    }

    private function getBookingDetails($bookingPnr)
    {
        return DB::table('bookings')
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
            ->where('bookings.booking_pnr', $bookingPnr)
            ->first();
    }

    private function getPaymentHistory($bookingId)
    {
        return DB::table('bookings_payments')
            ->select([
                'id',
                'booking_id',
                'recieved_amount',
                'created'
            ])
            ->where('booking_id', $bookingId)
            ->orderBy('created', 'desc')
            ->get();
    }

    private function calculateInvoiceData($bookingDetails, $paymentHistory)
    {
       
        $startDate = Carbon::parse($bookingDetails->starttrip);
        $endDate = Carbon::parse($bookingDetails->endtrip);
        $totalHours = $startDate->diffInHours($endDate);
        $totalDays = ceil($totalHours / 24);

        $pricingData = $this->calculateTripPrice($startDate, $endDate, $bookingDetails->weekday_hourly_rate); 
 
        $baseRentalCost = $pricingData['base_price'];
 
        $additionalCharges = [
            'fuel_charges' => $bookingDetails->fuel_charges ?? 0,
            'late_delivery_charges' => $bookingDetails->late_delhivery_charges ?? 0,
            'cleaning_charges' => $bookingDetails->cleaning_charges ?? 0,
            'damage_charges' => $bookingDetails->damage_charges ?? 0,
            'fasttag_charges' => $bookingDetails->fasttag_charges ?? 0,
        ];

        $totalAdditionalCharges = array_sum($additionalCharges);
 
        $subtotal = $baseRentalCost + $totalAdditionalCharges;
        $discount = $bookingDetails->discounted_amount ?? 0;
        $taxRate = 0.18;  
        $taxAmount = $pricingData['tax_amount'];
        $grandTotal = $subtotal - $discount + $taxAmount;

        if($bookingDetails->toairport == "yes") 
        {
            $grandTotal += 600;
        }
        if($bookingDetails->fromairport == "yes") 
        {
            $grandTotal += 600;
        } 
        $totalPaid = $paymentHistory->sum('amount');
        $balanceDue = $grandTotal - $totalPaid;

        return [
            'rental_period' => [
                'start_date' => $startDate->format('d M Y, g:i A'),
                'end_date' => $endDate->format('d M Y, g:i A'),
                'total_hours' => $totalHours,
                'total_days' => $totalDays,
            ],
            'costs' => [
                'base_rental_cost' => $baseRentalCost,
                'hourly_rate' => $bookingDetails->weekday_hourly_rate,
                'additional_charges' => $additionalCharges,
                'total_additional_charges' => $totalAdditionalCharges,
                'subtotal' => $subtotal,
                'discount' => $discount, 
                'tax_amount' => $taxAmount,
                'grand_total' => $grandTotal,
                'total_paid' => $totalPaid,
                'balance_due' => $balanceDue,
                'returned_amount' => $bookingDetails->returned_amount ?? 0,
            ],
            'invoice_date' => Carbon::now()->format('d M Y'),
            'invoice_number' => 'INV-' . $bookingDetails->booking_pnr . '-' . Carbon::now()->format('Ymd'),
        ];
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



}
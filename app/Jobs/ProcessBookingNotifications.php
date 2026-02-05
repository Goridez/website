<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Notifications\InvoicePaid;
use App\Notifications\InvoicePaidDatabase;
use App\Events\VehicleBooked; 
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Spatie\LaravelPdf\Facades\Pdf;

class ProcessBookingNotifications implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $bookingData;
    protected $userInfo;
    protected $orderId;
    protected $amount;

    public function __construct($bookingData, $userInfo, $orderId = 'NOT AVAILABLE', $amount)
    {
        $this->bookingData = $bookingData;
        $this->userInfo = $userInfo;
        $this->orderId = $orderId;
        $this->amount = $amount;
    }

    public function handle()
    {
  
        $bookingMessage = "Booking Confirmation\n" .
            "----------------------\n" .
            "User: {$this->userInfo['first_name']} {$this->userInfo['last_name']}\n" .
            "Email: {$this->userInfo['email']}\n" .
            "Phone: + {$this->bookingData['phone_code']} {$this->bookingData['phone']}\n" .
            "Booking PNR: {$this->bookingData['booking_pnr']}\n" .
            "Order ID: {$this->orderId}\n" .
            "Range: {$this->bookingData['start_trip']} - {$this->bookingData['end_trip']}\n" .
            "Amount: ₹" . number_format($this->amount, 2) . "\n" .
            "Mode: Online Payment\n" .
            "Status: Booked Successfully";

        Notification::route('slack', config('services.slack.webhook'))
            ->notify(new InvoicePaid($bookingMessage));
 
        event(new VehicleBooked($this->bookingData, (object)$this->userInfo));
 
        $notificationData = [
            'booking' => [
                'pnr' => $this->bookingData['booking_pnr'],
                'start_date' => $this->bookingData['start_trip'],
                'end_date' => $this->bookingData['end_trip'],
                'amount' => $this->amount,
                'status' => 'confirmed'
            ],
            'user' => [
                'first_name' => $this->userInfo['first_name'],
                'last_name' => $this->userInfo['last_name'],
                'email' => $this->userInfo['email'],
                'phone_code' => $this->bookingData['phone_code'],
                'phone' => $this->bookingData['phone']
            ]
        ];
 
        $adminRole = Sentinel::findRoleBySlug('admin');
        $admins = $adminRole->users()->get();

        foreach ($admins as $admin) {
            $admin->notify(new InvoicePaidDatabase($notificationData));
        }

        
        $this->generateAndSendBookingPdf();
    }

    private function generateAndSendBookingPdf()
    {
        try {
            
            
$pdfData = [
    'booking' => $this->bookingData,
    'user' => $this->userInfo,
    'order_id' => $this->orderId,
    'amount' => $this->amount,
    'formatted_amount' => '₹' . number_format($this->amount, 2),
    'booking_date' => now()->format('M j, Y'),
    'booking_time' => now()->format('g:i A'),
    'formatted_start_trip' => \Carbon\Carbon::parse($this->bookingData['start_trip'])->format('M j, Y'),
    'formatted_end_trip' => \Carbon\Carbon::parse($this->bookingData['end_trip'])->format('M j, Y'),
    'trip_duration' => \Carbon\Carbon::parse($this->bookingData['start_trip'])->format('M j, Y') . ' - ' . \Carbon\Carbon::parse($this->bookingData['end_trip'])->format('M j, Y')
];
 
            $fileName = 'booking-confirmation-' . $this->bookingData['booking_pnr'] . '-' . now()->format('Y-m-d') . '.pdf';
            $filePath = storage_path('app/public/booking-pdfs/' . $fileName);
 
            if (!file_exists(storage_path('app/public/booking-pdfs'))) {
                mkdir(storage_path('app/public/booking-pdfs'), 0755, true);
            } 

            Pdf::view('pdf.invoice', $pdfData)
                ->format('a4')
                ->save($filePath);
 
            $pdfContent = file_get_contents($filePath);
 
            $fileName = 'booking-confirmation-' . $this->bookingData['booking_pnr'] . '-' . now()->format('Y-m-d') . '.pdf';
 
            Mail::send('emails.booking.confirmed', [
                'user' => $this->userInfo,
                'booking' => $this->bookingData,
                'amount' => $this->amount,
                'order_id' => $this->orderId,
                    'formatted_start_trip' => \Carbon\Carbon::parse($this->bookingData['start_trip'])->format('M j, Y'),
    'formatted_end_trip' => \Carbon\Carbon::parse($this->bookingData['end_trip'])->format('M j, Y'),
    'trip_duration' => \Carbon\Carbon::parse($this->bookingData['start_trip'])->format('M j, Y') . ' - ' . \Carbon\Carbon::parse($this->bookingData['end_trip'])->format('M j, Y')

            ], function ($message) use ($pdfContent, $fileName) {
                $message->to($this->userInfo['email'], $this->userInfo['first_name'] . ' ' . $this->userInfo['last_name'])
                    ->subject('Booking Confirmation - ' . $this->bookingData['booking_pnr'])
                    ->attachData($pdfContent, $fileName, [
                        'mime' => 'application/pdf',
                    ]);
            });

            if (file_exists($filePath)) {
              unlink($filePath);
            }


            Mail::send('emails.admin.bookingconfirm', [
    'user' => $this->userInfo,
    'booking' => $this->bookingData,
    'amount' => $this->amount,
    'order_id' => $this->orderId,
    'formatted_start_trip' => \Carbon\Carbon::parse($this->bookingData['start_trip'])->format('M j, Y'),
    'formatted_end_trip' => \Carbon\Carbon::parse($this->bookingData['end_trip'])->format('M j, Y'),
    'trip_duration' => \Carbon\Carbon::parse($this->bookingData['start_trip'])->format('M j, Y') . ' - ' . 
                      \Carbon\Carbon::parse($this->bookingData['end_trip'])->format('M j, Y')
], function ($message) {
    $message->to('gorideznortheast@gmail.com', 'Goridez Admin')
            ->subject('New Booking - ' . $this->bookingData['booking_pnr'] . ' - Requires Review');
});

            

        } catch (\Exception $e) { 
            \Log::error('PDF Generation/Email Error: ' . $e->getMessage(), [
                'booking_pnr' => $this->bookingData['booking_pnr'],
                'user_email' => $this->userInfo['email']
            ]);
  
        }
    }

  
}
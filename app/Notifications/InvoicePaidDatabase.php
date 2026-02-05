<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class InvoicePaidDatabase extends Notification implements ShouldQueue
{
    use Queueable;

    protected $notificationData;

    public function __construct(array $notificationData)
    {
        $this->notificationData = $notificationData;
    }
 
    public function via($notifiable)
    {
        return ['database'];
    }
 
    public function toDatabase($notifiable)
    {
        $booking = $this->notificationData['booking'] ?? [];
        $user = $this->notificationData['user'] ?? [];

        return [
            'type' => 'booking_confirmation',
            'title' => 'New Car Booked By' , 
            'booking_data' => $booking,
            'user_data' => $user,
            'created_at' => Carbon::now()->format('jS F Y, g:i A')
        ];
    }
 
    public function toArray($notifiable)
    {
        return $this->toDatabase($notifiable);
    }
}
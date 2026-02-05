<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; 
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class BookingcancelledNotification extends Notification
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
            'type' => 'booking_cancelled',
            'title' => 'Booking Cancelled By', 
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

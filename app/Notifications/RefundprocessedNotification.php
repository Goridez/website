<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class RefundprocessedNotification extends Notification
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
            'type' => 'refund_processed',
            'title' => 'Refund Succesfully Processed To' , 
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

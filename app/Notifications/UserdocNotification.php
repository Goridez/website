<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class UserdocNotification extends Notification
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
        $user = $this->notificationData['user'] ?? [];

        return [
            'type' => 'userdoc_uploaded',
            'title' => 'Documents Uploaded By' , 
            'user_data' => $user,
            'created_at' => Carbon::now()->format('jS F Y, g:i A')
        ];
    }
 
    public function toArray($notifiable)
    {
        return $this->toDatabase($notifiable);
    }
}

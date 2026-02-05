<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class PaymentlinkCaptured implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public $bookingData;
    public $user;
    public $timestamp;

     public function __construct(array $bookingData, $user)
    {
        $this->bookingData = $bookingData;
        $this->user = $user;
        $this->timestamp = Carbon::now()->format('jS F Y, g:i A');
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('admin-channel'),
        ];
    }

    public function broadcastWith(): array
    {
         
       
        $userName = $this->user->first_name . ' ' . $this->user->last_name ?? 'Unknown User';
        
        return [
            'booking_pnr' => $this->bookingData['booking_pnr'], 
            'amount' => $this->bookingData['amount'], 
            'username' => $userName, 
            'timestamp' => $this->timestamp,
        ];
    }


     public function broadcastAs(): string
    {
        return 'payment.captured';
    }
}

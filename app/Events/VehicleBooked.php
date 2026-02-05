<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VehicleBooked implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $bookingData;
    public $user;
    public $timestamp;

    /**
     * Create a new event instance.
     * 
     * @param array $bookingData
     * @param mixed $user
     */
    public function __construct(array $bookingData, $user)
    {
        $this->bookingData = $bookingData;
        $this->user = $user;
        $this->timestamp = now()->toDateTimeString();
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('admin-channel'),
        ];
    }

    /**
     * The event's broadcast data.
     */
    public function broadcastWith(): array
    {
        // Extract user information regardless of user class
        $userId = $this->user->id ?? null;
        $userName = $this->user->first_name . ' ' . $this->user->last_name ?? 'Unknown User';
        
        return [
            'booking_pnr' => $this->bookingData['booking_pnr'],
            'vehicle_name' => $this->bookingData['vehicle_name'] ?? 'Unknown Vehicle',
            'vehicle_variant' => $this->bookingData['variant_name'] ?? '', 
            'username' => $userName,
            'amount' => $this->bookingData['final_total'] ?? 0,
            'start_trip' => $this->bookingData['start_trip'] ?? '',
            'end_trip' => $this->bookingData['end_trip'] ?? '',
            'booked_at' => $this->timestamp,
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'vehicle.booked';
    }
}
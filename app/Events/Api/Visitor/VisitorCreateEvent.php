<?php

namespace App\Events\Api\Visitor;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Visitor\Visitor;
use App\Http\Resources\Backend\Visitor\VisitorResource;

class VisitorCreateEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public Visitor $visitor)
    {
        //
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('visitors.admin'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'visitor.registered';
    }

    public function broadcastWith(): array
    {
        return [
            'visitor' => new VisitorResource($this->visitor),
        ];
    }
}

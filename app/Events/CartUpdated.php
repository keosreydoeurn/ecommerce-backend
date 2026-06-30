<?php

namespace App\Events;

use App\Models\Cart;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CartUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $cart;

    public function __construct(Cart $cart)
    {
        $this->cart = $cart;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('cart.' . $this->cart->user_id);
    }

    public function broadcastWith()
    {
        return [
            'cart_id' => $this->cart->id,
            'total' => $this->cart->total,
            'items_count' => $this->cart->items_count,
            'items' => $this->cart->items->load('product')
        ];
    }
}

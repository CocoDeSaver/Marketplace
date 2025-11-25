<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;

class ReduceStock implements ShouldQueue
{
    public function handle(OrderPlaced $event)
    {
        $order = $event->order;
        foreach($order->items as $item) {
            $product = $item->product;
            if($product) {
                $product->decrement('stock', $item->quantity);
                
                if($product->stock <= 0) {
                    $product->update(['status' => 'out_of_stock']);
                }
            }
        }
    }
}


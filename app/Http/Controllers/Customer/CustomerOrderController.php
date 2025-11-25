<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Http\Controllers\Controller;

class CustomerOrderController extends Controller
{
    public function rate(Order $order)
    {
        if ($order->customer_id !== auth()->id()) {
            abort(403);
        }

        if (strtolower($order->status) !== 'completed') {
            abort(403, 'Order not completed yet.');
        }

        return view('customer.orders.rate', compact('order'));
    }

}

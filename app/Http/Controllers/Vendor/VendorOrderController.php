<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class VendorOrderController extends Controller
{
    public function index()
    {
        $vendor = Auth::guard('vendor')->user();

        $orders = OrderItem::with('order', 'product')
                    ->whereHas('product', function($q) use ($vendor) {
                        $q->where('vendor_id', $vendor->id);
                    })
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

        return view('vendor.order.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $vendor = Auth::guard('vendor')->user();

        $items = $order->items()->whereHas('product', function($q) use ($vendor) {
            $q->where('vendor_id', $vendor->id);
        })->get();

        return view('vendor.order.show', compact('order', 'items'));
    }
}

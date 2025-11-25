<?php

namespace App\Http\Controllers\Customer;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Events\OrderPlaced;
use App\Http\Controllers\Controller;

class CheckoutController extends Controller
{
    public function process(Request $request)
    {
        $customer = auth('customer')->user();
        if(!$customer) return redirect()->route('login.select');

        $cart = session()->get('cart', []);
        if(empty($cart)) return back()->with('error','Cart empty');

        DB::beginTransaction();
        try {
            $total = array_sum(array_map(fn($i) => $i['subtotal'], $cart));

            $order = Order::create([
                'customer_id' => $customer->id,
                'total_price' => $total,
                'status' => 'paid',
                'meta' => [
                    'note' => $request->input('note'),
                ],
            ]);

            // create order items
            foreach($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            DB::commit();

            // Dispatch event to reduce stock (listener will handle)
            event(new OrderPlaced($order));

            // clear cart
            session()->forget('cart');

            return redirect()->route('customer.orders.show', $order->id)
                         ->with('success','Order placed!');
        } catch(\Throwable $e) {
            DB::rollBack();
            return back()->with('error','Checkout failed: '.$e->getMessage());
        }
    }
}



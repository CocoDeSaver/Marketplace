<?php

namespace App\Http\Controllers\Customer;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = session()->get('cart', []); // [product_id => ['id','name','price','qty','subtotal']]
        $total = array_sum(array_map(fn($i) => $i['subtotal'], $cart));
        return view('customer.cart.index', compact('cart','total'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
            $cart[$id]['subtotal'] = $cart[$id]['qty'] * $cart[$id]['price'];
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float)$product->price,
                'qty' => 1,
                'subtotal' => (float)$product->price,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success','Added to cart');
    }

    public function update(Request $request, $id)
    {
        $qty = max(1, (int)$request->input('qty', 1));
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            $cart[$id]['qty'] = $qty;
            $cart[$id]['subtotal'] = $cart[$id]['qty'] * $cart[$id]['price'];
            session()->put('cart', $cart);
        }
        return back()->with('success','Cart updated');
    }

    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return back()->with('success','Removed from cart');
    }
}


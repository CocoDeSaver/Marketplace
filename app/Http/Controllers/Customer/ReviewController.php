<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Review;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500'
        ]);

        $customer = Auth::guard('customer')->user();
        $product = Product::findOrFail($request->product_id);

        $this->authorize('create', $product);

        if ($product->reviews()->where('customer_id', $customer->id)->exists()) {
            return back()->with('error', 'You already reviewed this product.');
        }

        Review::create([
            'customer_id' => $customer->id,
            'product_id'  => $product->id,
            'rating'      => $request->rating,
            'comment'     => $request->comment,
        ]);

        return back()->with('success', 'Thank you for your review!');
    }
    public function rate(Order $order)
    {
        $this->authorize('review', $order);

        return view('customer.order.rate', compact('order'));
    }

}


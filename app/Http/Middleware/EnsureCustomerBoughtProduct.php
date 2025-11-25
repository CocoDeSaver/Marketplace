<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerBoughtProduct
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $product = Product::findOrFail($request->product_id);
        $customer = Auth::guard('customer')->user();

        $hasPurchased = $customer->orders()
            ->where('status', 'Paid')
            ->whereHas('items', fn($q) => $q->where('product_id', $product->id))
            ->exists();

        if (! $hasPurchased) {
            return redirect()->back()->with('error', 'You cannot review a product you have not purchased.');
        }

        return $next($request);
    }

}

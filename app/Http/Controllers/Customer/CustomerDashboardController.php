<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        // Ambil customer yang login via guard 'customer'
        $customer = Auth::guard('customer')->user();

        // Total orders
        $totalOrders = Order::where('customer_id', $customer->id)->count();

        // Total spent (hanya yang sudah dibayar)
        $totalSpent = Order::where('customer_id', $customer->id)
                            ->where('status', 'Paid')
                            ->sum('total_price');

        // Ambil 5 order terbaru
        $recentOrders = Order::where('customer_id', $customer->id)
                             ->orderBy('created_at', 'desc')
                             ->take(5)
                             ->get();

        $favoriteCount = $customer->favorites()->count(); // relasi many-to-many favorite


        return view('dashboard.customer', compact(
            'totalOrders', 'totalSpent', 'recentOrders', 'favoriteCount'
        ));
    }
}

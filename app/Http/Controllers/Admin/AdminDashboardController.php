<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Order;
use App\Models\Customer;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.admin', [
            'productsCount'   => Product::count(),
            'vendorsCount'    => Vendor::count(),
            'ordersCount'     => Order::count(),
            'customersCount'  => Customer::count(),
        ]);
    }
}

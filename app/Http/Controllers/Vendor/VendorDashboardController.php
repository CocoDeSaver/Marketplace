<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class VendorDashboardController extends Controller
{
    public function index()
    {
        $vendorId = Auth::guard('vendor')->id();

        $products = Product::with('category')
            ->where('vendor_id', $vendorId)
            ->latest()
            ->paginate(10);

        return view('dashboard.vendor', compact('products'));
    }
}

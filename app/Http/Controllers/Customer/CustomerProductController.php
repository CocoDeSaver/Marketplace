<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;

class CustomerProductController extends Controller 
{
    public function index() {
        $products = Product::with('vendor')->paginate(12);
        return view('customer.products.index', compact('products'));
    }

    public function show(Product $product) {
        $product->load('images', 'vendor', 'category');
        return view('customer.products.show', compact('product'));
    }
}


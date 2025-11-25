<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = session()->get('favorites', []);
        $products = Product::whereIn('id', $favorites)->get();

        return view('customer.favorite.index', compact('favorites','products'));
    }

    public function add(Product $product)
    {
        $favorites = session()->get('favorites', []);

        if (!in_array($product->id, $favorites)) {
            $favorites[] = $product->id;
        }

        session()->put('favorites', $favorites);

        return back()->with('success', 'Added to favorites!');
    }

    public function remove(Product $product)
    {
        $favorites = session()->get('favorites', []);

        $favorites = array_filter($favorites, fn($id) => $id != $product->id);

        session()->put('favorites', $favorites);

        return back()->with('success', 'Removed from favorites!');
    }
}

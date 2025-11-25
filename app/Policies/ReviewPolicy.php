<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\Product;

class ReviewPolicy
{
    public function create(Customer $customer, Product $product)
    {
        return $customer->orders()
            ->whereHas('items', function($q) use ($product) {
                $q->where('product_id', $product->id);
            })
            ->where('status', 'Completed')
            ->exists();
    }
}


<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    if(Product::count() == 0 || Customer::count() == 0){
        $this->command->info('Kosong!');
        return;
    }

    Order::factory()
        ->count(500)
        ->create()
        ->each(function ($order) {
            $itemsCount = rand(1, 5);

            $total = 0;

            for ($i = 0; $i < $itemsCount; $i++) {

                $product = Product::inRandomOrder()->first();

                $qty = rand(1, 5);
                $subtotal = $product->price * $qty;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $subtotal,
                ]);

                $total += $subtotal;
            }
            
            $order->update([
                'total_price' => $total,
            ]);
        });
    }
}

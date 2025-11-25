<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = Vendor::pluck('id')->toArray();
        $categories = Category::whereNotNull('parent_id')->pluck('id')->toArray(); // hanya child category

        for ($i = 1; $i <= 500; $i++) {

            $name = "Product {$i}";

            Product::create([
                'vendor_id'   => fake()->randomElement($vendors),
                'category_id' => fake()->randomElement($categories),
                'name'        => $name,
                'slug'        => Str::slug($name),
                'description' => fake()->paragraph(3),
                'price'       => fake()->numberBetween(10000, 250000),
                'stock'       => fake()->numberBetween(5, 200),
                'status'      => fake()->randomElement(['active', 'draft', 'out_of_stock']),
            ]);
        }
    }
}

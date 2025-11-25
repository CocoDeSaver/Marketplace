<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Elektronik' => 'Smartphone',
            'Komputer & Aksesoris' => 'Laptop',
            'Fashion Pria' => 'Kaos Pria',
            'Fashion Wanita' => 'Dress Wanita',
            'Rumah Tangga' => 'Peralatan Dapur',
            'Kesehatan' => 'Vitamin & Suplemen',
            'Olahraga' => 'Sepatu Running',
            'Hobi' => 'Model Kit / Gundam',
            'Gaming' => 'Aksesoris Gaming',
            'Buku' => 'Novel',
        ];

        foreach ($categories as $parent => $child) {

            $parentCategory = Category::create([
                'name' => $parent,
                'slug' => Str::slug($parent),
                'parent_id' => null
            ]);

            Category::create([
                'name' => $child,
                'slug' => Str::slug($child),
                'parent_id' => $parentCategory->id
            ]);
        }
    }   
}

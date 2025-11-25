<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vendor::create([
            'name' => 'Nico',
            'email' => 'admin@market.test',
            'password' => Hash::make('password'),
            'store_name' => 'Toko Nico',
            'store_description' => 'vendor test account',

        ]);
        // Vendor::factory()->count(10)->create();
    }
}

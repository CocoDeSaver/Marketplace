<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;


class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'name' => 'Nico',
            'email' => 'admin@market.test',
            'password' => Hash::make('password'),
            'phone' => '08123456789',
            'address' => 'Jl. Contoh Alamat No.123',

        ]);
        // Customer::factory()->count(100)->create();
    }
}

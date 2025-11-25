@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-gray-600">Total Vendors</h2>
        <p class="text-3xl font-bold">{{ $vendorsCount }}</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-gray-600">Total Customers</h2>
        <p class="text-3xl font-bold">{{ $customersCount }}</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-gray-600">Total Products</h2>
        <p class="text-3xl font-bold">{{ $productsCount }}</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-gray-600">Total Orders</h2>
        <p class="text-3xl font-bold">{{ $ordersCount }}</p>
    </div>

</div>

@endsection

@extends('layouts.vendor')

@section('content')
<div class="container py-4">

    <h2 class="mb-3">Order Detail #{{ $order->id }}</h2>

    <h5>Customer Information</h5>
    <p>Name: {{ $order->customer->name }}</p>
    <p>Email: {{ $order->customer->email }}</p>

    <h4 class="mt-4">Products You Sold in This Order</h4>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Product</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('vendor.orders.index') }}" class="btn btn-secondary mt-3">Back</a>

</div>
@endsection

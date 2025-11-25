@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Order #{{ $order->id }} Details</h2>

    <p><strong>Customer:</strong> {{ $order->customer->name ?? '-' }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>
    <p><strong>Total:</strong> Rp {{ number_format($order->total_price,0,',','.') }}</p>
    <p><strong>Created At:</strong> {{ $order->created_at->format('d-m-Y H:i') }}</p>

    <h4 class="mt-4">Order Items</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->product->name ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->price,0,',','.') }}</td>
                    <td>Rp {{ number_format($item->price * $item->quantity,0,',','.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection

@extends('layouts.customer')

@section('content')
<h1>Customer Dashboard</h1>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <h5>Total Orders</h5>
            <h2>{{ $totalOrders }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <h5>Total Spent</h5>
            <h2>Rp {{ number_format($totalSpent, 0, ',', '.') }}</h2>
        </div>
    </div>
</div>

<div class="mb-4">
    <a href="{{ route('customer.products.index') }}" class="btn btn-primary me-2">Products</a>
    <a href="{{ route('cart.index') }}" class="btn btn-success me-2">Cart</a>
    <a href="{{ route('customer.favorite.index') }}" class="btn btn-warning">Wishlist</a>
</div>

<h3>Recent Orders</h3>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Ordered At</th>
            <th>Rating</th>
        </tr>
    </thead>
    <tbody>
        @forelse($recentOrders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            <td>{{ $order->status }}</td>
            <td>{{ $order->created_at->format('d M Y') }}</td>

            {{-- Column Rating --}}
            <td>
                @if(strtolower($order->status) === 'completed')
                    <a href="{{ route('order.rate', $order->id) }}" class="btn btn-sm btn-primary">
                        Give Rating
                    </a>
                @else
                    <span class="text-muted">Unavailable</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">No orders yet.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection

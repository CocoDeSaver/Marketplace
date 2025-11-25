@extends('layouts.vendor')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Orders for Your Products</h2>

    @if ($orders->isEmpty())
        <p>No orders yet.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Ordered At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($orders as $orderItem)
                    <tr>
                        <td>{{ $orderItem->order->id }}</td>
                        <td>{{ $orderItem->product->name }}</td>
                        <td>{{ $orderItem->qty }}</td>
                        <td>{{ $orderItem->order->created_at->format('d M Y') }}</td>

                        <td>
                            <a href="{{ route('vendor.orders.show', $orderItem->order->id) }}" 
                               class="btn btn-sm btn-primary">
                               Detail
                            </a>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

        {{ $orders->links() }}
    @endif
</div>
@endsection

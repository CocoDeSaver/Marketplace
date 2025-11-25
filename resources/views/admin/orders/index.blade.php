@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">All Orders</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->customer->name ?? '-' }}</td>
                    <td>Rp {{ number_format($o->total_price,0,',','.') }}</td>
                    <td>{{ $o->status }}</td>
                    <td>{{ $o->created_at->format('d-m-Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $o->id) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('admin.orders.edit', $o->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.orders.destroy', $o->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this order?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No orders found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
</div>
@endsection

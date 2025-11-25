@extends('layouts.vendor')

@section('content')
<div class="container">
    <h2 class="mb-4">My Products</h2>

    <a href="{{ route('vendor.products.create') }}" class="btn btn-primary mb-3">+ Add New Product</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th width="50">#</th>
                <th>Name</th>
                <th>Category</th>
                <th width="120">Price</th>
                <th width="80">Stock</th>
                <th width="120">Status</th>
                <th width="150">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->category->name ?? '-' }}</td>
                    <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td>{{ $p->stock }}</td>
                    <td>{{ ucfirst($p->status) }}</td>
                    <td>
                        <a href="{{ route('vendor.products.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('vendor.products.destroy', $p->id) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No products found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $products->links() }}

</div>
@endsection

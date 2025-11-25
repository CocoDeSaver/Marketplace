@extends('layouts.admin')

@section('title', 'Products')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Products</h2>
    
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        + Add Product
    </a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Image</th>
            <th>Name</th>
            <th>Vendor</th>
            <th>Category</th>
            <th>Price</th>
            <th>Status</th>
            <th width="150">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($products as $product)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                @if ($product->images->first())
                    <img 
                        src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                        width="60" 
                        class="rounded border">
                @else
                    <span class="text-muted">No Image</span>
                @endif
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->vendor->name }}</td>
            <td>{{ $product->category->name }}</td>
            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
            <td>{{ ucfirst($product->status) }}</td>

            <td>
                <a href="{{ route('admin.products.edit', $product->id) }}" 
                    class="px-2 py-1 bg-yellow-400 rounded">Edit</a>

                <form action="{{ route('admin.products.destroy', $product->id) }}" 
                      method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button class="px-2 py-1 bg-red-600 text-white rounded" 
                              onclick="return confirm('Delete this?')">
                          Delete
                      </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection

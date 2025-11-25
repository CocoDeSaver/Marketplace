@extends('layouts.vendor')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Product</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vendor.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
        </div>

        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Existing Images</label>
            <div class="d-flex flex-wrap mb-2">
                @foreach($product->images as $img)
                    <div class="me-2 mb-2">
                        <img src="{{ asset('storage/'.$img->image_path) }}" width="100" height="100" class="border">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mb-3">
            <label>Upload New Images</label>
            <input type="file" name="images[]" class="form-control" multiple>
            <small class="text-muted">You can upload multiple images (jpg, jpeg, png)</small>
        </div>

        <button type="submit" class="btn btn-success">Update Product</button>
        <a href="{{ route('vendor.products.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection

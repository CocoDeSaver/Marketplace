@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')

<h2 class="mb-4">Edit Product</h2>

<form action="{{ route('admin.products.update', $product->id) }}" 
      method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input name="name" class="form-control" value="{{ $product->name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-control" required>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" 
                    {{ $c->id == $product->category_id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Vendor</label>
        <select name="vendor_id" class="form-control" required>
            @foreach ($vendors as $v)
                <option value="{{ $v->id }}" 
                    {{ $v->id == $product->vendor_id ? 'selected' : '' }}>
                    {{ $v->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" 
               class="form-control" value="{{ $product->price }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" 
               class="form-control" value="{{ $product->stock }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control" required>
            <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>
                Active
            </option>

            <option value="draft" {{ $product->status == 'draft' ? 'selected' : '' }}>
                Draft
            </option>

            <option value="out_of_stock" {{ $product->status == 'out_of_stock' ? 'selected' : '' }}>
                Out of Stock
            </option>
        </select>
    </div>


    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control">
            {{ $product->description }}
        </textarea>
    </div>

    {{-- Existing Images --}}
    <!-- <div class="mb-3">
        <label class="form-label">Existing Images</label>
        <div class="d-flex gap-3 flex-wrap">
            @foreach ($product->images as $img)
                <img src="{{ asset('storage/' . $img->image_path) }}" 
                     alt="img"
                     width="120" class="rounded border">
            @endforeach
        </div>
    </div> -->

    <div class="mb-3">
        <label class="form-label">Existing Images</label>
        <div class="d-flex gap-3 flex-wrap">

            @foreach ($product->images as $img)
                <div class="text-center">
                    <img src="{{ asset('storage/' . $img->image_path) }}" width="120" class="rounded border mb-1">
                    
                    <form action="{{ route('admin.products.image.delete', $img->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            @endforeach

        </div>
    </div>


    <div class="mb-3">
        <label class="form-label">Add New Images</label>
        <input type="file" name="images[]" class="form-control" multiple>
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection

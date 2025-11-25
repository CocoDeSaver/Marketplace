@extends('layouts.customer')

@section('content')

<div class="row">
    <div class="col-md-6">
        {{-- Product main image --}}
        <img src="{{ asset('storage/' . $product->main_image) }}" 
             class="img-fluid rounded" style="max-height: 400px; object-fit: cover">

        {{-- Extra images --}}
        <div class="mt-3 d-flex gap-2 flex-wrap">
            @foreach ($product->images as $img)
                <img src="{{ asset('storage/' . $img->image_path) }}" 
                     class="rounded border" width="100" height="100" style="object-fit: cover">
            @endforeach
        </div>
    </div>

    <div class="col-md-6">
        <h2>{{ $product->name }}</h2>
        <p class="text-muted">{{ $product->category->name ?? '-' }}</p>
        <h4>Rp {{ number_format($product->price, 0, ',', '.') }}</h4>

        <p class="mt-3">{{ $product->description }}</p>

        <div class="mt-4 d-flex gap-2">

            {{-- Favorite --}}
            <form action="{{ route('customer.favorite.add', $product->id) }}" method="POST">
                @csrf
                <button type="submit">Add Favorite</button>
            </form>

            {{-- Add to Cart --}}
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <button class="btn btn-warning">
                    Add to Cart 
                </button>
            </form>

        </div>

        {{-- Buy Now --}}
        <form action="{{ route('checkout.process') }}" method="POST" class="mt-3">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="qty" value="1">

            <button class="btn btn-success btn-lg w-100">
                Buy Now
            </button>
        </form>

    </div>
</div>

@endsection

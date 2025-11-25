@extends('layouts.customer')

@section('content')
<div class="row">
    @foreach ($products as $product)
        <div class="col-md-3 mb-3">
            <div class="card">

                {{-- Product Image --}}
                <img src="{{ asset('storage/' . $product->main_image) }}" class="card-img-top" height="200" style="object-fit: cover">

                <div class="card-body">
                    <h5>{{ $product->name }}</h5>
                    <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                    <div class="d-flex gap-2">

                        {{-- Detail --}}
                        <a href="{{ route('customer.products.show', $product->id) }}" 
                           class="btn btn-sm btn-primary w-100">Detail</a>

                        {{-- Favorite --}}
                        <form action="{{ route('customer.favorite.add', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm">❤️ Favorite</button>
                        </form>


                    </div>

                    <div class="mt-2 d-flex gap-2">

                        {{-- Add to cart --}}
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="w-100">
                            @csrf
                            <button class="btn btn-sm btn-warning w-100">
                                Add to Cart
                            </button>
                        </form>

                        {{-- Checkout langsung --}}
                        <form action="{{ route('checkout.process') }}" method="POST" class="w-100">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="qty" value="1">
                            <button class="btn btn-sm btn-success w-100">
                                Buy Now
                            </button>
                        </form>

                    </div>

                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>

@endsection

@extends('layouts.customer')

@section('content')
<div class="container py-4">

    <h2 class="mb-4">Favorite Products</h2>

    @if ($products->isEmpty())
        <p>Tidak ada produk favorit.</p>
    @else
        <div class="row">
            @foreach ($products as $product)
                <div class="col-md-3 mb-3">
                    <div class="card">
                        <img src="{{ asset('storage/' . $product->image_path) }}" 
                             class="card-img-top" alt="Product Image">

                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">Rp {{ number_format($product->price) }}</p>

                            <form action="{{ route('customer.favorite.remove', $product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection

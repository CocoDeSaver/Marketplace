@extends('layouts.customer')

@section('content')
<div class="container py-4">

    <h2>Give Rating for Product</h2>
    <p>Order #{{ $order->id }}</p>

    <hr>

    @foreach($order->items as $item)
        <div class="card mb-3">
            <div class="card-body d-flex align-items-center">

                {{-- PRODUCT IMAGE --}}
                <img src="{{ asset('storage/' . $item->product->image_path) }}" 
                     style="width: 80px; height:80px; object-fit:cover;"
                     class="me-3">

                <div class="flex-grow-1">
                    <h5>{{ $item->product->name }}</h5>
                    <p>Qty: {{ $item->quantity }}</p>
                </div>
            </div>

            <div class="card-footer">

                {{-- FORM REVIEW --}}
                <form action="{{ route('customer.review.store', $item->product->id) }}" method="POST">
                    @csrf

                    <div class="mb-2">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-control" required>
                            <option value="">-- choose rating --</option>
                            <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                            <option value="4">⭐⭐⭐⭐ (4)</option>
                            <option value="3">⭐⭐⭐ (3)</option>
                            <option value="2">⭐⭐ (2)</option>
                            <option value="1">⭐ (1)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Review (optional)</label>
                        <textarea name="review" class="form-control" rows="3" placeholder="Your feedback..."></textarea>
                    </div>

                    <button class="btn btn-primary btn-sm">Submit Rating</button>
                </form>

            </div>
        </div>
    @endforeach

</div>
@endsection

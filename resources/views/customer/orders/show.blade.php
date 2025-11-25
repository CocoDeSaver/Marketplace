@extends('layouts.customer')
@section('content')
<h2>Order #{{ $order->id }} — Thank you</h2>
<p>Status: {{ $order->status }}</p>
<p>Total: Rp {{ number_format($order->total_price,0,',','.') }}</p>

<h4>Items</h4>
<ul>
  @foreach($order->items as $it)
    <li>{{ $it->product->name ?? '—' }} x {{ $it->quantity }} — Rp {{ number_format($it->subtotal,0,',','.') }}</li>
  @endforeach
</ul>

@endsection

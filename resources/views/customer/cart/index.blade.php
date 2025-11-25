@extends('layouts.customer')
@section('content')
<h2>Your Cart</h2>
@if(empty($cart))
  <p>Cart is empty</p>
@else
  <form action="{{ route('checkout.process') }}" method="POST">
    @csrf
    <table class="table">
      <thead><tr><th>Name</th><th>Qty</th><th>Price</th><th>Subtotal</th><th></th></tr></thead>
      <tbody>
        @foreach($cart as $id => $item)
          <tr>
             <td>{{ $item['name'] }}</td>
             <td>
               <form action="{{ route('cart.update', $id) }}" method="POST" style="display:inline">
                 @csrf
                 <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" style="width:70px">
                 <button class="btn btn-sm btn-secondary">Update</button>
               </form>
             </td>
             <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
             <td>Rp {{ number_format($item['subtotal'],0,',','.') }}</td>
             <td>
               <form action="{{ route('cart.remove', $id) }}" method="POST">
                 @csrf
                 <button class="btn btn-sm btn-danger">Remove</button>
               </form>
             </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <h4>Total: Rp {{ number_format($total,0,',','.') }}</h4>

    <button class="btn btn-primary" type="submit">Checkout</button>
  </form>
@endif
@endsection

@extends('layouts.app')
@section('title', 'Your Cart')
@section('content')
<h1>Shopping Cart</h1>
@if($cart->items->isEmpty())<p class="alert alert-info">Your cart is empty. <a href="{{ route('products.index') }}">Continue shopping</a></p>
@else
<table class="table align-middle"><thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th></th></tr></thead><tbody>
@foreach($cart->items as $item)<tr>
    <td><a href="{{ route('products.show', $item->product->slug) }}">{{ $item->product->name }}</a>@if($item->variant)<br><small class="text-muted">{{ $item->variant->label }}</small>@endif</td>
    <td>Rs. {{ number_format($item->price) }}</td>
    <td><form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex gap-1">@csrf @method('PATCH')<input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="10" class="form-control" style="width:80px"><button class="btn btn-sm btn-outline-secondary">Update</button></form></td>
    <td>Rs. {{ number_format($item->total) }}</td>
    <td><form action="{{ route('cart.destroy', $item->id) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form></td>
</tr>@endforeach
</tbody></table>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
    <p class="fs-5 mb-0">Subtotal: <strong>Rs. {{ number_format($cart->subtotal) }}</strong></p>
    <a href="{{ route('checkout.index') }}" class="btn btn-bloom btn-lg rounded-pill">Proceed to Checkout</a>
</div>
<p class="text-muted small mt-2">Delivery calculated at checkout — Rs. 100 inside Kathmandu Valley, Rs. 200 outside, free above Rs. 5,000.</p>
@endif
@endsection

@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<h1>Checkout</h1>
<div class="row">
<div class="col-md-7">
<form action="{{ route('checkout.store') }}" method="POST">@csrf
    <h2 class="h5">Delivery details</h2>
    @if($addresses->isNotEmpty())<label class="form-label">Saved address</label><select name="address_id" class="form-select mb-3"><option value="">— New address —</option>@foreach($addresses as $a)<option value="{{ $a->id }}">{{ $a->label }}: {{ $a->address_line }}, {{ $a->city }}</option>@endforeach</select>@endif
    <div class="row g-2 mb-3"><div class="col-md-6"><input name="full_name" class="form-control" placeholder="Full name" required></div><div class="col-md-6"><input name="phone" class="form-control" placeholder="Phone (98XXXXXXXX)" required></div></div>
    <input name="address_line" class="form-control mb-3" placeholder="Street address" required>
    <div class="row g-2 mb-3"><div class="col-md-6"><input name="city" class="form-control" placeholder="City" required></div><div class="col-md-6"><select name="zone" class="form-select"><option value="inside_valley">Inside Kathmandu Valley (Rs. 100)</option><option value="outside_valley">Outside Valley (Rs. 200)</option></select></div></div>
    <h2 class="h5">Payment method</h2>
    <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="cod" id="cod" checked><label class="form-check-label" for="cod">Cash on Delivery</label></div>
    <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="esewa" id="esewa"><label class="form-check-label" for="esewa">eSewa</label></div>
    <div class="form-check mb-3"><input class="form-check-input" type="radio" name="payment_method" value="khalti" id="khalti"><label class="form-check-label" for="khalti">Khalti</label></div>
    <div class="d-flex gap-2 mb-3"><input name="coupon_code" class="form-control" placeholder="Coupon code (optional)"><button type="button" class="btn btn-outline-secondary" onclick="alert('Coupon is applied when you place the order.')">Apply</button></div>
    <textarea name="notes" class="form-control mb-3" placeholder="Order notes (optional)"></textarea>
    @error('address_id')<div class="alert alert-danger">{{ $message }}</div>@enderror
    <button class="btn btn-bloom btn-lg rounded-pill">Place Order</button>
</form>
</div>
<div class="col-md-5"><div class="card p-3"><h2 class="h5">Order summary</h2>
@foreach($cart->items as $item)<p class="d-flex justify-content-between"><span>{{ $item->product->name }} × {{ $item->quantity }}</span><span>Rs. {{ number_format($item->total) }}</span></p>@endforeach
<hr><p class="d-flex justify-content-between"><strong>Subtotal</strong><strong>Rs. {{ number_format($subtotal) }}</strong></p>
<p class="text-muted small">Delivery: Rs. 100 inside Valley / Rs. 200 outside · Free above Rs. 5,000</p>
</div></div>
</div>
@endsection

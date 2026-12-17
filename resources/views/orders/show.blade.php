@extends('layouts.app')
@section('title', 'Order '.$order->order_number)
@section('content')
<h1>Order {{ $order->order_number }}</h1>
<p>Placed {{ $order->created_at->format('d M Y, h:i A') }} · Payment: {{ strtoupper($order->payment_method) }} ({{ $order->payment_status }})</p>
{{-- Tracking timeline --}}
@php $current = array_search($order->status, $steps); @endphp
<ol class="list-group list-group-horizontal-md mb-4">
@foreach($steps as $i => $step)<li class="list-group-item flex-fill {{ $i < $current ? 'list-group-item-success' : ($i === $current ? 'list-group-item-primary' : '') }}">{{ ucfirst($step) }}</li>@endforeach
</ol>
<table class="table"><thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead><tbody>
@foreach($order->items as $item)<tr><td>{{ $item->product_name }}@if($item->variant_label)<br><small class="text-muted">{{ $item->variant_label }}</small>@endif</td><td>{{ $item->quantity }}</td><td>Rs. {{ number_format($item->price) }}</td><td>Rs. {{ number_format($item->total) }}</td></tr>@endforeach
</tbody></table>
<div class="card p-3 mb-3">
<p class="d-flex justify-content-between"><span>Subtotal</span><span>Rs. {{ number_format($order->subtotal) }}</span></p>
<p class="d-flex justify-content-between"><span>Discount</span><span>− Rs. {{ number_format($order->discount) }}</span></p>
<p class="d-flex justify-content-between"><span>Delivery</span><span>Rs. {{ number_format($order->delivery_charge) }}</span></p>
<p class="d-flex justify-content-between"><strong>Total</strong><strong>Rs. {{ number_format($order->total) }}</strong></p>
</div>
@if($order->address)<p><strong>Deliver to:</strong> {{ $order->address->full_name }}, {{ $order->address->address_line }}, {{ $order->address->city }} — {{ $order->address->phone }}</p>@endif
@if(in_array($order->status, ['pending','confirmed']))<form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Cancel this order?')">@csrf<button class="btn btn-outline-danger">Cancel Order</button></form>@endif
@endsection

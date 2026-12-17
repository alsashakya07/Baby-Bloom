@extends('layouts.app')
@section('title', 'My Orders')
@section('content')
<h1>My Orders</h1>
@if($orders->isEmpty())<p class="alert alert-info">You have no orders yet. <a href="{{ route('products.index') }}">Start shopping</a></p>@endif
@foreach($orders as $order)<div class="card p-3 mb-3 d-flex justify-content-between flex-wrap gap-2"><div><strong>{{ $order->order_number }}</strong> · {{ $order->created_at->format('d M Y') }} · <span class="badge bg-info">{{ ucfirst($order->status) }}</span><br><span class="text-muted">{{ $order->items->count() }} item(s) · Rs. {{ number_format($order->total) }}</span></div><a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary align-self-center">Track / View</a></div>@endforeach
{{ $orders->links() }}
@endsection

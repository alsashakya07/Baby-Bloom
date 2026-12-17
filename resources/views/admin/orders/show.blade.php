@extends('layouts.app')
@section('title', 'Order')
@section('content')
<h1>Order {{ $order->order_number }}</h1><p>{{ ucfirst($order->status) }} · Rs. {{ number_format($order->total) }}</p><form method='POST' action="{{ route('admin.orders.update', $order) }}">@csrf @method('PUT')<select name='status' class='form-select mb-2'>@foreach(['pending','confirmed','processing','shipped','delivered','cancelled'] as $s)<option {{ $order->status===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select><select name='payment_status' class='form-select mb-2'>@foreach(['pending','paid','failed','refunded'] as $s)<option {{ $order->payment_status===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select><button class='btn btn-bloom'>Update</button></form>
@endsection

@extends('layouts.app')
@section('title', 'Admin — Orders')
@section('content')
<h1>Orders</h1>
<form method="GET" class="d-flex gap-2 mb-3"><select name="status" class="form-select" style="max-width:220px"><option value="">All statuses</option>@foreach(['pending','confirmed','processing','shipped','delivered','cancelled'] as $s)<option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach</select><button class="btn btn-outline-secondary">Filter</button></form>
<table class="table align-middle"><thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($orders as $o)<tr><td>{{ $o->order_number }}<br><small class="text-muted">{{ $o->created_at->format('d M Y') }}</small></td><td>{{ $o->user->name }}</td><td>Rs. {{ number_format($o->total) }}</td><td>{{ strtoupper($o->payment_method) }} / {{ $o->payment_status }}</td><td>{{ ucfirst($o->status) }}</td><td><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-primary">Manage</a></td></tr>@endforeach
</tbody></table>
{{ $orders->links() }}
@endsection

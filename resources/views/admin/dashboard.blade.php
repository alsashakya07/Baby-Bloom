@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<h1>Admin Dashboard</h1>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3"><h2 class="h6">Revenue (paid)</h2><p class="fs-4 mb-0">Rs. {{ number_format($revenue) }}</p></div></div>
    <div class="col-md-3"><div class="card p-3"><h2 class="h6">Orders</h2><p class="fs-4 mb-0">{{ $ordersCount }}</p></div></div>
    <div class="col-md-3"><div class="card p-3"><h2 class="h6">Products</h2><p class="fs-4 mb-0">{{ $productsCount }}</p></div></div>
    <div class="col-md-3"><div class="card p-3"><h2 class="h6">Customers</h2><p class="fs-4 mb-0">{{ $customersCount }}</p></div></div>
</div>
<div class="d-flex gap-2 flex-wrap mb-4">
    <a href="{{ route('admin.products.index') }}" class="btn btn-bloom">Products</a>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-bloom">Orders</a>
    <a href="{{ route('admin.coupons.index') }}" class="btn btn-bloom">Coupons</a>
    <a href="{{ route('admin.banners.index') }}" class="btn btn-bloom">Banners</a>
    <a href="{{ route('admin.reports.index') }}" class="btn btn-bloom">Sales Reports</a>
</div>
<div class="row">
<div class="col-md-7"><h2 class="h5">Recent Orders</h2><table class="table"><thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead><tbody>
@foreach($recentOrders as $o)<tr><td><a href="{{ route('admin.orders.show', $o) }}">{{ $o->order_number }}</a></td><td>{{ $o->user->name }}</td><td>Rs. {{ number_format($o->total) }}</td><td>{{ ucfirst($o->status) }}</td></tr>@endforeach
</tbody></table></div>
<div class="col-md-5"><h2 class="h5">Low Stock (&lt; 5)</h2>@foreach($lowStock as $p)<p class="mb-1">{{ $p->name }} — <strong>{{ $p->stock }} left</strong></p>@endforeach
<h2 class="h5 mt-4">Sales by Month</h2>@foreach($salesByMonth as $s)<p class="mb-1">{{ $s->month }} — Rs. {{ number_format($s->total) }}</p>@endforeach</div>
</div>
@endsection

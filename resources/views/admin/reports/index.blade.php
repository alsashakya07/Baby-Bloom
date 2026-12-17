@extends('layouts.app')
@section('title', 'Sales Report')
@section('content')
<h1>Sales Report</h1><p>Revenue: Rs. {{ number_format($totalRevenue) }} · Orders: {{ $totalOrders }} · Avg order: Rs. {{ number_format($averageOrderValue ?? 0) }}</p>@foreach($topProducts as $t)<p>{{ $t->product_name }} — {{ $t->qty }} sold, Rs. {{ number_format($t->revenue) }}</p>@endforeach
@endsection

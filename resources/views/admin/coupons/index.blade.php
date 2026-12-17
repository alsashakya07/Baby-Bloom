@extends('layouts.app')
@section('title', 'Coupons')
@section('content')
<h1>Coupons</h1>@foreach($coupons as $c)<p>{{ $c->code }} — {{ $c->type }} {{ $c->value }}</p>@endforeach {{ $coupons->links() }}
@endsection

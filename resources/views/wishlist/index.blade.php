@extends('layouts.app')
@section('title', 'My Wishlist')
@section('content')
<h1>My Wishlist</h1>
<div class="row g-3">@foreach($products as $product) @include('partials.product-card', ['product' => $product]) @endforeach</div>
@if($products->isEmpty())<p class="alert alert-info">Your wishlist is empty.</p>@endif
@endsection

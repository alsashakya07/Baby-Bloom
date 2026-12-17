@extends('layouts.app')
@section('title', 'Baby Bloom — Baby Products Nepal')
@section('content')
{{-- Hero --}}
<section class="hero rounded-4 p-5 mb-4 text-center">
    @if(($banners ?? collect())->first())
    <img src="{{ asset('storage/'.$banners->first()->image) }}" alt="{{ $banners->first()->title }}" class="img-fluid rounded-4 mb-4" style="max-height: 400px; width: 100%; object-fit: cover;">
    @endif
    <h1 class="display-5 fw-bold">Everything Your Baby Needs 🌸</h1>
    <p class="lead">Clothing, toys, feeding &amp; skincare — delivered across Nepal with Cash on Delivery.</p>
    <a href="{{ route('products.index') }}" class="btn btn-bloom btn-lg rounded-pill">Shop Now</a>
    <a href="{{ route('products.index', ['sort' => 'price_asc']) }}" class="btn btn-outline-secondary btn-lg rounded-pill">Offers</a>
</section>

{{-- Categories --}}
<h2 class="h4 mb-3">Shop by Category</h2>
<div class="row g-3 mb-4">
    @foreach($categories as $category)
    <div class="col-6 col-md-4 col-lg-2">
        <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="card h-100 text-center text-decoration-none category-card">
            @if($category->image)<img src="{{ asset('storage/'.$category->image) }}" class="card-img-top" alt="{{ $category->name }}">@endif
            <div class="card-body"><h3 class="h6">{{ $category->name }}</h3><span class="text-muted small">{{ $category->products_count }} products</span></div>
        </a>
    </div>
    @endforeach
</div>

{{-- Featured --}}
<h2 class="h4 mb-3">Featured Products</h2>
<div class="row g-3 mb-4">
    @foreach($featured as $product) @include('partials.product-card', ['product' => $product]) @endforeach
</div>

{{-- Offers banner --}}
<section class="bg-bloom-soft rounded-4 p-4 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div><h2 class="h4">Free delivery on orders above Rs. 5,000</h2><p class="mb-0">Inside Kathmandu Valley Rs. 100 · Outside Valley Rs. 200 · COD available</p></div>
    <a href="{{ route('products.index') }}" class="btn btn-bloom rounded-pill">Shop the Sale</a>
</section>

<h2 class="h4 mb-3">New Arrivals</h2>
<div class="row g-3">
    @foreach($newArrivals as $product) @include('partials.product-card', ['product' => $product]) @endforeach
</div>
@endsection

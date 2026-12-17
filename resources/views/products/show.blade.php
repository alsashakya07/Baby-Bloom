@extends('layouts.app')
@section('title', $product->name)
@section('meta_description', $product->short_description ?? $product->name.' — buy online in Nepal with Cash on Delivery.')
@section('content')
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li><li class="breadcrumb-item active">{{ $product->name }}</li></ol></nav>
<div class="row">
    <div class="col-md-6">
        <img src="{{ $product->primaryImage ? asset('storage/'.$product->primaryImage->path) : asset('images/placeholder.png') }}" class="img-fluid rounded-4 w-100" alt="{{ $product->name }}">
        <div class="d-flex gap-2 mt-2">@foreach($product->images as $img)<img src="{{ asset('storage/'.$img->path) }}" class="img-thumbnail" style="width:80px" alt="{{ $product->name }}">@endforeach</div>
    </div>
    <div class="col-md-6">
        <h1>{{ $product->name }}</h1>
        <p class="text-muted">{{ $product->brand }} · {{ $product->age_group }} · SKU {{ $product->sku }}</p>
        <p class="fs-4"><strong class="text-bloom">Rs. {{ number_format($product->price) }}</strong>
            @if($product->compare_price)<del class="text-muted">Rs. {{ number_format($product->compare_price) }}</del>@endif</p>
        <p>⭐ {{ number_format($product->average_rating, 1) }} ({{ $product->reviews->count() }} reviews) · {{ $product->isInStock() ? '✅ In stock' : '❌ Out of stock' }}</p>
        <p>{{ $product->description }}</p>
        <form action="{{ route('cart.store') }}" method="POST">@csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            @if($product->variants->isNotEmpty())
            <label class="form-label">Size / Color</label>
            <select name="variant_id" class="form-select mb-3" required>@foreach($product->variants as $v)<option value="{{ $v->id }}">{{ $v->label }} — Rs. {{ number_format($v->price ?? $product->price) }} ({{ $v->stock }} left)</option>@endforeach</select>
            @endif
            <div class="d-flex gap-2 align-items-center mb-3"><label>Qty</label><input type="number" name="quantity" value="1" min="1" max="10" class="form-control" style="width:90px"></div>
            <button class="btn btn-bloom btn-lg rounded-pill" {{ $product->isInStock() ? '' : 'disabled' }}>Add to Cart</button>
        </form>
        @auth<form action="{{ route('wishlist.store', $product) }}" method="POST" class="mt-2">@csrf<button class="btn btn-outline-danger rounded-pill">♡ Add to Wishlist</button></form>@endauth
        <p class="small text-muted mt-3">Delivery: Rs. 100 inside Kathmandu Valley · Rs. 200 outside · Free above Rs. 5,000 · Cash on Delivery available</p>
    </div>
</div>
<h2 class="h4 mt-5">Reviews</h2>
@foreach($product->reviews as $review)<div class="card p-3 mb-2"><strong>{{ $review->user->name }}</strong> — ⭐ {{ $review->rating }}/5<p class="mb-0">{{ $review->comment }}</p></div>@endforeach
<h2 class="h4 mt-5">You may also like</h2>
<div class="row g-3">@foreach($related as $product) @include('partials.product-card', ['product' => $product]) @endforeach</div>
@endsection

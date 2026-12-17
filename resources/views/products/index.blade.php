@extends('layouts.app')
@section('title', 'Shop Baby Products')
@section('content')
<div class="row">
    <aside class="col-md-3 mb-4">
        <form method="GET" action="{{ route('products.index') }}" class="card p-3">
            <h2 class="h5">Filters</h2>
            <label class="form-label">Category</label>
            <select name="category" class="form-select mb-3"><option value="">All categories</option>
                @foreach($categories as $c)<option value="{{ $c->slug }}" {{ ($filters['category'] ?? '') === $c->slug ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
            </select>
            <label class="form-label">Price (Rs.)</label>
            <div class="d-flex gap-2 mb-3"><input type="number" name="min_price" class="form-control" placeholder="Min" value="{{ $filters['min_price'] ?? '' }}"><input type="number" name="max_price" class="form-control" placeholder="Max" value="{{ $filters['max_price'] ?? '' }}"></div>
            <label class="form-label">Sort by</label>
            <select name="sort" class="form-select mb-3"><option value="latest">Newest</option><option value="price_asc" {{ ($filters['sort'] ?? '')==='price_asc'?'selected':'' }}>Price: low to high</option><option value="price_desc" {{ ($filters['sort'] ?? '')==='price_desc'?'selected':'' }}>Price: high to low</option><option value="popular" {{ ($filters['sort'] ?? '')==='popular'?'selected':'' }}>Most reviewed</option></select>
            <div class="form-check mb-3"><input type="checkbox" name="in_stock" value="1" class="form-check-input" id="inStock" {{ !empty($filters['in_stock'])?'checked':'' }}><label class="form-check-label" for="inStock">In stock only</label></div>
            <button class="btn btn-bloom w-100">Apply Filters</button>
        </form>
    </aside>
    <div class="col-md-9">
        <h1 class="h3">Shop @if(!empty($q)) — results for “{{ $q }}” @endif</h1>
        <p class="text-muted">{{ $products->total() }} products</p>
        <div class="row g-3">@foreach($products as $product) @include('partials.product-card', ['product' => $product]) @endforeach</div>
        <div class="mt-4">{{ $products->links() }}</div>
        @if($products->isEmpty())<p class="alert alert-info mt-3">No products match your filters. Try widening the price range.</p>@endif
    </div>
</div>
@endsection

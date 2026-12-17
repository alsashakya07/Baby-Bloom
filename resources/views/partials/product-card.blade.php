<div class="col-6 col-md-4 col-lg-3">
    <div class="card h-100 product-card">
        <a href="{{ route('products.show', $product->slug) }}">
            <img src="{{ $product->primaryImage ? asset('storage/'.$product->primaryImage->path) : asset('images/placeholder.png') }}" class="card-img-top" alt="{{ $product->name }}" loading="lazy">
        </a>
        <div class="card-body d-flex flex-column">
            <span class="text-muted small">{{ $product->category->name ?? '' }}</span>
            <h3 class="h6"><a href="{{ route('products.show', $product->slug) }}" class="text-dark text-decoration-none">{{ $product->name }}</a></h3>
            <p class="mb-2"><strong class="text-bloom">Rs. {{ number_format($product->price) }}</strong>
                @if($product->compare_price)<del class="text-muted small">Rs. {{ number_format($product->compare_price) }}</del>
                <span class="badge bg-success">{{ $product->discount_percent }}% off</span>@endif
            </p>
            <p class="small mb-2">{{ $product->isInStock() ? '✅ In stock' : '❌ Out of stock' }}</p>
            <form action="{{ route('cart.store') }}" method="POST" class="mt-auto">@csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button class="btn btn-bloom w-100 rounded-pill" {{ $product->isInStock() ? '' : 'disabled' }}>Add to Cart</button>
            </form>
        </div>
    </div>
</div>

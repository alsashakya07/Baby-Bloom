<?php
namespace App\Http\Controllers;
use App\Models\{Category, Product};
use Illuminate\Http\Request;
class ProductController extends Controller {
    public function index(Request $request) {
        $validated = $request->validate(['category'=>'nullable|string','min_price'=>'nullable|numeric|min:0','max_price'=>'nullable|numeric|min:0','size'=>'nullable|string','color'=>'nullable|string','sort'=>'nullable|in:latest,price_asc,price_desc,popular','in_stock'=>'nullable|boolean']);
        $query = Product::active()->with(['category','primaryImage']);
        if (!empty($validated['category'])) $query->whereHas('category', fn($q) => $q->where('slug', $validated['category']));
        if (!empty($validated['min_price'])) $query->where('price','>=',$validated['min_price']);
        if (!empty($validated['max_price'])) $query->where('price','<=',$validated['max_price']);
        if (!empty($validated['size']) || !empty($validated['color'])) $query->whereHas('variants', function ($q) use ($validated) {
            if (!empty($validated['size'])) $q->where('size', $validated['size']);
            if (!empty($validated['color'])) $q->where('color', $validated['color']);
        });
        if (!empty($validated['in_stock'])) $query->inStock();
        match ($validated['sort'] ?? 'latest') {
            'price_asc' => $query->orderBy('price'), 'price_desc' => $query->orderByDesc('price'),
            'popular' => $query->withCount('reviews')->orderByDesc('reviews_count'), default => $query->latest(),
        };
        return view('products.index', ['products'=>$query->paginate(12)->withQueryString(), 'categories'=>Category::active()->get(), 'filters'=>$validated]);
    }
    public function show(Product $product) {
        abort_unless($product->is_active, 404);
        $product->load(['images','variants','category','reviews' => fn($q) => $q->approved()->with('user')->latest()]);
        $related = Product::active()->where('category_id',$product->category_id)->where('id','!=',$product->id)->take(4)->get();
        return view('products.show', compact('product','related'));
    }
}

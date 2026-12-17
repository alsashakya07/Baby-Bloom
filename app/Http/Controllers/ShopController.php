<?php
namespace App\Http\Controllers;
use App\Models\{Banner, Category, Product};
use Illuminate\Http\Request;
class ShopController extends Controller {
    public function home() {
        return view('home', [
            'banners' => Banner::active()->get(),
            'categories' => Category::active()->whereNull('parent_id')->withCount('products')->orderBy('sort_order')->get(),
            'featured' => Product::active()->featured()->inStock()->with('primaryImage')->latest()->take(8)->get(),
            'newArrivals' => Product::active()->inStock()->with('primaryImage')->latest()->take(8)->get(),
            'bestSellers' => Product::active()->inStock()->with('primaryImage')->withCount('reviews')->orderByDesc('reviews_count')->take(8)->get(),
        ]);
    }
    public function search(Request $request) {
        $q = $request->validate(['q' => 'nullable|string|max:100'])['q'] ?? '';
        $products = Product::active()->where(fn ($query) => $query->where('name','like',"%{$q}%")->orWhere('description','like',"%{$q}%"))->paginate(12)->withQueryString();
        // products.index expects $categories and $filters (same as ProductController@index).
        return view('products.index', ['products' => $products, 'q' => $q, 'categories' => Category::active()->get(), 'filters' => []]);
    }
}

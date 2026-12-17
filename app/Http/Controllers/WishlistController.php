<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class WishlistController extends Controller {
    public function index(Request $request) { return view('wishlist.index', ['products' => $request->user()->wishlist()->with('product.primaryImage')->get()->pluck('product')]); }
    public function store(Request $request, Product $product) {
        $request->user()->wishlist()->firstOrCreate(['product_id'=>$product->id]);
        return back()->with('success', $product->name.' saved to wishlist.');
    }
    public function destroy(Request $request, Product $product) { $request->user()->wishlist()->where('product_id',$product->id)->delete(); return back()->with('success','Removed from wishlist.'); }
}

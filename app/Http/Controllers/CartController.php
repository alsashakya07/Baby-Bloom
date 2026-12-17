<?php
namespace App\Http\Controllers;
use App\Models\{Cart, Product, ProductVariant};
use Illuminate\Http\Request;
class CartController extends Controller {
    protected function cart(Request $request): Cart {
        return Cart::firstOrCreate(['user_id' => $request->user()?->id, 'session_id' => $request->user() ? null : $request->session()->getId()]);
    }
    public function index(Request $request) { return view('cart.index', ['cart' => $this->cart($request)->load('items.product.primaryImage','items.variant')]); }
    public function store(Request $request) {
        $data = $request->validate(['product_id'=>'required|exists:products,id','variant_id'=>'nullable|exists:product_variants,id','quantity'=>'required|integer|min:1|max:10']);
        $product = Product::findOrFail($data['product_id']);
        $variant = isset($data['variant_id']) ? ProductVariant::findOrFail($data['variant_id']) : null;
        $stock = $variant ? $variant->stock : $product->stock;
        if ($stock < $data['quantity']) return back()->with('error', 'Sorry, only '.$stock.' in stock.');
        $price = $variant?->price ?? $product->price;
        $cart = $this->cart($request);
        $item = $cart->items()->firstOrNew(['product_id'=>$product->id,'product_variant_id'=>$variant?->id]);
        $item->quantity = ($item->exists ? $item->quantity : 0) + $data['quantity']; $item->price = $price; $item->save();
        return redirect()->route('cart.index')->with('success', $product->name.' added to cart.');
    }
    public function update(Request $request, $id) {
        $data = $request->validate(['quantity'=>'required|integer|min:1|max:10']);
        $item = $this->cart($request)->items()->findOrFail($id); $item->update($data);
        return back()->with('success','Cart updated.');
    }
    public function destroy(Request $request, $id) { $this->cart($request)->items()->findOrFail($id)->delete(); return back()->with('success','Item removed.'); }
}

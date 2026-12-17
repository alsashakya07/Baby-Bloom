<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\{Category, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class ProductController extends Controller {
    public function index(Request $request) {
        $products = Product::with('category')->when($request->search, fn($q,$s)=>$q->where('name','like',"%{$s}%"))->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }
    public function create() { return view('admin.products.create', ['categories'=>Category::active()->get()]); }
    public function store(StoreProductRequest $request) {
        $data = $request->validated(); $data['slug'] = Str::slug($data['name']);
        $product = Product::create($data);
        if ($request->hasFile('images')) foreach ($request->file('images') as $i => $file)
            $product->images()->create(['path'=>$file->store('products','public'),'is_primary'=>$i===0]);
        return redirect()->route('admin.products.index')->with('success','Product created.');
    }
    public function edit(Product $product) { return view('admin.products.edit', ['product'=>$product->load('variants','images'),'categories'=>Category::active()->get()]); }
    public function update(StoreProductRequest $request, Product $product) { $product->update($request->validated()); return redirect()->route('admin.products.index')->with('success','Product updated.'); }
    public function destroy(Product $product) { $product->delete(); return back()->with('success','Product deleted.'); }
}

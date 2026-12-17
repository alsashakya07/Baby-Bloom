<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
class BannerController extends Controller {
    public function index() { return view('admin.banners.index', ['banners'=>Banner::orderBy('sort_order')->paginate(15)]); }
    public function store(Request $request) {
        $data = $request->validate(['title'=>'required|string|max:255','subtitle'=>'nullable|string','link_url'=>'nullable|url','button_text'=>'nullable|string','is_active'=>'boolean','sort_order'=>'integer']);
        $data['image'] = $request->file('image')->store('banners','public');
        Banner::create($data); return back()->with('success','Banner created.');
    }
    public function destroy(Banner $banner) { $banner->delete(); return back()->with('success','Banner deleted.'); }
}

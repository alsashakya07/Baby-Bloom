<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
class CouponController extends Controller {
    public function index() { return view('admin.coupons.index', ['coupons'=>Coupon::latest()->paginate(15)]); }
    public function store(Request $request) {
        Coupon::create($request->validate(['code'=>'required|string|unique:coupons,code','type'=>'required|in:percent,fixed','value'=>'required|numeric|min:0','min_order'=>'nullable|numeric|min:0','max_discount'=>'nullable|numeric|min:0','usage_limit'=>'nullable|integer|min:1','expires_at'=>'nullable|date|after:today','is_active'=>'boolean']));
        return back()->with('success','Coupon created.');
    }
    public function destroy(Coupon $coupon) { $coupon->delete(); return back()->with('success','Coupon deleted.'); }
}

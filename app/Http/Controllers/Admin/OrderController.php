<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
class OrderController extends Controller {
    public function index(Request $request) {
        $orders = Order::with('user')->when($request->status, fn($q,$s)=>$q->where('status',$s))->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }
    public function show(Order $order) { return view('admin.orders.show', ['order'=>$order->load('items','address','payments','user')]); }
    public function update(Request $request, Order $order) {
        $data = $request->validate(['status'=>'required|in:pending,confirmed,processing,shipped,delivered,cancelled','payment_status'=>'required|in:pending,paid,failed,refunded']);
        $order->update($data); return back()->with('success','Order updated.');
    }
}

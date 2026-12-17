<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;
class OrderController extends Controller {
    public function index(Request $request) { return view('orders.index', ['orders' => $request->user()->orders()->with('items')->latest()->paginate(10)]); }
    public function show(Request $request, Order $order) {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);
        return view('orders.show', ['order'=>$order->load('items','address','payments'), 'steps'=>Order::STATUSES]);
    }
    public function track(Request $request) {
        $data = $request->validate(['order_number'=>'required|string']);
        $order = Order::where('order_number',$data['order_number'])->first();
        return $order ? redirect()->route('orders.show',$order) : back()->with('error','Order not found. Check the order number.');
    }
    public function cancel(Request $request, Order $order) {
        abort_unless($order->user_id === $request->user()->id, 403);
        abort_if(!in_array($order->status, ['pending','confirmed']), 400, 'This order can no longer be cancelled.');
        $order->update(['status'=>'cancelled']);
        return back()->with('success','Order cancelled.');
    }
}

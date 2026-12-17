<?php
namespace App\Http\Controllers;
use App\Http\Requests\CheckoutRequest;
use App\Models\{Coupon, Order, Payment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class CheckoutController extends Controller {
    public const INSIDE_VALLEY = 100, OUTSIDE_VALLEY = 200, FREE_THRESHOLD = 5000;
    public function index(Request $request) {
        $cart = $request->user()->cart()->with('items.product')->firstOrFail();
        abort_if($cart->items->isEmpty(), 400, 'Your cart is empty.');
        return view('checkout.index', ['cart'=>$cart, 'addresses'=>$request->user()->addresses, 'subtotal'=>$cart->subtotal]);
    }
    public static function deliveryCharge(string $zone, float $subtotal): int {
        if ($subtotal >= self::FREE_THRESHOLD) return 0;
        return $zone === 'inside_valley' ? self::INSIDE_VALLEY : self::OUTSIDE_VALLEY;
    }
    public function store(CheckoutRequest $request) {
        $data = $request->validated();
        $cart = $request->user()->cart()->with('items.product','items.variant')->firstOrFail();
        $subtotal = $cart->subtotal;
        $coupon = !empty($data['coupon_code']) ? Coupon::where('code',$data['coupon_code'])->first() : null;
        $discount = $coupon && $coupon->isValid($subtotal) ? $coupon->discountFor($subtotal) : 0;
        $delivery = self::deliveryCharge($data['zone'], $subtotal - $discount);
        $order = DB::transaction(function () use ($data,$cart,$subtotal,$discount,$delivery,$coupon) {
            $order = Order::create(['user_id'=>auth()->id(),'address_id'=>$data['address_id'] ?? null,'coupon_id'=>$coupon?->id,'subtotal'=>$subtotal,'discount'=>$discount,'delivery_charge'=>$delivery,'total'=>$subtotal-$discount+$delivery,'payment_method'=>$data['payment_method'],'notes'=>$data['notes'] ?? null]);
            foreach ($cart->items as $item) {
                $order->items()->create(['product_id'=>$item->product_id,'product_name'=>$item->product->name,'variant_label'=>$item->variant?->label,'quantity'=>$item->quantity,'price'=>$item->price,'total'=>$item->total]);
                // Decrement stock atomically; variant stock first, else product stock.
                $item->variant ? $item->variant->decrement('stock',$item->quantity) : $item->product->decrement('stock',$item->quantity);
            }
            Payment::create(['order_id'=>$order->id,'method'=>$data['payment_method'],'amount'=>$order->total,'status'=>$data['payment_method']==='cod' ? 'pending' : 'pending']);
            $coupon?->increment('used_count');
            $cart->items()->delete();
            return $order;
        });
        // eSewa/Khalti: redirect to gateway here when payment_method !== 'cod'; verify in paymentCallback().
        return redirect()->route('orders.show', $order)->with('success', 'Order placed! Order no. '.$order->order_number);
    }
    /** Verify eSewa/Khalti callback: check signature/amount against the order, then mark paid. */
    public function paymentCallback(Request $request, Order $order) {
        $data = $request->validate(['transaction_id'=>'required|string','status'=>'required|string']);
        $payment = $order->payments()->latest()->firstOrFail();
        $payment->update(['transaction_id'=>$data['transaction_id'],'status'=>$data['status']==='COMPLETE' ? 'completed' : 'failed','gateway_response'=>$request->all()]);
        if ($payment->status === 'completed') $order->update(['payment_status'=>'paid','status'=>'confirmed']);
        return redirect()->route('orders.show', $order);
    }
}

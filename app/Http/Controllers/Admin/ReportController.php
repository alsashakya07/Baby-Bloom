<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
class ReportController extends Controller {
    public function index(Request $request) {
        $data = $request->validate(['from'=>'nullable|date','to'=>'nullable|date|after_or_equal:from']);
        $query = Order::where('payment_status','paid')->when($data['from'] ?? null, fn($q,$f)=>$q->whereDate('created_at','>=',$f))->when($data['to'] ?? null, fn($q,$t)=>$q->whereDate('created_at','<=',$t));
        return view('admin.reports.index', ['totalRevenue'=>$query->sum('total'),'totalOrders'=>$query->count(),'averageOrderValue'=>$query->avg('total'),'topProducts'=>\App\Models\OrderItem::selectRaw('product_name, SUM(quantity) qty, SUM(total) revenue')->groupBy('product_name')->orderByDesc('qty')->take(10)->get()]);
    }
}

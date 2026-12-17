<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Order, Product, User};
use Illuminate\Http\Request;
class DashboardController extends Controller {
    public function index() {
        return view('admin.dashboard', [
            'revenue' => Order::where('payment_status','paid')->sum('total'),
            'ordersCount' => Order::count(), 'productsCount' => Product::count(), 'customersCount' => User::where('is_admin',false)->count(),
            'recentOrders' => Order::with('user')->latest()->take(10)->get(),
            'lowStock' => Product::where('stock','<',5)->take(10)->get(),
            'salesByMonth' => Order::where('payment_status','paid')->get()->groupBy(fn($o)=>$o->created_at->format('Y-m'))->map(fn($orders,$month)=>(object)['month'=>$month,'total'=>$orders->sum('total')])->sortKeys()->take(12)->values(),
        ]);
    }
}

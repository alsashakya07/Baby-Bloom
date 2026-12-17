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
            'salesByMonth' => Order::selectRaw('DATE_FORMAT(created_at, "%Y-%m") month, SUM(total) total')->where('payment_status','paid')->groupBy('month')->orderBy('month')->take(12)->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Support\TeacherJsonStore;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    #[\Illuminate\Routing\Middleware('auth')]
    #[\Illuminate\Routing\Middleware('admin.check')]
    public function index()
    {
        // Authorization check
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403);
        }

        
        // Calculate stats
        // Total paid: Sum of total_amount from orders that have at least one paid payment
        $total_paid = Order::whereHas('payments', function ($query) {
            $query->where('status', 'paid');
        })->sum('total_amount');
        
        // Total outstanding: Sum of total_amount from orders without any paid payment
        $total_outstanding = Order::whereDoesntHave('payments', function ($query) {
            $query->where('status', 'paid');
        })->sum('total_amount');
        
        $active_teachers = TeacherJsonStore::count();
        $total_orders = Order::count();
        
        // Recent orders
        $recent_orders = Order::with('teacher', 'teacher.school', 'items.product', 'payments')
            ->latest()
            ->limit(5)
            ->get();
        
        // Low stock products
        $low_stock_products = Product::where('stock', '<', 50)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();
        $low_stock_count = Product::where('stock', '<', 50)->count();
        
        // Monthly target calculation (85% of ₦500,000)
        $target_goal = 500000;
        $target_achieved = min($total_paid, $target_goal);
        $target_percentage = round(($target_achieved / $target_goal) * 100);
        
        $stats = [
            'total_paid' => $total_paid,
            'total_outstanding' => $total_outstanding,
            'active_teachers' => $active_teachers,
            'total_orders' => $total_orders,
        ];
        
        return view('admin.dashboard', compact(
            'stats',
            'recent_orders',
            'low_stock_products',
            'low_stock_count',
            'target_goal',
            'target_achieved',
            'target_percentage'
        ));
    }
}

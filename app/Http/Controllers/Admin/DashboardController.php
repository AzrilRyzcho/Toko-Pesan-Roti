<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\ReportService;

class DashboardController extends Controller
{
    public function index(ReportService $reports)
    {
        // Total revenue (paid orders)
        $totalSales = Order::sold()->sum('total_amount');

        // New orders today
        $newOrdersCount = Order::whereDate('created_at', today())->count();

        // Unverified payment orders
        $unverifiedCount = Order::where('payment_status', 'waiting_verification')->count();

        // Low stock products count
        $lowStockCount = Product::where('stock', '<=', Product::LOW_STOCK)->count();
        $lowStockNames = Product::where('stock', '<=', Product::LOW_STOCK)->orderBy('stock')->take(3)->pluck('name')->implode(', ');

        // New customers in last 30 days
        $newCustomersCount = \App\Models\User::where('role', 'customer')->where('created_at', '>=', now()->subDays(30))->count();

        // Recent pending / processing orders
        $recentOrders = Order::with('user')->whereIn('status', ['pending', 'processing'])->latest()->take(5)->get();

        $week = $reports->summary('mingguan');

        return view('admin.dashboard', compact(
            'totalSales',
            'newOrdersCount',
            'unverifiedCount',
            'lowStockCount',
            'newCustomersCount',
            'recentOrders',
            'lowStockNames',
            'week'
        ));
    }
}

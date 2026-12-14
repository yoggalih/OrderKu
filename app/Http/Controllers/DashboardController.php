<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Store;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'storeCount' => Store::count(),
            'productCount' => Product::where('is_active', true)->count(),
            'todayOrders' => Order::whereDate('ordered_at', today())->count(),
            'recentOrders' => Order::with('store')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
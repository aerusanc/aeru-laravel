<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'orderCount'    => Order::count(),
            'newOrders'     => Order::whereIn('status', ['baru', 'menunggu_pembayaran'])->count(),
            'revenue'       => Order::whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])->sum('total'),
            'productCount'  => Product::count(),
            'lowStock'      => Product::where('stock', '<=', 3)->orderBy('stock')->take(8)->get(),
            'pendingReview' => Testimonial::where('is_published', false)->count(),
            'latestOrders'  => Order::latest()->take(8)->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $pendingVerificationOrders = Order::where('status', Order::STATUS_PENDING_VERIFICATION)->count();
        $processingOrders = Order::where('status', Order::STATUS_PROCESSING)->count();
        $completedOrders = Order::where('status', Order::STATUS_COMPLETED)->count();

        // Total transaksi = jumlah rupiah dari pesanan yang pembayarannya Terverifikasi (PRD Section 6.1)
        $totalTransactionAmount = (int) Order::whereHas('payment', function ($query) {
            $query->where('status', Payment::STATUS_VERIFIED);
        })->sum('total_amount');

        $recentOrders = Order::with(['user', 'payment'])
            ->orderByDesc('order_date')
            ->take(8)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('status', 'Aktif')
            ->where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalCustomers',
            'pendingVerificationOrders',
            'processingOrders',
            'completedOrders',
            'totalTransactionAmount',
            'recentOrders',
            'lowStockProducts'
        ));
    }
}

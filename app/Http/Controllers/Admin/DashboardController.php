<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Models\InventoryLog;
use App\Models\Order;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function overview(): View
    {
        $company = \App\Models\CompanyInfo::first();
        $quickStats = [
            'products' => Product::where('is_active', true)->count(),
            'inquiries_pending' => ContactInquiry::where('status', 'pending')->count(),
            'orders_pending' => Order::whereIn('status', ['pending', 'confirmed', 'processing'])->count(),
            'partners' => Partner::where('is_active', true)->count(),
        ];

        return view('admin.overview', compact('company', 'quickStats'));
    }

    public function index(): View
    {
        $ordersTotal = 0;
        $ordersPending = 0;
        $ordersRevenue = 0.0;
        $recentOrders = collect();
        try {
            $ordersTotal = Order::count();
            $ordersPending = Order::whereIn('status', ['pending', 'confirmed', 'processing'])->count();
            $ordersRevenue = (float) Order::where('status', '!=', 'cancelled')->sum('total_amount');
            $recentOrders = Order::withCount('items')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->take(6)
                ->get();
        } catch (\Throwable) {
        }

        $stats = [
            'products_total' => Product::count(),
            'products_active' => Product::where('is_active', true)->count(),
            'out_of_stock' => Product::where('is_active', true)->outOfStock()->count(),
            'low_stock' => Product::where('is_active', true)->lowStock()->count(),
            'services_total' => Service::where('is_active', true)->count(),
            'partners_total' => Partner::where('is_active', true)->count(),
            'inquiries_total' => ContactInquiry::count(),
            'inquiries_pending' => ContactInquiry::where('status', 'pending')->count(),
            'orders_total' => $ordersTotal,
            'orders_pending' => $ordersPending,
            'orders_revenue' => $ordersRevenue,
        ];

        $recentInquiries = ContactInquiry::orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $lowStockProducts = Product::where('is_active', true)
            ->where('stock_quantity', '<', Product::LOW_STOCK_THRESHOLD)
            ->orderBy('stock_quantity', 'asc')
            ->orderBy('name')
            ->take(8)
            ->get();

        $categoryBreakdown = Product::where('is_active', true)
            ->selectRaw('category, COUNT(*) as count, COALESCE(SUM(stock_quantity), 0) as stock_sum')
            ->groupBy('category')
            ->orderByDesc('count')
            ->get();

        $recentLogs = collect();
        try {
            $recentLogs = InventoryLog::with('product')
                ->orderByDesc('id')
                ->take(5)
                ->get();
        } catch (\Throwable) {
        }

        return view('admin.dashboard', compact(
            'stats',
            'recentInquiries',
            'recentOrders',
            'lowStockProducts',
            'categoryBreakdown',
            'recentLogs'
        ));
    }
}

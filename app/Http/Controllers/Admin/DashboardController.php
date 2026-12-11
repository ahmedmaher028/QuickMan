<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(AnalyticsService $analytics): View
    {
        $stats = $analytics->dashboardStats();
        $revenueSeries = $analytics->dailyRevenueSeries(14);
        $statusBreakdown = $analytics->statusBreakdown();
        $topProducts = $analytics->topProducts(6);

        $recentOrders = Order::query()
            ->with(['user', 'deliveryZone', 'rider'])
            ->latest()
            ->limit(7)
            ->get();

        $lowStockProducts = Product::query()
            ->with('category')
            ->lowStock()
            ->orderBy('stock_quantity')
            ->limit(6)
            ->get();

        $recentActivity = ActivityLog::query()
            ->with('user')
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'revenueSeries',
            'statusBreakdown',
            'topProducts',
            'recentOrders',
            'lowStockProducts',
            'recentActivity',
        ));
    }
}

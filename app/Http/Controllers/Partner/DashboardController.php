<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\AnalyticsService;
use App\Services\StoreContext;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(AnalyticsService $analytics): View
    {
        $store = app(StoreContext::class)->store();
        $stats = $analytics->dashboardStats();
        $revenueSeries = $analytics->dailyRevenueSeries(10);
        $topProducts = $analytics->topProducts(5);
        $statusBreakdown = $analytics->statusBreakdown();

        $recentOrders = Order::query()
            ->with(['user', 'deliveryZone', 'rider'])
            ->latest()
            ->limit(8)
            ->get();

        $lowStockProducts = Product::query()
            ->with('category')
            ->lowStock()
            ->orderBy('stock_quantity')
            ->limit(5)
            ->get();

        $activeSubscriptions = $store->subscriptions()
            ->whereIn('status', ['active', 'cancelled'])
            ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->count();

        return view('partner.dashboard', compact(
            'store',
            'stats',
            'revenueSeries',
            'topProducts',
            'statusBreakdown',
            'recentOrders',
            'lowStockProducts',
            'activeSubscriptions',
        ));
    }
}

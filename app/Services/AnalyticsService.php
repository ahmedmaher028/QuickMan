<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\SupportTicket;
use App\Models\User;
use App\Support\StoreContext;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function dashboardStats(): array
    {
        $context = app(StoreContext::class);

        return Cache::remember($context->cacheKey('admin.dashboard_stats'), (int) config('quickman.cache.analytics_ttl', 300), function () use ($context): array {
            $storeId = $context->id();

            $totalRevenue = (float) Order::query()
                ->whereNotIn('status', [OrderStatus::Cancelled->value, OrderStatus::Refunded->value])
                ->sum('total');

            $todayRevenue = (float) Order::query()
                ->whereDate('created_at', today())
                ->whereNotIn('status', [OrderStatus::Cancelled->value, OrderStatus::Refunded->value])
                ->sum('total');

            $totalOrders = Order::query()->count();
            $activePipeline = Order::query()->activePipeline()->count();
            $avgOrderValue = $totalOrders > 0 ? round($totalRevenue / $totalOrders, 2) : 0;

            return [
                'total_revenue' => $totalRevenue,
                'today_revenue' => $todayRevenue,
                'total_orders' => $totalOrders,
                'active_pipeline' => $activePipeline,
                'avg_order_value' => $avgOrderValue,
                'customers_count' => User::query()->where('store_id', $storeId)->where('role', UserRole::Customer->value)->count(),
                'quickpass_members' => User::query()->where('store_id', $storeId)->where('is_quickpass_member', true)->count(),
                'products_count' => Product::query()->count(),
                'low_stock_count' => Product::query()->lowStock()->count(),
                'out_of_stock_count' => Product::query()->outOfStock()->count(),
                'open_tickets_count' => SupportTicket::query()->whereIn('status', ['open', 'in_progress'])->count(),
                'pending_reviews_count' => Review::query()->pending()->count(),
                'active_zones_count' => DeliveryZone::query()->active()->count(),
            ];
        });
    }

    public function dailyRevenueSeries(int $days = 14): array
    {
        $rows = Order::query()
            ->selectRaw('DATE(created_at) as day, SUM(total) as revenue, COUNT(*) as orders_count')
            ->where('created_at', '>=', now()->subDays($days - 1)->startOfDay())
            ->whereNotIn('status', [OrderStatus::Cancelled->value, OrderStatus::Refunded->value])
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at)')
            ->get()
            ->keyBy('day');

        $series = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $label = now()->subDays($i)->format('M j');
            $entry = $rows->get($date);
            $series[] = [
                'date' => $date,
                'label' => $label,
                'revenue' => round((float) ($entry->revenue ?? 0), 2),
                'orders' => (int) ($entry->orders_count ?? 0),
            ];
        }

        return $series;
    }

    public function statusBreakdown(): array
    {
        $counts = Order::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return collect(OrderStatus::cases())->map(fn (OrderStatus $status) => [
            'status' => $status,
            'count' => (int) ($counts[$status->value] ?? 0),
        ])->all();
    }

    public function topProducts(int $limit = 6)
    {
        return OrderItem::query()
            ->selectRaw('product_id, product_name, SUM(quantity) as units_sold, SUM(line_total) as revenue')
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('units_sold')
            ->limit($limit)
            ->get();
    }

    public function forgetCache(?int $storeId = null): void
    {
        Cache::forget(app(StoreContext::class)->cacheKey('admin.dashboard_stats', $storeId));
    }
}

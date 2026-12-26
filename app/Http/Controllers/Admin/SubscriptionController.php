<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Services\StoreContext;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $storeId = app(StoreContext::class)->id();

        $plans = SubscriptionPlan::query()
            ->withCount('subscriptions')
            ->orderBy('sort_order')
            ->orderBy('price')
            ->get();

        $subscriptions = Subscription::query()
            ->with(['user', 'plan'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'active' => Subscription::query()
                ->whereIn('status', ['active', 'cancelled'])
                ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
                ->count(),
            'cancelled' => Subscription::query()->where('status', 'cancelled')->count(),
            'revenue' => (float) Subscription::query()->sum('price_paid'),
            'members' => Subscription::query()->distinct()->count('user_id'),
        ];

        return view('admin.subscriptions.index', compact('plans', 'subscriptions', 'stats', 'storeId'));
    }
}

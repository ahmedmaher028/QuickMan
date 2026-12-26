<?php

namespace App\Http\Middleware;

use App\Models\Store;
use App\Services\StoreContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ResolveStore
{
    public function handle(Request $request, Closure $next): Response
    {
        $context = app(StoreContext::class);
        $context->forget();

        $store = $this->resolve($request);
        $context->set($store);

        if (! $request->is('api/*')) {
            View::share('currentStore', $store);
            View::share('availableStores', Store::query()->active()->approved()->orderByDesc('is_default')->orderBy('name')->get());
        }

        try {
            return $next($request);
        } finally {
            $context->forget();
        }
    }

    private function resolve(Request $request): Store
    {
        $user = $request->user();
        $requested = $this->requestedStore($request);

        if ($user && $user->isAdmin() && ! $user->isSuperAdmin() && $user->store_id) {
            $assigned = Store::query()->find($user->store_id);

            if ($assigned) {
                return $assigned;
            }
        }

        if ($requested) {
            return $requested;
        }

        if ($user && $user->store_id) {
            $assigned = Store::query()->find($user->store_id);

            if ($assigned) {
                return $assigned;
            }
        }

        return Store::defaultStore();
    }

    private function requestedStore(Request $request): ?Store
    {
        if ($request->is('api/*')) {
            $slug = $request->header('X-Store') ?: $request->query('store');

            return $slug
                ? Store::query()->active()->where('slug', $slug)->first()
                : null;
        }

        $sessionStoreId = $request->hasSession()
            ? $request->session()->get('current_store_id')
            : null;

        if ($sessionStoreId) {
            $store = Store::query()->active()->approved()->find($sessionStoreId);

            if ($store) {
                return $store;
            }
        }

        return Store::query()->active()->approved()->where('domain', $request->getHost())->first();
    }
}

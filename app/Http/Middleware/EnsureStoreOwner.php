<?php

namespace App\Http\Middleware;

use App\Models\Store;
use App\Services\StoreContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoreOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isStoreOwner()) {
            abort(403, __('flash.errors.store_owner_access'));
        }

        $store = $user->ownedStores()
            ->orderByRaw("FIELD(status, 'approved', 'pending', 'suspended', 'rejected')")
            ->orderByDesc('is_default')
            ->first();

        if (! $store && $user->store_id) {
            $store = Store::query()->find($user->store_id);
        }

        if (! $store) {
            abort(403, __('flash.errors.no_store_linked'));
        }

        app(StoreContext::class)->set($store);
        View::share('currentStore', $store);

        return $next($request);
    }
}

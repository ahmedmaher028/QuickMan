<?php

namespace App\Http\Middleware;

use App\Models\Store;
use App\Services\StoreContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class EnsureRider
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isApprovedRider()) {
            abort(403, 'Approved QuickMan rider access is required.');
        }

        if ($user->store_id) {
            $store = Store::query()->find($user->store_id);

            if ($store) {
                app(StoreContext::class)->set($store);
                View::share('currentStore', $store);
            }
        }

        return $next($request);
    }
}

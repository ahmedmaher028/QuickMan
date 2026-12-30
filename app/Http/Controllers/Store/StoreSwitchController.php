<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StoreSwitchController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_id' => ['required', 'integer', Rule::exists('stores', 'id')->where('is_active', true)->where('status', 'approved')],
        ]);

        $store = Store::query()->findOrFail($validated['store_id']);
        $request->session()->put('current_store_id', $store->id);

        return back()->with('success', __('flash.store.switched', ['store' => $store->name]));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::query()->orderBy('placement')->orderBy('sort_order')->get();

        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:280'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'cta_label' => ['required', 'string', 'max:60'],
            'cta_url' => ['required', 'string', 'max:255'],
            'placement' => ['required', 'in:hero,promo'],
            'bg_gradient' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = true;
        $data['bg_gradient'] = $data['bg_gradient'] ?: 'linear-gradient(130deg, #0F172A 0%, #1E293B 60%, #FF6B2B 145%)';

        Banner::query()->create($data);

        return back()->with('success', 'Campaign banner published.');
    }

    public function toggle(Banner $banner): RedirectResponse
    {
        $banner->update(['is_active' => ! $banner->is_active]);

        return back()->with('success', 'Banner visibility updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();

        return back()->with('success', 'Banner deleted.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::query()
            ->orderByRaw("CASE placement WHEN 'hero' THEN 0 WHEN 'promo' THEN 1 WHEN 'shop' THEN 2 WHEN 'offers' THEN 3 ELSE 4 END")
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.banners.index', compact('banners'));
    }

    public function store(BannerRequest $request, MediaUploadService $media): RedirectResponse
    {
        $data = $this->prepareData($request, true);

        if ($request->hasFile('image')) {
            $data['image_path'] = $media->upload($request->file('image'), 'banners');
        }

        $banner = Banner::query()->create($data);

        return redirect()->route('admin.banners.index')
            ->with('success', __('flash.admin.banner_published', ['title' => $banner->displayTitle()]));
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(BannerRequest $request, Banner $banner, MediaUploadService $media): RedirectResponse
    {
        $data = $this->prepareData($request, $banner->is_active);

        if ($request->hasFile('image')) {
            $media->delete($banner->image_path);
            $data['image_path'] = $media->upload($request->file('image'), 'banners');
        } elseif ($request->boolean('remove_image')) {
            $media->delete($banner->image_path);
            $data['image_path'] = null;
        }

        $banner->update($data);

        return redirect()->route('admin.banners.index')
            ->with('success', __('flash.admin.banner_updated', ['title' => $banner->displayTitle()]));
    }

    public function toggle(Banner $banner): RedirectResponse
    {
        $banner->update(['is_active' => ! $banner->is_active]);

        return back()->with('success', $banner->is_active
            ? __('flash.admin.banner_visible', ['title' => $banner->displayTitle()])
            : __('flash.admin.banner_hidden', ['title' => $banner->displayTitle()]));
    }

    public function destroy(Banner $banner, MediaUploadService $media): RedirectResponse
    {
        $title = $banner->displayTitle();
        $media->delete($banner->image_path);
        $banner->delete();

        return back()->with('success', __('flash.admin.banner_deleted', ['title' => $title]));
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(BannerRequest $request, bool $defaultActive): array
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : $defaultActive;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['starts_at'] = $request->filled('starts_at') ? $data['starts_at'] : null;
        $data['ends_at'] = $request->filled('ends_at') ? $data['ends_at'] : null;
        $data['bg_gradient'] = filled($data['bg_gradient'] ?? null)
            ? $data['bg_gradient']
            : 'linear-gradient(135deg, #16382B 0%, #1F5C43 62%, #2F7D5A 100%)';

        return $data;
    }
}

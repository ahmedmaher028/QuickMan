@extends('layouts.admin')
@section('title', __('admin/banners/index.title'))
@section('section', __('admin/banners/index.section'))
@section('heading', __('admin/banners/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/banners/index.page_heading') }}</h2>
            <p>{{ __('admin/banners/index.subtitle') }}</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/banners/index.campaigns_title') }}</h3>
                    <p>{{ __('admin/banners/index.campaigns_sub') }}</p>
                </div>
            </div>

            @forelse($banners as $banner)
                <article class="adm-banner-preview" style="background: {{ $banner->bg_gradient ?: 'linear-gradient(135deg, #16382B 0%, #1F5C43 100%)' }};">
                    <div class="adm-banner-preview-main">
                        @if($banner->image_path)
                            <img src="{{ product_image_url($banner->image_path) }}" alt="" class="adm-banner-thumb">
                        @endif
                        <div>
                            <div class="adm-banner-meta">
                                <span class="badge badge-solid">{{ $banner->placementLabel() }}</span>
                                <span class="badge badge-{{ $banner->scheduleBadgeClass() }}">{{ $banner->scheduleLabel() }}</span>
                                <span class="adm-banner-sort">{{ __('admin/banners/index.sort', ['order' => $banner->sort_order]) }}</span>
                            </div>
                            <h3>{{ $banner->displayTitle() }}</h3>
                            <p>{{ $banner->displaySubtitle() ?: $banner->displayCtaLabel().' → '.$banner->cta_url }}</p>
                            @if($banner->starts_at || $banner->ends_at)
                                <p class="adm-banner-schedule">
                                    {{ $banner->starts_at?->translatedFormat('M j, Y H:i') ?? __('admin/banners/index.now') }} → {{ $banner->ends_at?->translatedFormat('M j, Y H:i') ?? __('admin/banners/index.open') }}
                                </p>
                            @endif
                        </div>
                    </div>
                    <div class="adm-table-actions">
                        <a href="{{ route('admin.banners.edit', $banner) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/banners/index.edit') }}</a>
                        <form method="POST" action="{{ route('admin.banners.toggle', $banner) }}">
                            @csrf
                            <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ $banner->is_active ? __('admin/banners/index.hide') : __('admin/banners/index.show') }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" data-confirm="{{ __('admin/banners/index.delete_confirm', ['title' => $banner->displayTitle()]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">{{ __('admin/banners/index.delete') }}</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="adm-empty">{{ __('admin/banners/index.empty') }}</p>
            @endforelse
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/banners/index.publish_title') }}</h3>
                    <p>{{ __('admin/banners/index.publish_sub') }}</p>
                </div>
            </div>

            @include('admin.banners._form', ['banner' => null])
        </section>
    </div>
@endsection

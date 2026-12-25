@extends('layouts.admin')
@section('title', 'Banners')
@section('section', 'Marketing')
@section('heading', 'Storefront banners')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Banners &amp; campaigns</h2>
            <p>Advertising banners for the homepage hero, promo cards, shop and offers pages.</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Campaign banners</h3>
                    <p>Edit copy and images, toggle visibility or remove campaigns.</p>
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
                                <span class="adm-banner-sort">Sort {{ $banner->sort_order }}</span>
                            </div>
                            <h3>{{ $banner->title }}</h3>
                            <p>{{ $banner->subtitle ?: $banner->cta_label.' → '.$banner->cta_url }}</p>
                            @if($banner->starts_at || $banner->ends_at)
                                <p class="adm-banner-schedule">
                                    {{ $banner->starts_at?->format('M j, Y H:i') ?? 'Now' }} → {{ $banner->ends_at?->format('M j, Y H:i') ?? 'Open' }}
                                </p>
                            @endif
                        </div>
                    </div>
                    <div class="adm-table-actions">
                        <a href="{{ route('admin.banners.edit', $banner) }}" class="adm-btn adm-btn-light adm-btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.banners.toggle', $banner) }}">
                            @csrf
                            <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ $banner->is_active ? 'Hide' : 'Show' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" data-confirm="Delete banner {{ $banner->title }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="adm-empty">No banners yet. Create one to fill the homepage hero or a storefront placement.</p>
            @endforelse
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Publish banner</h3>
                    <p>Add a hero, promo, shop or offers banner.</p>
                </div>
            </div>

            @include('admin.banners._form', ['banner' => null])
        </section>
    </div>
@endsection

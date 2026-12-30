@props(['banner'])

@if($banner)
    <section class="ad-banner" style="background: {{ $banner->bg_gradient ?: 'linear-gradient(125deg, #0F3D33 0%, #0F766E 70%, #149487 100%)' }};">
        @if($banner->image_path)
            <img class="ad-banner-image" src="{{ product_image_url($banner->image_path) }}" alt="" loading="lazy">
        @endif
        <div class="ad-banner-body">
            @if($banner->badge_text)
                <span class="badge badge-solid">{{ $banner->displayBadgeText() }}</span>
            @endif
            <h2>{{ $banner->displayTitle() }}</h2>
            @if($banner->subtitle)
                <p>{{ $banner->displaySubtitle() }}</p>
            @endif
        </div>
        @if($banner->cta_label)
            <a href="{{ url($banner->cta_url ?? '/shop') }}" class="btn btn-light btn-sm">
                {{ $banner->displayCtaLabel() }}
                <x-icon name="arrow-right" :size="15" />
            </a>
        @endif
    </section>
@endif

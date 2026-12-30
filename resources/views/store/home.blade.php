@extends('layouts.store')
@section('title', __('store/home.title'))

@section('content')
    @php
        $categoryIcons = [
            'quick-bakery' => 'croissant',
            'farm-produce' => 'leaf',
            'dairy-eggs' => 'milk',
            'roastery-coffee' => 'coffee',
            'quick-kitchen' => 'chef-hat',
            'meat-poultry' => 'drumstick',
            'pantry-staples' => 'jar',
            'snacks-drinks' => 'cup-soda',
            'home-cleaning' => 'sparkles',
            'quickrx-care' => 'heart-pulse',
        ];
        $heroImages = [
            asset('assets/products/country-sourdough-boule.jpg'),
            asset('assets/products/ismailia-sweet-strawberries.jpg'),
            asset('assets/products/ethiopian-yirgacheffe-beans.jpg'),
        ];
    @endphp

    <section class="hero" style="background: {{ $heroBanner?->bg_gradient ?: 'linear-gradient(135deg, #16382b 0%, #1f5c43 62%, #2f7d5a 100%)' }};">
        @if($heroBanner?->image_path)
            <img class="hero-bg-image" src="{{ product_image_url($heroBanner->image_path) }}" alt="" loading="lazy">
        @endif
        <div class="hero-content">
            @if($heroBanner?->badge_text)
                <span class="hero-eyebrow"><x-icon name="truck" :size="14" /> {{ $heroBanner->displayBadgeText() }}</span>
            @endif
            <h1 class="hero-title">{{ $heroBanner?->displayTitle() ?? __('store/home.hero_title_fallback') }}</h1>
            <p class="hero-text">{{ $heroBanner?->displaySubtitle() ?? __('store/home.hero_subtitle_fallback') }}</p>

            <div class="hero-actions">
                <a href="{{ url($heroBanner?->cta_url ?? '/shop') }}" class="btn btn-primary btn-lg">
                    {{ $heroBanner?->displayCtaLabel() ?? __('store/home.hero_cta_fallback') }}
                    <x-icon name="arrow-right" :size="17" />
                </a>
                <a href="{{ route('deals.index') }}" class="btn btn-outline btn-lg">{{ __('store/home.hero_deals_link') }}</a>
            </div>

            <div class="hero-points">
                <span><x-icon name="check" :size="15" /> {{ __('store/home.hero_point_same_day') }}</span>
                <span><x-icon name="check" :size="15" /> {{ __('store/home.hero_point_morning') }}</span>
                <span><x-icon name="check" :size="15" /> {{ __('store/home.hero_point_free_delivery', ['currency' => __('common.currency_symbol')]) }}</span>
            </div>
        </div>

        <div class="hero-visual" aria-hidden="true">
            <div class="hero-photo hero-photo-main"><img src="{{ $heroImages[0] }}" alt=""></div>
            <div class="hero-photo hero-photo-small"><img src="{{ $heroImages[1] }}" alt=""></div>
            <div class="hero-photo hero-photo-top"><img src="{{ $heroImages[2] }}" alt=""></div>
            <div class="hero-float-card">
                <x-icon name="clock" :size="22" />
                <div>
                    <strong>{{ __('store/home.hero_avg_time') }}</strong>
                    <span>{{ __('store/home.hero_hubs_from', ['count' => $zones->count()]) }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="location-hero section" aria-label="{{ __('store/home.location_aria') }}">
        <div class="location-hero-copy">
            <span class="eyebrow">{{ __('store/home.coverage_eyebrow') }}</span>
            <h2>{{ __('store/home.location_title') }}</h2>
            <p>{{ __('store/home.location_text') }}</p>
            <div class="governorate-pills" aria-label="{{ __('store/home.governorates_aria') }}">
                @php
                    $fallbackGovernorates = [
                        __('store/home.governorate_cairo'),
                        __('store/home.governorate_alexandria'),
                        __('store/home.governorate_giza'),
                        __('store/home.governorate_menofia'),
                    ];
                    $servedGovernorates = collect($locationData ?? [])->pluck('name')->filter()->values()->all();
                    if (empty($servedGovernorates)) {
                        $servedGovernorates = $fallbackGovernorates;
                    }
                @endphp
                @foreach($servedGovernorates as $governorateName)
                    <span class="governorate-pill">
                        <x-icon name="map-pin" :size="13" /> {{ $governorateName }}
                    </span>
                @endforeach
            </div>
        </div>
        <div class="location-hero-form">
            @include('store.partials.location-picker', ['prefix' => 'home', 'showHeading' => true])
        </div>
    </section>

    <section class="trust-strip" aria-label="{{ __('store/home.trust_aria') }}">
        <div class="trust-item">
            <span class="trust-icon"><x-icon name="truck" :size="19" /></span>
            <div><strong>{{ __('store/home.trust_fast_title') }}</strong><span>{{ __('store/home.trust_fast_text') }}</span></div>
        </div>
        <div class="trust-item">
            <span class="trust-icon"><x-icon name="leaf" :size="19" /></span>
            <div><strong>{{ __('store/home.trust_fresh_title') }}</strong><span>{{ __('store/home.trust_fresh_text') }}</span></div>
        </div>
        <div class="trust-item">
            <span class="trust-icon"><x-icon name="credit-card" :size="19" /></span>
            <div><strong>{{ __('store/home.trust_payment_title') }}</strong><span>{{ __('store/home.trust_payment_text') }}</span></div>
        </div>
        <div class="trust-item">
            <span class="trust-icon"><x-icon name="shield" :size="19" /></span>
            <div><strong>{{ __('store/home.trust_support_title') }}</strong><span>{{ __('store/home.trust_support_text') }}</span></div>
        </div>
    </section>

    <section class="subscription-cta">
        <div>
            <span class="eyebrow" style="color: #f5c577;">{{ __('store/home.subscription_eyebrow') }}</span>
            <h2>{{ __('store/home.subscription_title') }}</h2>
            <p>{{ __('store/home.subscription_text') }}</p>
        </div>
        <div class="subscription-cta-actions">
            <a href="{{ route('subscriptions.index') }}" class="btn btn-primary btn-lg">
                <x-icon name="crown" :size="17" /> {{ __('store/home.explore_plans') }}
            </a>
            <a href="{{ route('join.store') }}" class="btn btn-outline btn-lg">
                <x-icon name="store" :size="17" /> {{ __('store/home.sell_on_quickman') }}
            </a>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <span class="eyebrow">{{ __('store/home.delivery_options_eyebrow') }}</span>
                <h2>{{ __('store/home.delivery_options_title') }}</h2>
                <p>{{ __('store/home.delivery_options_text') }}</p>
            </div>
        </div>

        <div class="delivery-grid">
            <div class="delivery-option">
                <div class="delivery-option-left">
                    <span class="delivery-option-icon green"><x-icon name="truck" :size="21" /></span>
                    <div>
                        <h3>{{ __('store/home.quicknow_title') }}</h3>
                        <p>{{ __('store/home.quicknow_text') }}</p>
                    </div>
                </div>
                <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">{{ __('store/home.shop_now') }}</a>
            </div>

            <div class="delivery-option">
                <div class="delivery-option-left">
                    <span class="delivery-option-icon orange"><x-icon name="clock" :size="21" /></span>
                    <div>
                        <h3>{{ __('store/home.quickdawn_title') }}</h3>
                        <p>{{ __('store/home.quickdawn_text') }}</p>
                    </div>
                </div>
                <a href="{{ route('offers.index') }}" class="btn btn-outline btn-sm">{{ __('store/home.see_offers') }}</a>
            </div>
        </div>
    </section>

    @if($featuredCategories->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">{{ __('store/home.departments_eyebrow') }}</span>
                    <h2>{{ __('store/home.shop_by_category') }}</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="link-arrow">{{ __('store/home.all_groceries') }} <x-icon name="arrow-right" :size="15" /></a>
            </div>

            <div class="category-grid">
                @foreach($featuredCategories as $category)
                    <a href="{{ route('categories.show', $category) }}" class="category-tile">
                        <span class="cat-icon" style="--cat-color: {{ $category->color_hex ?: '#1f6f50' }};">
                            <x-icon :name="$categoryIcons[$category->slug] ?? 'bag'" :size="23" />
                        </span>
                        <h3>{{ $category->displayName() }}</h3>
                        <span>{{ $category->products_count === 1 ? __('store/home.item_one', ['count' => $category->products_count]) : __('store/home.item_many', ['count' => $category->products_count]) }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if($flashDeals->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">{{ __('store/home.weekly_deals_eyebrow') }}</span>
                    <h2>{{ __('store/home.weekly_deals_title') }}</h2>
                    <p>{{ __('store/home.weekly_deals_text') }}</p>
                </div>
                <a href="{{ route('deals.index') }}" class="link-arrow">{{ __('store/home.all_deals') }} <x-icon name="arrow-right" :size="15" /></a>
            </div>

            <div class="product-grid">
                @foreach($flashDeals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    @if($promoBanners->isNotEmpty())
        <section class="section">
            <div class="promo-grid">
                @foreach($promoBanners as $banner)
                    <article class="promo-card" style="background: {{ $banner->bg_gradient ?: 'linear-gradient(125deg, #7C2D12 0%, #C2410C 62%, #EA7A3C 100%)' }};">
                        @if($banner->image_path)
                            <img class="promo-card-image" src="{{ product_image_url($banner->image_path) }}" alt="" loading="lazy">
                        @endif
                        <div>
                            @if($banner->badge_text)
                                <span class="badge badge-solid">{{ $banner->displayBadgeText() }}</span>
                            @endif
                            <h3 style="margin-top: 10px;">{{ $banner->displayTitle() }}</h3>
                            <p>{{ $banner->displaySubtitle() }}</p>
                        </div>
                        @if($banner->cta_label)
                            <div>
                                <a href="{{ url($banner->cta_url ?? '/shop') }}" class="btn btn-light btn-sm">
                                    {{ $banner->displayCtaLabel() }}
                                    <x-icon name="arrow-right" :size="15" />
                                </a>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if($featuredProducts->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">{{ __('store/home.popular_eyebrow') }}</span>
                    <h2>{{ __('store/home.popular_title') }}</h2>
                    <p>{{ __('store/home.popular_text') }}</p>
                </div>
                <a href="{{ route('shop.index', ['sort' => 'rating']) }}" class="link-arrow">{{ __('store/home.top_rated') }} <x-icon name="arrow-right" :size="15" /></a>
            </div>

            <div class="product-grid">
                @foreach($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    @if($bundles->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">{{ __('store/home.grouped_offers_eyebrow') }}</span>
                    <h2>{{ __('store/home.bundled_title') }}</h2>
                    <p>{{ __('store/home.bundled_text') }}</p>
                </div>
                <a href="{{ route('offers.index') }}" class="link-arrow">{{ __('store/home.all_offers') }} <x-icon name="arrow-right" :size="15" /></a>
            </div>

            <div class="bundle-grid">
                @foreach($bundles as $bundle)
                    <x-bundle-card :bundle="$bundle" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="section">
        <div class="section-head">
            <div>
                <span class="eyebrow">{{ __('store/home.coverage_section_eyebrow') }}</span>
                <h2>{{ __('store/home.delivery_areas_title') }}</h2>
                <p>{{ __('store/home.delivery_areas_text') }}</p>
            </div>
        </div>

        <div class="zone-grid">
            @foreach($zones as $zone)
                <div class="zone-card">
                    <div class="zone-card-top">
                        <h3>{{ $zone->displayName() }}</h3>
                        <span class="badge badge-teal">{{ __('store/home.eta_minutes', ['count' => $zone->eta_minutes]) }}</span>
                    </div>
                    <p>{{ $zone->displayCity() }} · {{ $zone->displayHubName() }}</p>
                    <span class="zone-note">{{ __('store/home.zone_free_delivery_note', ['threshold' => format_egp($zone->free_delivery_threshold, false), 'fee' => format_egp($zone->delivery_fee, false)]) }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="section partner-cta-grid">
        <article class="partner-cta-card">
            <span class="partner-cta-icon"><x-icon name="store" :size="22" /></span>
            <span class="eyebrow">{{ __('store/home.partner_stores_eyebrow') }}</span>
            <h2>{{ __('store/home.partner_stores_title') }}</h2>
            <p>{{ __('store/home.partner_stores_text') }}</p>
            <a href="{{ route('join.store') }}" class="btn btn-primary">
                {{ __('store/home.join_as_store') }} <x-icon name="arrow-right" :size="16" />
            </a>
        </article>
        <article class="partner-cta-card partner-cta-rider">
            <span class="partner-cta-icon"><x-icon name="bike" :size="22" /></span>
            <span class="eyebrow">{{ __('store/home.partner_riders_eyebrow') }}</span>
            <h2>{{ __('store/home.partner_riders_title') }}</h2>
            <p>{{ __('store/home.partner_riders_text') }}</p>
            <a href="{{ route('join.rider') }}" class="btn btn-dark">
                {{ __('store/home.join_as_rider') }} <x-icon name="arrow-right" :size="16" />
            </a>
        </article>
    </section>
@endsection

@extends('layouts.store')
@section('title', 'QuickMan — Fresh Groceries & Bakery Delivered')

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
                <span class="hero-eyebrow"><x-icon name="truck" :size="14" /> {{ $heroBanner->badge_text }}</span>
            @endif
            <h1 class="hero-title">{{ $heroBanner?->title ?? 'Fresh groceries and bakery, delivered in about 25 minutes.' }}</h1>
            <p class="hero-text">{{ $heroBanner?->subtitle ?? 'Shop local produce, small-batch coffee, and everyday essentials from the hub nearest you.' }}</p>

            <div class="hero-actions">
                <a href="{{ url($heroBanner?->cta_url ?? '/shop') }}" class="btn btn-primary btn-lg">
                    {{ $heroBanner?->cta_label ?? 'Start shopping' }}
                    <x-icon name="arrow-right" :size="17" />
                </a>
                <a href="{{ route('deals.index') }}" class="btn btn-outline btn-lg">This week's deals</a>
            </div>

            <div class="hero-points">
                <span><x-icon name="check" :size="15" /> Same-day delivery</span>
                <span><x-icon name="check" :size="15" /> Morning slots from 5 AM</span>
                <span><x-icon name="check" :size="15" /> Free delivery over EGP 450</span>
            </div>
        </div>

        <div class="hero-visual" aria-hidden="true">
            <div class="hero-photo hero-photo-main"><img src="{{ $heroImages[0] }}" alt=""></div>
            <div class="hero-photo hero-photo-small"><img src="{{ $heroImages[1] }}" alt=""></div>
            <div class="hero-photo hero-photo-top"><img src="{{ $heroImages[2] }}" alt=""></div>
            <div class="hero-float-card">
                <x-icon name="clock" :size="22" />
                <div>
                    <strong>25–35 min average</strong>
                    <span>From {{ $zones->count() }} neighborhood hubs</span>
                </div>
            </div>
        </div>
    </section>

    <section class="location-hero section" aria-label="Choose your delivery location">
        <div class="location-hero-copy">
            <span class="eyebrow">Delivery coverage</span>
            <h2>Where should we deliver?</h2>
            <p>Pick your governorate, then choose your city and neighborhood hub to unlock the right products, fees and delivery windows.</p>
            <div class="governorate-pills" aria-label="Egyptian governorates we serve">
                @php
                    $fallbackGovernorates = ['Cairo', 'Alexandria', 'Giza', 'Menofia'];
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

    <section class="trust-strip" aria-label="Why shop with QuickMan">
        <div class="trust-item">
            <span class="trust-icon"><x-icon name="truck" :size="19" /></span>
            <div><strong>Fast local delivery</strong><span>Dispatched from your nearest hub</span></div>
        </div>
        <div class="trust-item">
            <span class="trust-icon"><x-icon name="leaf" :size="19" /></span>
            <div><strong>Fresh every morning</strong><span>Bakery and produce restocked daily</span></div>
        </div>
        <div class="trust-item">
            <span class="trust-icon"><x-icon name="credit-card" :size="19" /></span>
            <div><strong>Flexible payment</strong><span>Cash, card or QuickWallet</span></div>
        </div>
        <div class="trust-item">
            <span class="trust-icon"><x-icon name="shield" :size="19" /></span>
            <div><strong>Easy issue resolution</strong><span>Support tickets answered in-app</span></div>
        </div>
    </section>

    <section class="subscription-cta">
        <div>
            <span class="eyebrow" style="color: #f5c577;">QuickMan Subscriptions</span>
            <h2>Free delivery and member pricing, every month.</h2>
            <p>Choose a monthly or yearly plan for automatic free delivery, exclusive discounts and priority morning slots.</p>
        </div>
        <div class="subscription-cta-actions">
            <a href="{{ route('subscriptions.index') }}" class="btn btn-primary btn-lg">
                <x-icon name="crown" :size="17" /> Explore plans
            </a>
            <a href="{{ route('join.store') }}" class="btn btn-outline btn-lg">
                <x-icon name="store" :size="17" /> Sell on QuickMan
            </a>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <span class="eyebrow">Delivery options</span>
                <h2>Shop your way</h2>
                <p>Order for right now or book a morning window for fresh bread and coffee.</p>
            </div>
        </div>

        <div class="delivery-grid">
            <div class="delivery-option">
                <div class="delivery-option-left">
                    <span class="delivery-option-icon green"><x-icon name="truck" :size="21" /></span>
                    <div>
                        <h3>QuickNow</h3>
                        <p>Same-day delivery in about 20–35 minutes from the hub covering your address.</p>
                    </div>
                </div>
                <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">Shop now</a>
            </div>

            <div class="delivery-option">
                <div class="delivery-option-left">
                    <span class="delivery-option-icon orange"><x-icon name="clock" :size="21" /></span>
                    <div>
                        <h3>QuickDawn</h3>
                        <p>Reserve a scheduled morning slot between 5 AM and 1 PM. Perfect for breakfast boxes.</p>
                    </div>
                </div>
                <a href="{{ route('offers.index') }}" class="btn btn-outline btn-sm">See offers</a>
            </div>
        </div>
    </section>

    @if($featuredCategories->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Departments</span>
                    <h2>Shop by category</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="link-arrow">All groceries <x-icon name="arrow-right" :size="15" /></a>
            </div>

            <div class="category-grid">
                @foreach($featuredCategories as $category)
                    <a href="{{ route('categories.show', $category) }}" class="category-tile">
                        <span class="cat-icon" style="background: {{ $category->color_hex ? $category->color_hex.'1a' : '#eaf4ee' }}; color: {{ $category->color_hex ?: '#1f6f50' }};">
                            <x-icon :name="$categoryIcons[$category->slug] ?? 'bag'" :size="23" />
                        </span>
                        <h3>{{ $category->name }}</h3>
                        <span>{{ $category->products_count }} {{ Str::plural('item', $category->products_count) }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if($flashDeals->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Weekly deals</span>
                    <h2>Fresh markdowns before they sell out</h2>
                    <p>Limited batches from our bakery, roastery and partner growers.</p>
                </div>
                <a href="{{ route('deals.index') }}" class="link-arrow">All deals <x-icon name="arrow-right" :size="15" /></a>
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
                                <span class="badge badge-solid">{{ $banner->badge_text }}</span>
                            @endif
                            <h3 style="margin-top: 10px;">{{ $banner->title }}</h3>
                            <p>{{ $banner->subtitle }}</p>
                        </div>
                        @if($banner->cta_label)
                            <div>
                                <a href="{{ url($banner->cta_url ?? '/shop') }}" class="btn btn-light btn-sm">
                                    {{ $banner->cta_label }}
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
                    <span class="eyebrow">Popular right now</span>
                    <h2>Neighborhood favorites</h2>
                    <p>Most-reordered picks across our delivery areas.</p>
                </div>
                <a href="{{ route('shop.index', ['sort' => 'rating']) }}" class="link-arrow">Top rated <x-icon name="arrow-right" :size="15" /></a>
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
                    <span class="eyebrow">Grouped offers</span>
                    <h2>Bundle your week and save</h2>
                    <p>Curated boxes for breakfast, meal prep and family dinners, ready in one tap.</p>
                </div>
                <a href="{{ route('offers.index') }}" class="link-arrow">All offers <x-icon name="arrow-right" :size="15" /></a>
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
                <span class="eyebrow">Coverage</span>
                <h2>Delivery areas</h2>
                <p>Each neighborhood is served by its own hub with chilled storage and local riders.</p>
            </div>
        </div>

        <div class="zone-grid">
            @foreach($zones as $zone)
                <div class="zone-card">
                    <div class="zone-card-top">
                        <h3>{{ $zone->name }}</h3>
                        <span class="badge badge-teal">{{ $zone->eta_minutes }} min</span>
                    </div>
                    <p>{{ $zone->city }} · {{ $zone->hub_name }}</p>
                    <span class="zone-note">Free delivery over {{ format_egp($zone->free_delivery_threshold, false) }} · Delivery {{ format_egp($zone->delivery_fee, false) }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="section partner-cta-grid">
        <article class="partner-cta-card">
            <span class="partner-cta-icon"><x-icon name="store" :size="22" /></span>
            <span class="eyebrow">For stores &amp; restaurants</span>
            <h2>Grow your business on QuickMan</h2>
            <p>Reach neighborhoods across Egypt, manage your catalog and orders from a dedicated partner dashboard, and get paid faster.</p>
            <a href="{{ route('join.store') }}" class="btn btn-primary">
                Join as a store <x-icon name="arrow-right" :size="16" />
            </a>
        </article>
        <article class="partner-cta-card partner-cta-rider">
            <span class="partner-cta-icon"><x-icon name="bike" :size="22" /></span>
            <span class="eyebrow">For riders</span>
            <h2>Ride with QuickMan</h2>
            <p>Choose your zones, claim deliveries near you and track your daily earnings from a simple rider dashboard.</p>
            <a href="{{ route('join.rider') }}" class="btn btn-dark">
                Join as a rider <x-icon name="arrow-right" :size="16" />
            </a>
        </article>
    </section>
@endsection

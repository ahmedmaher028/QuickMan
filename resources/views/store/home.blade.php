@extends('layouts.store')
@section('title', 'QuickMan — Fresh Neighborhood Market & 25-Min Delivery')

@section('content')
    @php
        $catEmoji = [
            'quick-bakery' => '🥐', 'farm-produce' => '🥑', 'dairy-eggs' => '🥛',
            'roastery-coffee' => '☕', 'quick-kitchen' => '🥗', 'meat-poultry' => '🥩',
            'pantry-staples' => '🫒', 'snacks-drinks' => '🧃', 'home-cleaning' => '🫧',
            'quickrx-care' => '💊',
        ];
    @endphp

    {{-- Hero Banner --}}
    <section class="qm-hero" style="background: {{ $heroBanner->bg_gradient ?? 'linear-gradient(130deg, #0F172A 0%, #1E293B 58%, #FF6B2B 145%)' }};">
        <div style="position:relative;z-index:1;">
            <span class="qm-hero-badge">⚡ {{ $heroBanner->badge_text ?? 'QUICKNOW · 25 MIN AVG' }}</span>
            <h1>{{ $heroBanner->title ?? 'Warm bakery & farm groceries at your door in 25 minutes.' }}</h1>
            <p>{{ $heroBanner->subtitle ?? 'Order instantly with QuickNow or reserve your exact morning window with QuickDawn starting at 5:00 AM.' }}</p>
            <div class="qm-hero-actions">
                <a href="{{ url($heroBanner->cta_url ?? '/shop') }}" class="btn btn-primary btn-lg">{{ $heroBanner->cta_label ?? 'Explore Fresh Market' }}</a>
                <a href="{{ route('deals.index') }}" class="btn btn-outline btn-lg" style="background:rgba(255,255,255,0.12);color:#fff;border-color:rgba(255,255,255,0.28);">View QuickDrops</a>
            </div>
        </div>

        <div class="qm-hero-stats">
            <div class="qm-hero-card">
                <div class="num">25m</div>
                <div class="lbl">Avg. QuickNow ETA</div>
            </div>
            <div class="qm-hero-card">
                <div class="num">5 AM</div>
                <div class="lbl">First QuickDawn Slot</div>
            </div>
            <div class="qm-hero-card">
                <div class="num">4%</div>
                <div class="lbl">QuickPass Cashback</div>
            </div>
            <div class="qm-hero-card">
                <div class="num">{{ $zones->count() }}</div>
                <div class="lbl">Active QuickHubs</div>
            </div>
        </div>
    </section>

    {{-- Dual Delivery Modes --}}
    <section class="grid-2" style="margin-bottom:36px;">
        <div class="qm-card" style="display:flex;align-items:center;justify-content:space-between;gap:16px;border-left:5px solid var(--qm-teal);">
            <div>
                <span class="badge badge-teal">⚡ QuickNow</span>
                <h3 style="margin:8px 0 4px;font-size:19px;">Instant Doorstep Drop</h3>
                <p style="margin:0;color:var(--qm-muted);font-size:14px;">Dispatched live from your nearest chilled QuickHub dark store in 20–30 minutes, 24/7.</p>
            </div>
            <a href="{{ route('shop.index') }}" class="btn btn-teal btn-sm">Shop Now</a>
        </div>
        <div class="qm-card" style="display:flex;align-items:center;justify-content:space-between;gap:16px;border-left:5px solid var(--qm-accent);">
            <div>
                <span class="badge badge-orange">🌅 QuickDawn</span>
                <h3 style="margin:8px 0 4px;font-size:19px;">Scheduled Morning Delivery</h3>
                <p style="margin:0;color:var(--qm-muted);font-size:14px;">Reserve a 5 AM–1 PM window so warm sourdough &amp; espresso greet you at sunrise.</p>
            </div>
            <a href="{{ route('bundles.index') }}" class="btn btn-primary btn-sm">Morning Boxes</a>
        </div>
    </section>

    {{-- Categories --}}
    <section class="qm-section">
        <div class="qm-section-head">
            <div>
                <h2>Shop by Department</h2>
                <p>Curated aisles built for daily living, fresh cooking, and late-night cravings.</p>
            </div>
            <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">All Categories →</a>
        </div>

        <div class="grid-cats">
            @foreach($featuredCategories as $category)
                <a href="{{ route('categories.show', $category) }}" class="cat-card">
                    <div class="cat-icon-box" style="background:{{ $category->color_hex }}1A;">
                        <span>{{ $catEmoji[$category->slug] ?? '🛍️' }}</span>
                    </div>
                    <h3>{{ $category->name }}</h3>
                    <span>{{ $category->products_count }} items</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Flash Deals / QuickDrops --}}
    @if($flashDeals->isNotEmpty())
        <section class="qm-section">
            <div class="qm-section-head">
                <div>
                    <h2>🔥 QuickDrops Flash Deals</h2>
                    <p>Limited-batch markdowns pulled fresh from QuickMan Oven &amp; partner growers.</p>
                </div>
                <a href="{{ route('deals.index') }}" class="btn btn-primary btn-sm">See All Deals →</a>
            </div>
            <div class="grid-products">
                @foreach($flashDeals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Promo Banners --}}
    @if($promoBanners->isNotEmpty())
        <section class="grid-2 qm-section">
            @foreach($promoBanners as $banner)
                <div class="promo-card" style="background: {{ $banner->bg_gradient }};">
                    <div>
                        @if($banner->badge_text)
                            <span class="badge" style="background:rgba(255,255,255,0.18);color:#fff;margin-bottom:10px;">{{ $banner->badge_text }}</span>
                        @endif
                        <h3>{{ $banner->title }}</h3>
                        <p>{{ $banner->subtitle }}</p>
                    </div>
                    <div>
                        <a href="{{ url($banner->cta_url) }}" class="btn btn-outline btn-sm" style="background:#fff;border:none;">{{ $banner->cta_label }} →</a>
                    </div>
                </div>
            @endforeach
        </section>
    @endif

    {{-- Featured Essentials --}}
    <section class="qm-section">
        <div class="qm-section-head">
            <div>
                <h2>Neighborhood Favorites</h2>
                <p>Most-reordered picks across Cairo, Giza, Alexandria, and Mansoura.</p>
            </div>
            <a href="{{ route('shop.index', ['sort' => 'rating']) }}" class="btn btn-outline btn-sm">Top Rated →</a>
        </div>
        <div class="grid-products">
            @foreach($featuredProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- Chef-Curated Bundles --}}
    @if($bundles->isNotEmpty())
        <section class="qm-section">
            <div class="qm-section-head">
                <div>
                    <h2>Chef-Curated Bundles</h2>
                    <p>One-tap boxes designed to save time and up to 18% versus buying separately.</p>
                </div>
                <a href="{{ route('bundles.index') }}" class="btn btn-outline btn-sm">All Bundles →</a>
            </div>
            <div class="grid-bundles">
                @foreach($bundles as $bundle)
                    <div class="bundle-card">
                        <div class="bundle-head" style="background: {{ $bundle->accent_color }};">
                            <span class="badge" style="background:rgba(255,255,255,0.2);color:#fff;margin-bottom:8px;">
                                Serves {{ $bundle->servings }}
                                @if($bundle->discount_percentage) · Save {{ $bundle->discount_percentage }}% @endif
                            </span>
                            <h3 style="font-size:20px;">{{ $bundle->name }}</h3>
                            <p style="margin:6px 0 0;font-size:13px;opacity:0.9;">{{ $bundle->tagline }}</p>
                        </div>
                        <div class="bundle-body">
                            <ul class="bundle-items">
                                @foreach($bundle->products->take(4) as $item)
                                    <li>✓ {{ $item->pivot->quantity }}× {{ $item->name }}</li>
                                @endforeach
                            </ul>
                            <div style="margin-top:auto;display:flex;align-items:center;justify-content:space-between;padding-top:10px;">
                                <div>
                                    <strong style="font-size:20px;">{{ format_egp($bundle->price, false) }}</strong>
                                    @if($bundle->compare_at_price)
                                        <span style="font-size:12.5px;color:var(--qm-muted);text-decoration:line-through;display:block;">{{ format_egp($bundle->compare_at_price, false) }}</span>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('cart.add-bundle', $bundle) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-dark btn-sm">Add Box</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Coverage Hubs --}}
    <section class="qm-section qm-card">
        <div class="qm-section-head" style="margin-bottom:14px;">
            <div>
                <h2>Active QuickHub Dark Stores</h2>
                <p>Chilled micro-fulfillment hubs powering rapid neighborhood delivery.</p>
            </div>
        </div>
        <div class="grid-products" style="grid-template-columns:repeat(auto-fill, minmax(220px, 1fr));">
            @foreach($zones as $zone)
                <div style="padding:14px;border:1px solid var(--qm-border);border-radius:14px;background:var(--qm-cream);">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <strong>{{ $zone->name }}</strong>
                        <span class="badge badge-teal">{{ $zone->eta_minutes }}m</span>
                    </div>
                    <div style="font-size:12.5px;color:var(--qm-muted);margin-top:4px;">{{ $zone->city }} · {{ $zone->hub_name }}</div>
                    <div style="font-size:12px;margin-top:6px;color:var(--qm-ink-soft);">Free delivery over {{ format_egp($zone->free_delivery_threshold, false) }}</div>
                </div>
            @endforeach
        </div>
    </section>
@endsection

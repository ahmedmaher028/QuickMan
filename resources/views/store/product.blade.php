@extends('layouts.store')
@section('title', $product->name.' — QuickMan')

@section('content')
    @php
        $imageUrl = product_image_url($product->image_path);
        $isWishlisted = auth()->check() && auth()->user()->wishlistProducts()->whereKey($product->id)->exists();
    @endphp

    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <a href="{{ route('shop.index') }}">Shop</a>
        @if($product->category)
            <span class="sep">/</span>
            <a href="{{ route('categories.show', $product->category) }}">{{ $product->category->name }}</a>
        @endif
        <span class="sep">/</span>
        <strong>{{ $product->name }}</strong>
    </nav>

    <div class="product-layout">
        <div class="product-gallery">
            @if($imageUrl)
                <img src="{{ $imageUrl }}" alt="{{ $product->name }}">
            @else
                <span class="fallback"><x-icon name="bag" :size="58" /></span>
            @endif

            @if($product->badge)
                <span class="badge badge-{{ $product->badge->color() }} product-badge">{{ $product->badge->label() }}</span>
            @endif

            @if($product->discount_percentage)
                <span class="product-discount">-{{ $product->discount_percentage }}%</span>
            @endif
        </div>

        <div class="panel product-info">
            <div class="product-brand">
                <span>{{ $product->brand?->name ?? 'QuickMan Select' }}</span>
                @if($product->origin)
                    <span>· {{ $product->origin }}</span>
                @endif
            </div>

            <h1>{{ $product->name }}</h1>

            <div class="rating-inline">
                <span class="stars">{{ str_repeat('★', (int) round((float) $product->rating_avg)) }}{{ str_repeat('☆', max(0, 5 - (int) round((float) $product->rating_avg))) }}</span>
                <span>{{ number_format((float) $product->rating_avg, 1) }} · {{ $product->reviews_count }} {{ Str::plural('review', $product->reviews_count) }}</span>
                @if($product->isInStock())
                    <span class="badge {{ $product->isLowStock() ? 'badge-amber' : 'badge-teal' }}" style="margin-left: auto;">
                        {{ $product->isLowStock() ? "Only {$product->stock_quantity} left" : 'In stock' }}
                    </span>
                @else
                    <span class="badge badge-rose" style="margin-left: auto;">Out of stock</span>
                @endif
            </div>

            <div class="price-row">
                <span class="price-lg">{{ format_egp($product->price) }}</span>
                @if($product->isOnSale())
                    <span class="price-compare">{{ format_egp($product->compare_at_price) }}</span>
                    <span class="badge badge-orange">Save {{ $product->discount_percentage }}%</span>
                @endif
                <span class="product-unit" style="margin-left: auto;">{{ $product->unit_label }}</span>
            </div>

            @if($product->short_description)
                <p class="product-description">{{ $product->short_description }}</p>
            @endif

            @if($product->isInStock())
                <form method="POST" action="{{ route('cart.add', $product) }}" class="qty-form">
                    @csrf
                    <div class="qty-control" data-qty>
                        <button type="button" class="qty-btn" data-qty-step="-1" aria-label="Decrease quantity"><x-icon name="minus" :size="16" /></button>
                        <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="{{ min($product->stock_quantity, 25) }}" class="qty-input" aria-label="Quantity">
                        <button type="button" class="qty-btn" data-qty-step="1" aria-label="Increase quantity"><x-icon name="plus" :size="16" /></button>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <x-icon name="bag" :size="18" /> Add to basket
                    </button>
                </form>
            @else
                <div class="alert alert-warning" style="margin-bottom: 14px;">This item is currently out of stock. Check back soon or browse a similar pick.</div>
            @endif

            @auth
                <form method="POST" action="{{ route('account.wishlist.toggle', $product) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">
                        <x-icon name="heart" :size="15" /> {{ $isWishlisted ? 'Remove from saved items' : 'Save for later' }}
                    </button>
                </form>
            @endauth

            @if($product->description)
                <p class="product-description" style="margin-top: 18px;">{{ $product->description }}</p>
            @endif

            <div class="product-meta-list">
                <div class="meta-item">SKU<strong>{{ $product->sku }}</strong></div>
                <div class="meta-item">Category<strong>{{ $product->category?->name ?? 'Uncategorized' }}</strong></div>
                @if($product->weight_grams)
                    <div class="meta-item">Weight<strong>{{ $product->weight_grams }} g</strong></div>
                @endif
                @if($product->origin)
                    <div class="meta-item">Origin<strong>{{ $product->origin }}</strong></div>
                @endif
            </div>

            @if($product->nutrition_info)
                <div class="product-extra">
                    <h4>Nutrition & storage</h4>
                    <div class="nutrition-grid">
                        @foreach($product->nutrition_info as $key => $value)
                            <div class="nutrition-item">
                                <span>{{ Str::headline($key) }}</span>
                                <strong>{{ $value }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($product->storage_instructions)
                <div class="product-extra">
                    <h4>Storage advice</h4>
                    <p class="product-description" style="margin-bottom: 0;">{{ $product->storage_instructions }}</p>
                </div>
            @endif
        </div>
    </div>

    @if($paired->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Add to your basket</span>
                    <h2>Pairs well with this</h2>
                </div>
            </div>
            <div class="product-grid">
                @foreach($paired as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="section">
        <div class="section-head">
            <div>
                <span class="eyebrow">Reviews</span>
                <h2>Customer reviews ({{ $product->approvedReviews->count() }})</h2>
            </div>
        </div>

        <div class="reviews-layout">
            <div class="panel card" style="padding-top: 8px; padding-bottom: 8px;">
                @forelse($product->approvedReviews as $review)
                    <article class="review-item">
                        <div class="review-head">
                            <strong>{{ $review->user?->name ?? 'QuickMan shopper' }}</strong>
                            <span class="stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                        </div>
                        @if($review->title)
                            <div class="review-title">{{ $review->title }}</div>
                        @endif
                        <p class="review-body">{{ $review->body }}</p>
                        <div class="review-meta">
                            {{ $review->created_at?->diffForHumans() }}
                            @if($review->is_verified_purchase)
                                · <span class="verified">Verified purchase</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <p style="color: var(--qm-muted); padding: 12px 0;">No reviews yet. Be the first to share your experience.</p>
                @endforelse
            </div>

            <div class="panel card">
                <h2 class="card-title">Write a review</h2>
                @auth
                    <form method="POST" action="{{ route('products.reviews.store', $product) }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="review-rating">Rating</label>
                            <select id="review-rating" name="rating" class="form-control" required>
                                <option value="5" @selected(old('rating') == 5)>5 — Excellent</option>
                                <option value="4" @selected(old('rating') == 4)>4 — Good</option>
                                <option value="3" @selected(old('rating') == 3)>3 — Average</option>
                                <option value="2" @selected(old('rating') == 2)>2 — Disappointing</option>
                                <option value="1" @selected(old('rating') == 1)>1 — Poor</option>
                            </select>
                            @error('rating')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="review-title">Headline</label>
                            <input id="review-title" type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="Fresh and well packed">
                            @error('title')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="review-body">Your review</label>
                            <textarea id="review-body" name="body" rows="3" class="form-control" required placeholder="Share freshness, packaging, and taste notes...">{{ old('body') }}</textarea>
                            @error('body')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Post review</button>
                    </form>
                @else
                    <p style="color: var(--qm-muted); font-size: 14px;">
                        <a href="{{ route('login') }}" style="color: var(--qm-green-dark); font-weight: 700;">Sign in</a> to leave a review.
                    </p>
                @endauth
            </div>
        </div>
    </section>

    @if($related->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">More to explore</span>
                    <h2>More from {{ $product->category?->name ?? 'the market' }}</h2>
                </div>
            </div>
            <div class="product-grid">
                @foreach($related as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
@endsection

@extends('layouts.store')
@section('title', $product->displayName().' — QuickMan')

@section('content')
    @php
        $imageUrl = product_image_url($product->image_path);
        $isWishlisted = auth()->check() && auth()->user()->wishlistProducts()->whereKey($product->id)->exists();
    @endphp

    <nav class="breadcrumbs" aria-label="{{ __('store/product.breadcrumb_aria') }}">
        <a href="{{ route('home') }}">{{ __('store/product.home') }}</a>
        <span class="sep">/</span>
        <a href="{{ route('shop.index') }}">{{ __('store/product.shop') }}</a>
        @if($product->category)
            <span class="sep">/</span>
            <a href="{{ route('categories.show', $product->category) }}">{{ $product->category->displayName() }}</a>
        @endif
        <span class="sep">/</span>
        <strong>{{ $product->displayName() }}</strong>
    </nav>

    <div class="product-layout">
        <div class="product-gallery">
            @if($imageUrl)
                <img src="{{ $imageUrl }}" alt="{{ $product->displayName() }}">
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
                <span>{{ $product->brand?->name ?? __('store/product.brand_fallback') }}</span>
                @if($product->origin)
                    <span>· {{ $product->displayOrigin() }}</span>
                @endif
            </div>

            <h1>{{ $product->displayName() }}</h1>

            <div class="rating-inline">
                <span class="stars">{{ str_repeat('★', (int) round((float) $product->rating_avg)) }}{{ str_repeat('☆', max(0, 5 - (int) round((float) $product->rating_avg))) }}</span>
                <span>{{ number_format((float) $product->rating_avg, 1) }} · {{ $product->reviews_count === 1 ? __('store/product.review_count_one', ['count' => $product->reviews_count]) : __('store/product.review_count_many', ['count' => $product->reviews_count]) }}</span>
                @if($product->isInStock())
                    <span class="badge {{ $product->isLowStock() ? 'badge-amber' : 'badge-teal' }}" style="margin-inline-start: auto;">
                        {{ $product->isLowStock() ? __('store/product.low_stock', ['count' => $product->stock_quantity]) : __('store/product.in_stock') }}
                    </span>
                @else
                    <span class="badge badge-rose" style="margin-inline-start: auto;">{{ __('store/product.out_of_stock') }}</span>
                @endif
            </div>

            <div class="price-row">
                <span class="price-lg">{{ format_egp($product->price) }}</span>
                @if($product->isOnSale())
                    <span class="price-compare">{{ format_egp($product->compare_at_price) }}</span>
                    <span class="badge badge-orange">{{ __('store/product.save_percent', ['percent' => $product->discount_percentage]) }}</span>
                @endif
                <span class="product-unit" style="margin-inline-start: auto;">{{ $product->displayUnitLabel() }}</span>
            </div>

            @if($product->short_description)
                <p class="product-description">{{ $product->displayShortDescription() }}</p>
            @endif

            @if($product->isInStock())
                <form method="POST" action="{{ route('cart.add', $product) }}" class="qty-form">
                    @csrf
                    <div class="qty-control" data-qty>
                        <button type="button" class="qty-btn" data-qty-step="-1" aria-label="{{ __('store/product.decrease_quantity') }}"><x-icon name="minus" :size="16" /></button>
                        <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="{{ min($product->stock_quantity, 25) }}" class="qty-input" aria-label="{{ __('store/product.quantity') }}">
                        <button type="button" class="qty-btn" data-qty-step="1" aria-label="{{ __('store/product.increase_quantity') }}"><x-icon name="plus" :size="16" /></button>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <x-icon name="bag" :size="18" /> {{ __('store/product.add_to_cart') }}
                    </button>
                </form>
            @else
                <div class="alert alert-warning" style="margin-bottom: 14px;">{{ __('store/product.out_of_stock_notice') }}</div>
            @endif

            @auth
                <form method="POST" action="{{ route('account.wishlist.toggle', $product) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">
                        <x-icon name="heart" :size="15" /> {{ $isWishlisted ? __('store/product.remove_from_saved') : __('store/product.save_for_later') }}
                    </button>
                </form>
            @endauth

            @if($product->description)
                <p class="product-description" style="margin-top: 18px;">{{ $product->displayDescription() }}</p>
            @endif

            <div class="product-meta-list">
                <div class="meta-item">{{ __('store/product.sku_label') }}<strong>{{ $product->sku }}</strong></div>
                <div class="meta-item">{{ __('store/product.category_label') }}<strong>{{ $product->category?->displayName() ?? __('store/product.uncategorized') }}</strong></div>
                @if($product->weight_grams)
                    <div class="meta-item">{{ __('store/product.weight_label') }}<strong>{{ __('store/product.weight_value', ['count' => $product->weight_grams]) }}</strong></div>
                @endif
                @if($product->origin)
                    <div class="meta-item">{{ __('store/product.origin_label') }}<strong>{{ $product->displayOrigin() }}</strong></div>
                @endif
            </div>

            @if($product->nutrition_info)
                <div class="product-extra">
                    <h4>{{ __('store/product.nutrition_storage') }}</h4>
                    <div class="nutrition-grid">
                        @foreach($product->displayNutritionInfo() as $item)
                            <div class="nutrition-item">
                                <span>{{ $item['label'] }}</span>
                                <strong>{{ $item['value'] }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($product->storage_instructions)
                <div class="product-extra">
                    <h4>{{ __('store/product.storage_advice') }}</h4>
                    <p class="product-description" style="margin-bottom: 0;">{{ $product->displayStorageInstructions() }}</p>
                </div>
            @endif
        </div>
    </div>

    @if($paired->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">{{ __('store/product.add_to_cart_eyebrow') }}</span>
                    <h2>{{ __('store/product.pairs_well') }}</h2>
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
                <span class="eyebrow">{{ __('store/product.reviews_eyebrow') }}</span>
                <h2>{{ __('store/product.customer_reviews_count', ['count' => $product->approvedReviews->count()]) }}</h2>
            </div>
        </div>

        <div class="reviews-layout">
            <div class="panel card" style="padding-top: 8px; padding-bottom: 8px;">
                @forelse($product->approvedReviews as $review)
                    <article class="review-item">
                        <div class="review-head">
                            <strong>{{ $review->user?->name ?? __('store/product.shopper_fallback') }}</strong>
                            <span class="stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                        </div>
                        @if($review->title)
                            <div class="review-title">{{ $review->title }}</div>
                        @endif
                        <p class="review-body">{{ $review->body }}</p>
                        <div class="review-meta">
                            {{ $review->created_at?->diffForHumans() }}
                            @if($review->is_verified_purchase)
                                · <span class="verified">{{ __('store/product.verified_purchase') }}</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <p style="color: var(--qm-muted); padding: 12px 0;">{{ __('store/product.no_reviews') }}</p>
                @endforelse
            </div>

            <div class="panel card">
                <h2 class="card-title">{{ __('store/product.write_review') }}</h2>
                @auth
                    <form method="POST" action="{{ route('products.reviews.store', $product) }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="review-rating">{{ __('store/product.rating_label') }}</label>
                            <select id="review-rating" name="rating" class="form-control" required>
                                <option value="5" @selected(old('rating') == 5)>{{ __('store/product.rating_5') }}</option>
                                <option value="4" @selected(old('rating') == 4)>{{ __('store/product.rating_4') }}</option>
                                <option value="3" @selected(old('rating') == 3)>{{ __('store/product.rating_3') }}</option>
                                <option value="2" @selected(old('rating') == 2)>{{ __('store/product.rating_2') }}</option>
                                <option value="1" @selected(old('rating') == 1)>{{ __('store/product.rating_1') }}</option>
                            </select>
                            @error('rating')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="review-title">{{ __('store/product.headline_label') }}</label>
                            <input id="review-title" type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="{{ __('store/product.headline_placeholder') }}">
                            @error('title')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="review-body">{{ __('store/product.review_body_label') }}</label>
                            <textarea id="review-body" name="body" rows="3" class="form-control" required placeholder="{{ __('store/product.review_body_placeholder') }}">{{ old('body') }}</textarea>
                            @error('body')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('store/product.post_review') }}</button>
                    </form>
                @else
                    <p style="color: var(--qm-muted); font-size: 14px;">
                        <a href="{{ route('login') }}" style="color: var(--qm-green-dark); font-weight: 700;">{{ __('store/product.sign_in') }}</a> {{ __('store/product.leave_review_suffix') }}
                    </p>
                @endauth
            </div>
        </div>
    </section>

    @if($related->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">{{ __('store/product.more_to_explore') }}</span>
                    <h2>{{ __('store/product.more_from', ['category' => $product->category?->displayName() ?? __('store/product.market_fallback')]) }}</h2>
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

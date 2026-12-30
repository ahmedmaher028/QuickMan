@props(['product'])

@php
    $imageUrl = product_image_url($product->image_path);
    $discount = $product->discount_percentage;
    $categorySlug = $product->category?->slug;
    $displayName = $product->displayName();
@endphp

<article class="product-card">
    <a href="{{ route('products.show', $product) }}" class="product-media" aria-label="{{ $displayName }}">
        @if($imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $displayName }}" loading="lazy">
        @else
            <span class="fallback"><x-icon name="bag" :size="34" /></span>
        @endif

        @if($product->badge)
            <span class="badge badge-{{ $product->badge->color() }} product-badge">{{ $product->badge->label() }}</span>
        @endif

        @if($discount)
            <span class="product-discount">-{{ $discount }}%</span>
        @endif

        @if($product->is_flash_deal && $product->flash_ends_at)
            <span class="product-timer" data-countdown="{{ $product->flash_ends_at->toIso8601String() }}">{{ __('components/product-card.ending_soon') }}</span>
        @endif
    </a>

    <div class="product-body">
        <div class="product-meta">
            <span>{{ $product->category?->displayName() ?? __('components/product-card.market') }}</span>
            @if($product->reviews_count > 0)
                <span class="product-rating">
                    <x-icon name="star" :size="12" />
                    {{ number_format((float) $product->rating_avg, 1) }}
                </span>
            @endif
        </div>

        <a href="{{ route('products.show', $product) }}" class="product-title">{{ $displayName }}</a>
        <span class="product-unit">{{ $product->displayUnitLabel() }}</span>

        <div class="product-footer">
            <div>
                <span class="product-price">{{ format_egp($product->price, false) }}</span>
                @if($product->isOnSale())
                    <span class="product-compare">{{ format_egp($product->compare_at_price, false) }}</span>
                @endif
            </div>

            @if($product->isInStock())
                <form method="POST" action="{{ route('cart.add', $product) }}">
                    @csrf
                    <button type="submit" class="add-button" aria-label="{{ __('components/product-card.add_to_cart_aria', ['name' => $displayName]) }}">
                        <x-icon name="plus" :size="17" />
                    </button>
                </form>
            @else
                <span class="sold-out-label">{{ __('components/product-card.sold_out') }}</span>
            @endif
        </div>
    </div>
</article>

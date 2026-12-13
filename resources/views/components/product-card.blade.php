@props(['product'])
@php
    $emojiMap = [
        'quick-bakery' => '🥐',
        'farm-produce' => '🥑',
        'dairy-eggs' => '🥛',
        'roastery-coffee' => '☕',
        'quick-kitchen' => '🥗',
        'meat-poultry' => '🥩',
        'pantry-staples' => '🫒',
        'snacks-drinks' => '🧃',
        'home-cleaning' => '🫧',
        'quickrx-care' => '💊',
    ];
    $icon = $emojiMap[$product->category?->slug] ?? '🛍️';
    $discount = $product->discount_percentage;
@endphp
<article class="prod-card">
    <a href="{{ route('products.show', $product) }}" class="prod-media" style="background: linear-gradient(145deg, {{ ($product->category?->color_hex ?? '#FF6B2B').'14' }} 0%, #FAF7F2 100%);">
        @if($product->image_path)
            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
        @else
            <span aria-hidden="true">{{ $icon }}</span>
        @endif

        @if($product->badge)
            <span class="badge badge-{{ $product->badge->color() }} badge-top">{{ $product->badge->label() }}</span>
        @endif

        @if($discount)
            <span class="discount-pill">-{{ $discount }}%</span>
        @endif
    </a>

    <div class="prod-body">
        <div class="prod-meta">{{ $product->category?->name ?? 'Market' }}</div>
        <a href="{{ route('products.show', $product) }}" class="prod-title">{{ $product->name }}</a>
        <div class="prod-unit">
            {{ $product->unit_label }}
            @if($product->reviews_count > 0)
                · <strong style="color:#D97706;">★ {{ number_format((float) $product->rating_avg, 1) }}</strong>
            @endif
        </div>

        <div class="prod-footer">
            <div>
                <span class="prod-price">{{ format_egp($product->price, false) }}</span>
                @if($product->compare_at_price)
                    <span class="prod-compare">{{ format_egp($product->compare_at_price, false) }}</span>
                @endif
            </div>

            @if($product->isInStock())
                <form method="POST" action="{{ route('cart.add', $product) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">+ Add</button>
                </form>
            @else
                <span class="badge badge-slate">Sold Out</span>
            @endif
        </div>
    </div>
</article>

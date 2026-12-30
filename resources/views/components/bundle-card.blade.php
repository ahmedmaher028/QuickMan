@props(['bundle', 'showAll' => false])

@php
    $items = $showAll ? $bundle->products : $bundle->products->take(4);
    $images = $bundle->products->take(4)->map(fn ($product) => product_image_url($product->image_path))->filter();
    $availableCount = $bundle->products->filter(fn ($product) => $product->is_active && $product->stock_quantity >= max(1, (int) $product->pivot->quantity))->count();
    $hasUnavailable = $availableCount < $bundle->products->count();
@endphp

<article class="bundle-card">
    <div class="bundle-media">
        @forelse($images as $image)
            <img src="{{ $image }}" alt="{{ __('components/bundle-card.image_alt', ['name' => $bundle->name]) }}" loading="lazy">
        @empty
            <span class="fallback"><x-icon name="package" :size="34" /></span>
        @endforelse
    </div>

    <div class="bundle-body">
        <div class="bundle-topline">
            <span class="badge badge-teal">{{ __('components/bundle-card.serves', ['count' => $bundle->servings]) }}</span>
            <span class="bundle-badges">
                <span class="badge badge-sky">{{ __('components/bundle-card.units', ['count' => $bundle->totalUnits()]) }}</span>
                @if($bundle->discount_percentage)
                    <span class="badge badge-orange">{{ __('components/bundle-card.save', ['percent' => $bundle->discount_percentage]) }}</span>
                @endif
            </span>
        </div>

        <h3>{{ $bundle->name }}</h3>
        <p>{{ $bundle->displayTagline() }}</p>

        @if($showAll && $bundle->description)
            <p>{{ $bundle->displayDescription() }}</p>
        @endif

        <ul class="bundle-items">
            @foreach($items as $item)
                <li>
                    <span>{{ $item->pivot->quantity }}× {{ $item->displayName() }}</span>
                    <span>{{ $item->displayUnitLabel() }}</span>
                </li>
            @endforeach
            @if(! $showAll && $bundle->products->count() > 4)
                <li><span>{{ __('components/bundle-card.more_items', ['count' => $bundle->products->count() - 4]) }}</span></li>
            @endif
        </ul>

        @if($hasUnavailable)
            <p class="bundle-note">{{ __('components/bundle-card.unavailable_note') }}</p>
        @endif

        <div class="bundle-footer">
            <div>
                <span class="bundle-price">{{ format_egp($bundle->price, false) }}</span>
                @if($bundle->compare_at_price)
                    <span class="bundle-compare">{{ format_egp($bundle->compare_at_price, false) }}</span>
                @endif
            </div>
            @if($availableCount === 0)
                <button type="button" class="btn btn-dark btn-sm" disabled>{{ __('components/bundle-card.out_of_stock') }}</button>
            @else
                <form method="POST" action="{{ route('cart.add-bundle', $bundle) }}">
                    @csrf
                    <button type="submit" class="btn btn-dark btn-sm">{{ __('components/bundle-card.add_offer') }}</button>
                </form>
            @endif
        </div>
    </div>
</article>

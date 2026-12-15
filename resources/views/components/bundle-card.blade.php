@props(['bundle', 'showAll' => false])

@php
    $items = $showAll ? $bundle->products : $bundle->products->take(4);
    $images = $bundle->products->take(4)->map(fn ($product) => product_image_url($product->image_path))->filter();
@endphp

<article class="bundle-card">
    <div class="bundle-media">
        @forelse($images as $image)
            <img src="{{ $image }}" alt="{{ $bundle->name }} item" loading="lazy">
        @empty
            <span class="fallback"><x-icon name="package" :size="34" /></span>
        @endforelse
    </div>

    <div class="bundle-body">
        <div class="bundle-topline">
            <span class="badge badge-teal">Serves {{ $bundle->servings }}</span>
            @if($bundle->discount_percentage)
                <span class="badge badge-orange">Save {{ $bundle->discount_percentage }}%</span>
            @endif
        </div>

        <h3>{{ $bundle->name }}</h3>
        <p>{{ $bundle->tagline }}</p>

        @if($showAll && $bundle->description)
            <p>{{ $bundle->description }}</p>
        @endif

        <ul class="bundle-items">
            @foreach($items as $item)
                <li>
                    <span>{{ $item->pivot->quantity }}× {{ $item->name }}</span>
                    <span>{{ $item->unit_label }}</span>
                </li>
            @endforeach
            @if(! $showAll && $bundle->products->count() > 4)
                <li><span>+ {{ $bundle->products->count() - 4 }} more items</span></li>
            @endif
        </ul>

        <div class="bundle-footer">
            <div>
                <span class="bundle-price">{{ format_egp($bundle->price, false) }}</span>
                @if($bundle->compare_at_price)
                    <span class="bundle-compare">{{ format_egp($bundle->compare_at_price, false) }}</span>
                @endif
            </div>
            <form method="POST" action="{{ route('cart.add-bundle', $bundle) }}">
                @csrf
                <button type="submit" class="btn btn-dark btn-sm">Add bundle</button>
            </form>
        </div>
    </div>
</article>

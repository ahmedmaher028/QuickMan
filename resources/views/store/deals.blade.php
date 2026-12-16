@extends('layouts.store')
@section('title', 'Weekly Deals — QuickMan')

@section('content')
    <section class="deals-hero">
        <div>
            <span class="badge badge-solid" style="margin-bottom: 12px;">This week's deals</span>
            <h1>Fresh markdowns before they sell out.</h1>
            <p>Discounted bakery, coffee, produce and pantry staples from our hubs. Stock is limited and refreshed weekly.</p>
        </div>
        <div class="countdown-box">
            <span>Offer refresh</span>
            <div class="countdown-value" data-countdown="{{ now()->endOfDay()->toIso8601String() }}">Ending today</div>
        </div>
    </section>

    @if($flashDeals->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Flash deals</span>
                    <h2>Limited-time offers</h2>
                    <p>These prices end when the timer runs out.</p>
                </div>
            </div>
            <div class="product-grid">
                @foreach($flashDeals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="section">
        <div class="section-head">
            <div>
                <span class="eyebrow">On sale</span>
                <h2>All discounted items</h2>
            </div>
        </div>

        @if($onSaleProducts->isEmpty())
            <div class="panel empty-state">
                <div class="empty-icon"><x-icon name="tag" :size="27" /></div>
                <h2>No deals running right now</h2>
                <p>Check back soon or browse the full catalog in the meantime.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary">Browse groceries</a>
            </div>
        @else
            <div class="product-grid">
                @foreach($onSaleProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            {{ $onSaleProducts->links() }}
        @endif
    </section>
@endsection

@extends('layouts.store')
@section('title', __('store/deals.title'))

@section('content')
    <section class="deals-hero">
        <div>
            <span class="badge badge-solid" style="margin-bottom: 12px;">{{ __('store/deals.hero_badge') }}</span>
            <h1>{{ __('store/deals.hero_title') }}</h1>
            <p>{{ __('store/deals.hero_text') }}</p>
        </div>
        <div class="countdown-box">
            <span>{{ __('store/deals.offer_refresh') }}</span>
            <div class="countdown-value" data-countdown="{{ now()->endOfDay()->toIso8601String() }}">{{ __('store/deals.ending_today') }}</div>
        </div>
    </section>

    @if($flashDeals->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">{{ __('store/deals.flash_eyebrow') }}</span>
                    <h2>{{ __('store/deals.flash_title') }}</h2>
                    <p>{{ __('store/deals.flash_text') }}</p>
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
                <span class="eyebrow">{{ __('store/deals.on_sale_eyebrow') }}</span>
                <h2>{{ __('store/deals.on_sale_title') }}</h2>
            </div>
        </div>

        @if($onSaleProducts->isEmpty())
            <div class="panel empty-state">
                <div class="empty-icon"><x-icon name="tag" :size="27" /></div>
                <h2>{{ __('store/deals.empty_title') }}</h2>
                <p>{{ __('store/deals.empty_text') }}</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary">{{ __('store/deals.browse_groceries') }}</a>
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

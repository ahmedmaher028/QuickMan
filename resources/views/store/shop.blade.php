@extends('layouts.store')

@php
    $activeCategory = $filters['category'] ? $categories->firstWhere('slug', $filters['category']) : null;
@endphp

@section('title', ($activeCategory?->displayName() ?? __('store/shop.default_title')).' — QuickMan')

@section('content')
    <nav class="breadcrumbs" aria-label="{{ __('store/shop.breadcrumb_aria') }}">
        <a href="{{ route('home') }}">{{ __('store/shop.home') }}</a>
        <span class="sep">/</span>
        @if($activeCategory)
            <a href="{{ route('shop.index') }}">{{ __('store/shop.shop') }}</a>
            <span class="sep">/</span>
            <strong>{{ $activeCategory->displayName() }}</strong>
        @else
            <strong>{{ __('store/shop.shop') }}</strong>
        @endif
    </nav>

    <div class="page-head">
        <div>
            <h1>{{ $activeCategory?->displayName() ?? __('store/shop.all_groceries') }}</h1>
            <p>
                {{ $products->total() === 1 ? __('store/shop.product_count_one', ['count' => $products->total()]) : __('store/shop.product_count_many', ['count' => $products->total()]) }}
                @if($filters['search'])
                    {{ __('store/shop.matching_search', ['term' => $filters['search']]) }}
                @endif
            </p>
        </div>

        <form method="GET" action="{{ route('shop.index') }}" class="shop-toolbar">
            @foreach(request()->except(['sort', 'page']) as $key => $value)
                @if(is_scalar($value) && $value !== '')
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <select name="sort" class="form-control sort-select" onchange="this.form.submit()" aria-label="{{ __('store/shop.sort_aria') }}">
                <option value="featured" @selected($filters['sort'] === 'featured')>{{ __('store/shop.sort_featured') }}</option>
                <option value="price_asc" @selected($filters['sort'] === 'price_asc')>{{ __('store/shop.sort_price_asc') }}</option>
                <option value="price_desc" @selected($filters['sort'] === 'price_desc')>{{ __('store/shop.sort_price_desc') }}</option>
                <option value="rating" @selected($filters['sort'] === 'rating')>{{ __('store/shop.sort_rating') }}</option>
                <option value="newest" @selected($filters['sort'] === 'newest')>{{ __('store/shop.sort_newest') }}</option>
                <option value="bestsellers" @selected($filters['sort'] === 'bestsellers')>{{ __('store/shop.sort_bestsellers') }}</option>
            </select>
        </form>
    </div>

    <x-ad-banner :banner="$shopBanner" />

    <div class="shop-layout">
        <aside class="panel filter-card collapsed" data-filter-card>
            <h3 class="filter-title"><x-icon name="filter" :size="17" /> {{ __('store/shop.filters') }}</h3>

            <form method="GET" action="{{ route('shop.index') }}">
                @if($filters['sort'] !== 'featured')
                    <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                @endif

                <div class="form-group">
                    <label class="form-label" for="filter-q">{{ __('store/shop.keyword') }}</label>
                    <input id="filter-q" type="text" name="q" value="{{ $filters['search'] }}" class="form-control" placeholder="{{ __('store/shop.search_placeholder') }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="filter-category">{{ __('store/shop.category') }}</label>
                    <select id="filter-category" name="category" class="form-control">
                        <option value="">{{ __('store/shop.all_categories') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>
                                {{ $category->displayName() }} ({{ $category->products_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="filter-brand">{{ __('store/shop.brand') }}</label>
                    <select id="filter-brand" name="brand" class="form-control">
                        <option value="">{{ __('store/shop.all_brands') }}</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->slug }}" @selected($filters['brand'] === $brand->slug)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="filter-badge">{{ __('store/shop.badge') }}</label>
                    <select id="filter-badge" name="badge" class="form-control">
                        <option value="">{{ __('store/shop.any_badge') }}</option>
                        @foreach($badges as $badge)
                            <option value="{{ $badge->value }}" @selected($filters['badge'] === $badge->value)>{{ $badge->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-range">
                    <div>
                        <label class="form-label" for="filter-min">{{ __('store/shop.min_price', ['currency' => __('common.currency_symbol')]) }}</label>
                        <input id="filter-min" type="number" name="min_price" value="{{ $filters['min_price'] }}" class="form-control" min="0" step="5">
                    </div>
                    <div>
                        <label class="form-label" for="filter-max">{{ __('store/shop.max_price', ['currency' => __('common.currency_symbol')]) }}</label>
                        <input id="filter-max" type="number" name="max_price" value="{{ $filters['max_price'] }}" class="form-control" min="0" step="5">
                    </div>
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock'])> {{ __('store/shop.in_stock_only') }}
                </label>
                <label class="checkbox-row">
                    <input type="checkbox" name="on_sale" value="1" @checked($filters['on_sale'])> {{ __('store/shop.on_sale_only') }}
                </label>

                <button type="submit" class="btn btn-primary btn-block">{{ __('store/shop.apply_filters') }}</button>
                <a href="{{ route('shop.index') }}" class="btn btn-ghost btn-block btn-sm" style="margin-top: 6px;">{{ __('store/shop.reset_filters') }}</a>
            </form>
        </aside>

        <div>
            <div class="shop-toolbar" style="margin-bottom: 14px;">
                <span class="result-count">{{ __('store/shop.showing') }} <strong>{{ $products->count() }}</strong> {{ __('store/shop.of') }} <strong>{{ $products->total() }}</strong> {{ __('store/shop.products') }}</span>
                <button type="button" class="btn btn-outline btn-sm mobile-filter-toggle" data-filter-toggle>
                    <x-icon name="filter" :size="15" /> {{ __('store/shop.filters') }}
                </button>
            </div>

            @if($products->isEmpty())
                <div class="panel empty-state">
                    <div class="empty-icon"><x-icon name="search" :size="27" /></div>
                    <h2>{{ __('store/shop.empty_title') }}</h2>
                    <p>{{ __('store/shop.empty_text') }}</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-primary">{{ __('store/shop.browse_all') }}</a>
                </div>
            @else
                <div class="product-grid">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                {{ $products->links() }}
            @endif
        </div>
    </div>
@endsection

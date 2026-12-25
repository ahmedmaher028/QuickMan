@extends('layouts.store')

@php
    $activeCategory = $filters['category'] ? $categories->firstWhere('slug', $filters['category']) : null;
@endphp

@section('title', ($activeCategory?->name ?? 'Shop Groceries').' — QuickMan')

@section('content')
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        @if($activeCategory)
            <a href="{{ route('shop.index') }}">Shop</a>
            <span class="sep">/</span>
            <strong>{{ $activeCategory->name }}</strong>
        @else
            <strong>Shop</strong>
        @endif
    </nav>

    <div class="page-head">
        <div>
            <h1>{{ $activeCategory?->name ?? 'All groceries' }}</h1>
            <p>
                {{ $products->total() }} {{ Str::plural('product', $products->total()) }}
                @if($filters['search'])
                    matching "{{ $filters['search'] }}"
                @endif
            </p>
        </div>

        <form method="GET" action="{{ route('shop.index') }}" class="shop-toolbar">
            @foreach(request()->except(['sort', 'page']) as $key => $value)
                @if(is_scalar($value) && $value !== '')
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <select name="sort" class="form-control sort-select" onchange="this.form.submit()" aria-label="Sort products">
                <option value="featured" @selected($filters['sort'] === 'featured')>Sort: Featured</option>
                <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Price: Low to high</option>
                <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Price: High to low</option>
                <option value="rating" @selected($filters['sort'] === 'rating')>Highest rated</option>
                <option value="newest" @selected($filters['sort'] === 'newest')>Newest</option>
                <option value="bestsellers" @selected($filters['sort'] === 'bestsellers')>Best selling</option>
            </select>
        </form>
    </div>

    <x-ad-banner :banner="$shopBanner" />

    <div class="shop-layout">
        <aside class="panel filter-card collapsed" data-filter-card>
            <h3 class="filter-title"><x-icon name="filter" :size="17" /> Filters</h3>

            <form method="GET" action="{{ route('shop.index') }}">
                @if($filters['sort'] !== 'featured')
                    <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                @endif

                <div class="form-group">
                    <label class="form-label" for="filter-q">Keyword</label>
                    <input id="filter-q" type="text" name="q" value="{{ $filters['search'] }}" class="form-control" placeholder="Search items...">
                </div>

                <div class="form-group">
                    <label class="form-label" for="filter-category">Category</label>
                    <select id="filter-category" name="category" class="form-control">
                        <option value="">All categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>
                                {{ $category->name }} ({{ $category->products_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="filter-brand">Brand</label>
                    <select id="filter-brand" name="brand" class="form-control">
                        <option value="">All brands</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->slug }}" @selected($filters['brand'] === $brand->slug)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="filter-badge">Badge</label>
                    <select id="filter-badge" name="badge" class="form-control">
                        <option value="">Any badge</option>
                        @foreach($badges as $badge)
                            <option value="{{ $badge->value }}" @selected($filters['badge'] === $badge->value)>{{ $badge->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-range">
                    <div>
                        <label class="form-label" for="filter-min">Min EGP</label>
                        <input id="filter-min" type="number" name="min_price" value="{{ $filters['min_price'] }}" class="form-control" min="0" step="5">
                    </div>
                    <div>
                        <label class="form-label" for="filter-max">Max EGP</label>
                        <input id="filter-max" type="number" name="max_price" value="{{ $filters['max_price'] }}" class="form-control" min="0" step="5">
                    </div>
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock'])> In stock only
                </label>
                <label class="checkbox-row">
                    <input type="checkbox" name="on_sale" value="1" @checked($filters['on_sale'])> On sale only
                </label>

                <button type="submit" class="btn btn-primary btn-block">Apply filters</button>
                <a href="{{ route('shop.index') }}" class="btn btn-ghost btn-block btn-sm" style="margin-top: 6px;">Reset filters</a>
            </form>
        </aside>

        <div>
            <div class="shop-toolbar" style="margin-bottom: 14px;">
                <span class="result-count">Showing <strong>{{ $products->count() }}</strong> of <strong>{{ $products->total() }}</strong> products</span>
                <button type="button" class="btn btn-outline btn-sm mobile-filter-toggle" data-filter-toggle>
                    <x-icon name="filter" :size="15" /> Filters
                </button>
            </div>

            @if($products->isEmpty())
                <div class="panel empty-state">
                    <div class="empty-icon"><x-icon name="search" :size="27" /></div>
                    <h2>No products matched your filters</h2>
                    <p>Try removing a filter or browse all items in the market.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-primary">Browse all products</a>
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

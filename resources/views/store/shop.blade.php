@extends('layouts.store')
@section('title', 'Shop Fresh Market — QuickMan')

@section('content')
    <div style="padding-top:26px;display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;">
        <div>
            <h1 style="font-size:32px;font-weight:800;">QuickMan Market</h1>
            <p style="margin:6px 0 0;color:var(--qm-muted);">
                Showing {{ $products->total() }} fresh product(s)
                @if($filterDto->search) matching "<strong>{{ $filterDto->search }}</strong>" @endif
            </p>
        </div>

        <form method="GET" action="{{ route('shop.index') }}" style="display:flex;gap:10px;align-items:center;">
            @foreach(request()->except(['sort', 'page']) as $k => $v)
                @if(is_scalar($v) && $v !== '')
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endif
            @endforeach
            <select name="sort" class="form-control" style="width:auto;" onchange="this.form.submit()">
                <option value="featured" @selected($filterDto->sort === 'featured')>Sort: Featured</option>
                <option value="price_asc" @selected($filterDto->sort === 'price_asc')>Price: Low → High</option>
                <option value="price_desc" @selected($filterDto->sort === 'price_desc')>Price: High → Low</option>
                <option value="rating" @selected($filterDto->sort === 'rating')>Highest Rated</option>
                <option value="newest" @selected($filterDto->sort === 'newest')>Newest Arrivals</option>
            </select>
        </form>
    </div>

    <div class="shop-layout">
        <aside class="qm-card">
            <h3 style="font-size:16px;margin-bottom:14px;">Filter Catalog</h3>
            <form method="GET" action="{{ route('shop.index') }}">
                <div class="form-group">
                    <label class="form-label">Keyword</label>
                    <input type="text" name="q" value="{{ $filterDto->search }}" class="form-control" placeholder="Search items...">
                </div>

                <div class="form-group">
                    <label class="form-label">Department</label>
                    <select name="category" class="form-control">
                        <option value="">All Departments</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected($filterDto->categorySlug === $cat->slug)>
                                {{ $cat->name }} ({{ $cat->products_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Brand</label>
                    <select name="brand" class="form-control">
                        <option value="">All Brands</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->slug }}" @selected($filterDto->brandSlug === $brand->slug)>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Badge</label>
                    <select name="badge" class="form-control">
                        <option value="">Any Badge</option>
                        @foreach($badges as $badge)
                            <option value="{{ $badge->value }}" @selected($filterDto->badge === $badge->value)>{{ $badge->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid-2" style="gap:8px;margin-bottom:14px;">
                    <div>
                        <label class="form-label">Min EGP</label>
                        <input type="number" name="min_price" value="{{ $filterDto->minPrice }}" class="form-control" min="0" step="5">
                    </div>
                    <div>
                        <label class="form-label">Max EGP</label>
                        <input type="number" name="max_price" value="{{ $filterDto->maxPrice }}" class="form-control" min="0" step="5">
                    </div>
                </div>

                <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;margin-bottom:8px;">
                    <input type="checkbox" name="in_stock" value="1" @checked($filterDto->inStockOnly)> In stock only
                </label>
                <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;margin-bottom:16px;">
                    <input type="checkbox" name="on_sale" value="1" @checked($filterDto->onSaleOnly)> On sale only
                </label>

                <button type="submit" class="btn btn-primary" style="width:100%;margin-bottom:8px;">Apply Filters</button>
                <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm" style="width:100%;">Reset</a>
            </form>
        </aside>

        <div>
            @if($products->isEmpty())
                <div class="qm-card" style="text-align:center;padding:54px 24px;">
                    <div style="font-size:48px;margin-bottom:10px;">🧺</div>
                    <h3>No products matched your filters</h3>
                    <p style="color:var(--qm-muted);margin:8px 0 18px;">Try clearing a filter or exploring our freshest departments.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-primary">Browse All Products</a>
                </div>
            @else
                <div class="grid-products">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                {{ $products->links() }}
            @endif
        </div>
    </div>
@endsection

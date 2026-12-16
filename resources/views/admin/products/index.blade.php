@extends('layouts.admin')
@section('title', 'Products & Inventory')
@section('section', 'Catalog')
@section('heading', 'Products & inventory')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Product catalog</h2>
            <p>{{ $products->total() }} products including hidden and out-of-stock items.</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('admin.products.export') }}" class="adm-btn adm-btn-light">Export CSV</a>
            <a href="{{ route('admin.products.create') }}" class="adm-btn adm-btn-primary"><x-icon name="plus" :size="15" /> New product</a>
        </div>
    </div>

    <form method="GET" class="adm-toolbar" style="margin-bottom: 16px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or SKU..." class="adm-input" aria-label="Search products">
        <select name="category" class="adm-select" aria-label="Filter by category">
            <option value="">All categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="brand" class="adm-select" aria-label="Filter by brand">
            <option value="">All brands</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->slug }}" @selected(request('brand') === $brand->slug)>{{ $brand->name }}</option>
            @endforeach
        </select>
        <select name="stock_state" class="adm-select" aria-label="Filter by stock">
            <option value="">All stock</option>
            <option value="in" @selected(request('stock_state') === 'in')>In stock</option>
            <option value="low" @selected(request('stock_state') === 'low')>Low stock</option>
            <option value="out" @selected(request('stock_state') === 'out')>Out of stock</option>
        </select>
        <button type="submit" class="adm-btn">Filter</button>
        @if(request()->hasAny(['search', 'category', 'brand', 'stock_state']))
            <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn-ghost">Clear</a>
        @endif
    </form>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        @php $imageUrl = product_image_url($product->image_path); @endphp
                        <tr>
                            <td>
                                <div class="adm-cell-main">
                                    @if($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="" class="adm-thumb">
                                    @else
                                        <span class="adm-thumb-fallback"><x-icon name="bag" :size="18" /></span>
                                    @endif
                                    <div>
                                        <div class="adm-row-title">{{ $product->name }}</div>
                                        <div class="adm-row-sub">{{ $product->unit_label }}@if($product->brand) · {{ $product->brand->name }}@endif</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="adm-code">{{ $product->sku }}</span></td>
                            <td>{{ $product->category?->name }}</td>
                            <td>
                                <strong>{{ format_egp($product->price, false) }}</strong>
                                @if($product->isOnSale())
                                    <div class="adm-row-sub" style="text-decoration: line-through;">{{ format_egp($product->compare_at_price, false) }}</div>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.products.stock', $product) }}" class="adm-inline-form">
                                    @csrf
                                    <input type="number" name="stock_quantity" value="{{ $product->stock_quantity }}" min="0" class="adm-input" aria-label="Stock for {{ $product->name }}">
                                    <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">Save</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                                    @csrf
                                    <button type="submit" class="badge badge-{{ $product->is_active ? 'teal' : 'slate' }} badge-btn">
                                        {{ $product->is_active ? 'Active' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="adm-table-actions">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="adm-btn adm-btn-light adm-btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Move {{ $product->name }} to trash?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="adm-empty">No products match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $products->links() }}
@endsection

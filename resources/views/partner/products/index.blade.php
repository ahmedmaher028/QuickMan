@extends('layouts.partner')
@section('title', 'Catalog')
@section('section', 'Catalog')
@section('heading', 'Products')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Product catalog</h2>
            <p>{{ $products->total() }} products in {{ $store->name }}.</p>
        </div>
    </div>

    @if(! $store->isApproved())
        <div class="adm-alert adm-alert-warning" role="status">
            <span>
                <strong>Catalog editing is locked.</strong>
                Your store is {{ strtolower($store->statusLabel()) }}. You can browse your catalog now; adding or editing products and categories unlocks once QuickMan approves your store.
            </span>
        </div>
    @endif

    <div class="adm-grid-main">
        <div class="adm-stack">
            <form method="GET" class="adm-toolbar">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product or SKU..." class="adm-input" aria-label="Search products">
                <select name="status" class="adm-select" aria-label="Filter by status">
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="hidden" @selected(request('status') === 'hidden')>Hidden</option>
                </select>
                <button type="submit" class="adm-btn">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('partner.products.index') }}" class="adm-btn adm-btn-ghost">Clear</a>
                @endif
            </form>

            <section class="adm-card adm-card-flush">
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td>
                                        <div class="adm-cell-main">
                                            @php $imageUrl = product_image_url($product->image_path); @endphp
                                            @if($imageUrl)
                                                <img src="{{ $imageUrl }}" alt="" class="adm-thumb">
                                            @else
                                                <span class="adm-thumb-fallback"><x-icon name="bag" :size="16" /></span>
                                            @endif
                                            <div>
                                                <div class="adm-row-title">{{ $product->name }}</div>
                                                <div class="adm-row-sub">{{ $product->sku }} · {{ $product->unit_label }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $product->category?->name ?? '—' }}</td>
                                    <td><strong>{{ format_egp($product->price, false) }}</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $product->stock_quantity > 0 ? ($product->isLowStock() ? 'amber' : 'teal') : 'rose' }}">
                                            {{ $product->stock_quantity }} in stock
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $product->is_active ? 'teal' : 'slate' }}">{{ $product->is_active ? 'Active' : 'Hidden' }}</span>
                                    </td>
                                    <td>
                                        <div class="adm-table-actions">
                                            <a href="{{ route('partner.products.edit', $product) }}" class="adm-btn adm-btn-light adm-btn-sm">Edit</a>
                                            <form method="POST" action="{{ route('partner.products.toggle', $product) }}">
                                                @csrf
                                                <button type="submit" class="adm-btn adm-btn-light adm-btn-sm" @disabled(! $store->isApproved())>
                                                    {{ $product->is_active ? 'Hide' : 'Show' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="adm-empty">No products found. Add your first product using the form.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{ $products->links() }}
        </div>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Add a product</h3>
                        <p>New items go live immediately when active.</p>
                    </div>
                </div>

                @if($categories->isEmpty())
                    <div class="adm-alert adm-alert-info" role="status" style="margin-bottom: 14px;">
                        <span>Create at least one category first, then add products to it.</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('partner.products.store') }}">
                    @csrf
                    <div class="adm-field">
                        <label class="adm-label" for="new-product-name">Product name</label>
                        <input id="new-product-name" type="text" name="name" value="{{ old('name') }}" required class="adm-input">
                        @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-form-grid">
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-sku">SKU</label>
                            <input id="new-product-sku" type="text" name="sku" value="{{ old('sku') }}" required class="adm-input" placeholder="e.g. BAK-101">
                            @error('sku')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-category">Category</label>
                            <select id="new-product-category" name="category_id" required class="adm-select">
                                <option value="">Choose category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected((int) old('category_id') === $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="adm-form-grid">
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-price">Price (EGP)</label>
                            <input id="new-product-price" type="number" step="0.01" min="0.5" name="price" value="{{ old('price') }}" required class="adm-input">
                            @error('price')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-compare">Compare at price</label>
                            <input id="new-product-compare" type="number" step="0.01" min="0" name="compare_at_price" value="{{ old('compare_at_price') }}" class="adm-input">
                            @error('compare_at_price')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="adm-form-grid">
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-unit">Unit label</label>
                            <input id="new-product-unit" type="text" name="unit_label" value="{{ old('unit_label') }}" required class="adm-input" placeholder="e.g. 500g, 1 pc">
                            @error('unit_label')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-stock">Stock quantity</label>
                            <input id="new-product-stock" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required class="adm-input">
                            @error('stock_quantity')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="new-product-short">Short description</label>
                        <input id="new-product-short" type="text" name="short_description" value="{{ old('short_description') }}" maxlength="280" class="adm-input">
                        @error('short_description')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="new-product-description">Description</label>
                        <textarea id="new-product-description" name="description" rows="3" class="adm-textarea">{{ old('description') }}</textarea>
                        @error('description')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <input type="hidden" name="low_stock_threshold" value="10">
                    <label class="adm-check" style="margin-bottom: 12px;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Visible in storefront
                    </label>
                    <button type="submit" class="adm-btn adm-btn-primary adm-btn-block" @disabled(! $store->isApproved())>
                        <x-icon name="plus" :size="15" /> Add product
                    </button>
                </form>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>New category</h3>
                        <p>Group products for easier browsing.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('partner.categories.store') }}">
                    @csrf
                    <div class="adm-field">
                        <label class="adm-label" for="new-category-name">Category name</label>
                        <input id="new-category-name" type="text" name="name" required class="adm-input" placeholder="e.g. Fresh Juices">
                        @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="adm-btn adm-btn-light adm-btn-block" @disabled(! $store->isApproved())>
                        <x-icon name="layers" :size="15" /> Create category
                    </button>
                </form>
            </section>
        </div>
    </div>
@endsection

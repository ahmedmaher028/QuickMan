@extends('layouts.partner')
@section('title', 'Edit '.$product->name)
@section('section', 'Catalog')
@section('heading', 'Edit product')

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('partner.products.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
            <x-icon name="arrow-right" :size="14" style="transform: rotate(180deg);" /> Back to catalog
        </a>
    </div>

    <div class="adm-detail-head">
        <div>
            <h2>{{ $product->name }}</h2>
            <p>{{ $product->sku }} · {{ $product->category?->name ?? 'Uncategorized' }} · Updated {{ $product->updated_at?->diffForHumans() }}</p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $product->is_active ? 'teal' : 'slate' }}">{{ $product->is_active ? 'Active' : 'Hidden' }}</span>
            <span class="badge badge-{{ $product->stock_quantity > 0 ? ($product->isLowStock() ? 'amber' : 'teal') : 'rose' }}">{{ $product->stock_quantity }} in stock</span>
        </div>
    </div>

    @if(! $store->isApproved())
        <div class="adm-alert adm-alert-warning" role="status">
            <span><strong>Store approval pending.</strong> Product editing unlocks once your store is approved.</span>
        </div>
    @endif

    <div class="adm-grid-main">
        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Product details</h3>
                    <p>Update pricing, stock and storefront copy.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('partner.products.update', $product) }}">
                @csrf
                @method('PUT')

                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="edit-name">Product name</label>
                        <input id="edit-name" type="text" name="name" value="{{ old('name', $product->name) }}" required class="adm-input">
                        @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="edit-sku">SKU</label>
                        <input id="edit-sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="adm-input">
                        @error('sku')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="edit-category">Category</label>
                    <select id="edit-category" name="category_id" required class="adm-select">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<span class="adm-error">{{ $message }}</span>@enderror
                </div>

                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="edit-price">Price (EGP)</label>
                        <input id="edit-price" type="number" step="0.01" min="0.5" name="price" value="{{ old('price', $product->price) }}" required class="adm-input">
                        @error('price')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="edit-compare">Compare at price</label>
                        <input id="edit-compare" type="number" step="0.01" min="0" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="adm-input">
                        @error('compare_at_price')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="edit-unit">Unit label</label>
                        <input id="edit-unit" type="text" name="unit_label" value="{{ old('unit_label', $product->unit_label) }}" required class="adm-input">
                        @error('unit_label')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="edit-stock">Stock quantity</label>
                        <input id="edit-stock" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required class="adm-input">
                        @error('stock_quantity')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="edit-low-stock">Low stock threshold</label>
                        <input id="edit-low-stock" type="number" min="0" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" class="adm-input">
                        @error('low_stock_threshold')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <span class="adm-label">Visibility</span>
                        <label class="adm-check" style="padding-top: 9px;">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Visible in storefront
                        </label>
                    </div>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="edit-short">Short description</label>
                    <input id="edit-short" type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" maxlength="280" class="adm-input">
                    @error('short_description')<span class="adm-error">{{ $message }}</span>@enderror
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="edit-description">Description</label>
                    <textarea id="edit-description" name="description" rows="5" class="adm-textarea">{{ old('description', $product->description) }}</textarea>
                    @error('description')<span class="adm-error">{{ $message }}</span>@enderror
                </div>

                <div class="adm-toolbar">
                    <button type="submit" class="adm-btn adm-btn-primary" @disabled(! $store->isApproved())>Save product</button>
                    <a href="{{ route('partner.products.index') }}" class="adm-btn adm-btn-ghost">Cancel</a>
                </div>
            </form>
        </section>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Preview</h3>
                        <p>How shoppers see this item.</p>
                    </div>
                </div>
                @php $imageUrl = product_image_url($product->image_path); @endphp
                @if($imageUrl)
                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" style="width: 100%; height: 170px; object-fit: cover; border-radius: 12px; margin-bottom: 12px;">
                @else
                    <div class="adm-thumb-fallback" style="width: 100%; height: 150px; margin-bottom: 12px;"><x-icon name="bag" :size="28" /></div>
                @endif
                <div class="adm-row-title" style="font-size: 15px;">{{ $product->name }}</div>
                <div class="adm-row-sub">{{ $product->unit_label }} @if($product->short_description) · {{ $product->short_description }} @endif</div>
                <div class="adm-detail-head" style="margin: 12px 0 0;">
                    <strong>{{ format_egp($product->price) }}</strong>
                    @if($product->compare_at_price)
                        <span class="adm-muted adm-small" style="text-decoration: line-through;">{{ format_egp($product->compare_at_price) }}</span>
                    @endif
                </div>
            </section>
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Storefront link</h3>
                        <p>Open the public product page.</p>
                    </div>
                </div>
                <a href="{{ route('products.show', $product) }}" class="adm-btn adm-btn-light adm-btn-block" target="_blank" rel="noopener">
                    View on storefront <x-icon name="arrow-right" :size="14" />
                </a>
            </section>
        </div>
    </div>
@endsection

@extends('layouts.partner')
@section('title', __('partner/products/edit.title', ['product' => $product->displayName()]))
@section('section', __('partner/products/edit.section'))
@section('heading', __('partner/products/edit.heading'))

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('partner.products.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
            <x-icon name="arrow-right" :size="14" class="icon-back" /> {{ __('partner/products/edit.back_to_catalog') }}
        </a>
    </div>

    <div class="adm-detail-head">
        <div>
            <h2>{{ $product->displayName() }}</h2>
            <p>{{ $product->sku }} · {{ $product->category?->displayName() ?? __('partner/products/edit.uncategorized') }} · {{ __('partner/products/edit.updated', ['time' => $product->updated_at?->diffForHumans()]) }}</p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $product->is_active ? 'teal' : 'slate' }}">{{ $product->is_active ? __('partner/products/edit.active') : __('partner/products/edit.hidden') }}</span>
            <span class="badge badge-{{ $product->stock_quantity > 0 ? ($product->isLowStock() ? 'amber' : 'teal') : 'rose' }}">{{ __('partner/products/edit.in_stock', ['count' => $product->stock_quantity]) }}</span>
        </div>
    </div>

    @if(! $store->isApproved())
        <div class="adm-alert adm-alert-warning" role="status">
            <span><strong>{{ __('partner/products/edit.approval_title') }}</strong> {{ __('partner/products/edit.approval_body') }}</span>
        </div>
    @endif

    <div class="adm-grid-main">
        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('partner/products/edit.product_details') }}</h3>
                    <p>{{ __('partner/products/edit.product_details_note') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('partner.products.update', $product) }}">
                @csrf
                @method('PUT')

                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="edit-name">{{ __('partner/products/edit.product_name') }}</label>
                        <input id="edit-name" type="text" name="name" value="{{ old('name', $product->name) }}" required class="adm-input">
                        @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="edit-sku">{{ __('partner/products/edit.sku') }}</label>
                        <input id="edit-sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="adm-input">
                        @error('sku')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="edit-category">{{ __('partner/products/edit.category') }}</label>
                    <select id="edit-category" name="category_id" required class="adm-select">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->displayName() }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<span class="adm-error">{{ $message }}</span>@enderror
                </div>

                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="edit-price">{{ __('partner/products/edit.price_label', ['currency' => __('common.currency_symbol')]) }}</label>
                        <input id="edit-price" type="number" step="0.01" min="0.5" name="price" value="{{ old('price', $product->price) }}" required class="adm-input">
                        @error('price')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="edit-compare">{{ __('partner/products/edit.compare_at_price') }}</label>
                        <input id="edit-compare" type="number" step="0.01" min="0" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="adm-input">
                        @error('compare_at_price')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="edit-unit">{{ __('partner/products/edit.unit_label') }}</label>
                        <input id="edit-unit" type="text" name="unit_label" value="{{ old('unit_label', $product->unit_label) }}" required class="adm-input">
                        @error('unit_label')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="edit-stock">{{ __('partner/products/edit.stock_quantity') }}</label>
                        <input id="edit-stock" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required class="adm-input">
                        @error('stock_quantity')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="edit-low-stock">{{ __('partner/products/edit.low_stock_threshold') }}</label>
                        <input id="edit-low-stock" type="number" min="0" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" class="adm-input">
                        @error('low_stock_threshold')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <span class="adm-label">{{ __('partner/products/edit.visibility') }}</span>
                        <label class="adm-check" style="padding-top: 9px;">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> {{ __('partner/products/edit.visible_storefront') }}
                        </label>
                    </div>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="edit-short">{{ __('partner/products/edit.short_description') }}</label>
                    <input id="edit-short" type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" maxlength="280" class="adm-input">
                    @error('short_description')<span class="adm-error">{{ $message }}</span>@enderror
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="edit-description">{{ __('partner/products/edit.description') }}</label>
                    <textarea id="edit-description" name="description" rows="5" class="adm-textarea">{{ old('description', $product->description) }}</textarea>
                    @error('description')<span class="adm-error">{{ $message }}</span>@enderror
                </div>

                <div class="adm-toolbar">
                    <button type="submit" class="adm-btn adm-btn-primary" @disabled(! $store->isApproved())>{{ __('partner/products/edit.save_product') }}</button>
                    <a href="{{ route('partner.products.index') }}" class="adm-btn adm-btn-ghost">{{ __('partner/products/edit.cancel') }}</a>
                </div>
            </form>
        </section>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/products/edit.preview') }}</h3>
                        <p>{{ __('partner/products/edit.preview_note') }}</p>
                    </div>
                </div>
                @php $imageUrl = product_image_url($product->image_path); @endphp
                @if($imageUrl)
                    <img src="{{ $imageUrl }}" alt="{{ $product->displayName() }}" style="width: 100%; height: 170px; object-fit: cover; border-radius: 12px; margin-bottom: 12px;">
                @else
                    <div class="adm-thumb-fallback" style="width: 100%; height: 150px; margin-bottom: 12px;"><x-icon name="bag" :size="28" /></div>
                @endif
                <div class="adm-row-title" style="font-size: 15px;">{{ $product->displayName() }}</div>
                <div class="adm-row-sub">{{ $product->displayUnitLabel() }} @if($product->short_description) · {{ $product->displayShortDescription() }} @endif</div>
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
                        <h3>{{ __('partner/products/edit.storefront_link') }}</h3>
                        <p>{{ __('partner/products/edit.storefront_link_note') }}</p>
                    </div>
                </div>
                <a href="{{ route('products.show', $product) }}" class="adm-btn adm-btn-light adm-btn-block" target="_blank" rel="noopener">
                    {{ __('partner/products/edit.view_on_storefront') }} <x-icon name="arrow-right" :size="14" />
                </a>
            </section>
        </div>
    </div>
@endsection

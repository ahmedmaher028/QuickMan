@extends('layouts.partner')
@section('title', __('partner/products/index.title'))
@section('section', __('partner/products/index.section'))
@section('heading', __('partner/products/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('partner/products/index.page_heading') }}</h2>
            <p>{{ __('partner/products/index.subtitle', ['count' => $products->total(), 'store' => $store->name]) }}</p>
        </div>
    </div>

    @if(! $store->isApproved())
        <div class="adm-alert adm-alert-warning" role="status">
            <span>
                <strong>{{ __('partner/products/index.locked_title') }}</strong>
                {{ __('partner/products/index.locked_body', ['status' => $store->statusLabel()]) }}
            </span>
        </div>
    @endif

    <div class="adm-grid-main">
        <div class="adm-stack">
            <form method="GET" class="adm-toolbar">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('partner/products/index.search_placeholder') }}" class="adm-input" aria-label="{{ __('partner/products/index.search_aria') }}">
                <select name="status" class="adm-select" aria-label="{{ __('partner/products/index.filter_status_aria') }}">
                    <option value="">{{ __('partner/products/index.all_statuses') }}</option>
                    <option value="active" @selected(request('status') === 'active')>{{ __('partner/products/index.active') }}</option>
                    <option value="hidden" @selected(request('status') === 'hidden')>{{ __('partner/products/index.hidden') }}</option>
                </select>
                <button type="submit" class="adm-btn">{{ __('partner/products/index.filter') }}</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('partner.products.index') }}" class="adm-btn adm-btn-ghost">{{ __('partner/products/index.clear') }}</a>
                @endif
            </form>

            <section class="adm-card adm-card-flush">
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>{{ __('partner/products/index.product') }}</th>
                                <th>{{ __('partner/products/index.category') }}</th>
                                <th>{{ __('partner/products/index.price') }}</th>
                                <th>{{ __('partner/products/index.stock') }}</th>
                                <th>{{ __('partner/products/index.status') }}</th>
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
                                                <div class="adm-row-title">{{ $product->displayName() }}</div>
                                                <div class="adm-row-sub">{{ $product->sku }} · {{ $product->displayUnitLabel() }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $product->category?->displayName() ?? '—' }}</td>
                                    <td><strong>{{ format_egp($product->price, false) }}</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $product->stock_quantity > 0 ? ($product->isLowStock() ? 'amber' : 'teal') : 'rose' }}">
                                            {{ __('partner/products/index.in_stock', ['count' => $product->stock_quantity]) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $product->is_active ? 'teal' : 'slate' }}">{{ $product->is_active ? __('partner/products/index.active') : __('partner/products/index.hidden') }}</span>
                                    </td>
                                    <td>
                                        <div class="adm-table-actions">
                                            <a href="{{ route('partner.products.edit', $product) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('partner/products/index.edit') }}</a>
                                            <form method="POST" action="{{ route('partner.products.toggle', $product) }}">
                                                @csrf
                                                <button type="submit" class="adm-btn adm-btn-light adm-btn-sm" @disabled(! $store->isApproved())>
                                                    {{ $product->is_active ? __('partner/products/index.hide') : __('partner/products/index.show') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="adm-empty">{{ __('partner/products/index.no_products') }}</td>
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
                        <h3>{{ __('partner/products/index.add_product_heading') }}</h3>
                        <p>{{ __('partner/products/index.add_product_note') }}</p>
                    </div>
                </div>

                @if($categories->isEmpty())
                    <div class="adm-alert adm-alert-info" role="status" style="margin-bottom: 14px;">
                        <span>{{ __('partner/products/index.no_categories') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('partner.products.store') }}">
                    @csrf
                    <div class="adm-field">
                        <label class="adm-label" for="new-product-name">{{ __('partner/products/index.product_name') }}</label>
                        <input id="new-product-name" type="text" name="name" value="{{ old('name') }}" required class="adm-input">
                        @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-form-grid">
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-sku">{{ __('partner/products/index.sku') }}</label>
                            <input id="new-product-sku" type="text" name="sku" value="{{ old('sku') }}" required class="adm-input" placeholder="{{ __('partner/products/index.sku_placeholder') }}">
                            @error('sku')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-category">{{ __('partner/products/index.category') }}</label>
                            <select id="new-product-category" name="category_id" required class="adm-select">
                                <option value="">{{ __('partner/products/index.choose_category') }}</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected((int) old('category_id') === $category->id)>{{ $category->displayName() }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="adm-form-grid">
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-price">{{ __('partner/products/index.price_label', ['currency' => __('common.currency_symbol')]) }}</label>
                            <input id="new-product-price" type="number" step="0.01" min="0.5" name="price" value="{{ old('price') }}" required class="adm-input">
                            @error('price')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-compare">{{ __('partner/products/index.compare_at_price') }}</label>
                            <input id="new-product-compare" type="number" step="0.01" min="0" name="compare_at_price" value="{{ old('compare_at_price') }}" class="adm-input">
                            @error('compare_at_price')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="adm-form-grid">
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-unit">{{ __('partner/products/index.unit_label') }}</label>
                            <input id="new-product-unit" type="text" name="unit_label" value="{{ old('unit_label') }}" required class="adm-input" placeholder="{{ __('partner/products/index.unit_placeholder') }}">
                            @error('unit_label')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="new-product-stock">{{ __('partner/products/index.stock_quantity') }}</label>
                            <input id="new-product-stock" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required class="adm-input">
                            @error('stock_quantity')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="new-product-short">{{ __('partner/products/index.short_description') }}</label>
                        <input id="new-product-short" type="text" name="short_description" value="{{ old('short_description') }}" maxlength="280" class="adm-input">
                        @error('short_description')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="new-product-description">{{ __('partner/products/index.description') }}</label>
                        <textarea id="new-product-description" name="description" rows="3" class="adm-textarea">{{ old('description') }}</textarea>
                        @error('description')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <input type="hidden" name="low_stock_threshold" value="10">
                    <label class="adm-check" style="margin-bottom: 12px;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> {{ __('partner/products/index.visible_storefront') }}
                    </label>
                    <button type="submit" class="adm-btn adm-btn-primary adm-btn-block" @disabled(! $store->isApproved())>
                        <x-icon name="plus" :size="15" /> {{ __('partner/products/index.add_product') }}
                    </button>
                </form>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/products/index.new_category_heading') }}</h3>
                        <p>{{ __('partner/products/index.new_category_note') }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('partner.categories.store') }}">
                    @csrf
                    <div class="adm-field">
                        <label class="adm-label" for="new-category-name">{{ __('partner/products/index.category_name') }}</label>
                        <input id="new-category-name" type="text" name="name" required class="adm-input" placeholder="{{ __('partner/products/index.category_placeholder') }}">
                        @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="adm-btn adm-btn-light adm-btn-block" @disabled(! $store->isApproved())>
                        <x-icon name="layers" :size="15" /> {{ __('partner/products/index.create_category') }}
                    </button>
                </form>
            </section>
        </div>
    </div>
@endsection

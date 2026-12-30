@extends('layouts.admin')
@section('title', $product->exists ? __('admin/products/form.title_edit') : __('admin/products/form.title_new'))
@section('section', __('admin/products/form.section'))
@section('heading', $product->exists ? __('admin/products/form.heading_edit') : __('admin/products/form.heading_new'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ $product->exists ? $product->displayName() : __('admin/products/form.create_heading') }}</h2>
            <p>{{ $product->exists ? __('admin/products/form.edit_subtitle') : __('admin/products/form.create_subtitle') }}</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn-light">{{ __('admin/products/form.back') }}</a>
    </div>

    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="adm-card" style="max-width: 960px;">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <div class="adm-section-label">{{ __('admin/products/form.basics') }}</div>
        <div class="adm-form-grid">
            <div class="adm-field">
                <label class="adm-label" for="name">{{ __('admin/products/form.product_name') }}</label>
                <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required class="adm-input">
                @error('name')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
            <div class="adm-field">
                <label class="adm-label" for="sku">{{ __('admin/products/form.sku') }}</label>
                <input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="adm-input">
                @error('sku')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
            <div class="adm-field">
                <label class="adm-label" for="category_id">{{ __('admin/products/form.category') }}</label>
                <select id="category_id" name="category_id" required class="adm-select">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->displayName() }}</option>
                    @endforeach
                </select>
                @error('category_id')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
            <div class="adm-field">
                <label class="adm-label" for="brand_id">{{ __('admin/products/form.brand') }}</label>
                <select id="brand_id" name="brand_id" class="adm-select">
                    <option value="">{{ __('admin/products/form.none') }}</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" @selected((int) old('brand_id', $product->brand_id) === $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
                @error('brand_id')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
            <div class="adm-field">
                <label class="adm-label" for="barcode">{{ __('admin/products/form.barcode') }}</label>
                <input id="barcode" type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}" class="adm-input">
                @error('barcode')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
            <div class="adm-field">
                <label class="adm-label" for="origin">{{ __('admin/products/form.origin') }}</label>
                <input id="origin" type="text" name="origin" value="{{ old('origin', $product->origin) }}" placeholder="{{ __('admin/products/form.origin_placeholder') }}" class="adm-input">
                @error('origin')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="adm-section-label">{{ __('admin/products/form.pricing') }}</div>
        <div class="adm-form-grid-3">
            <div class="adm-field">
                <label class="adm-label" for="price">{{ __('admin/products/form.price', ['currency' => __('common.currency_symbol')]) }}</label>
                <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required class="adm-input">
                @error('price')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
            <div class="adm-field">
                <label class="adm-label" for="compare_at_price">{{ __('admin/products/form.compare_price', ['currency' => __('common.currency_symbol')]) }}</label>
                <input id="compare_at_price" type="number" step="0.01" min="0" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="adm-input">
                <span class="adm-hint">{{ __('admin/products/form.compare_hint') }}</span>
                @error('compare_at_price')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
            <div class="adm-field">
                <label class="adm-label" for="cost_price">{{ __('admin/products/form.cost_price', ['currency' => __('common.currency_symbol')]) }}</label>
                <input id="cost_price" type="number" step="0.01" min="0" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" class="adm-input">
                <span class="adm-hint">{{ __('admin/products/form.cost_hint') }}</span>
                @error('cost_price')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="adm-section-label">{{ __('admin/products/form.inventory') }}</div>
        <div class="adm-form-grid">
            <div class="adm-field">
                <label class="adm-label" for="unit_label">{{ __('admin/products/form.unit_label') }}</label>
                <input id="unit_label" type="text" name="unit_label" value="{{ old('unit_label', $product->unit_label) }}" placeholder="{{ __('admin/products/form.unit_placeholder') }}" required class="adm-input">
                @error('unit_label')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
            <div class="adm-field">
                <label class="adm-label" for="stock_quantity">{{ __('admin/products/form.stock_quantity') }}</label>
                <input id="stock_quantity" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required class="adm-input">
                @error('stock_quantity')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
            <div class="adm-field">
                <label class="adm-label" for="low_stock_threshold">{{ __('admin/products/form.low_stock_threshold') }}</label>
                <input id="low_stock_threshold" type="number" min="0" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 10) }}" required class="adm-input">
                @error('low_stock_threshold')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
            <div class="adm-field">
                <label class="adm-label" for="weight_grams">{{ __('admin/products/form.weight') }}</label>
                <input id="weight_grams" type="number" min="0" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams) }}" class="adm-input">
                @error('weight_grams')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="adm-field">
            <label class="adm-label" for="storage_instructions">{{ __('admin/products/form.storage_instructions') }}</label>
            <textarea id="storage_instructions" name="storage_instructions" rows="2" maxlength="500" class="adm-textarea" placeholder="{{ __('admin/products/form.storage_placeholder') }}">{{ old('storage_instructions', $product->storage_instructions) }}</textarea>
            @error('storage_instructions')<span class="adm-error">{{ $message }}</span>@enderror
        </div>

        <div class="adm-section-label">{{ __('admin/products/form.merchandising') }}</div>
        <div class="adm-form-grid">
            <div class="adm-field">
                <label class="adm-label" for="badge">{{ __('admin/products/form.badge') }}</label>
                <select id="badge" name="badge" class="adm-select">
                    <option value="">{{ __('admin/products/form.no_badge') }}</option>
                    @foreach(\App\Enums\ProductBadge::cases() as $badge)
                        <option value="{{ $badge->value }}" @selected(old('badge', $product->badge?->value) === $badge->value)>{{ $badge->label() }}</option>
                    @endforeach
                </select>
                @error('badge')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
            <div class="adm-field">
                <label class="adm-label" for="flash_ends_at">{{ __('admin/products/form.flash_ends_at') }}</label>
                <input id="flash_ends_at" type="datetime-local" name="flash_ends_at" value="{{ old('flash_ends_at', $product->flash_ends_at?->format('Y-m-d\TH:i')) }}" class="adm-input">
                <span class="adm-hint">{{ __('admin/products/form.flash_hint') }}</span>
                @error('flash_ends_at')<span class="adm-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="adm-field">
            <label class="adm-label" for="image">{{ __('admin/products/form.image') }}</label>
            @if($product->image_path)
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                    <img src="{{ product_image_url($product->image_path) }}" alt="" class="adm-thumb" style="width: 64px; height: 64px;">
                    <span class="adm-hint">{{ $product->image_path }}</span>
                </div>
            @endif
            <input id="image" type="file" name="image" accept="image/*" class="adm-input">
            <span class="adm-hint">{{ __('admin/products/form.image_hint') }}</span>
            @error('image')<span class="adm-error">{{ $message }}</span>@enderror
        </div>

        <div class="adm-check-row">
            <label class="adm-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> {{ __('admin/products/form.active_storefront') }}</label>
            <label class="adm-check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> {{ __('admin/products/form.featured') }}</label>
            <label class="adm-check"><input type="checkbox" name="is_flash_deal" value="1" @checked(old('is_flash_deal', $product->is_flash_deal))> {{ __('admin/products/form.flash_deal') }}</label>
        </div>

        <div class="adm-section-label">{{ __('admin/products/form.description') }}</div>
        <div class="adm-field">
            <label class="adm-label" for="short_description">{{ __('admin/products/form.short_description') }}</label>
            <input id="short_description" type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" maxlength="280" class="adm-input">
            @error('short_description')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
        <div class="adm-field">
            <label class="adm-label" for="description">{{ __('admin/products/form.full_description') }}</label>
            <textarea id="description" name="description" rows="4" class="adm-textarea">{{ old('description', $product->description) }}</textarea>
            @error('description')<span class="adm-error">{{ $message }}</span>@enderror
        </div>

        <div class="adm-toolbar">
            <button type="submit" class="adm-btn adm-btn-primary">{{ $product->exists ? __('admin/products/form.save_changes') : __('admin/products/form.create_product') }}</button>
            <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn-light">{{ __('admin/products/form.cancel') }}</a>
        </div>
    </form>
@endsection

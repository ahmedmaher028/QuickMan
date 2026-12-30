@php
    $isEdit = (bool) ($bundle?->exists);
    $selectedIds = collect(old('product_ids', $isEdit ? $bundle->products->pluck('id')->all() : []))->map(fn ($id) => (int) $id);
    $quantities = old('quantities', $isEdit
        ? $bundle->products->mapWithKeys(fn ($product) => [$product->id => (int) ($product->pivot->quantity ?? 1)])->all()
        : []);
    $startsAtValue = old('starts_at', $isEdit ? $bundle->starts_at?->format('Y-m-d\TH:i') : null);
    $endsAtValue = old('ends_at', $isEdit ? $bundle->ends_at?->format('Y-m-d\TH:i') : null);
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.bundles.update', $bundle) : route('admin.bundles.store') }}">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="adm-field">
        <label class="adm-label" for="bundle-name">{{ __('admin/bundles/_form.offer_name') }}</label>
        <input id="bundle-name" type="text" name="name" value="{{ old('name', $isEdit ? $bundle->name : '') }}" required class="adm-input">
        @error('name')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    <div class="adm-field">
        <label class="adm-label" for="bundle-tagline">{{ __('admin/bundles/_form.tagline') }}</label>
        <input id="bundle-tagline" type="text" name="tagline" value="{{ old('tagline', $isEdit ? $bundle->tagline : '') }}" class="adm-input">
        @error('tagline')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    <div class="adm-field">
        <label class="adm-label" for="bundle-description">{{ __('admin/bundles/_form.description') }}</label>
        <textarea id="bundle-description" name="description" rows="2" class="adm-textarea">{{ old('description', $isEdit ? $bundle->description : '') }}</textarea>
        @error('description')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    <div class="adm-form-grid">
        <div class="adm-field">
            <label class="adm-label" for="bundle-price">{{ __('admin/bundles/_form.offer_price', ['currency' => __('common.currency_symbol')]) }}</label>
            <input id="bundle-price" type="number" step="0.01" min="1" name="price" value="{{ old('price', $isEdit ? $bundle->price : '') }}" required class="adm-input">
            @error('price')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
        <div class="adm-field">
            <label class="adm-label" for="bundle-compare">{{ __('admin/bundles/_form.compare_value', ['currency' => __('common.currency_symbol')]) }}</label>
            <input id="bundle-compare" type="number" step="0.01" min="0" name="compare_at_price" value="{{ old('compare_at_price', $isEdit ? $bundle->compare_at_price : '') }}" class="adm-input">
            @error('compare_at_price')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
        <div class="adm-field">
            <label class="adm-label" for="bundle-servings">{{ __('admin/bundles/_form.servings') }}</label>
            <input id="bundle-servings" type="number" min="1" max="50" name="servings" value="{{ old('servings', $isEdit ? $bundle->servings : 4) }}" required class="adm-input">
            @error('servings')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
        <div class="adm-field">
            <label class="adm-label" for="bundle-accent">{{ __('admin/bundles/_form.accent_color') }}</label>
            <input id="bundle-accent" type="text" name="accent_color" value="{{ old('accent_color', $isEdit ? $bundle->accent_color : '#1F6F50') }}" class="adm-input">
            @error('accent_color')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="adm-section-label">{{ __('admin/bundles/_form.products_quantities') }}</div>
    <div class="adm-field">
        <div class="adm-offer-products">
            @forelse($products as $product)
                <div class="adm-offer-product">
                    <label class="adm-check adm-offer-product-name">
                        <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" @checked($selectedIds->contains($product->id))>
                        <span>
                            {{ $product->displayName() }}
                            <span class="adm-muted">· {{ format_egp($product->price, false) }} · {{ __('admin/bundles/_form.stock', ['count' => $product->stock_quantity]) }}</span>
                            @if(! $product->is_active)
                                <span class="badge badge-slate">{{ __('admin/bundles/_form.hidden') }}</span>
                            @endif
                        </span>
                    </label>
                    <label class="adm-offer-product-qty-label" for="offer-qty-{{ $product->id }}">{{ __('admin/bundles/_form.qty') }}</label>
                    <input id="offer-qty-{{ $product->id }}" type="number" min="1" max="25" name="quantities[{{ $product->id }}]" value="{{ $quantities[$product->id] ?? 1 }}" class="adm-input adm-offer-product-qty">
                </div>
            @empty
                <p class="adm-empty">{{ __('admin/bundles/_form.no_products') }}</p>
            @endforelse
        </div>
        <span class="adm-hint">{{ __('admin/bundles/_form.products_hint') }}</span>
        @error('product_ids')<span class="adm-error">{{ $message }}</span>@enderror
        @error('product_ids.*')<span class="adm-error">{{ $message }}</span>@enderror
        @error('quantities.*')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    <div class="adm-section-label">{{ __('admin/bundles/_form.schedule_visibility') }}</div>
    <div class="adm-form-grid">
        <div class="adm-field">
            <label class="adm-label" for="bundle-starts">{{ __('admin/bundles/_form.starts_at') }}</label>
            <input id="bundle-starts" type="datetime-local" name="starts_at" value="{{ $startsAtValue }}" class="adm-input">
            <span class="adm-hint">{{ __('admin/bundles/_form.starts_hint') }}</span>
            @error('starts_at')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
        <div class="adm-field">
            <label class="adm-label" for="bundle-ends">{{ __('admin/bundles/_form.ends_at') }}</label>
            <input id="bundle-ends" type="datetime-local" name="ends_at" value="{{ $endsAtValue }}" class="adm-input">
            <span class="adm-hint">{{ __('admin/bundles/_form.ends_hint') }}</span>
            @error('ends_at')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
        <div class="adm-field">
            <label class="adm-label" for="bundle-sort">{{ __('admin/bundles/_form.sort_order') }}</label>
            <input id="bundle-sort" type="number" min="0" max="65535" name="sort_order" value="{{ old('sort_order', $isEdit ? $bundle->sort_order : 0) }}" class="adm-input">
            @error('sort_order')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="adm-check-row">
        <input type="hidden" name="is_active" value="0">
        <label class="adm-check">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $isEdit ? $bundle->is_active : true))>
            {{ __('admin/bundles/_form.active') }}
        </label>
        <input type="hidden" name="is_featured" value="0">
        <label class="adm-check">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $isEdit ? $bundle->is_featured : false))>
            {{ __('admin/bundles/_form.featured_homepage') }}
        </label>
    </div>

    <div class="adm-toolbar">
        <button type="submit" class="adm-btn adm-btn-primary">{{ $isEdit ? __('admin/bundles/_form.save_offer') : __('admin/bundles/_form.create_offer') }}</button>
        @if($isEdit)
            <a href="{{ route('admin.bundles.index') }}" class="adm-btn adm-btn-light">{{ __('admin/bundles/_form.cancel') }}</a>
        @endif
    </div>
</form>

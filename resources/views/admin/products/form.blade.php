@extends('layouts.admin')
@section('title', $product->exists ? 'Edit Product' : 'New Product')
@section('heading', $product->exists ? 'Edit: '.$product->name : 'Create New Product')

@section('content')
    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="adm-card" style="max-width:860px;">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <div class="adm-grid-2">
            <div class="adm-field">
                <label class="adm-label">Product Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="adm-input">
            </div>
            <div class="adm-field">
                <label class="adm-label">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="adm-input">
            </div>
            <div class="adm-field">
                <label class="adm-label">Category</label>
                <select name="category_id" required class="adm-select">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="adm-field">
                <label class="adm-label">Brand</label>
                <select name="brand_id" class="adm-select">
                    <option value="">— None —</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="adm-field">
                <label class="adm-label">Price (EGP)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="adm-input">
            </div>
            <div class="adm-field">
                <label class="adm-label">Compare At Price (EGP)</label>
                <input type="number" step="0.01" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="adm-input">
            </div>
            <div class="adm-field">
                <label class="adm-label">Unit Label</label>
                <input type="text" name="unit_label" value="{{ old('unit_label', $product->unit_label) }}" required class="adm-input">
            </div>
            <div class="adm-field">
                <label class="adm-label">Stock Quantity</label>
                <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required class="adm-input">
            </div>
            <div class="adm-field">
                <label class="adm-label">Low Stock Alert Threshold</label>
                <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" required class="adm-input">
            </div>
            <div class="adm-field">
                <label class="adm-label">Product Image</label>
                <input type="file" name="image" class="adm-input">
            </div>
        </div>

        <div class="adm-field">
            <label class="adm-label">Short Description</label>
            <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="adm-input">
        </div>
        <div class="adm-field">
            <label class="adm-label">Full Description</label>
            <textarea name="description" rows="4" class="adm-textarea">{{ old('description', $product->description) }}</textarea>
        </div>

        <div style="display:flex;gap:18px;margin-bottom:18px;">
            <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Active</label>
            <label><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Featured</label>
            <label><input type="checkbox" name="is_flash_deal" value="1" @checked(old('is_flash_deal', $product->is_flash_deal))> QuickDrop Flash Deal</label>
        </div>

        <div style="display:flex;gap:10px;">
            <button type="submit" class="adm-btn adm-btn-primary">Save Product</button>
            <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn-light">Cancel</a>
        </div>
    </form>
@endsection

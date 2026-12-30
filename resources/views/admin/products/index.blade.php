@extends('layouts.admin')
@section('title', __('admin/products/index.title'))
@section('section', __('admin/products/index.section'))
@section('heading', __('admin/products/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/products/index.page_heading') }}</h2>
            <p>{{ __('admin/products/index.subtitle', ['count' => $products->total()]) }}</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('admin.products.export') }}" class="adm-btn adm-btn-light">{{ __('admin/products/index.export') }}</a>
            <a href="{{ route('admin.products.create') }}" class="adm-btn adm-btn-primary"><x-icon name="plus" :size="15" /> {{ __('admin/products/index.new_product') }}</a>
        </div>
    </div>

    <form method="GET" class="adm-toolbar" style="margin-bottom: 16px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('admin/products/index.search_placeholder') }}" class="adm-input" aria-label="{{ __('admin/products/index.search_aria') }}">
        <select name="category" class="adm-select" aria-label="{{ __('admin/products/index.filter_category_aria') }}">
            <option value="">{{ __('admin/products/index.all_categories') }}</option>
            @foreach($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->displayName() }}</option>
            @endforeach
        </select>
        <select name="brand" class="adm-select" aria-label="{{ __('admin/products/index.filter_brand_aria') }}">
            <option value="">{{ __('admin/products/index.all_brands') }}</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->slug }}" @selected(request('brand') === $brand->slug)>{{ $brand->name }}</option>
            @endforeach
        </select>
        <select name="stock_state" class="adm-select" aria-label="{{ __('admin/products/index.filter_stock_aria') }}">
            <option value="">{{ __('admin/products/index.all_stock') }}</option>
            <option value="in" @selected(request('stock_state') === 'in')>{{ __('admin/products/index.in_stock') }}</option>
            <option value="low" @selected(request('stock_state') === 'low')>{{ __('admin/products/index.low_stock') }}</option>
            <option value="out" @selected(request('stock_state') === 'out')>{{ __('admin/products/index.out_of_stock') }}</option>
        </select>
        <button type="submit" class="adm-btn">{{ __('admin/products/index.filter') }}</button>
        @if(request()->hasAny(['search', 'category', 'brand', 'stock_state']))
            <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn-ghost">{{ __('admin/products/index.clear') }}</a>
        @endif
    </form>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>{{ __('admin/products/index.product') }}</th>
                        <th>{{ __('admin/products/index.sku') }}</th>
                        <th>{{ __('admin/products/index.category') }}</th>
                        <th>{{ __('admin/products/index.price') }}</th>
                        <th>{{ __('admin/products/index.stock') }}</th>
                        <th>{{ __('admin/products/index.status') }}</th>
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
                                        <div class="adm-row-title">{{ $product->displayName() }}</div>
                                        <div class="adm-row-sub">{{ $product->displayUnitLabel() }}@if($product->brand) · {{ $product->brand->name }}@endif</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="adm-code">{{ $product->sku }}</span></td>
                            <td>{{ $product->category?->displayName() }}</td>
                            <td>
                                <strong>{{ format_egp($product->price, false) }}</strong>
                                @if($product->isOnSale())
                                    <div class="adm-row-sub" style="text-decoration: line-through;">{{ format_egp($product->compare_at_price, false) }}</div>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.products.stock', $product) }}" class="adm-inline-form">
                                    @csrf
                                    <input type="number" name="stock_quantity" value="{{ $product->stock_quantity }}" min="0" class="adm-input" aria-label="{{ __('admin/products/index.stock_aria', ['name' => $product->displayName()]) }}">
                                    <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/products/index.save') }}</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                                    @csrf
                                    <button type="submit" class="badge badge-{{ $product->is_active ? 'teal' : 'slate' }} badge-btn">
                                        {{ $product->is_active ? __('admin/products/index.active') : __('admin/products/index.hidden') }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="adm-table-actions">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/products/index.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="{{ __('admin/products/index.delete_confirm', ['name' => $product->displayName()]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">{{ __('admin/products/index.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="adm-empty">{{ __('admin/products/index.empty') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $products->links() }}
@endsection

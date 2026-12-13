@extends('layouts.admin')
@section('title', 'Products & Inventory')
@section('heading', 'Products & Inventory')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px;">
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or SKU..." class="adm-input" style="width:220px;">
            <select name="category" class="adm-select" style="width:170px;">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="stock_state" class="adm-select" style="width:140px;">
                <option value="">All Stock</option>
                <option value="low" @selected(request('stock_state') === 'low')>Low Stock</option>
                <option value="out" @selected(request('stock_state') === 'out')>Out of Stock</option>
                <option value="in" @selected(request('stock_state') === 'in')>In Stock</option>
            </select>
            <button type="submit" class="adm-btn">Filter</button>
        </form>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('admin.products.export') }}" class="adm-btn adm-btn-light">Export CSV</a>
            <a href="{{ route('admin.products.create') }}" class="adm-btn adm-btn-primary">+ New Product</a>
        </div>
    </div>

    <div class="adm-card adm-table-wrap">
        <table class="adm-table">
            <thead><tr><th>Product</th><th>SKU</th><th>Category</th><th>Price</th><th>Stock Control</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            <div style="font-size:12px;color:#64748B;">{{ $product->unit_label }} · {{ $product->brand?->name }}</div>
                        </td>
                        <td><code>{{ $product->sku }}</code></td>
                        <td>{{ $product->category?->name }}</td>
                        <td><strong>{{ format_egp($product->price) }}</strong></td>
                        <td>
                            <form method="POST" action="{{ route('admin.products.stock', $product) }}" style="display:flex;gap:6px;align-items:center;">
                                @csrf
                                <input type="number" name="stock_quantity" value="{{ $product->stock_quantity }}" min="0" class="adm-input" style="width:74px;padding:5px 8px;">
                                <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">Save</button>
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                                @csrf
                                <button type="submit" class="badge badge-{{ $product->is_active ? 'teal' : 'slate' }}" style="border:none;cursor:pointer;">
                                    {{ $product->is_active ? 'Active' : 'Hidden' }}
                                </button>
                            </form>
                        </td>
                        <td style="display:flex;gap:6px;">
                            <a href="{{ route('admin.products.edit', $product) }}" class="adm-btn adm-btn-light adm-btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Move product to trash?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Del</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
@endsection

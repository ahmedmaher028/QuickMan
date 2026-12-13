@extends('layouts.admin')
@section('title', 'Chef Bundles')
@section('heading', 'Chef-Curated Bundles')

@section('content')
    <div class="adm-grid-main">
        <div class="adm-card adm-table-wrap">
            <table class="adm-table">
                <thead><tr><th>Bundle</th><th>Price</th><th>Items</th><th></th></tr></thead>
                <tbody>
                    @foreach($bundles as $bundle)
                        <tr>
                            <td><strong>{{ $bundle->name }}</strong><div style="font-size:12px;color:#64748B;">{{ $bundle->tagline }}</div></td>
                            <td><strong>{{ format_egp($bundle->price) }}</strong></td>
                            <td>{{ $bundle->products->count() }} products</td>
                            <td><form method="POST" action="{{ route('admin.bundles.destroy', $bundle) }}">@csrf @method('DELETE')<button class="adm-btn adm-btn-danger adm-btn-sm">Del</button></form></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="adm-card">
            <h3 style="margin-bottom:14px;">Create Bundle</h3>
            <form method="POST" action="{{ route('admin.bundles.store') }}">
                @csrf
                <div class="adm-field"><label class="adm-label">Title</label><input type="text" name="name" required class="adm-input"></div>
                <div class="adm-field"><label class="adm-label">Tagline</label><input type="text" name="tagline" class="adm-input"></div>
                <div class="adm-grid-2">
                    <div class="adm-field"><label class="adm-label">Price</label><input type="number" step="0.01" name="price" required class="adm-input"></div>
                    <div class="adm-field"><label class="adm-label">Servings</label><input type="number" name="servings" value="4" required class="adm-input"></div>
                </div>
                <div class="adm-field">
                    <label class="adm-label">Included Products (Ctrl+Click)</label>
                    <select name="product_ids[]" multiple size="6" required class="adm-select">
                        @foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }} ({{ format_egp($p->price, false) }})</option>@endforeach
                    </select>
                </div>
                <div class="adm-field"><label><input type="checkbox" name="is_featured" value="1" checked> Featured</label></div>
                <button type="submit" class="adm-btn adm-btn-primary">Create Bundle</button>
            </form>
        </div>
    </div>
@endsection

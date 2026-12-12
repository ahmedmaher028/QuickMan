@extends('layouts.admin')
@section('title', 'Brands & Artisans')
@section('heading', 'Brands & Local Artisans')

@section('content')
    <div class="adm-grid-main">
        <div class="adm-card adm-table-wrap">
            <table class="adm-table">
                <thead><tr><th>Brand</th><th>Origin</th><th>Products</th><th>Artisan</th><th></th></tr></thead>
                <tbody>
                    @foreach($brands as $brand)
                        <tr>
                            <td><strong>{{ $brand->name }}</strong></td>
                            <td>{{ $brand->origin_country }}</td>
                            <td>{{ $brand->products_count }}</td>
                            <td><span class="badge badge-{{ $brand->is_local_artisan ? 'orange' : 'slate' }}">{{ $brand->is_local_artisan ? 'Local Artisan' : 'Standard' }}</span></td>
                            <td><form method="POST" action="{{ route('admin.brands.destroy', $brand) }}">@csrf @method('DELETE')<button class="adm-btn adm-btn-danger adm-btn-sm">Del</button></form></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="adm-card">
            <h3 style="margin-bottom:14px;">Add Brand</h3>
            <form method="POST" action="{{ route('admin.brands.store') }}">
                @csrf
                <div class="adm-field"><label class="adm-label">Name</label><input type="text" name="name" required class="adm-input"></div>
                <div class="adm-field"><label class="adm-label">Origin Country</label><input type="text" name="origin_country" value="Egypt" required class="adm-input"></div>
                <div class="adm-field"><label class="adm-label">Description</label><textarea name="description" rows="3" class="adm-textarea"></textarea></div>
                <div class="adm-field"><label><input type="checkbox" name="is_local_artisan" value="1"> Local Artisan Partner</label></div>
                <button type="submit" class="adm-btn adm-btn-primary">Add Brand</button>
            </form>
        </div>
    </div>
@endsection

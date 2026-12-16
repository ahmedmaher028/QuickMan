@extends('layouts.admin')
@section('title', 'Brands')
@section('section', 'Catalog')
@section('heading', 'Brands & artisans')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Brands</h2>
            <p>Suppliers, bakeries and local producers attached to products.</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr><th>Brand</th><th>Origin</th><th>Products</th><th>Type</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($brands as $brand)
                            <tr>
                                <td>
                                    <div class="adm-row-title">{{ $brand->name }}</div>
                                    @if($brand->description)
                                        <div class="adm-row-sub">{{ \Illuminate\Support\Str::limit($brand->description, 70) }}</div>
                                    @endif
                                </td>
                                <td>{{ $brand->origin_country }}</td>
                                <td>{{ $brand->products_count }}</td>
                                <td>
                                    <span class="badge badge-{{ $brand->is_local_artisan ? 'orange' : 'slate' }}">
                                        {{ $brand->is_local_artisan ? 'Local artisan' : 'Standard' }}
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" data-confirm="Delete brand {{ $brand->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="adm-empty">No brands added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Add brand</h3>
                    <p>Create a supplier or artisan profile.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.brands.store') }}">
                @csrf
                <div class="adm-field">
                    <label class="adm-label" for="brand-name">Name</label>
                    <input id="brand-name" type="text" name="name" value="{{ old('name') }}" required class="adm-input">
                    @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="brand-origin">Origin country</label>
                    <input id="brand-origin" type="text" name="origin_country" value="{{ old('origin_country', 'Egypt') }}" required class="adm-input">
                    @error('origin_country')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="brand-description">Description</label>
                    <textarea id="brand-description" name="description" rows="3" class="adm-textarea">{{ old('description') }}</textarea>
                    @error('description')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-check-row">
                    <label class="adm-check"><input type="checkbox" name="is_local_artisan" value="1" @checked(old('is_local_artisan'))> Local artisan partner</label>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">Add brand</button>
            </form>
        </section>
    </div>

    {{ $brands->links() }}
@endsection

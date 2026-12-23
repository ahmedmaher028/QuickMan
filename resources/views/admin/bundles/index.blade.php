@extends('layouts.admin')
@section('title', 'Bundles')
@section('section', 'Catalog')
@section('heading', 'Bundles')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Curated bundles</h2>
            <p>Ready-made bundles customers can add to their cart in one click.</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr><th>Bundle</th><th>Price</th><th>Items</th><th>Serves</th><th>Visibility</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($bundles as $bundle)
                            <tr>
                                <td>
                                    <div class="adm-row-title">{{ $bundle->name }}</div>
                                    @if($bundle->tagline)
                                        <div class="adm-row-sub">{{ $bundle->tagline }}</div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ format_egp($bundle->price, false) }}</strong>
                                    @if($bundle->compare_at_price)
                                        <div class="adm-row-sub" style="text-decoration: line-through;">{{ format_egp($bundle->compare_at_price, false) }}</div>
                                    @endif
                                </td>
                                <td>{{ $bundle->products->count() }}</td>
                                <td>{{ $bundle->servings }}</td>
                                <td><span class="badge badge-{{ $bundle->is_active ? 'teal' : 'slate' }}">{{ $bundle->is_active ? 'Active' : 'Hidden' }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('admin.bundles.destroy', $bundle) }}" data-confirm="Delete bundle {{ $bundle->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="adm-empty">No bundles yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Create bundle</h3>
                    <p>Pick at least two products.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.bundles.store') }}">
                @csrf
                <div class="adm-field">
                    <label class="adm-label" for="bundle-name">Name</label>
                    <input id="bundle-name" type="text" name="name" value="{{ old('name') }}" required class="adm-input">
                    @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="bundle-tagline">Tagline</label>
                    <input id="bundle-tagline" type="text" name="tagline" value="{{ old('tagline') }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="bundle-description">Description</label>
                    <textarea id="bundle-description" name="description" rows="2" class="adm-textarea">{{ old('description') }}</textarea>
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="bundle-price">Price (EGP)</label>
                        <input id="bundle-price" type="number" step="0.01" min="1" name="price" value="{{ old('price') }}" required class="adm-input">
                        @error('price')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="bundle-compare">Compare-at price</label>
                        <input id="bundle-compare" type="number" step="0.01" min="0" name="compare_at_price" value="{{ old('compare_at_price') }}" class="adm-input">
                        @error('compare_at_price')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="bundle-servings">Servings</label>
                        <input id="bundle-servings" type="number" min="1" max="50" name="servings" value="{{ old('servings', 4) }}" required class="adm-input">
                        @error('servings')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="bundle-accent">Accent color</label>
                        <input id="bundle-accent" type="text" name="accent_color" value="{{ old('accent_color', '#1F6F50') }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-field">
                    <span class="adm-label">Included products</span>
                    <div class="adm-checkbox-list">
                        @php $selectedProducts = collect(old('product_ids', []))->map(fn ($id) => (int) $id); @endphp
                        @foreach($products as $product)
                            <label class="adm-check">
                                <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" @checked($selectedProducts->contains($product->id))>
                                <span>{{ $product->name }} <span class="adm-muted">· {{ format_egp($product->price, false) }}</span></span>
                            </label>
                        @endforeach
                    </div>
                    @error('product_ids')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-check-row">
                    <label class="adm-check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))> Featured</label>
                    <label class="adm-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Active</label>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">Create bundle</button>
            </form>
        </section>
    </div>
@endsection

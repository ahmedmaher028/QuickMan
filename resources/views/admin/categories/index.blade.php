@extends('layouts.admin')
@section('title', 'Categories')
@section('section', 'Catalog')
@section('heading', 'Categories')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Product categories</h2>
            <p>Departments shown across the storefront navigation and homepage.</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr><th>Category</th><th>Slug</th><th>Parent</th><th>Products</th><th>Featured</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>
                                    <div class="adm-cell-main" style="min-width: 150px;">
                                        <span style="width: 12px; height: 12px; border-radius: 4px; background: {{ $category->color_hex ?: '#1f6f50' }}; flex-shrink: 0;"></span>
                                        <div>
                                            <div class="adm-row-title">{{ $category->name }}</div>
                                            <div class="adm-row-sub">Order {{ $category->sort_order }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="adm-code">{{ $category->slug }}</span></td>
                                <td>{{ $category->parent?->name ?? '—' }}</td>
                                <td>{{ $category->products_count }}</td>
                                <td><span class="badge badge-{{ $category->is_featured ? 'teal' : 'slate' }}">{{ $category->is_featured ? 'Featured' : 'Standard' }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete category {{ $category->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="adm-empty">No categories yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Add category</h3>
                    <p>Group products into a department.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="adm-field">
                    <label class="adm-label" for="cat-name">Name</label>
                    <input id="cat-name" type="text" name="name" value="{{ old('name') }}" required class="adm-input">
                    @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="cat-parent">Parent category</label>
                    <select id="cat-parent" name="parent_id" class="adm-select">
                        <option value="">None (top level)</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}" @selected((int) old('parent_id') === $parent->id)>{{ $parent->name }}</option>
                        @endforeach
                    </select>
                    @error('parent_id')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="cat-description">Description</label>
                    <textarea id="cat-description" name="description" rows="2" class="adm-textarea">{{ old('description') }}</textarea>
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="cat-color">Accent color</label>
                        <input id="cat-color" type="text" name="color_hex" value="{{ old('color_hex', '#1F6F50') }}" class="adm-input">
                        @error('color_hex')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="cat-sort">Sort order</label>
                        <input id="cat-sort" type="number" min="0" name="sort_order" value="{{ old('sort_order', 0) }}" class="adm-input">
                        @error('sort_order')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-check-row">
                    <label class="adm-check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))> Featured on homepage</label>
                    <label class="adm-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Active</label>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">Create category</button>
            </form>
        </section>
    </div>

    {{ $categories->links() }}
@endsection

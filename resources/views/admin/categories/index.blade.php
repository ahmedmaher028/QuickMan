@extends('layouts.admin')
@section('title', __('admin/categories/index.title'))
@section('section', __('admin/categories/index.section'))
@section('heading', __('admin/categories/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/categories/index.page_heading') }}</h2>
            <p>{{ __('admin/categories/index.subtitle') }}</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr><th>{{ __('admin/categories/index.category') }}</th><th>{{ __('admin/categories/index.slug') }}</th><th>{{ __('admin/categories/index.parent') }}</th><th>{{ __('admin/categories/index.products') }}</th><th>{{ __('admin/categories/index.featured') }}</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>
                                    <div class="adm-cell-main" style="min-width: 150px;">
                                        <span style="width: 12px; height: 12px; border-radius: 4px; background: {{ $category->color_hex ?: '#1f6f50' }}; flex-shrink: 0;"></span>
                                        <div>
                                            <div class="adm-row-title">{{ $category->displayName() }}</div>
                                            <div class="adm-row-sub">{{ __('admin/categories/index.order', ['order' => $category->sort_order]) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="adm-code">{{ $category->slug }}</span></td>
                                <td>{{ $category->parent?->displayName() ?? '—' }}</td>
                                <td>{{ $category->products_count }}</td>
                                <td><span class="badge badge-{{ $category->is_featured ? 'teal' : 'slate' }}">{{ $category->is_featured ? __('admin/categories/index.featured') : __('admin/categories/index.standard') }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="{{ __('admin/categories/index.delete_confirm', ['name' => $category->displayName()]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">{{ __('admin/categories/index.delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="adm-empty">{{ __('admin/categories/index.empty') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/categories/index.add_title') }}</h3>
                    <p>{{ __('admin/categories/index.add_sub') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="adm-field">
                    <label class="adm-label" for="cat-name">{{ __('admin/categories/index.name') }}</label>
                    <input id="cat-name" type="text" name="name" value="{{ old('name') }}" required class="adm-input">
                    @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="cat-parent">{{ __('admin/categories/index.parent_category') }}</label>
                    <select id="cat-parent" name="parent_id" class="adm-select">
                        <option value="">{{ __('admin/categories/index.none_top') }}</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}" @selected((int) old('parent_id') === $parent->id)>{{ $parent->displayName() }}</option>
                        @endforeach
                    </select>
                    @error('parent_id')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="cat-description">{{ __('admin/categories/index.description') }}</label>
                    <textarea id="cat-description" name="description" rows="2" class="adm-textarea">{{ old('description') }}</textarea>
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="cat-color">{{ __('admin/categories/index.accent_color') }}</label>
                        <input id="cat-color" type="text" name="color_hex" value="{{ old('color_hex', '#1F6F50') }}" class="adm-input">
                        @error('color_hex')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="cat-sort">{{ __('admin/categories/index.sort_order') }}</label>
                        <input id="cat-sort" type="number" min="0" name="sort_order" value="{{ old('sort_order', 0) }}" class="adm-input">
                        @error('sort_order')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-check-row">
                    <label class="adm-check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))> {{ __('admin/categories/index.featured_homepage') }}</label>
                    <label class="adm-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> {{ __('admin/categories/index.active') }}</label>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">{{ __('admin/categories/index.create_button') }}</button>
            </form>
        </section>
    </div>

    {{ $categories->links() }}
@endsection

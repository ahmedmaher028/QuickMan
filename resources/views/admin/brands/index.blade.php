@extends('layouts.admin')
@section('title', __('admin/brands/index.title'))
@section('section', __('admin/brands/index.section'))
@section('heading', __('admin/brands/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/brands/index.page_heading') }}</h2>
            <p>{{ __('admin/brands/index.subtitle') }}</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr><th>{{ __('admin/brands/index.brand') }}</th><th>{{ __('admin/brands/index.origin') }}</th><th>{{ __('admin/brands/index.products') }}</th><th>{{ __('admin/brands/index.type') }}</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($brands as $brand)
                            <tr>
                                <td>
                                    <div class="adm-row-title">{{ $brand->name }}</div>
                                    @if($brand->description)
                                        <div class="adm-row-sub">{{ \Illuminate\Support\Str::limit($brand->displayDescription(), 70) }}</div>
                                    @endif
                                </td>
                                <td>{{ $brand->displayOriginCountry() }}</td>
                                <td>{{ $brand->products_count }}</td>
                                <td>
                                    <span class="badge badge-{{ $brand->is_local_artisan ? 'orange' : 'slate' }}">
                                        {{ $brand->is_local_artisan ? __('admin/brands/index.local_artisan') : __('admin/brands/index.standard') }}
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" data-confirm="{{ __('admin/brands/index.delete_confirm', ['name' => $brand->name]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">{{ __('admin/brands/index.delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="adm-empty">{{ __('admin/brands/index.empty') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/brands/index.add_title') }}</h3>
                    <p>{{ __('admin/brands/index.add_sub') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.brands.store') }}">
                @csrf
                <div class="adm-field">
                    <label class="adm-label" for="brand-name">{{ __('admin/brands/index.name') }}</label>
                    <input id="brand-name" type="text" name="name" value="{{ old('name') }}" required class="adm-input">
                    @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="brand-origin">{{ __('admin/brands/index.origin_country') }}</label>
                    <input id="brand-origin" type="text" name="origin_country" value="{{ old('origin_country', 'Egypt') }}" required class="adm-input">
                    @error('origin_country')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="brand-description">{{ __('admin/brands/index.description') }}</label>
                    <textarea id="brand-description" name="description" rows="3" class="adm-textarea">{{ old('description') }}</textarea>
                    @error('description')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-check-row">
                    <label class="adm-check"><input type="checkbox" name="is_local_artisan" value="1" @checked(old('is_local_artisan'))> {{ __('admin/brands/index.local_partner') }}</label>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">{{ __('admin/brands/index.add_button') }}</button>
            </form>
        </section>
    </div>

    {{ $brands->links() }}
@endsection

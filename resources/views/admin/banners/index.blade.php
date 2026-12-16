@extends('layouts.admin')
@section('title', 'Banners')
@section('section', 'Marketing')
@section('heading', 'Storefront banners')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Banners & campaigns</h2>
            <p>Hero and promotional cards shown on the homepage.</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Live banners</h3>
                    <p>Toggle visibility or remove campaigns.</p>
                </div>
            </div>

            @forelse($banners as $banner)
                <article class="adm-banner-preview" style="background: {{ $banner->bg_gradient ?: 'linear-gradient(135deg, #16382B 0%, #1F5C43 100%)' }};">
                    <div>
                        <span class="badge badge-{{ $banner->is_active ? 'teal' : 'slate' }}">{{ ucfirst($banner->placement) }} · {{ $banner->is_active ? 'Active' : 'Hidden' }}</span>
                        <h3>{{ $banner->title }}</h3>
                        <p>{{ $banner->subtitle ?: $banner->cta_label.' → '.$banner->cta_url }}</p>
                    </div>
                    <div class="adm-table-actions">
                        <form method="POST" action="{{ route('admin.banners.toggle', $banner) }}">
                            @csrf
                            <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ $banner->is_active ? 'Hide' : 'Show' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" data-confirm="Delete this banner?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="adm-empty">No banners yet. Create one to fill the homepage hero.</p>
            @endforelse
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Publish banner</h3>
                    <p>Add a hero or promotional card.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.banners.store') }}">
                @csrf
                <div class="adm-field">
                    <label class="adm-label" for="banner-title">Headline</label>
                    <input id="banner-title" type="text" name="title" value="{{ old('title') }}" required class="adm-input">
                    @error('title')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="banner-subtitle">Subtitle</label>
                    <input id="banner-subtitle" type="text" name="subtitle" value="{{ old('subtitle') }}" class="adm-input">
                    @error('subtitle')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="banner-badge">Badge text</label>
                        <input id="banner-badge" type="text" name="badge_text" value="{{ old('badge_text') }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="banner-placement">Placement</label>
                        <select id="banner-placement" name="placement" class="adm-select">
                            <option value="hero" @selected(old('placement') === 'hero')>Hero banner</option>
                            <option value="promo" @selected(old('placement') === 'promo')>Promo card</option>
                        </select>
                        @error('placement')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="banner-cta-label">CTA label</label>
                        <input id="banner-cta-label" type="text" name="cta_label" value="{{ old('cta_label', 'Shop now') }}" required class="adm-input">
                        @error('cta_label')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="banner-cta-url">CTA URL</label>
                        <input id="banner-cta-url" type="text" name="cta_url" value="{{ old('cta_url', '/shop') }}" required class="adm-input">
                        @error('cta_url')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="banner-gradient">Background gradient CSS</label>
                    <input id="banner-gradient" type="text" name="bg_gradient" value="{{ old('bg_gradient', 'linear-gradient(135deg, #16382B 0%, #1F5C43 62%, #2F7D5A 100%)') }}" class="adm-input">
                    @error('bg_gradient')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="banner-sort">Sort order</label>
                    <input id="banner-sort" type="number" min="0" name="sort_order" value="{{ old('sort_order', 0) }}" class="adm-input">
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">Publish banner</button>
            </form>
        </section>
    </div>
@endsection

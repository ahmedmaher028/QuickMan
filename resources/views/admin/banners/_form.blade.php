@php
    use App\Models\Banner;

    $isEdit = (bool) ($banner?->exists);
    $startsAtValue = old('starts_at', $isEdit ? $banner->starts_at?->format('Y-m-d\TH:i') : null);
    $endsAtValue = old('ends_at', $isEdit ? $banner->ends_at?->format('Y-m-d\TH:i') : null);
    $selectedPlacement = old('placement', $isEdit ? $banner->placement : 'promo');
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" enctype="multipart/form-data">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="adm-field">
        <label class="adm-label" for="banner-title">Headline</label>
        <input id="banner-title" type="text" name="title" value="{{ old('title', $isEdit ? $banner->title : '') }}" required maxlength="180" class="adm-input">
        @error('title')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    <div class="adm-field">
        <label class="adm-label" for="banner-subtitle">Subtitle</label>
        <input id="banner-subtitle" type="text" name="subtitle" value="{{ old('subtitle', $isEdit ? $banner->subtitle : '') }}" maxlength="280" class="adm-input">
        @error('subtitle')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    <div class="adm-form-grid">
        <div class="adm-field">
            <label class="adm-label" for="banner-badge">Badge text</label>
            <input id="banner-badge" type="text" name="badge_text" value="{{ old('badge_text', $isEdit ? $banner->badge_text : '') }}" maxlength="60" class="adm-input">
            @error('badge_text')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
        <div class="adm-field">
            <label class="adm-label" for="banner-placement">Placement</label>
            <select id="banner-placement" name="placement" class="adm-select">
                @foreach(Banner::PLACEMENTS as $value => $label)
                    <option value="{{ $value }}" @selected($selectedPlacement === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('placement')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="adm-form-grid">
        <div class="adm-field">
            <label class="adm-label" for="banner-cta-label">CTA label</label>
            <input id="banner-cta-label" type="text" name="cta_label" value="{{ old('cta_label', $isEdit ? $banner->cta_label : 'Shop now') }}" required maxlength="60" class="adm-input">
            @error('cta_label')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
        <div class="adm-field">
            <label class="adm-label" for="banner-cta-url">CTA URL</label>
            <input id="banner-cta-url" type="text" name="cta_url" value="{{ old('cta_url', $isEdit ? $banner->cta_url : '/shop') }}" required maxlength="255" class="adm-input">
            @error('cta_url')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="adm-field">
        <label class="adm-label" for="banner-gradient">Background gradient CSS</label>
        <input id="banner-gradient" type="text" name="bg_gradient" value="{{ old('bg_gradient', $isEdit ? $banner->bg_gradient : 'linear-gradient(135deg, #16382B 0%, #1F5C43 62%, #2F7D5A 100%)') }}" class="adm-input">
        <span class="adm-hint">Used as the banner background behind text and any uploaded image.</span>
        @error('bg_gradient')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    <div class="adm-field">
        <label class="adm-label" for="banner-image">Banner image</label>
        @if($isEdit && $banner->image_path)
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                <img src="{{ product_image_url($banner->image_path) }}" alt="" class="adm-thumb" style="width: 96px; height: 56px; object-fit: cover;">
                <div>
                    <span class="adm-hint">{{ $banner->image_path }}</span>
                    <label class="adm-check" style="display: flex; margin-top: 4px;">
                        <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))>
                        Remove current image
                    </label>
                </div>
            </div>
        @endif
        <input id="banner-image" type="file" name="image" accept="image/*" class="adm-input">
        <span class="adm-hint">JPG, PNG, GIF or WebP up to 4 MB. Uploading a new image replaces the current one.</span>
        @error('image')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    <div class="adm-section-label">Schedule &amp; order</div>
    <div class="adm-form-grid">
        <div class="adm-field">
            <label class="adm-label" for="banner-starts">Starts at</label>
            <input id="banner-starts" type="datetime-local" name="starts_at" value="{{ $startsAtValue }}" class="adm-input">
            <span class="adm-hint">Leave empty to publish immediately.</span>
            @error('starts_at')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
        <div class="adm-field">
            <label class="adm-label" for="banner-ends">Ends at</label>
            <input id="banner-ends" type="datetime-local" name="ends_at" value="{{ $endsAtValue }}" class="adm-input">
            <span class="adm-hint">Leave empty to keep running.</span>
            @error('ends_at')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
        <div class="adm-field">
            <label class="adm-label" for="banner-sort">Sort order</label>
            <input id="banner-sort" type="number" min="0" max="65535" name="sort_order" value="{{ old('sort_order', $isEdit ? $banner->sort_order : 0) }}" class="adm-input">
            <span class="adm-hint">Lower numbers appear first in their placement.</span>
            @error('sort_order')<span class="adm-error">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="adm-check-row">
        <input type="hidden" name="is_active" value="0">
        <label class="adm-check">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $isEdit ? $banner->is_active : true))>
            Active
        </label>
    </div>

    <div class="adm-toolbar">
        <button type="submit" class="adm-btn adm-btn-primary">{{ $isEdit ? 'Save changes' : 'Publish banner' }}</button>
        @if($isEdit)
            <a href="{{ route('admin.banners.index') }}" class="adm-btn adm-btn-light">Cancel</a>
        @endif
    </div>
</form>

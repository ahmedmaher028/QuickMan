@extends('layouts.admin')
@section('title', 'Banners & Campaigns')
@section('heading', 'Storefront Banners & Campaigns')

@section('content')
    <div class="adm-grid-main">
        <div class="adm-card">
            @foreach($banners as $banner)
                <div style="border-radius:14px;padding:18px;color:#fff;background:{{ $banner->bg_gradient }};margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;gap:12px;">
                    <div>
                        <span class="badge" style="background:rgba(255,255,255,0.2);color:#fff;">{{ strtoupper($banner->placement) }}</span>
                        <h4 style="margin:6px 0 4px;">{{ $banner->title }}</h4>
                        <div style="font-size:12.5px;opacity:0.9;">{{ $banner->cta_label }} → {{ $banner->cta_url }}</div>
                    </div>
                    <div style="display:flex;gap:6px;">
                        <form method="POST" action="{{ route('admin.banners.toggle', $banner) }}">@csrf<button class="adm-btn adm-btn-light adm-btn-sm">{{ $banner->is_active ? 'Hide' : 'Show' }}</button></form>
                        <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}">@csrf @method('DELETE')<button class="adm-btn adm-btn-danger adm-btn-sm">Del</button></form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="adm-card">
            <h3 style="margin-bottom:14px;">Publish Banner</h3>
            <form method="POST" action="{{ route('admin.banners.store') }}">
                @csrf
                <div class="adm-field"><label class="adm-label">Headline</label><input type="text" name="title" required class="adm-input"></div>
                <div class="adm-field"><label class="adm-label">Subtitle</label><input type="text" name="subtitle" class="adm-input"></div>
                <div class="adm-grid-2">
                    <div class="adm-field"><label class="adm-label">CTA Label</label><input type="text" name="cta_label" value="Shop Now" required class="adm-input"></div>
                    <div class="adm-field"><label class="adm-label">CTA URL</label><input type="text" name="cta_url" value="/shop" required class="adm-input"></div>
                </div>
                <div class="adm-field"><label class="adm-label">Placement</label><select name="placement" class="adm-select"><option value="hero">Hero Banner</option><option value="promo">Promo Card</option></select></div>
                <button type="submit" class="adm-btn adm-btn-primary">Publish Banner</button>
            </form>
        </div>
    </div>
@endsection

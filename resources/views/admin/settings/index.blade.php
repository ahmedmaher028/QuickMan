@extends('layouts.admin')
@section('title', 'Store Settings')
@section('section', 'Operations')
@section('heading', 'Store settings')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Operations settings</h2>
            <p>Delivery fees, QuickPass rules and storefront copy. Changes take effect immediately.</p>
        </div>
        <div class="adm-toolbar">
            <form method="POST" action="{{ route('admin.settings.clear-cache') }}" data-confirm="Flush all application caches and warm the catalog cache?">
                @csrf
                <button type="submit" class="adm-btn adm-btn-light">Flush &amp; warm caches</button>
            </form>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="adm-card" style="max-width: 920px;">
        @csrf

        @forelse($groupedSettings as $group => $items)
            <div class="adm-setting-group">
                <div class="adm-setting-group-title">{{ Str::headline($group) }}</div>
                <div class="adm-form-grid">
                    @foreach($items as $setting)
                        <div class="adm-field">
                            <label class="adm-label" for="setting-{{ $setting->key }}">{{ $setting->label ?? Str::headline($setting->key) }}</label>
                            @if($setting->type === 'boolean')
                                <select id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]" class="adm-select">
                                    <option value="1" @selected((string) $setting->value === '1')>Enabled</option>
                                    <option value="0" @selected((string) $setting->value !== '1')>Disabled</option>
                                </select>
                            @else
                                <input id="setting-{{ $setting->key }}" type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="adm-input">
                            @endif
                            @if($setting->description)
                                <span class="adm-hint">{{ $setting->description }}</span>
                            @endif
                            <span class="adm-hint" style="font-family: ui-monospace, monospace;">{{ $setting->key }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="adm-empty">No settings defined yet.</p>
        @endforelse

        <button type="submit" class="adm-btn adm-btn-primary">Save settings</button>
    </form>
@endsection

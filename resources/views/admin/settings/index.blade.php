@extends('layouts.admin')
@section('title', __('admin/settings/index.title'))
@section('section', __('admin/settings/index.section'))
@section('heading', __('admin/settings/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/settings/index.page_heading') }}</h2>
            <p>{{ __('admin/settings/index.subtitle') }}</p>
        </div>
        <div class="adm-toolbar">
            <form method="POST" action="{{ route('admin.settings.clear-cache') }}" data-confirm="{{ __('admin/settings/index.clear_confirm') }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-light">{{ __('admin/settings/index.clear_cache') }}</button>
            </form>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="adm-card" style="max-width: 920px;">
        @csrf

        @forelse($groupedSettings as $group => $items)
            <div class="adm-setting-group">
                <div class="adm-setting-group-title">{{ \Illuminate\Support\Facades\Lang::has('admin/settings/index.group_'.$group) ? __('admin/settings/index.group_'.$group) : Str::headline($group) }}</div>
                <div class="adm-form-grid">
                    @foreach($items as $setting)
                        <div class="adm-field">
                            @php
                            $labelKey = 'admin/settings/index.label_'.$setting->key;
                            $descKey = 'admin/settings/index.desc_'.$setting->key;
                            $settingLabel = \Illuminate\Support\Facades\Lang::has($labelKey) ? __($labelKey, ['currency' => __('common.currency_symbol')]) : ($setting->label ?? Str::headline($setting->key));
                            $settingDesc = \Illuminate\Support\Facades\Lang::has($descKey) ? __($descKey) : $setting->description;
                        @endphp
                            <label class="adm-label" for="setting-{{ $setting->key }}">{{ $settingLabel }}</label>
                            @if($setting->type === 'boolean')
                                <select id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]" class="adm-select">
                                    <option value="1" @selected((string) $setting->value === '1')>{{ __('admin/settings/index.enabled') }}</option>
                                    <option value="0" @selected((string) $setting->value !== '1')>{{ __('admin/settings/index.disabled') }}</option>
                                </select>
                            @else
                                <input id="setting-{{ $setting->key }}" type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="adm-input">
                            @endif
                            @if($settingDesc)
                                <span class="adm-hint">{{ $settingDesc }}</span>
                            @endif
                            <span class="adm-hint" style="font-family: ui-monospace, monospace;">{{ $setting->key }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="adm-empty">{{ __('admin/settings/index.empty') }}</p>
        @endforelse

        <button type="submit" class="adm-btn adm-btn-primary">{{ __('admin/settings/index.save_settings') }}</button>
    </form>
@endsection

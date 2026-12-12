@extends('layouts.admin')
@section('title', 'Store Settings')
@section('heading', 'Store Settings & Operations')

@section('content')
    <div style="display:flex;justify-content:flex-end;margin-bottom:16px;">
        <form method="POST" action="{{ route('admin.settings.clear-cache') }}">
            @csrf
            <button type="submit" class="adm-btn adm-btn-light">↻ Flush &amp; Warm Caches</button>
        </form>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="adm-card" style="max-width:860px;">
        @csrf
        @foreach($groupedSettings as $group => $items)
            <h3 style="text-transform:capitalize;margin:{{ $loop->first ? '0' : '22px' }} 0 12px;border-bottom:1px solid #F1F5F9;padding-bottom:6px;">{{ $group }} Settings</h3>
            <div class="adm-grid-2">
                @foreach($items as $setting)
                    <div class="adm-field">
                        <label class="adm-label">{{ $setting->label ?? $setting->key }}</label>
                        @if($setting->type === 'boolean')
                            <select name="settings[{{ $setting->key }}]" class="adm-select">
                                <option value="1" @selected($setting->value === '1')>Enabled</option>
                                <option value="0" @selected($setting->value !== '1')>Disabled</option>
                            </select>
                        @else
                            <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="adm-input">
                        @endif
                        @if($setting->description)<div style="font-size:11.5px;color:#64748B;margin-top:3px;">{{ $setting->description }}</div>@endif
                    </div>
                @endforeach
            </div>
        @endforeach
        <button type="submit" class="adm-btn adm-btn-primary">Save Settings</button>
    </form>
@endsection

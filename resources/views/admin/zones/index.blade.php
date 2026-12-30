@extends('layouts.admin')
@section('title', __('admin/zones/index.title'))
@section('section', __('admin/zones/index.section'))
@section('heading', __('admin/zones/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/zones/index.page_heading') }}</h2>
            <p>{{ __('admin/zones/index.subtitle') }}</p>
        </div>
        <div class="adm-toolbar">
            <form method="POST" action="{{ route('admin.zones.generate-slots') }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-light">
                    <x-icon name="clock" :size="15" /> {{ __('admin/zones/index.generate_slots') }}
                </button>
            </form>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>{{ __('admin/zones/index.hub') }}</th>
                            <th>{{ __('admin/zones/index.zone') }}</th>
                            <th>{{ __('admin/zones/index.city') }}</th>
                            <th>{{ __('admin/zones/index.eta') }}</th>
                            <th>{{ __('admin/zones/index.fee') }}</th>
                            <th>{{ __('admin/zones/index.free_over') }}</th>
                            <th>{{ __('admin/zones/index.slots') }}</th>
                            <th>{{ __('admin/zones/index.orders') }}</th>
                            <th>{{ __('admin/zones/index.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($zones as $zone)
                            <tr>
                                <td><span class="adm-code">{{ $zone->hub_code }}</span></td>
                                <td>
                                    <div class="adm-row-title">{{ $zone->displayName() }}</div>
                                    <div class="adm-row-sub">{{ $zone->displayHubName() }}</div>
                                </td>
                                <td>{{ $zone->displayCity() }}</td>
                                <td>{{ __('admin/zones/index.eta_value', ['count' => $zone->eta_minutes]) }}</td>
                                <td>{{ format_egp($zone->delivery_fee, false) }}</td>
                                <td>{{ format_egp($zone->free_delivery_threshold, false) }}</td>
                                <td>{{ $zone->delivery_slots_count }}</td>
                                <td>{{ $zone->orders_count }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.zones.toggle', $zone) }}">
                                        @csrf
                                        <button type="submit" class="badge badge-{{ $zone->is_active ? 'teal' : 'rose' }} badge-btn">
                                            {{ $zone->is_active ? __('admin/zones/index.live') : __('admin/zones/index.paused') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="adm-empty">{{ __('admin/zones/index.empty') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/zones/index.add_title') }}</h3>
                    <p>{{ __('admin/zones/index.add_sub') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.zones.store') }}">
                @csrf
                <div class="adm-field">
                    <label class="adm-label" for="zone-name">{{ __('admin/zones/index.neighborhood_name') }}</label>
                    <input id="zone-name" type="text" name="name" value="{{ old('name') }}" required class="adm-input">
                    @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="zone-city">{{ __('admin/zones/index.city') }}</label>
                        <input id="zone-city" type="text" name="city" value="{{ old('city', 'Cairo') }}" required class="adm-input">
                        @error('city')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="zone-code">{{ __('admin/zones/index.hub_code') }}</label>
                        <input id="zone-code" type="text" name="hub_code" value="{{ old('hub_code') }}" placeholder="QH-CAI-05" required class="adm-input">
                        @error('hub_code')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="zone-hub">{{ __('admin/zones/index.hub_name') }}</label>
                    <input id="zone-hub" type="text" name="hub_name" value="{{ old('hub_name') }}" placeholder="{{ __('admin/zones/index.hub_placeholder') }}" required class="adm-input">
                    @error('hub_name')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="zone-fee">{{ __('admin/zones/index.delivery_fee', ['currency' => __('common.currency_symbol')]) }}</label>
                        <input id="zone-fee" type="number" step="0.01" min="0" name="delivery_fee" value="{{ old('delivery_fee', 25) }}" required class="adm-input">
                        @error('delivery_fee')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="zone-eta">{{ __('admin/zones/index.eta_minutes') }}</label>
                        <input id="zone-eta" type="number" min="10" max="180" name="eta_minutes" value="{{ old('eta_minutes', 25) }}" required class="adm-input">
                        @error('eta_minutes')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="zone-min">{{ __('admin/zones/index.min_order', ['currency' => __('common.currency_symbol')]) }}</label>
                        <input id="zone-min" type="number" step="0.01" min="0" name="min_order_amount" value="{{ old('min_order_amount', 100) }}" required class="adm-input">
                        @error('min_order_amount')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="zone-free">{{ __('admin/zones/index.free_over_label', ['currency' => __('common.currency_symbol')]) }}</label>
                        <input id="zone-free" type="number" step="0.01" min="0" name="free_delivery_threshold" value="{{ old('free_delivery_threshold', 450) }}" required class="adm-input">
                        @error('free_delivery_threshold')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="zone-notes">{{ __('admin/zones/index.coverage_notes') }}</label>
                    <input id="zone-notes" type="text" name="coverage_notes" value="{{ old('coverage_notes') }}" placeholder="{{ __('admin/zones/index.notes_placeholder') }}" class="adm-input">
                    @error('coverage_notes')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-check-row">
                    <label class="adm-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> {{ __('admin/zones/index.live_immediately') }}</label>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">{{ __('admin/zones/index.add_button') }}</button>
            </form>
        </section>
    </div>
@endsection

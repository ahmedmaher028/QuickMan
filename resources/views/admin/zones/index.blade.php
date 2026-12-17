@extends('layouts.admin')
@section('title', 'Zones & Slots')
@section('section', 'Operations')
@section('heading', 'Delivery zones & slots')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">QuickHub zones</h2>
            <p>Neighborhood delivery areas, fees and QuickDawn morning slot capacity.</p>
        </div>
        <div class="adm-toolbar">
            <form method="POST" action="{{ route('admin.zones.generate-slots') }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-light">
                    <x-icon name="clock" :size="15" /> Generate next 4 days of QuickDawn slots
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
                            <th>Hub</th>
                            <th>Zone</th>
                            <th>City</th>
                            <th>ETA</th>
                            <th>Fee</th>
                            <th>Free over</th>
                            <th>Slots</th>
                            <th>Orders</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($zones as $zone)
                            <tr>
                                <td><span class="adm-code">{{ $zone->hub_code }}</span></td>
                                <td>
                                    <div class="adm-row-title">{{ $zone->name }}</div>
                                    <div class="adm-row-sub">{{ $zone->hub_name }}</div>
                                </td>
                                <td>{{ $zone->city }}</td>
                                <td>{{ $zone->eta_minutes }} min</td>
                                <td>{{ format_egp($zone->delivery_fee, false) }}</td>
                                <td>{{ format_egp($zone->free_delivery_threshold, false) }}</td>
                                <td>{{ $zone->delivery_slots_count }}</td>
                                <td>{{ $zone->orders_count }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.zones.toggle', $zone) }}">
                                        @csrf
                                        <button type="submit" class="badge badge-{{ $zone->is_active ? 'teal' : 'rose' }} badge-btn">
                                            {{ $zone->is_active ? 'Live' : 'Paused' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="adm-empty">No delivery zones configured yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Add delivery zone</h3>
                    <p>Launch a new QuickHub coverage area.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.zones.store') }}">
                @csrf
                <div class="adm-field">
                    <label class="adm-label" for="zone-name">Neighborhood name</label>
                    <input id="zone-name" type="text" name="name" value="{{ old('name') }}" required class="adm-input">
                    @error('name')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="zone-city">City</label>
                        <input id="zone-city" type="text" name="city" value="{{ old('city', 'Cairo') }}" required class="adm-input">
                        @error('city')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="zone-code">Hub code</label>
                        <input id="zone-code" type="text" name="hub_code" value="{{ old('hub_code') }}" placeholder="QH-CAI-05" required class="adm-input">
                        @error('hub_code')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="zone-hub">Hub name</label>
                    <input id="zone-hub" type="text" name="hub_name" value="{{ old('hub_name') }}" placeholder="e.g. Maadi QuickHub" required class="adm-input">
                    @error('hub_name')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="zone-fee">Delivery fee (EGP)</label>
                        <input id="zone-fee" type="number" step="0.01" min="0" name="delivery_fee" value="{{ old('delivery_fee', 25) }}" required class="adm-input">
                        @error('delivery_fee')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="zone-eta">ETA (minutes)</label>
                        <input id="zone-eta" type="number" min="10" max="180" name="eta_minutes" value="{{ old('eta_minutes', 25) }}" required class="adm-input">
                        @error('eta_minutes')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="zone-min">Minimum order (EGP)</label>
                        <input id="zone-min" type="number" step="0.01" min="0" name="min_order_amount" value="{{ old('min_order_amount', 100) }}" required class="adm-input">
                        @error('min_order_amount')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="zone-free">Free delivery over (EGP)</label>
                        <input id="zone-free" type="number" step="0.01" min="0" name="free_delivery_threshold" value="{{ old('free_delivery_threshold', 450) }}" required class="adm-input">
                        @error('free_delivery_threshold')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="zone-notes">Coverage notes</label>
                    <input id="zone-notes" type="text" name="coverage_notes" value="{{ old('coverage_notes') }}" placeholder="Street boundaries or landmarks" class="adm-input">
                    @error('coverage_notes')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-check-row">
                    <label class="adm-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Live immediately</label>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">Add delivery zone</button>
            </form>
        </section>
    </div>
@endsection

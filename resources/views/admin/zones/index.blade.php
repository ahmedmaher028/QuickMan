@extends('layouts.admin')
@section('title', 'QuickHub Zones & Slots')
@section('heading', 'QuickHub Zones & Delivery Slots')

@section('content')
    <div style="display:flex;justify-content:flex-end;margin-bottom:16px;">
        <form method="POST" action="{{ route('admin.zones.generate-slots') }}">
            @csrf
            <button type="submit" class="adm-btn adm-btn-teal">⚡ Generate Next 4 Days QuickDawn Slots</button>
        </form>
    </div>

    <div class="adm-grid-main">
        <div class="adm-card adm-table-wrap">
            <table class="adm-table">
                <thead><tr><th>Hub Code</th><th>Zone</th><th>City</th><th>ETA</th><th>Fee</th><th>Slots</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($zones as $zone)
                        <tr>
                            <td><code>{{ $zone->hub_code }}</code></td>
                            <td><strong>{{ $zone->name }}</strong><div style="font-size:11.5px;color:#64748B;">{{ $zone->hub_name }}</div></td>
                            <td>{{ $zone->city }}</td>
                            <td>{{ $zone->eta_minutes }}m</td>
                            <td>{{ format_egp($zone->delivery_fee, false) }}</td>
                            <td>{{ $zone->delivery_slots_count }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.zones.toggle', $zone) }}">@csrf
                                    <button class="badge badge-{{ $zone->is_active ? 'teal' : 'rose' }}" style="border:none;cursor:pointer;">{{ $zone->is_active ? 'Live' : 'Paused' }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="adm-card">
            <h3 style="margin-bottom:14px;">Launch New QuickHub</h3>
            <form method="POST" action="{{ route('admin.zones.store') }}">
                @csrf
                <div class="adm-field"><label class="adm-label">Neighborhood Name</label><input type="text" name="name" required class="adm-input"></div>
                <div class="adm-grid-2">
                    <div class="adm-field"><label class="adm-label">City</label><input type="text" name="city" value="Cairo" required class="adm-input"></div>
                    <div class="adm-field"><label class="adm-label">Hub Code</label><input type="text" name="hub_code" placeholder="QH-CAI-05" required class="adm-input"></div>
                </div>
                <div class="adm-field"><label class="adm-label">Hub Name</label><input type="text" name="hub_name" required class="adm-input"></div>
                <div class="adm-grid-2">
                    <div class="adm-field"><label class="adm-label">Delivery Fee</label><input type="number" step="0.01" name="delivery_fee" value="25" required class="adm-input"></div>
                    <div class="adm-field"><label class="adm-label">ETA (min)</label><input type="number" name="eta_minutes" value="25" required class="adm-input"></div>
                </div>
                <div class="adm-grid-2">
                    <div class="adm-field"><label class="adm-label">Min Order</label><input type="number" step="0.01" name="min_order_amount" value="100" required class="adm-input"></div>
                    <div class="adm-field"><label class="adm-label">Free Over</label><input type="number" step="0.01" name="free_delivery_threshold" value="450" required class="adm-input"></div>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">Add Hub Zone</button>
            </form>
        </div>
    </div>
@endsection

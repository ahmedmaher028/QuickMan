@extends('layouts.admin')
@section('title', 'Riders')
@section('section', 'Operations')
@section('heading', 'Riders &amp; applications')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Riders</h2>
            <p>Review rider applications, approve or suspend riders, and assign delivery zones for this store.</p>
        </div>
    </div>

    <div class="adm-grid-4">
        @php
            $statusLabels = ['pending' => 'Pending review', 'approved' => 'Approved', 'suspended' => 'Suspended', 'rejected' => 'Rejected'];
            $statusBadges = ['pending' => 'amber', 'approved' => 'teal', 'suspended' => 'rose', 'rejected' => 'rose'];
        @endphp
        @foreach($statusLabels as $key => $label)
            <div class="stat-card {{ $key === 'approved' ? 'stat-card-dark' : '' }}">
                <div class="stat-label">{{ $label }}</div>
                <div class="stat-value">{{ number_format((int) ($statusCounts[$key] ?? 0)) }}</div>
                <div class="stat-sub">Riders in this store</div>
            </div>
        @endforeach
    </div>

    <form method="GET" class="adm-toolbar" style="margin-bottom: 16px;">
        <select name="status" class="adm-select" aria-label="Filter by rider status">
            <option value="">All statuses</option>
            @foreach($statusLabels as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="adm-btn">Filter</button>
        @if(request()->filled('status'))
            <a href="{{ route('admin.riders.index') }}" class="adm-btn adm-btn-ghost">Clear</a>
        @endif
    </form>

    <div class="adm-stack">
        @forelse($riders as $rider)
            @php
                $status = $rider->rider_status ?: 'approved';
                $assignedZoneIds = $rider->riderZones->pluck('id')->all();
            @endphp
            <section class="adm-card">
                <div class="adm-detail-head" style="margin-bottom: 12px;">
                    <div>
                        <h2>
                            {{ $rider->name }}
                            <span class="badge badge-{{ $statusBadges[$status] ?? 'slate' }}" style="vertical-align: middle; margin-left: 6px;">{{ $statusLabels[$status] ?? ucfirst($status) }}</span>
                        </h2>
                        <p>
                            {{ $rider->email }}
                            @if($rider->phone)
                                · {{ $rider->phone }}
                            @endif
                            @if($rider->vehicle_type)
                                · {{ ucfirst($rider->vehicle_type) }}@if($rider->vehicle_plate) ({{ $rider->vehicle_plate }}) @endif
                            @endif
                        </p>
                        @if($rider->rider_notes)
                            <p style="margin-top: 4px;">Notes: {{ $rider->rider_notes }}</p>
                        @endif
                        @if($rider->rider_approved_at)
                            <p style="margin-top: 4px;">Approved {{ $rider->rider_approved_at->format('M j, Y') }}.</p>
                        @endif
                    </div>
                    <div class="adm-toolbar">
                        <span class="badge badge-slate">{{ $rider->active_deliveries_count }} active</span>
                        <span class="badge badge-teal">{{ $rider->completed_deliveries_count }} delivered</span>
                    </div>
                </div>

                <div class="adm-grid-2" style="margin-bottom: 0;">
                    <div>
                        <div class="adm-section-label">Application actions</div>
                        <div class="adm-toolbar">
                            @if($status !== 'approved')
                                <form method="POST" action="{{ route('admin.riders.approve', $rider) }}">
                                    @csrf
                                    <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">
                                        <x-icon name="check" :size="14" /> Approve rider
                                    </button>
                                </form>
                            @endif
                            @if($status !== 'suspended')
                                <form method="POST" action="{{ route('admin.riders.suspend', $rider) }}">
                                    @csrf
                                    <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">Suspend</button>
                                </form>
                            @endif
                            @if($status !== 'rejected')
                                <form method="POST" action="{{ route('admin.riders.reject', $rider) }}" data-confirm="Reject this rider application?">
                                    @csrf
                                    <input type="hidden" name="reason" value="Application rejected by QuickMan operations">
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Reject</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="adm-section-label">Assigned delivery zones</div>
                        <form method="POST" action="{{ route('admin.riders.zones', $rider) }}">
                            @csrf
                            @if($zones->isEmpty())
                                <p class="adm-muted adm-small">No delivery zones exist for this store yet. Create zones first.</p>
                            @else
                                <div class="adm-checkbox-list" style="margin-bottom: 10px;">
                                    @foreach($zones as $zone)
                                        <label class="adm-check">
                                            <input type="checkbox" name="zone_ids[]" value="{{ $zone->id }}" @checked(in_array($zone->id, $assignedZoneIds, true))>
                                            {{ $zone->name }} <span class="adm-muted adm-small">{{ $zone->city }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">Save zones</button>
                            @endif
                        </form>
                    </div>
                </div>
            </section>
        @empty
            <div class="adm-card">
                <p class="adm-empty">No riders found. Rider applications submitted from the storefront will appear here.</p>
            </div>
        @endforelse
    </div>

    {{ $riders->links() }}
@endsection

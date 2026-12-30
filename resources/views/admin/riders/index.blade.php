@extends('layouts.admin')
@section('title', __('admin/riders/index.title'))
@section('section', __('admin/riders/index.section'))
@section('heading', __('admin/riders/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/riders/index.page_heading') }}</h2>
            <p>{{ __('admin/riders/index.subtitle') }}</p>
        </div>
    </div>

    <div class="adm-grid-4">
        @php
            $statusLabels = ['pending' => __('admin/riders/index.status_pending'), 'approved' => __('admin/riders/index.status_approved'), 'suspended' => __('admin/riders/index.status_suspended'), 'rejected' => __('admin/riders/index.status_rejected')];
            $statusBadges = ['pending' => 'amber', 'approved' => 'teal', 'suspended' => 'rose', 'rejected' => 'rose'];
        @endphp
        @foreach($statusLabels as $key => $label)
            <div class="stat-card {{ $key === 'approved' ? 'stat-card-dark' : '' }}">
                <div class="stat-label">{{ $label }}</div>
                <div class="stat-value">{{ number_format((int) ($statusCounts[$key] ?? 0)) }}</div>
                <div class="stat-sub">{{ __('admin/riders/index.riders_in_store') }}</div>
            </div>
        @endforeach
    </div>

    <form method="GET" class="adm-toolbar" style="margin-bottom: 16px;">
        <select name="status" class="adm-select" aria-label="{{ __('admin/riders/index.filter_status_aria') }}">
            <option value="">{{ __('admin/riders/index.all_statuses') }}</option>
            @foreach($statusLabels as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="adm-btn">{{ __('admin/riders/index.filter') }}</button>
        @if(request()->filled('status'))
            <a href="{{ route('admin.riders.index') }}" class="adm-btn adm-btn-ghost">{{ __('admin/riders/index.clear') }}</a>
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
                            <span class="badge badge-{{ $statusBadges[$status] ?? 'slate' }}" style="vertical-align: middle; margin-inline-start: 6px;">{{ $statusLabels[$status] ?? ucfirst($status) }}</span>
                        </h2>
                        <p>
                            {{ $rider->email }}
                            @if($rider->phone)
                                · {{ $rider->phone }}
                            @endif
                            @if($rider->vehicle_type)
                                · {{ __('admin/riders/index.vehicle_'.$rider->vehicle_type) }}@if($rider->vehicle_plate) ({{ $rider->vehicle_plate }}) @endif
                            @endif
                        </p>
                        @if($rider->rider_notes)
                            <p style="margin-top: 4px;">{{ __('admin/riders/index.notes', ['value' => $rider->rider_notes]) }}</p>
                        @endif
                        @if($rider->rider_approved_at)
                            <p style="margin-top: 4px;">{{ __('admin/riders/index.approved_on', ['date' => $rider->rider_approved_at->translatedFormat('M j, Y')]) }}</p>
                        @endif
                    </div>
                    <div class="adm-toolbar">
                        <span class="badge badge-slate">{{ __('admin/riders/index.active_count', ['count' => $rider->active_deliveries_count]) }}</span>
                        <span class="badge badge-teal">{{ __('admin/riders/index.delivered_count', ['count' => $rider->completed_deliveries_count]) }}</span>
                    </div>
                </div>

                <div class="adm-grid-2" style="margin-bottom: 0;">
                    <div>
                        <div class="adm-section-label">{{ __('admin/riders/index.application_actions') }}</div>
                        <div class="adm-toolbar">
                            @if($status !== 'approved')
                                <form method="POST" action="{{ route('admin.riders.approve', $rider) }}">
                                    @csrf
                                    <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">
                                        <x-icon name="check" :size="14" /> {{ __('admin/riders/index.approve_rider') }}
                                    </button>
                                </form>
                            @endif
                            @if($status !== 'suspended')
                                <form method="POST" action="{{ route('admin.riders.suspend', $rider) }}">
                                    @csrf
                                    <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/riders/index.suspend') }}</button>
                                </form>
                            @endif
                            @if($status !== 'rejected')
                                <form method="POST" action="{{ route('admin.riders.reject', $rider) }}" data-confirm="{{ __('admin/riders/index.reject_confirm') }}">
                                    @csrf
                                    <input type="hidden" name="reason" value="{{ __('admin/riders/index.reject_reason') }}">
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">{{ __('admin/riders/index.reject') }}</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="adm-section-label">{{ __('admin/riders/index.assigned_zones') }}</div>
                        <form method="POST" action="{{ route('admin.riders.zones', $rider) }}">
                            @csrf
                            @if($zones->isEmpty())
                                <p class="adm-muted adm-small">{{ __('admin/riders/index.no_zones') }}</p>
                            @else
                                <div class="adm-checkbox-list" style="margin-bottom: 10px;">
                                    @foreach($zones as $zone)
                                        <label class="adm-check">
                                            <input type="checkbox" name="zone_ids[]" value="{{ $zone->id }}" @checked(in_array($zone->id, $assignedZoneIds, true))>
                                            {{ $zone->displayName() }} <span class="adm-muted adm-small">{{ $zone->displayCity() }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/riders/index.save_zones') }}</button>
                            @endif
                        </form>
                    </div>
                </div>
            </section>
        @empty
            <div class="adm-card">
                <p class="adm-empty">{{ __('admin/riders/index.empty') }}</p>
            </div>
        @endforelse
    </div>

    {{ $riders->links() }}
@endsection

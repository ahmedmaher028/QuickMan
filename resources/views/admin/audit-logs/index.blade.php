@extends('layouts.admin')
@section('title', __('admin/audit-logs/index.title'))
@section('section', __('admin/audit-logs/index.section'))
@section('heading', __('admin/audit-logs/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/audit-logs/index.page_heading') }}</h2>
            <p>{{ __('admin/audit-logs/index.subtitle', ['count' => $logs->total()]) }}</p>
        </div>
    </div>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>{{ __('admin/audit-logs/index.when') }}</th>
                        <th>{{ __('admin/audit-logs/index.actor') }}</th>
                        <th>{{ __('admin/audit-logs/index.event') }}</th>
                        <th>{{ __('admin/audit-logs/index.description') }}</th>
                        <th>{{ __('admin/audit-logs/index.ip') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="adm-muted adm-small adm-nowrap">{{ $log->created_at?->translatedFormat('M j, Y · g:i A') }}</td>
                            <td>{{ $log->user?->name ?? __('admin/audit-logs/index.system') }}</td>
                            <td><span class="badge badge-slate">{{ $log->displayEvent() }}</span></td>
                            <td style="white-space: normal;">{{ $log->displayDescription() }}</td>
                            <td><span class="adm-code">{{ $log->ip_address ?? __('admin/audit-logs/index.cli') }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="adm-empty">{{ __('admin/audit-logs/index.no_logs') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $logs->links() }}
@endsection

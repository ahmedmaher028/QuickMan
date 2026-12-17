@extends('layouts.admin')
@section('title', 'Audit Logs')
@section('section', 'Operations')
@section('heading', 'Audit logs')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Activity trail</h2>
            <p>{{ $logs->total() }} recorded actions across admin and system events.</p>
        </div>
    </div>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>When</th>
                        <th>Actor</th>
                        <th>Event</th>
                        <th>Description</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="adm-muted adm-small adm-nowrap">{{ $log->created_at?->format('M j, Y · g:i A') }}</td>
                            <td>{{ $log->user?->name ?? 'System' }}</td>
                            <td><span class="badge badge-slate">{{ Str::headline($log->event) }}</span></td>
                            <td style="white-space: normal;">{{ $log->description }}</td>
                            <td><span class="adm-code">{{ $log->ip_address ?? 'cli' }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="adm-empty">No audit logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $logs->links() }}
@endsection

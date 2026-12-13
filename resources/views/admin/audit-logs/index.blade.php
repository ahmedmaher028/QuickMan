@extends('layouts.admin')
@section('title', 'Audit Logs')
@section('heading', 'System Audit Trail')

@section('content')
    <div class="adm-card adm-table-wrap">
        <table class="adm-table">
            <thead><tr><th>When</th><th>Actor</th><th>Event</th><th>Description</th><th>IP</th></tr></thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td style="font-size:12.5px;color:#64748B;">{{ $log->created_at?->format('M j, g:i A') }}</td>
                        <td><strong>{{ $log->user?->name ?? 'System' }}</strong></td>
                        <td><span class="badge badge-slate">{{ $log->event }}</span></td>
                        <td>{{ $log->description }}</td>
                        <td><code>{{ $log->ip_address ?? 'cli' }}</code></td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="color:#64748B;text-align:center;padding:24px;">No audit logs yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $logs->links() }}
@endsection

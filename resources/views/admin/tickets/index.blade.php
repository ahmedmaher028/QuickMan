@extends('layouts.admin')
@section('title', 'Support Tickets')
@section('section', 'Customers')
@section('heading', 'Support tickets')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Support desk</h2>
            <p>{{ $tickets->total() }} tickets from customers. Replies are sent in-app.</p>
        </div>
    </div>

    <form method="GET" class="adm-toolbar" style="margin-bottom: 16px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ticket # or subject..." class="adm-input" aria-label="Search tickets">
        <select name="status" class="adm-select" aria-label="Filter by status">
            <option value="">All statuses</option>
            @foreach(\App\Enums\SupportTicketStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <select name="priority" class="adm-select" aria-label="Filter by priority">
            <option value="">All priorities</option>
            <option value="high" @selected(request('priority') === 'high')>High</option>
            <option value="normal" @selected(request('priority') === 'normal')>Normal</option>
            <option value="low" @selected(request('priority') === 'low')>Low</option>
        </select>
        <button type="submit" class="adm-btn">Filter</button>
        @if(request()->hasAny(['search', 'status', 'priority']))
            <a href="{{ route('admin.tickets.index') }}" class="adm-btn adm-btn-ghost">Clear</a>
        @endif
    </form>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Subject</th>
                        <th>Customer</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Assignee</th>
                        <th>Updated</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td><span class="adm-code">{{ $ticket->ticket_number }}</span></td>
                            <td>
                                <a href="{{ route('admin.tickets.show', $ticket) }}" class="adm-row-title">{{ $ticket->subject }}</a>
                                <div class="adm-row-sub">{{ ucfirst($ticket->category) }}</div>
                            </td>
                            <td>
                                <div>{{ $ticket->user?->name ?? 'Guest' }}</div>
                                <div class="adm-row-sub">{{ $ticket->user?->email }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $ticket->priority === 'high' ? 'rose' : ($ticket->priority === 'low' ? 'slate' : 'sky') }}">
                                    {{ ucfirst($ticket->priority) }}
                                </span>
                            </td>
                            <td><span class="badge badge-{{ $ticket->status->color() }}">{{ $ticket->status->label() }}</span></td>
                            <td>{{ $ticket->assignee?->name ?? 'Unassigned' }}</td>
                            <td class="adm-muted adm-small adm-nowrap">{{ $ticket->updated_at?->diffForHumans() }}</td>
                            <td>
                                <a href="{{ route('admin.tickets.show', $ticket) }}" class="adm-btn adm-btn-light adm-btn-sm">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="adm-empty">No tickets match these filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $tickets->links() }}
@endsection

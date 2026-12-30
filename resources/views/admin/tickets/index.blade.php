@extends('layouts.admin')
@section('title', __('admin/tickets/index.title'))
@section('section', __('admin/tickets/index.section'))
@section('heading', __('admin/tickets/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/tickets/index.page_heading') }}</h2>
            <p>{{ __('admin/tickets/index.subtitle', ['count' => $tickets->total()]) }}</p>
        </div>
    </div>

    <form method="GET" class="adm-toolbar" style="margin-bottom: 16px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('admin/tickets/index.search_placeholder') }}" class="adm-input" aria-label="{{ __('admin/tickets/index.search_aria') }}">
        <select name="status" class="adm-select" aria-label="{{ __('admin/tickets/index.filter_status_aria') }}">
            <option value="">{{ __('admin/tickets/index.all_statuses') }}</option>
            @foreach(\App\Enums\SupportTicketStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <select name="priority" class="adm-select" aria-label="{{ __('admin/tickets/index.filter_priority_aria') }}">
            <option value="">{{ __('admin/tickets/index.all_priorities') }}</option>
            <option value="high" @selected(request('priority') === 'high')>{{ __('admin/tickets/index.priority_high') }}</option>
            <option value="normal" @selected(request('priority') === 'normal')>{{ __('admin/tickets/index.priority_normal') }}</option>
            <option value="low" @selected(request('priority') === 'low')>{{ __('admin/tickets/index.priority_low') }}</option>
        </select>
        <button type="submit" class="adm-btn">{{ __('admin/tickets/index.filter') }}</button>
        @if(request()->hasAny(['search', 'status', 'priority']))
            <a href="{{ route('admin.tickets.index') }}" class="adm-btn adm-btn-ghost">{{ __('admin/tickets/index.clear') }}</a>
        @endif
    </form>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>{{ __('admin/tickets/index.ticket') }}</th>
                        <th>{{ __('admin/tickets/index.subject') }}</th>
                        <th>{{ __('admin/tickets/index.customer') }}</th>
                        <th>{{ __('admin/tickets/index.priority') }}</th>
                        <th>{{ __('admin/tickets/index.status') }}</th>
                        <th>{{ __('admin/tickets/index.assignee') }}</th>
                        <th>{{ __('admin/tickets/index.updated') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td><span class="adm-code">{{ $ticket->ticket_number }}</span></td>
                            <td>
                                <a href="{{ route('admin.tickets.show', $ticket) }}" class="adm-row-title">{{ $ticket->subject }}</a>
                                <div class="adm-row-sub">{{ \Illuminate\Support\Facades\Lang::has('admin/tickets/index.category_'.$ticket->category) ? __('admin/tickets/index.category_'.$ticket->category) : ucfirst($ticket->category) }}</div>
                            </td>
                            <td>
                                <div>{{ $ticket->user?->name ?? __('admin/tickets/index.guest') }}</div>
                                <div class="adm-row-sub">{{ $ticket->user?->email }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $ticket->priority === 'high' ? 'rose' : ($ticket->priority === 'low' ? 'slate' : 'sky') }}">
                                    {{ __('admin/tickets/index.priority_'.$ticket->priority) }}
                                </span>
                            </td>
                            <td><span class="badge badge-{{ $ticket->status->color() }}">{{ $ticket->status->label() }}</span></td>
                            <td>{{ $ticket->assignee?->name ?? __('admin/tickets/index.unassigned') }}</td>
                            <td class="adm-muted adm-small adm-nowrap">{{ $ticket->updated_at?->diffForHumans() }}</td>
                            <td>
                                <a href="{{ route('admin.tickets.show', $ticket) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/tickets/index.open') }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="adm-empty">{{ __('admin/tickets/index.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $tickets->links() }}
@endsection

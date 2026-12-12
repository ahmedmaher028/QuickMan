@extends('layouts.admin')
@section('title', 'Support Tickets')
@section('heading', 'Customer Support Desk')

@section('content')
    <div class="adm-card adm-table-wrap">
        <table class="adm-table">
            <thead><tr><th>Ticket #</th><th>Subject</th><th>Customer</th><th>Priority</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach($tickets as $ticket)
                    <tr>
                        <td><strong>{{ $ticket->ticket_number }}</strong></td>
                        <td>{{ $ticket->subject }}</td>
                        <td>{{ $ticket->user?->name }}</td>
                        <td><span class="badge badge-{{ $ticket->priority === 'high' ? 'rose' : 'slate' }}">{{ ucfirst($ticket->priority) }}</span></td>
                        <td><span class="badge badge-{{ $ticket->status->color() }}">{{ $ticket->status->label() }}</span></td>
                        <td><a href="{{ route('admin.tickets.show', $ticket) }}" class="adm-btn adm-btn-light adm-btn-sm">Open</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $tickets->links() }}
@endsection

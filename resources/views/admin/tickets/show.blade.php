@extends('layouts.admin')
@section('title', $ticket->ticket_number)
@section('heading', 'Ticket '.$ticket->ticket_number.': '.$ticket->subject)

@section('content')
    <div class="adm-card" style="max-width:820px;">
        <div style="display:flex;justify-content:space-between;margin-bottom:16px;">
            <div><strong>{{ $ticket->user?->name }}</strong> ({{ $ticket->user?->email }})</div>
            <span class="badge badge-{{ $ticket->status->color() }}">{{ $ticket->status->label() }}</span>
        </div>

        <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:20px;">
            @foreach($ticket->messages as $msg)
                <div style="padding:14px;border-radius:12px;background:{{ $msg->is_staff_reply ? '#FFF1EB' : '#F4F5F7' }};border-left:4px solid {{ $msg->is_staff_reply ? '#FF6B2B' : '#0F172A' }};">
                    <div style="font-size:12px;color:#64748B;margin-bottom:4px;"><strong>{{ $msg->user?->name }}</strong> {{ $msg->is_staff_reply ? '(QuickMan Staff)' : '' }} · {{ $msg->created_at?->diffForHumans() }}</div>
                    <div>{{ $msg->body }}</div>
                </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}">
            @csrf
            <div class="adm-field">
                <label class="adm-label">Reply Message</label>
                <textarea name="body" rows="3" required class="adm-textarea"></textarea>
            </div>
            <div class="adm-field" style="max-width:240px;">
                <label class="adm-label">Set Status</label>
                <select name="status" class="adm-select">
                    <option value="in_progress">In Progress</option>
                    <option value="resolved">Resolved</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
            <button type="submit" class="adm-btn adm-btn-primary">Send Staff Reply</button>
        </form>
    </div>
@endsection

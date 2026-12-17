@extends('layouts.admin')
@section('title', 'Ticket '.$ticket->ticket_number)
@section('section', 'Customers')
@section('heading', 'Ticket '.$ticket->ticket_number)

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('admin.tickets.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
            <x-icon name="arrow-right" :size="14" style="transform: rotate(180deg);" /> All tickets
        </a>
    </div>

    <div class="adm-detail-head">
        <div>
            <h2>{{ $ticket->subject }}</h2>
            <p>{{ $ticket->ticket_number }} · Opened {{ $ticket->created_at?->format('M j, Y \a\t g:i A') }} by {{ $ticket->user?->name ?? 'Guest' }}</p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $ticket->priority === 'high' ? 'rose' : ($ticket->priority === 'low' ? 'slate' : 'sky') }}">
                {{ ucfirst($ticket->priority) }} priority
            </span>
            <span class="badge badge-{{ $ticket->status->color() }}">{{ $ticket->status->label() }}</span>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Conversation</h3>
                    <p>{{ $ticket->messages->count() }} {{ Str::plural('message', $ticket->messages->count()) }}</p>
                </div>
            </div>

            @forelse($ticket->messages as $message)
                <article class="adm-message {{ $message->is_staff_reply ? 'is-staff' : '' }}">
                    <div class="adm-message-meta">
                        <span>
                            <strong>{{ $message->user?->name ?? 'QuickMan' }}</strong>
                            @if($message->is_staff_reply)
                                · Staff reply
                            @endif
                        </span>
                        <span>{{ $message->created_at?->format('M j, Y · g:i A') }}</span>
                    </div>
                    <div class="adm-message-body">{{ $message->body }}</div>
                </article>
            @empty
                <p class="adm-empty" style="padding: 20px 0;">No messages on this ticket yet.</p>
            @endforelse

            <div class="adm-section-label">Reply to customer</div>
            <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}">
                @csrf
                <div class="adm-field">
                    <label class="adm-label" for="ticket-reply">Message</label>
                    <textarea id="ticket-reply" name="body" rows="4" required class="adm-textarea" placeholder="Write a clear update for the customer...">{{ old('body') }}</textarea>
                    @error('body')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="ticket-status">Update status</label>
                        <select id="ticket-status" name="status" class="adm-select">
                            @foreach(\App\Enums\SupportTicketStatus::cases() as $status)
                                @continue($status === \App\Enums\SupportTicketStatus::Open)
                                <option value="{{ $status->value }}" @selected(old('status', 'in_progress') === $status->value)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                        @error('status')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">Send reply</button>
            </form>
        </section>

        <aside class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Ticket details</h3>
                </div>
            </div>

            <div class="adm-dl">
                <div>
                    <span>Customer</span>
                    <strong>{{ $ticket->user?->name ?? 'Guest' }}</strong>
                </div>
                <div>
                    <span>Email</span>
                    <strong>{{ $ticket->user?->email ?? '—' }}</strong>
                </div>
                <div>
                    <span>Category</span>
                    <strong>{{ ucfirst($ticket->category) }}</strong>
                </div>
                <div>
                    <span>Priority</span>
                    <strong>{{ ucfirst($ticket->priority) }}</strong>
                </div>
                <div>
                    <span>Assignee</span>
                    <strong>{{ $ticket->assignee?->name ?? 'Unassigned' }}</strong>
                </div>
                <div>
                    <span>Order</span>
                    <strong>
                        @if($ticket->order)
                            <a href="{{ route('admin.orders.show', $ticket->order) }}" style="color: var(--adm-accent-dark);">{{ $ticket->order->order_number }}</a>
                        @else
                            —
                        @endif
                    </strong>
                </div>
                @if($ticket->resolved_at)
                    <div>
                        <span>Resolved</span>
                        <strong>{{ $ticket->resolved_at->format('M j, Y · g:i A') }}</strong>
                    </div>
                @endif
            </div>
        </aside>
    </div>
@endsection

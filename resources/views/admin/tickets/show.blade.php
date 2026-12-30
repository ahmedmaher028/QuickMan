@extends('layouts.admin')
@section('title', __('admin/tickets/show.title', ['ticket' => $ticket->ticket_number]))
@section('section', __('admin/tickets/show.section'))
@section('heading', __('admin/tickets/show.heading', ['ticket' => $ticket->ticket_number]))

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('admin.tickets.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
            <x-icon name="arrow-right" :size="14" class="icon-back" /> {{ __('admin/tickets/show.back') }}
        </a>
    </div>

    <div class="adm-detail-head">
        <div>
            <h2>{{ $ticket->subject }}</h2>
            <p>{{ __('admin/tickets/show.opened', ['date' => $ticket->created_at?->translatedFormat('M j, Y \a\t g:i A'), 'name' => $ticket->user?->name ?? __('admin/tickets/show.guest')]) }}</p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $ticket->priority === 'high' ? 'rose' : ($ticket->priority === 'low' ? 'slate' : 'sky') }}">
                {{ __('admin/tickets/show.priority_badge', ['priority' => __('admin/tickets/show.priority_'.$ticket->priority)]) }}
            </span>
            <span class="badge badge-{{ $ticket->status->color() }}">{{ $ticket->status->label() }}</span>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/tickets/show.conversation') }}</h3>
                    <p>{{ $ticket->messages->count() === 1 ? __('admin/tickets/show.message_count_one', ['count' => $ticket->messages->count()]) : __('admin/tickets/show.message_count_many', ['count' => $ticket->messages->count()]) }}</p>
                </div>
            </div>

            @forelse($ticket->messages as $message)
                <article class="adm-message {{ $message->is_staff_reply ? 'is-staff' : '' }}">
                    <div class="adm-message-meta">
                        <span>
                            <strong>{{ $message->user?->name ?? 'QuickMan' }}</strong>
                            @if($message->is_staff_reply)
                                · {{ __('admin/tickets/show.staff_reply') }}
                            @endif
                        </span>
                        <span>{{ $message->created_at?->translatedFormat('M j, Y · g:i A') }}</span>
                    </div>
                    <div class="adm-message-body">{{ $message->body }}</div>
                </article>
            @empty
                <p class="adm-empty" style="padding: 20px 0;">{{ __('admin/tickets/show.no_messages') }}</p>
            @endforelse

            <div class="adm-section-label">{{ __('admin/tickets/show.reply_to_customer') }}</div>
            <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}">
                @csrf
                <div class="adm-field">
                    <label class="adm-label" for="ticket-reply">{{ __('admin/tickets/show.message') }}</label>
                    <textarea id="ticket-reply" name="body" rows="4" required class="adm-textarea" placeholder="{{ __('admin/tickets/show.reply_placeholder') }}">{{ old('body') }}</textarea>
                    @error('body')<span class="adm-error">{{ $message }}</span>@enderror
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="ticket-status">{{ __('admin/tickets/show.update_status') }}</label>
                        <select id="ticket-status" name="status" class="adm-select">
                            @foreach(\App\Enums\SupportTicketStatus::cases() as $status)
                                @continue($status === \App\Enums\SupportTicketStatus::Open)
                                <option value="{{ $status->value }}" @selected(old('status', 'in_progress') === $status->value)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                        @error('status')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">{{ __('admin/tickets/show.send_reply') }}</button>
            </form>
        </section>

        <aside class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/tickets/show.ticket_details') }}</h3>
                </div>
            </div>

            <div class="adm-dl">
                <div>
                    <span>{{ __('admin/tickets/show.customer') }}</span>
                    <strong>{{ $ticket->user?->name ?? __('admin/tickets/show.guest') }}</strong>
                </div>
                <div>
                    <span>{{ __('admin/tickets/show.email') }}</span>
                    <strong>{{ $ticket->user?->email ?? '—' }}</strong>
                </div>
                <div>
                    <span>{{ __('admin/tickets/show.category') }}</span>
                    <strong>{{ \Illuminate\Support\Facades\Lang::has('admin/tickets/show.category_'.$ticket->category) ? __('admin/tickets/show.category_'.$ticket->category) : ucfirst($ticket->category) }}</strong>
                </div>
                <div>
                    <span>{{ __('admin/tickets/show.priority') }}</span>
                    <strong>{{ __('admin/tickets/show.priority_'.$ticket->priority) }}</strong>
                </div>
                <div>
                    <span>{{ __('admin/tickets/show.assignee') }}</span>
                    <strong>{{ $ticket->assignee?->name ?? __('admin/tickets/show.unassigned') }}</strong>
                </div>
                <div>
                    <span>{{ __('admin/tickets/show.order') }}</span>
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
                        <span>{{ __('admin/tickets/show.resolved') }}</span>
                        <strong>{{ $ticket->resolved_at->translatedFormat('M j, Y · g:i A') }}</strong>
                    </div>
                @endif
            </div>
        </aside>
    </div>
@endsection

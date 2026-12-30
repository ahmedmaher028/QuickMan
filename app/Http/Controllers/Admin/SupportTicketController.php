<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SupportTicketStatus;
use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SupportTicketController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = SupportTicket::query()
            ->with(['user', 'assignee'])
            ->filter($request->only(['search', 'status', 'priority']))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(SupportTicket $ticket): View
    {
        $ticket->load(['user', 'order', 'messages.user']);

        return view('admin.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:2000'],
            'status' => ['nullable', Rule::enum(SupportTicketStatus::class)],
        ]);

        TicketMessage::query()->create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
            'is_staff_reply' => true,
        ]);

        $newStatus = isset($validated['status']) ? SupportTicketStatus::from($validated['status']) : SupportTicketStatus::InProgress;
        $ticket->update([
            'status' => $newStatus,
            'assigned_to' => $ticket->assigned_to ?? $request->user()->id,
            'resolved_at' => $newStatus === SupportTicketStatus::Resolved ? now() : $ticket->resolved_at,
        ]);

        return back()->with('success', __('flash.admin.reply_sent'));
    }
}

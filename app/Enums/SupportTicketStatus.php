<?php

namespace App\Enums;

enum SupportTicketStatus: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => __('enums.support_ticket_status.open'),
            self::InProgress => __('enums.support_ticket_status.in_progress'),
            self::Resolved => __('enums.support_ticket_status.resolved'),
            self::Closed => __('enums.support_ticket_status.closed'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Open => 'orange',
            self::InProgress => 'sky',
            self::Resolved => 'teal',
            self::Closed => 'slate',
        };
    }
}

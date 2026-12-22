<?php

namespace App\Models;

use App\Enums\SupportTicketStatus;
use App\Traits\BelongsToStore;
use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'store_id',
    'ticket_number',
    'user_id',
    'order_id',
    'assigned_to',
    'subject',
    'category',
    'priority',
    'status',
    'resolved_at',
])]
class SupportTicket extends Model
{
    use BelongsToStore, Filterable;

    protected function casts(): array
    {
        return [
            'status' => SupportTicketStatus::class,
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class)->oldest();
    }

    public function getRouteKeyName(): string
    {
        return 'ticket_number';
    }

    protected function filterByStatus(Builder $query, string $value): void
    {
        $query->where('status', $value);
    }

    protected function filterByPriority(Builder $query, string $value): void
    {
        $query->where('priority', $value);
    }

    protected function filterBySearch(Builder $query, string $value): void
    {
        $query->where(function (Builder $q) use ($value): void {
            $q->where('ticket_number', 'like', "%{$value}%")
                ->orWhere('subject', 'like', "%{$value}%");
        });
    }
}

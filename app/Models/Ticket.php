<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Ticket extends Model
{
    public const CATEGORIES = [
        'issue' => 'Something is not working',
        'question' => 'I have a question',
        'change' => 'Request a change',
        'billing' => 'Billing',
        'other' => 'Other',
    ];

    public const PRIORITIES = [
        'low' => 'Low',
        'normal' => 'Normal',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];

    public const STATUSES = [
        'open' => 'Open',
        'in_progress' => 'In progress',
        'waiting_customer' => 'Waiting for client',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ];

    public const ACTIVE_STATUSES = ['open', 'in_progress', 'waiting_customer'];

    protected $fillable = [
        'project_id', 'customer_id', 'requester_name', 'requester_email', 'requester_phone',
        'subject', 'description', 'category', 'priority', 'status', 'assigned_to',
        'page_url', 'attachment_path', 'user_agent', 'ip_address',
        'first_responded_at', 'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'first_responded_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket): void {
            $ticket->token ??= Str::random(40);
        });

        static::created(function (Ticket $ticket): void {
            $ticket->forceFill(['number' => 'TKT-' . str_pad((string) $ticket->id, 5, '0', STR_PAD_LEFT)])->saveQuietly();
        });

        static::saving(function (Ticket $ticket): void {
            if ($ticket->isDirty('status')) {
                $ticket->resolved_at = in_array($ticket->status, ['resolved', 'closed'], true)
                    ? ($ticket->resolved_at ?? now())
                    : null;
            }
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(TicketReply::class)->oldest();
    }

    public function publicUrl(): string
    {
        return route('support.ticket', $this->token);
    }
}

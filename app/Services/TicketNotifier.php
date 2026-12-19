<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Support\Facades\Mail;

/** Best-effort emails: a mail failure must never break ticket handling. */
class TicketNotifier
{
    public function created(Ticket $ticket): void
    {
        $ticket->loadMissing('project');
        $site = $ticket->project?->name ?? 'your site';

        $this->send($ticket->requester_email, "[{$ticket->number}] We received your request",
            "Hi {$ticket->requester_name},\n\nWe received your request about {$site} and will get back to you soon.\n\n"
            . "Ticket: {$ticket->number}\nSubject: {$ticket->subject}\n\nFollow progress and reply here:\n{$ticket->publicUrl()}\n\nCrow.lk Support");

        $this->send(config('services.support.notify_email'), "New ticket {$ticket->number}: {$ticket->subject}",
            "{$ticket->requester_name} ({$ticket->requester_email} {$ticket->requester_phone}) opened a ticket for {$site}.\n"
            . "Priority: {$ticket->priority}\n\n{$ticket->description}\n\n"
            . url('/admin/tickets/' . $ticket->id . '/edit'));
    }

    public function staffReplied(TicketReply $reply): void
    {
        $ticket = $reply->ticket;

        $this->send($ticket->requester_email, "[{$ticket->number}] New reply: {$ticket->subject}",
            "{$reply->author_name} replied:\n\n{$reply->body}\n\nView the conversation and respond:\n{$ticket->publicUrl()}\n\nCrow.lk Support");
    }

    public function clientReplied(TicketReply $reply): void
    {
        $ticket = $reply->ticket;

        $this->send(config('services.support.notify_email'), "Client replied on {$ticket->number}: {$ticket->subject}",
            "{$reply->author_name} wrote:\n\n{$reply->body}\n\n" . url('/admin/tickets/' . $ticket->id . '/edit'));
    }

    private function send(?string $to, string $subject, string $body): void
    {
        if (! filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Mail::raw($body, fn ($m) => $m->to($to)->subject($subject));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}

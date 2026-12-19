<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Ticket;
use App\Models\TicketReply;
use App\Services\TicketNotifier;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    /** The link a client's site/dashboard opens: /support/{project token}. */
    public function form(Request $request, string $projectToken)
    {
        $project = Project::query()->with('customer')->where('support_token', $projectToken)->firstOrFail();

        return view('support.form', [
            'project' => $project,
            'from' => $request->query('from', $request->headers->get('referer')),
            'prefill' => $request->only(['name', 'email', 'phone']),
        ]);
    }

    public function store(Request $request, string $projectToken, TicketNotifier $notifier)
    {
        $project = Project::query()->with('customer')->where('support_token', $projectToken)->firstOrFail();

        // Honeypot: real people never fill the hidden "website" field.
        if (filled($request->input('website'))) {
            return redirect()->route('support.form', $projectToken);
        }

        $data = $request->validate([
            'requester_name' => ['required', 'string', 'max:120'],
            'requester_email' => ['required', 'email', 'max:190'],
            'requester_phone' => ['nullable', 'string', 'max:40'],
            'category' => ['required', 'in:' . implode(',', array_keys(Ticket::CATEGORIES))],
            'priority' => ['required', 'in:' . implode(',', array_keys(Ticket::PRIORITIES))],
            'subject' => ['required', 'string', 'max:190'],
            'description' => ['required', 'string', 'max:5000'],
            'page_url' => ['nullable', 'string', 'max:500'],
            'screenshot' => ['nullable', 'image', 'max:4096'],
        ]);

        $ticket = Ticket::create([
            'project_id' => $project->id,
            'customer_id' => $project->customer_id,
            'requester_name' => $data['requester_name'],
            'requester_email' => $data['requester_email'],
            'requester_phone' => $data['requester_phone'] ?? null,
            'category' => $data['category'],
            'priority' => $data['priority'],
            'subject' => $data['subject'],
            'description' => $data['description'],
            'page_url' => $data['page_url'] ?? null,
            'attachment_path' => $request->file('screenshot')?->store('tickets', 'public'),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'ip_address' => $request->ip(),
        ]);

        $notifier->created($ticket);

        return redirect()->route('support.ticket', $ticket->token)->with('created', true);
    }

    public function ticket(string $token)
    {
        $ticket = Ticket::query()->with(['project', 'replies' => fn ($q) => $q->where('is_internal', false)])
            ->where('token', $token)->firstOrFail();

        return view('support.ticket', ['ticket' => $ticket]);
    }

    public function reply(Request $request, string $token, TicketNotifier $notifier)
    {
        $ticket = Ticket::query()->where('token', $token)->firstOrFail();

        abort_if($ticket->status === 'closed', 403);

        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);

        $reply = $ticket->replies()->create([
            'author_name' => $ticket->requester_name,
            'body' => $data['body'],
        ]);

        // A client answer re-opens a ticket that was waiting on them or already resolved.
        if (in_array($ticket->status, ['waiting_customer', 'resolved'], true)) {
            $ticket->update(['status' => 'open']);
        }

        $notifier->clientReplied($reply->setRelation('ticket', $ticket));

        return redirect()->route('support.ticket', $token)->with('replied', true);
    }
}

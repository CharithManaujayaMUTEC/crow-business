@extends('support.layout')
@section('title', $ticket->number)
@section('content')
@if (session('created'))
    <div class="ok"><strong>Thanks, we've got it!</strong> Your ticket number is <strong>{{ $ticket->number }}</strong>. Bookmark this page to follow progress{{ $ticket->requester_email ? " - we've also emailed you the link" : '' }}.</div>
@endif
@if (session('replied'))
    <div class="ok">Your reply has been sent.</div>
@endif

<div class="card">
    <span class="badge">{{ \App\Models\Ticket::STATUSES[$ticket->status] ?? $ticket->status }}</span>
    <h1 style="margin-top:10px">{{ $ticket->subject }}</h1>
    <p class="meta">{{ $ticket->number }} · {{ $ticket->project?->name }} · opened {{ $ticket->created_at->format('d M Y, H:i') }}</p>
    <div class="msg"><small>{{ $ticket->requester_name }}</small>{!! nl2br(e($ticket->description)) !!}</div>
    @if ($ticket->attachment_path)
        <p><a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($ticket->attachment_path) }}" target="_blank" rel="noopener">View attached screenshot</a></p>
    @endif
</div>

<div class="card">
    <h2>Conversation</h2>
    @forelse ($ticket->replies as $reply)
        <div class="msg {{ $reply->user_id ? 'staff' : '' }}">
            <small>{{ $reply->user_id ? $reply->author_name . ' · Crow.lk' : $reply->author_name }} · {{ $reply->created_at->format('d M Y, H:i') }}</small>
            {!! nl2br(e($reply->body)) !!}
        </div>
    @empty
        <p class="meta">No replies yet. We'll respond as soon as we can.</p>
    @endforelse

    @if ($ticket->status !== 'closed')
        <form method="POST" action="{{ route('support.reply', $ticket->token) }}">
            @csrf
            <label for="body">Add a reply</label>
            <textarea id="body" name="body" required></textarea>
            @error('body')<div class="err">{{ $message }}</div>@enderror
            <button type="submit">Send reply</button>
        </form>
    @else
        <p class="meta">This ticket is closed. Need more help? Submit a new ticket from your site's Help link.</p>
    @endif
</div>
@endsection

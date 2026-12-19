@extends('support.layout')
@section('title', 'Report an issue')
@section('content')
<div class="card">
    <h1>How can we help?</h1>
    <p class="sub">
        Reporting for <strong>{{ $project->name }}</strong>@if($project->customer) · {{ $project->customer->company_name ?: $project->customer->name }}@endif.
        Tell us what's going on and our team will get back to you.
    </p>

    <form method="POST" action="{{ route('support.store', $project->support_token) }}" enctype="multipart/form-data">
        @csrf
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="page_url" value="{{ old('page_url', $from) }}">

        <div class="row">
            <div>
                <label for="requester_name">Your name</label>
                <input id="requester_name" name="requester_name" value="{{ old('requester_name', $prefill['name'] ?? '') }}" required>
                @error('requester_name')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="requester_email">Email</label>
                <input id="requester_email" type="email" name="requester_email" value="{{ old('requester_email', $prefill['email'] ?? '') }}" required>
                @error('requester_email')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="row">
            <div>
                <label for="requester_phone">Phone <span class="meta">(optional)</span></label>
                <input id="requester_phone" name="requester_phone" value="{{ old('requester_phone', $prefill['phone'] ?? '') }}">
            </div>
            <div>
                <label for="category">What is this about?</label>
                <select id="category" name="category">
                    @foreach (\App\Models\Ticket::CATEGORIES as $key => $label)
                        <option value="{{ $key }}" @selected(old('category', 'issue') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <label for="priority">How urgent is it?</label>
        <select id="priority" name="priority">
            @foreach (\App\Models\Ticket::PRIORITIES as $key => $label)
                <option value="{{ $key }}" @selected(old('priority', 'normal') === $key)>{{ $label }}</option>
            @endforeach
        </select>

        <label for="subject">Subject</label>
        <input id="subject" name="subject" value="{{ old('subject') }}" maxlength="190" required placeholder="Short summary of the problem">
        @error('subject')<div class="err">{{ $message }}</div>@enderror

        <label for="description">Details</label>
        <textarea id="description" name="description" required placeholder="What happened? What did you expect? Steps to reproduce help us a lot.">{{ old('description') }}</textarea>
        @error('description')<div class="err">{{ $message }}</div>@enderror

        <label for="screenshot">Screenshot <span class="meta">(optional, up to 4 MB)</span></label>
        <input id="screenshot" type="file" name="screenshot" accept="image/*">
        @error('screenshot')<div class="err">{{ $message }}</div>@enderror

        <button type="submit">Submit ticket</button>
    </form>
</div>
@endsection

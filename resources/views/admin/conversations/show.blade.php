@extends('admin.layouts.app')

@section('title', 'Conversation Thread')

@section('content')
    <div class="toolbar">
        <a class="btn btn-gray" href="{{ route('admin.conversations.index') }}">&larr; Back</a>
        <span class="muted">
            {{ $conversation->visitor->name ?? 'Anonymous' }} · {{ $conversation->message_count }} messages ·
            started {{ $conversation->started_at?->diffForHumans() }}
        </span>
    </div>

    <div class="card">
        <div class="meta-grid" style="margin-bottom:18px;">
            <div class="meta-item"><div class="k">Status</div><div class="v"><span class="pill-status {{ $conversation->status }}">{{ $conversation->status }}</span></div></div>
            <div class="meta-item"><div class="k">Session</div><div class="v">{{ $conversation->session_id }}</div></div>
            <div class="meta-item"><div class="k">Page</div><div class="v">{{ $conversation->current_page ?? '—' }}</div></div>
            <div class="meta-item"><div class="k">Location</div><div class="v">{{ $conversation->city }}, {{ $conversation->country }}</div></div>
        </div>

        <div class="msg-thread">
            @forelse ($conversation->messages as $message)
                <div class="msg {{ $message->role }}">
                    {{ $message->message }}
                    <div class="meta">
                        {{ $message->role }} · {{ $message->created_at }}
                        @if ($message->ai_model)
                            · {{ $message->ai_model }} ({{ $message->ai_latency_ms }}ms)
                        @endif
                    </div>
                </div>
            @empty
                <p class="muted">No messages in this conversation.</p>
            @endforelse
        </div>
    </div>
@endsection
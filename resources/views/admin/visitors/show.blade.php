@extends('admin.layouts.app')

@section('title', 'Visitor Details')

@section('content')
    <div class="toolbar">
        <a class="btn btn-gray" href="{{ route('admin.visitors.index') }}">&larr; Back</a>
    </div>

    <div class="card">
        <h2 style="font-size:1.05rem;color:#f5f0e0;margin-bottom:14px;">
            {{ $visitor->name ?? 'Anonymous Visitor' }}
        </h2>
        <div class="meta-grid">
            <div class="meta-item"><div class="k">Session</div><div class="v">{{ $visitor->session_id }}</div></div>
            <div class="meta-item"><div class="k">Email</div><div class="v">{{ $visitor->email ?? '—' }}</div></div>
            <div class="meta-item"><div class="k">Phone</div><div class="v">{{ $visitor->phone ?? '—' }}</div></div>
            <div class="meta-item"><div class="k">IP</div><div class="v">{{ $visitor->ip_address }}</div></div>
            <div class="meta-item"><div class="k">Location</div><div class="v">{{ $visitor->city }}, {{ $visitor->country }}</div></div>
            <div class="meta-item"><div class="k">Device</div><div class="v">{{ $visitor->device }}</div></div>
            <div class="meta-item"><div class="k">Browser</div><div class="v">{{ $visitor->browser }}</div></div>
            <div class="meta-item"><div class="k">OS</div><div class="v">{{ $visitor->os }}</div></div>
            <div class="meta-item"><div class="k">Screen</div><div class="v">{{ $visitor->screen_resolution ?? '—' }}</div></div>
            <div class="meta-item"><div class="k">First Visit</div><div class="v">{{ $visitor->first_visit }}</div></div>
            <div class="meta-item"><div class="k">Last Visit</div><div class="v">{{ $visitor->last_visit }}</div></div>
            <div class="meta-item"><div class="k">Referrer</div><div class="v">{{ $visitor->referrer ?? '—' }}</div></div>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size:1.05rem;color:#f5f0e0;margin-bottom:14px;">
            Conversations ({{ $visitor->conversations->count() }})
        </h2>
        @forelse ($visitor->conversations as $conversation)
            <div style="border-top:1px solid rgba(255,255,255,.06);padding:12px 0;">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                    <span>
                        <span class="pill-status {{ $conversation->status }}">{{ $conversation->status }}</span>
                        <span class="muted" style="margin-left:8px;">{{ $conversation->message_count }} messages · {{ $conversation->started_at?->diffForHumans() }}</span>
                    </span>
                    <a class="btn btn-gold btn-sm" href="{{ route('admin.conversations.show', $conversation) }}">View thread</a>
                </div>
            </div>
        @empty
            <p class="muted">No conversations for this visitor.</p>
        @endforelse
    </div>
@endsection
@extends('admin.layouts.app')

@section('title', 'Conversation Thread')
@section('crumb-page', 'Thread')

@php
    $statusMap = [
        'active' => ['AI ACTIVE', 'badge--gold'],
        'waiting' => ['WAITING', 'badge--gray'],
        'resolved' => ['RESOLVED', 'badge--green'],
        'human_requested' => ['HUMAN REQUESTED', 'badge--amber'],
    ];
    [$label, $class] = $statusMap[$conversation->status] ?? [$conversation->status, 'badge--gray'];
    $visitor = $conversation->visitor;
@endphp

@section('header-actions')
    <a class="btn btn--ghost" href="{{ route('admin.conversations.index') }}">
        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-left"/></svg>
        All Conversations
    </a>
    @if ($visitor)
        <a class="btn btn--secondary" href="{{ route('admin.visitors.show', $visitor) }}">
            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-user"/></svg>
            Visitor Profile
        </a>
    @endif
@endsection

@section('content')
    <div class="chat-layout">
        <!-- LEFT: conversation information -->
        <div class="thread-panel">
            <div class="thread-panel__title">Conversation</div>
            <div class="thread-panel__item">
                <span class="thread-panel__k">Status</span>
                <span class="thread-panel__v"><span class="badge {{ $class }}">{{ $label }}</span></span>
            </div>
            <div class="thread-panel__item">
                <span class="thread-panel__k">Visitor</span>
                <span class="thread-panel__v">{{ $visitor->name ?? 'Anonymous' }}</span>
            </div>
            <div class="thread-panel__item">
                <span class="thread-panel__k">Messages</span>
                <span class="thread-panel__v">{{ $conversation->message_count }}</span>
            </div>
            <div class="thread-panel__item">
                <span class="thread-panel__k">Started</span>
                <span class="thread-panel__v">{{ $conversation->started_at?->format('M j, Y · H:i') }}</span>
            </div>
            <div class="thread-panel__item">
                <span class="thread-panel__k">Session</span>
                <span class="thread-panel__v" style="display:flex;align-items:center;gap:6px;">
                    <span style="font-family:var(--font-num);font-size:11px;">{{ \Illuminate\Support\Str::limit($conversation->session_id, 18) }}</span>
                    <button type="button" class="icon-btn" style="width:26px;height:26px;" data-copy="{{ $conversation->session_id }}" aria-label="Copy session ID" title="Copy session ID">
                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-copy"/></svg>
                    </button>
                </span>
            </div>
            <div class="thread-panel__item">
                <span class="thread-panel__k">Page</span>
                <span class="thread-panel__v" style="font-size:11.5px;">{{ $conversation->current_page ?? '—' }}</span>
            </div>
            <div class="thread-panel__item">
                <span class="thread-panel__k">Location</span>
                <span class="thread-panel__v">{{ $conversation->city }}, {{ $conversation->country }}</span>
            </div>
            <div class="thread-panel__item">
                <span class="thread-panel__k">Device</span>
                <span class="thread-panel__v">{{ $conversation->device ?? '—' }}</span>
            </div>
            <div class="thread-panel__item">
                <span class="thread-panel__k">Browser</span>
                <span class="thread-panel__v">{{ $conversation->browser ?? '—' }}</span>
            </div>
        </div>

        <!-- CENTER: chat thread -->
        <div class="card" style="margin-bottom:0;">
            <div class="card__head">
                <div>
                    <div class="card__title">Message Thread</div>
                    <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">
                        {{ $visitor->name ?? 'Anonymous' }} · {{ $conversation->message_count }} messages
                    </div>
                </div>
            </div>
            <div class="card__body">
                <div class="chat-thread">
                    @forelse ($conversation->messages as $message)
                        @php
                            $bubble = match ($message->role) {
                                'user' => 'chat-bubble--visitor',
                                'assistant' => 'chat-bubble--ai',
                                'human' => 'chat-bubble--human',
                                default => 'chat-bubble--system',
                            };
                            $tag = match ($message->role) {
                                'user' => 'Visitor',
                                'assistant' => 'AI',
                                'human' => 'Human Admin',
                                default => 'System',
                            };
                        @endphp
                        <div class="chat-bubble {{ $bubble }}">
                            {{ $message->message }}
                            <div class="chat-bubble__meta">
                                <span class="chat-bubble__tag">{{ $tag }}</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ $message->created_at->format('M j, Y H:i') }}</span>
                                @if ($message->ai_model)
                                    <span aria-hidden="true">·</span>
                                    <span>{{ $message->ai_model }} · {{ $message->ai_latency_ms }}ms</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="empty" style="padding:40px 12px;">
                            <div class="empty__icon"><svg class="icon" aria-hidden="true"><use href="#i-message-square"/></svg></div>
                            <div class="empty__title">No messages in this conversation</div>
                            <div class="empty__text">The thread appears to have ended before any messages were recorded.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- RIGHT: visitor profile -->
        <div class="thread-panel">
            <div class="thread-panel__title">Visitor</div>
            @if ($visitor)
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:6px;">
                    <div class="avatar" aria-hidden="true">
                        {{ collect(explode(' ', $visitor->name ?? '?'))->filter()->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') }}
                    </div>
                    <div>
                        <div style="font-size:13.5px;font-weight:600;color:#f1ece1;">{{ $visitor->name ?? 'Anonymous' }}</div>
                        <div style="font-size:11px;color:#7f786b;">ID {{ $visitor->id }}</div>
                    </div>
                </div>
                <div class="thread-panel__item">
                    <span class="thread-panel__k">Location</span>
                    <span class="thread-panel__v">{{ $visitor->city }}, {{ $visitor->country }}</span>
                </div>
                <div class="thread-panel__item">
                    <span class="thread-panel__k">IP Address</span>
                    <span class="thread-panel__v" style="display:flex;align-items:center;gap:6px;">
                        <span style="font-family:var(--font-num);font-size:11px;">{{ $visitor->ip_address }}</span>
                        <button type="button" class="icon-btn" style="width:26px;height:26px;" data-copy="{{ $visitor->ip_address }}" aria-label="Copy IP address" title="Copy IP address">
                            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-copy"/></svg>
                        </button>
                    </span>
                </div>
                <div class="thread-panel__item">
                    <span class="thread-panel__k">Device</span>
                    <span class="thread-panel__v">{{ $visitor->device }}</span>
                </div>
                <div class="thread-panel__item">
                    <span class="thread-panel__k">Browser / OS</span>
                    <span class="thread-panel__v">{{ $visitor->browser }} · {{ $visitor->os }}</span>
                </div>
                <div class="thread-panel__item">
                    <span class="thread-panel__k">Total Visits</span>
                    <span class="thread-panel__v">{{ $visitor->total_conversations }} conversations</span>
                </div>
                <div style="margin-top:14px;">
                    <a class="btn btn--secondary btn--sm btn--block" href="{{ route('admin.visitors.show', $visitor) }}">
                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-eye"/></svg>
                        View Full Profile
                    </a>
                </div>
            @else
                <div class="empty" style="padding:24px 8px;">
                    <div class="empty__icon" style="width:40px;height:40px;"><svg class="icon" aria-hidden="true"><use href="#i-user"/></svg></div>
                    <div class="empty__title" style="font-size:13px;">No visitor data</div>
                    <div class="empty__text" style="font-size:11.5px;">This conversation is not linked to a visitor record.</div>
                </div>
            @endif
        </div>
    </div>
@endsection
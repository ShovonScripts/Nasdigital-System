@extends('admin.layouts.app')

@section('title', 'Visitor Profile')
@section('crumb-page', 'Visitor Profile')

@php
    $name = $visitor->name ?? 'Anonymous Visitor';
    $initials = collect(explode(' ', $name))->filter()->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
    $statusMap = [
        'active' => ['AI ACTIVE', 'badge--gold'],
        'waiting' => ['WAITING', 'badge--gray'],
        'resolved' => ['RESOLVED', 'badge--green'],
        'human_requested' => ['HUMAN REQUESTED', 'badge--amber'],
    ];
@endphp

@section('header-actions')
    <a class="btn btn--ghost" href="{{ route('admin.visitors.index') }}">
        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-left"/></svg>
        All Visitors
    </a>
@endsection

@section('content')
    <!-- PROFILE HERO -->
    <div class="card">
        <div class="profile-hero">
            <div class="profile-hero__avatar" aria-hidden="true">{{ $initials }}</div>
            <div style="flex:1;min-width:0;">
                <div class="profile-hero__name">{{ $name }}</div>
                <div class="profile-hero__sub">
                    Visitor ID {{ $visitor->id }} · {{ $visitor->total_conversations }} conversations
                    @if ($visitor->email)
                        · {{ $visitor->email }}
                    @endif
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:24px;font-weight:700;color:#f1ece1;font-variant-numeric:tabular-nums;">{{ $visitor->total_conversations }}</div>
                <div style="font-size:10px;letter-spacing:0.16em;text-transform:uppercase;color:#5d574d;">Total chats</div>
            </div>
        </div>
    </div>

    <!-- DETAILS -->
    <div class="card">
        <div class="card__head">
            <div class="card__title">Visitor Intelligence</div>
        </div>
        <div class="card__body">
            <div class="meta-grid">
                <div class="meta-item">
                    <div class="meta-item__k">Session ID</div>
                    <div class="meta-item__v" style="display:flex;align-items:center;gap:6px;">
                        <span style="font-family:var(--font-num);font-size:11px;">{{ $visitor->session_id }}</span>
                        <button type="button" class="icon-btn" style="width:26px;height:26px;" data-copy="{{ $visitor->session_id }}" aria-label="Copy session ID" title="Copy session ID">
                            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-copy"/></svg>
                        </button>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">IP Address</div>
                    <div class="meta-item__v">{{ $visitor->ip_address }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Location</div>
                    <div class="meta-item__v">
                        @if ($visitor->city || $visitor->country)
                            {{ $visitor->city }}, {{ $visitor->country }}
                        @else
                            —
                        @endif
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Device</div>
                    <div class="meta-item__v">{{ $visitor->device ?? '—' }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Browser</div>
                    <div class="meta-item__v">{{ $visitor->browser ?? '—' }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Operating System</div>
                    <div class="meta-item__v">{{ $visitor->os ?? '—' }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Language</div>
                    <div class="meta-item__v">{{ $visitor->language ?? '—' }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Screen</div>
                    <div class="meta-item__v">{{ $visitor->screen_resolution ?? '—' }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Referrer</div>
                    <div class="meta-item__v">{{ $visitor->referrer ?? '—' }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">First Visit</div>
                    <div class="meta-item__v">{{ $visitor->first_visit?->format('M j, Y · H:i') }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Last Visit</div>
                    <div class="meta-item__v">{{ $visitor->last_visit?->diffForHumans() }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Contact</div>
                    <div class="meta-item__v">
                        {{ $visitor->email ?: ($visitor->phone ?: '—') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CONVERSATION HISTORY -->
    <div class="card">
        <div class="card__head">
            <div class="card__title">Conversation History</div>
            <span class="toolbar__count"><strong>{{ $visitor->conversations->count() }}</strong> conversations</span>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Messages</th>
                        <th>Started</th>
                        <th style="text-align:right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($visitor->conversations as $conversation)
                        @php
                            [$label, $class] = $statusMap[$conversation->status] ?? [$conversation->status, 'badge--gray'];
                        @endphp
                        <tr>
                            <td><span class="badge {{ $class }}">{{ $label }}</span></td>
                            <td class="cell-num">{{ $conversation->message_count }}</td>
                            <td class="cell-muted">{{ $conversation->started_at?->diffForHumans() }}</td>
                            <td style="text-align:right;">
                                <a class="row-link" href="{{ route('admin.conversations.show', $conversation) }}">View Thread
                                    <svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty">
                                    <div class="empty__icon"><svg class="icon" aria-hidden="true"><use href="#i-chat"/></svg></div>
                                    <div class="empty__title">No conversations yet</div>
                                    <div class="empty__text">This visitor hasn't started a chat with the AI assistant yet. Conversation history will appear here.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="stats">
        <div class="stat">
            <div class="num">{{ number_format($totalVisitors) }}</div>
            <div class="lbl">Total Visitors</div>
        </div>
        <div class="stat">
            <div class="num">{{ number_format($todayVisitors) }}</div>
            <div class="lbl">Visitors Today</div>
        </div>
        <div class="stat">
            <div class="num">{{ number_format($totalConversations) }}</div>
            <div class="lbl">Conversations</div>
        </div>
        <div class="stat">
            <div class="num">{{ number_format($totalMessages) }}</div>
            <div class="lbl">Messages</div>
        </div>
        <div class="stat">
            <div class="num">{{ number_format($pendingRequests) }}</div>
            <div class="lbl">Pending Human Requests</div>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size:1.05rem;color:#f5f0e0;margin-bottom:14px;">Recent Conversations</h2>
        <table>
            <thead>
                <tr>
                    <th>Visitor</th>
                    <th>Status</th>
                    <th>Messages</th>
                    <th>Started</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentConversations as $conversation)
                    <tr>
                        <td>{{ $conversation->visitor->name ?? 'Anonymous' }}</td>
                        <td><span class="pill-status {{ $conversation->status }}">{{ $conversation->status }}</span></td>
                        <td>{{ $conversation->message_count }}</td>
                        <td>{{ $conversation->started_at?->diffForHumans() }}</td>
                        <td><a class="btn btn-gold btn-sm" href="{{ route('admin.conversations.show', $conversation) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">No conversations yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2 style="font-size:1.05rem;color:#f5f0e0;margin-bottom:14px;">Recent Human Requests</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Telegram</th>
                    <th>Status</th>
                    <th>Requested</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentRequests as $request)
                    <tr>
                        <td>{{ $request->caller_name ?? $request->visitor->name ?? 'Anonymous' }}</td>
                        <td>{{ $request->telegram ? '@' . ltrim($request->telegram, '@') : '—' }}</td>
                        <td><span class="pill-status {{ $request->status }}">{{ $request->status }}</span></td>
                        <td>{{ $request->requested_at?->diffForHumans() }}</td>
                        <td><a class="btn btn-gold btn-sm" href="{{ route('admin.human-requests.index', ['status' => 'pending']) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">No human requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
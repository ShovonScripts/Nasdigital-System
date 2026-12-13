@extends('admin.layouts.app')

@section('title', 'Conversations')

@php
    $statusMap = [
        'active' => ['AI ACTIVE', 'badge--gold'],
        'waiting' => ['WAITING', 'badge--gray'],
        'resolved' => ['RESOLVED', 'badge--green'],
        'human_requested' => ['HUMAN REQUESTED', 'badge--amber'],
    ];
@endphp

@section('content')
    <form method="GET" action="{{ route('admin.conversations.index') }}">
        <div class="toolbar">
            <select class="select" name="status" aria-label="Filter by status" onchange="this.form.submit()">
                <option value="">All statuses</option>
                @foreach (['active', 'waiting', 'resolved', 'human_requested'] as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                        {{ $statusMap[$status][0] }}
                    </option>
                @endforeach
            </select>
            <div class="toolbar__spacer"></div>
            <div class="toolbar__count"><strong>{{ $conversations->total() }}</strong> conversations</div>
        </div>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Status</th>
                        <th>Messages</th>
                        <th>Page</th>
                        <th>Started</th>
                        <th style="text-align:right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($conversations as $conversation)
                        @php
                            [$label, $class] = $statusMap[$conversation->status] ?? [$conversation->status, 'badge--gray'];
                        @endphp
                        <tr>
                            <td class="row-primary">{{ $conversation->visitor->name ?? 'Anonymous' }}</td>
                            <td><span class="badge {{ $class }}">{{ $label }}</span></td>
                            <td class="cell-num">{{ $conversation->message_count }}</td>
                            <td class="cell-muted" style="max-width:220px;">{{ \Illuminate\Support\Str::limit($conversation->current_page ?? '—', 48) }}</td>
                            <td class="cell-muted">{{ $conversation->started_at?->diffForHumans() }}</td>
                            <td style="text-align:right;">
                                <a class="row-link" href="{{ route('admin.conversations.show', $conversation) }}">View
                                    <svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <div class="empty__icon"><svg class="icon" aria-hidden="true"><use href="#i-chat"/></svg></div>
                                    <div class="empty__title">No conversations here yet</div>
                                    <div class="empty__text">When visitors start talking with the Nas Digital AI assistant, their conversations will appear here.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-foot">
            <div class="table-foot__info">
                Showing {{ $conversations->firstItem() ?? 0 }}–{{ $conversations->lastItem() ?? 0 }} of {{ $conversations->total() }} conversations
            </div>
            <div class="pagination">{{ $conversations->links('admin.partials.pagination') }}</div>
        </div>
    </div>
@endsection
@extends('admin.layouts.app')

@section('title', 'Human Requests')

@php
    $reqMap = [
        'pending' => ['PENDING', 'badge--amber'],
        'contacted' => ['CONTACTED', 'badge--blue'],
        'resolved' => ['RESOLVED', 'badge--green'],
    ];
    $tabs = [
        '' => 'All',
        'pending' => 'Pending',
        'contacted' => 'In Progress',
        'resolved' => 'Resolved',
    ];
    $current = (string) request('status');
    $pendingTotal = $requests->total();
@endphp

@section('content')
    <div class="toolbar">
        <a class="btn {{ !$current ? 'btn--primary' : 'btn--ghost' }}" href="{{ route('admin.human-requests.index') }}">All</a>
        <a class="btn {{ $current === 'pending' ? 'btn--primary' : 'btn--ghost' }}" href="{{ route('admin.human-requests.index', ['status' => 'pending']) }}">Pending</a>
        <a class="btn {{ $current === 'contacted' ? 'btn--primary' : 'btn--ghost' }}" href="{{ route('admin.human-requests.index', ['status' => 'contacted']) }}">In Progress</a>
        <a class="btn {{ $current === 'resolved' ? 'btn--primary' : 'btn--ghost' }}" href="{{ route('admin.human-requests.index', ['status' => 'resolved']) }}">Resolved</a>
        <div class="toolbar__spacer"></div>
        <div class="toolbar__count"><strong>{{ $pendingTotal }}</strong> requests</div>
    </div>

    <div class="queue-grid">
        @forelse ($requests as $request)
            @php
                [$rLabel, $rClass] = $reqMap[$request->status] ?? [$request->status, 'badge--gray'];
                $name = $request->caller_name ?? $request->visitor->name ?? 'Anonymous';
                $initials = collect(explode(' ', $name))->filter()->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
            @endphp
            <article class="queue-item {{ $request->status === 'pending' ? 'queue-item--pending' : '' }}">
                <div class="queue-item__head">
                    <div class="queue-item__avatar" aria-hidden="true">{{ $initials }}</div>
                    <div style="flex:1;min-width:0;">
                        <div class="queue-item__name">{{ $name }}</div>
                        <div class="queue-item__sub">
                            @if ($request->contact_info)
                                @if ($request->contact_platform === 'telegram')
                                    <i class="fa-brands fa-telegram" style="color:#0088cc;"></i> {{ '@' . ltrim($request->contact_info, '@') }}
                                @else
                                    <i class="fa-brands fa-whatsapp" style="color:#25D366;"></i> {{ $request->contact_info }}
                                @endif
                            @else
                                No contact given
                            @endif
                        </div>
                    </div>
                    <span class="badge {{ $rClass }}">{{ $rLabel }}</span>
                </div>

                <div class="queue-item__msg" title="{{ $request->latest_message }}">{{ $request->latest_message ?? 'No message recorded.' }}</div>

                <div class="queue-item__foot">
                    <span class="queue-item__time">
                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-clock"/></svg>
                        {{ $request->requested_at?->diffForHumans() }}
                    </span>
                    <div class="queue-item__actions">
                        @if ($request->conversation)
                            <a class="btn btn--ghost btn--sm" href="{{ route('admin.conversations.show', $request->conversation) }}" title="Open the conversation thread">
                                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-eye"/></svg>
                                Thread
                            </a>
                        @endif
                        @if ($request->status === 'pending')
                            <form method="POST" action="{{ route('admin.human-requests.update', $request) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="contacted">
                                <button type="submit" class="btn btn--primary btn--sm">Mark Contacted</button>
                            </form>
                        @elseif ($request->status === 'contacted')
                            <form method="POST" action="{{ route('admin.human-requests.update', $request) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="resolved">
                                <button type="submit" class="btn btn--secondary btn--sm">Mark Resolved</button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="card" style="grid-column:1/-1;margin-bottom:0;">
                <div class="empty">
                    <div class="empty__icon"><svg class="icon" aria-hidden="true"><use href="#i-headset"/></svg></div>
                    <div class="empty__title">{{ $current ? 'No ' . ($tabs[$current] ?? 'human') . ' requests' : 'No human requests yet' }}</div>
                    <div class="empty__text">
                        @if ($current === 'pending')
                            When visitors ask to speak to a person, their requests appear here as potential leads.
                        @else
                            When a visitor asks for human assistance, their request will appear here ready for you to follow up on.
                        @endif
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($requests->hasPages())
        <div class="card" style="margin-top:18px;">
            <div class="table-foot">
                <div class="table-foot__info">Showing {{ $requests->firstItem() ?? 0 }}–{{ $requests->lastItem() ?? 0 }} of {{ $requests->total() }} requests</div>
                <div class="pagination">{{ $requests->links('admin.partials.pagination') }}</div>
            </div>
        </div>
    @endif
@endsection
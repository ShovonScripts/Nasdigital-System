@extends('admin.layouts.app')

@section('title', 'Dashboard')

@php
    $statusMap = [
        'active' => ['AI ACTIVE', 'badge--gold'],
        'waiting' => ['WAITING', 'badge--gray'],
        'resolved' => ['RESOLVED', 'badge--green'],
        'human_requested' => ['HUMAN REQUESTED', 'badge--amber'],
    ];
    $reqMap = [
        'pending' => ['PENDING', 'badge--amber'],
        'contacted' => ['CONTACTED', 'badge--blue'],
        'resolved' => ['RESOLVED', 'badge--green'],
    ];

    function trendHtml(?float $pct, string $label): string
    {
        if ($pct === null) {
            return '<span class="kpi__trend">' . e($label) . '</span>';
        }
        $up = $pct >= 0;
        $cls = $up ? 'delta--up' : 'delta--down';
        $arrow = $up ? '&#9650;' : '&#9660;';
        return '<span class="kpi__trend"><span class="delta ' . $cls . '">' . $arrow . ' ' . number_format(abs($pct), 1) . '%</span> ' . e($label) . '</span>';
    }

    $escalation = $totalConversations > 0 ? $escalationRate : null;
@endphp

@section('content')
    <!-- KPI ROW -->
    <div class="kpi-grid">
        <div class="kpi">
            <div class="kpi__top">
                <span class="kpi__label">Total Visitors</span>
                <span class="kpi__icon"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-users"/></svg></span>
            </div>
            <div class="kpi__value">{{ number_format($totalVisitors) }}</div>
            {!! trendHtml($kpis['visitors'], 'vs previous 30 days') !!}
        </div>

        <div class="kpi">
            <div class="kpi__top">
                <span class="kpi__label">Visitors Today</span>
                <span class="kpi__icon"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-activity"/></svg></span>
            </div>
            <div class="kpi__value">{{ number_format($todayVisitors) }}</div>
            {!! trendHtml($kpis['today'], 'vs yesterday') !!}
        </div>

        <div class="kpi">
            <div class="kpi__top">
                <span class="kpi__label">Conversations</span>
                <span class="kpi__icon"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-chat"/></svg></span>
            </div>
            <div class="kpi__value">{{ number_format($totalConversations) }}</div>
            {!! trendHtml($kpis['conversations'], 'vs previous 30 days') !!}
        </div>

        <div class="kpi">
            <div class="kpi__top">
                <span class="kpi__label">Messages</span>
                <span class="kpi__icon"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-message-square"/></svg></span>
            </div>
            <div class="kpi__value">{{ number_format($totalMessages) }}</div>
            {!! trendHtml($kpis['messages'], 'vs previous 30 days') !!}
        </div>

        <div class="kpi kpi--pending">
            <div class="kpi__top">
                <span class="kpi__label">Pending Human Requests</span>
                <span class="kpi__icon"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-headset"/></svg></span>
            </div>
            <div class="kpi__value">{{ number_format($pendingRequests) }}</div>
            <span class="kpi__trend">Awaiting your attention</span>
        </div>
    </div>

    <!-- VISITOR INTELLIGENCE -->
    <div class="card">
        <div class="chart-toolbar">
            <div>
                <div class="card__title">Visitor Intelligence</div>
                <div class="card__sub">Understand how people discover and interact with Nas Digital.</div>
            </div>
            <div class="chart-legend">
                <span class="chart-legend__item"><span class="chart-legend__dot chart-legend__dot--gold"></span>Visitors</span>
                <span class="chart-legend__item"><span class="chart-legend__dot chart-legend__dot--blue"></span>Conversations</span>
            </div>
        </div>

        <div class="chart-range chart-range--flush" role="group" aria-label="Chart range">
            <button type="button" class="chart-range__btn" data-range="7">7 days</button>
            <button type="button" class="chart-range__btn chart-range__btn--active" data-range="30" aria-pressed="true">30 days</button>
            <button type="button" class="chart-range__btn" data-range="90">90 days</button>
        </div>

        <div class="chart-canvas" id="dashboardChart"></div>

        <div class="chart-stats">
            <div class="chart-stat">
                <div class="chart-stat__k">Visitors · selected period</div>
                <div class="chart-stat__v" id="chartStatVisitors">0</div>
            </div>
            <div class="chart-stat">
                <div class="chart-stat__k">Conversations · selected period</div>
                <div class="chart-stat__v" id="chartStatConversations">0</div>
            </div>
            <div class="chart-stat">
                <div class="chart-stat__k">Period shown</div>
                <div class="chart-stat__v" id="chartStatSpan">30 days</div>
            </div>
        </div>
    </div>

    <script type="application/json" id="dashboardChartData">{!! json_encode($chartRanges, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- CONVERSATION INTELLIGENCE -->
    <div class="split split--flush">
        <div class="card card--flush">
            <div class="card__head">
                <div class="card__title">Conversation Intelligence</div>
            </div>
            <div class="card__body">
                <div class="meta-grid">
                    <div class="meta-item">
                        <div class="meta-item__k">Total Conversations</div>
                        <div class="meta-item__v meta-item__v--stat">{{ number_format($totalConversations) }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-item__k">Total Messages</div>
                        <div class="meta-item__v meta-item__v--stat">{{ number_format($totalMessages) }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-item__k">Avg. Messages / Conversation</div>
                        <div class="meta-item__v meta-item__v--stat">{{ $avgMessagesPerConversation }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-item__k">Escalation Rate</div>
                        <div class="meta-item__v meta-item__v--stat">{{ $escalation !== null ? $escalation . '%' : 'Not enough data' }}</div>
                    </div>
                </div>

                <div class="bar-block">
                    <div class="bar-head">
                        <span class="bar-head__label">AI vs Human-assisted</span>
                        <span class="bar-head__total">{{ $totalConversations }} conversations</span>
                    </div>
                    <div class="bar-track">
                        @if ($totalConversations > 0)
                            <div class="bar-fill bar-fill--ai" style="width:{{ max(0, ($aiOnlyConversations / $totalConversations) * 100) }}%;" title="AI conversations"></div>
                            <div class="bar-fill bar-fill--human" style="width:{{ max(0, ($humanAssisted / $totalConversations) * 100) }}%;" title="Human-assisted"></div>
                        @else
                            <div style="width:100%;"></div>
                        @endif
                    </div>
                    <div class="bar-legend">
                        <span class="chart-legend__item"><span class="chart-legend__dot chart-legend__dot--gold"></span>AI · {{ number_format($aiOnlyConversations) }}</span>
                        <span class="chart-legend__item"><span class="chart-legend__dot chart-legend__dot--blue"></span>Human-assisted · {{ number_format($humanAssisted) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card--flush">
            <div class="card__head">
                <div class="card__title">Human Support Queue</div>
            </div>
            <div class="card__body list-card__body">
                @forelse ($recentRequests as $request)
                    @php
                        [$rLabel, $rClass] = $reqMap[$request->status] ?? [$request->status, 'badge--gray'];
                    @endphp
                    <div class="list-item">
                        <div class="avatar avatar--xs" aria-hidden="true">
                            {{ collect(explode(' ', $request->caller_name ?? $request->visitor->name ?? '?'))->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') }}
                        </div>
                        <div class="list-item__main">
                            <div class="list-item__title">{{ $request->caller_name ?? $request->visitor->name ?? 'Anonymous' }}</div>
                            <div class="list-item__meta">{{ $request->requested_at?->diffForHumans() }} · {{ \Illuminate\Support\Str::limit($request->latest_message ?? '', 44) }}</div>
                        </div>
                        <span class="badge {{ $rClass }}">{{ $rLabel }}</span>
                    </div>
                @empty
                    <div class="empty empty--compact">
                        <div class="empty__icon empty__icon--sm"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></div>
                        <div class="empty__title">Queue is clear</div>
                        <div class="empty__text">No human support requests right now. New requests from visitors will appear here instantly.</div>
                    </div>
                @endforelse
                <div class="list-footer">
                    <a class="row-link" href="{{ route('admin.human-requests.index') }}">View full queue
                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- RECENT CONVERSATIONS -->
    <div class="card">
        <div class="card__head">
            <div class="card__title">Recent Conversations</div>
            <a class="row-link" href="{{ route('admin.conversations.index') }}">All conversations
                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-right"/></svg>
            </a>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Status</th>
                        <th>Messages</th>
                        <th>Started</th>
                        <th class="cell-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentConversations as $conversation)
                        @php
                            [$label, $class] = $statusMap[$conversation->status] ?? [$conversation->status, 'badge--gray'];
                        @endphp
                        <tr>
                            <td class="row-primary">{{ $conversation->visitor->name ?? 'Anonymous' }}</td>
                            <td><span class="badge {{ $class }}">{{ $label }}</span></td>
                            <td class="cell-num">{{ $conversation->message_count }}</td>
                            <td class="cell-muted">{{ $conversation->started_at?->diffForHumans() }}</td>
                            <td class="cell-right">
                                <a class="row-link" href="{{ route('admin.conversations.show', $conversation) }}">View
                                    <svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty empty--roomy">
                                    <div class="empty__icon"><svg class="icon" aria-hidden="true"><use href="#i-chat"/></svg></div>
                                    <div class="empty__title">No conversations yet</div>
                                    <div class="empty__text">When visitors start talking with the Nas Digital AI assistant, their conversations will appear here.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
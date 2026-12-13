@extends('admin.layouts.app')

@section('title', 'Visitors')

@section('content')
    <form method="GET" action="{{ route('admin.visitors.index') }}">
        <div class="toolbar">
            <div class="toolbar__search">
                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-search"/></svg>
                <input class="search-input" type="text" name="q" placeholder="Search name, IP, session, location..." value="{{ request('q') }}" aria-label="Search visitors">
            </div>
            <select class="select" name="country" aria-label="Filter by country" onchange="this.form.submit()">
                <option value="">All countries</option>
                @foreach ($countries as $country)
                    <option value="{{ $country }}" {{ request('country') === $country ? 'selected' : '' }}>{{ $country }}</option>
                @endforeach
            </select>
            <select class="select" name="device" aria-label="Filter by device" onchange="this.form.submit()">
                <option value="">All devices</option>
                @foreach ($devices as $device)
                    <option value="{{ $device }}" {{ request('device') === $device ? 'selected' : '' }}>{{ $device }}</option>
                @endforeach
            </select>
            <select class="select" name="browser" aria-label="Filter by browser" onchange="this.form.submit()">
                <option value="">All browsers</option>
                @foreach ($browsers as $browser)
                    <option value="{{ $browser }}" {{ request('browser') === $browser ? 'selected' : '' }}>{{ $browser }}</option>
                @endforeach
            </select>
            <select class="select" name="os" aria-label="Filter by operating system" onchange="this.form.submit()">
                <option value="">All OS</option>
                @foreach ($oses as $os)
                    <option value="{{ $os }}" {{ request('os') === $os ? 'selected' : '' }}>{{ $os }}</option>
                @endforeach
            </select>
            <div class="toolbar__spacer"></div>
            <div class="toolbar__count"><strong>{{ $visitors->total() }}</strong> visitors</div>
        </div>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Location</th>
                        <th>Device</th>
                        <th>Browser / OS</th>
                        <th>Chats</th>
                        <th>Last Visit</th>
                        <th style="text-align:right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($visitors as $visitor)
                        <tr>
                            <td class="row-primary">{{ $visitor->name ?? 'Anonymous' }}
                                <div style="font-size:11px;color:#5d574d;font-family:var(--font-num);margin-top:2px;">{{ $visitor->ip_address }}</div>
                            </td>
                            <td class="cell-muted">
                                @if ($visitor->city || $visitor->country)
                                    {{ $visitor->city }}, {{ $visitor->country }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="cell-muted">{{ $visitor->device ?? '—' }}</td>
                            <td class="cell-muted">{{ $visitor->browser }} · {{ $visitor->os }}</td>
                            <td class="cell-num">{{ $visitor->total_conversations }}</td>
                            <td class="cell-muted">{{ $visitor->last_visit?->diffForHumans() }}</td>
                            <td style="text-align:right;">
                                <a class="row-link" href="{{ route('admin.visitors.show', $visitor) }}">Profile
                                    <svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    <div class="empty__icon"><svg class="icon" aria-hidden="true"><use href="#i-users"/></svg></div>
                                    <div class="empty__title">No visitors found</div>
                                    <div class="empty__text">Once people visit the Nas Digital site, their device and location profile will appear here.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-foot">
            <div class="table-foot__info">
                Showing {{ $visitors->firstItem() ?? 0 }}–{{ $visitors->lastItem() ?? 0 }} of {{ $visitors->total() }} visitors
            </div>
            <div class="pagination">{{ $visitors->links('admin.partials.pagination') }}</div>
        </div>
    </div>
@endsection
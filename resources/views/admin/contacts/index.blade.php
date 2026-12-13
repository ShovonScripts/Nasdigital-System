@extends('admin.layouts.app')

@section('title', 'Contact Submissions')
@section('page-title', 'Contact Submissions')
@section('page-desc', 'Messages submitted through the contact form on the home page.')

@php
    $filterParams = fn () => array_filter([
        'status' => request('status'),
        'q' => request('q') ?: null,
    ], fn ($v) => $v !== null && $v !== '');

    $sortLink = function (string $col) use ($currentSort, $currentDirection, $filterParams) {
        $nextDir = $currentSort === $col && $currentDirection === 'asc' ? 'desc' : 'asc';

        return route('admin.contacts.index', array_merge($filterParams(), [
            'sort' => $col,
            'direction' => $nextDir,
        ]));
    };

    $sortIcon = fn (string $col) => $currentSort === $col ? ($currentDirection === 'asc' ? '↑' : '↓') : '';
@endphp

@section('header-actions')
    <div class="toolbar" style="margin-bottom:0;">
        <div class="btn-group">
            <a href="{{ route('admin.contacts.index', ['status' => 'all']) }}"
               class="btn {{ request()->get('status', 'all') === 'all' ? 'btn--primary' : 'btn--secondary' }}">
                All
            </a>
            <a href="{{ route('admin.contacts.index', ['status' => 'unread']) }}"
               class="btn {{ request()->get('status') === 'unread' ? 'btn--primary' : 'btn--secondary' }}">
                Unread
                @if($unreadContacts > 0)
                    <span class="nav-badge">{{ $unreadContacts }}</span>
                @endif
            </a>
            <a href="{{ route('admin.contacts.index', ['status' => 'read']) }}"
               class="btn {{ request()->get('status') === 'read' ? 'btn--primary' : 'btn--secondary' }}">
                Read
            </a>
        </div>
    </div>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.contacts.index') }}" class="toolbar">
        <input type="hidden" name="status" value="{{ $currentStatus }}">
        <input type="hidden" name="sort" value="{{ $currentSort }}">
        <input type="hidden" name="direction" value="{{ $currentDirection }}">
        <div class="toolbar__search">
            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-search"/></svg>
            <input type="search" name="q" id="contactSearch" value="{{ $searchQuery }}"
                   class="input search-input" placeholder="Search name, email, subject, message…"
                   aria-label="Search contact submissions">
        </div>
        @if ($searchQuery !== '')
            <a class="btn btn--ghost btn--sm"
               href="{{ route('admin.contacts.index', array_filter(['status' => request('status')])) }}">Clear</a>
        @endif
        <div class="toolbar__spacer"></div>
        <div class="toolbar__count"><strong>{{ $submissions->total() }}</strong> {{ Str::plural('message', $submissions->total()) }}</div>
    </form>

    <form method="POST" action="{{ route('admin.contacts.bulk') }}" id="contactsBulkForm">@csrf</form>

    <div class="bulkbar" id="bulkBar" hidden>
        <span class="bulkbar__count" id="bulkCount">0 selected</span>
        <div class="toolbar__spacer"></div>
        <button type="submit" form="contactsBulkForm" name="action" value="read" class="btn btn--secondary btn--sm">Mark read</button>
        <button type="submit" form="contactsBulkForm" name="action" value="unread" class="btn btn--secondary btn--sm">Mark unread</button>
        <button type="submit" form="contactsBulkForm" name="action" value="delete" class="btn btn--danger btn--sm"
                data-confirm="The selected submissions will be permanently deleted."
                data-confirm-title="Delete selected?">Delete</button>
    </div>

    <div class="card">
        <div class="card__body" style="padding:0;">
            <div class="table-wrap">
                <table class="data-table" role="table" id="contactsTable">
                    <thead>
                        <tr>
                            <th style="width:36px;">
                                <input type="checkbox" id="checkAll" aria-label="Select all on this page">
                            </th>
                                <th style="width:60px;">#</th>
                                <th><a class="th-sort {{ $currentSort === 'name' ? 'th-sort--active' : '' }}" href="{{ $sortLink('name') }}">Contact Info <span class="th-sort__icon">{{ $sortIcon('name') }}</span></a></th>
                                <th><a class="th-sort {{ $currentSort === 'subject' ? 'th-sort--active' : '' }}" href="{{ $sortLink('subject') }}">Subject <span class="th-sort__icon">{{ $sortIcon('subject') }}</span></a></th>
                                <th>Message Preview</th>
                                <th style="width:160px;"><a class="th-sort {{ $currentSort === 'created_at' ? 'th-sort--active' : '' }}" href="{{ $sortLink('created_at') }}">Date <span class="th-sort__icon">{{ $sortIcon('created_at') }}</span></a></th>
                                <th style="width:100px;"><a class="th-sort {{ $currentSort === 'is_read' ? 'th-sort--active' : '' }}" href="{{ $sortLink('is_read') }}">Status <span class="th-sort__icon">{{ $sortIcon('is_read') }}</span></a></th>
                                <th style="width:120px; text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($submissions as $submission)
                                <tr class="{{ !$submission->is_read ? 'table-row--unread' : '' }}">
                                    <td><input type="checkbox" form="contactsBulkForm" class="row-check" name="ids[]" value="{{ $submission->id }}" aria-label="Select submission #{{ $submission->id }}"></td>
                                    <td class="cell-num">#{{ str_pad($submission->id, 4, '0', STR_PAD_LEFT) }}</td>
                                    <td>
                                        <div class="row-primary">{{ e($submission->name) }}</div>
                                        <div class="cell-muted" style="font-size:12px; margin-top:2px;">{{ e($submission->email) }}</div>
                                    </td>
                                    <td>
                                        <div class="row-primary" style="max-width:220px; overflow:hidden; text-overflow:ellipsis;">
                                            {{ e($submission->subject) }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="cell-muted" style="max-width:300px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                            {{ Str::limit($submission->message, 60) }}
                                        </div>
                                    </td>
                                    <td class="cell-num">
                                        {{ $submission->created_at->format('M d, Y') }}
                                        <div class="cell-muted" style="font-size:11px; margin-top:2px;">{{ $submission->created_at->format('H:i') }}</div>
                                    </td>
                                    <td>
                                        @if($submission->is_read)
                                            <span class="badge badge--gray">Read</span>
                                        @else
                                            <span class="badge badge--amber">Unread</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="display:flex; align-items:center; justify-content:flex-end; gap:6px;">
                                            <a href="{{ route('admin.contacts.show', $submission) }}"
                                               class="icon-btn icon-btn--sm" title="View details" aria-label="View">
                                                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-eye"/></svg>
                                            </a>
                                            <form method="POST" action="{{ route('admin.contacts.update', $submission) }}" style="margin:0;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="icon-btn icon-btn--sm" title="{{ $submission->is_read ? 'Mark unread' : 'Mark read' }}" aria-label="{{ $submission->is_read ? 'Mark unread' : 'Mark read' }}">
                                                    <svg class="icon icon--sm" aria-hidden="true"><use href="{{ $submission->is_read ? '#i-envelope' : '#i-check' }}"/></svg>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.contacts.destroy', $submission) }}" style="margin:0;"
                                                  data-confirm="This contact submission will be permanently deleted."
                                                  data-confirm-title="Delete submission?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="icon-btn icon-btn--sm" style="color:var(--red);" title="Delete" aria-label="Delete">
                                                    <svg class="icon icon--sm" aria-hidden="true"><use href="#i-trash"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="text-align:center; padding:60px 20px; color:var(--ink-4);">
                                        <svg class="icon" style="width:48px; height:48px; margin:0 auto 16px; opacity:0.5;" aria-hidden="true"><use href="#i-envelope"/></svg>
                                        <div>{{ $searchQuery !== '' ? 'No submissions match your search.' : 'No contact submissions found.' }}</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($submissions->hasPages())
                    <div class="table-foot">
                        {!! $submissions->appends(request()->query())->links('admin.partials.pagination') !!}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

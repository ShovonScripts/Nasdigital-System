@extends('admin.layouts.app')

@section('title', 'Knowledge Base')

@php
    $statusMap = [
        '1' => ['Active', 'badge--green'],
        '0' => ['Inactive', 'badge--gray'],
    ];
@endphp

@section('header-actions')
    <a class="btn btn--primary" href="{{ route('admin.knowledge.create') }}">
        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-plus"/></svg>
        Add Knowledge
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.knowledge.index') }}">
        <div class="toolbar">
            <div class="toolbar__search">
                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-search"/></svg>
                <input class="search-input" type="text" name="q" placeholder="Search category, keywords, content..." value="{{ request('q') }}" aria-label="Search knowledge base">
            </div>
            <select class="select" name="category" aria-label="Filter by category" onchange="this.form.submit()">
                <option value="">All categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <select class="select" name="status" aria-label="Filter by status" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <div class="toolbar__spacer"></div>
            <div class="toolbar__count"><strong>{{ $entries->total() }}</strong> entries</div>
        </div>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Order</th>
                        <th>Content</th>
                        <th>Keywords</th>
                        <th>Updated</th>
                        <th>Status</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $entry)
                        @php
                            $key = $entry->active ? '1' : '0';
                            [$label, $class] = $statusMap[$key];
                        @endphp
                        <tr>
                            <td>
                                <span style="font-family:var(--font-num);font-size:12px;color:#c9a15c;letter-spacing:0.04em;">{{ $entry->category }}</span>
                            </td>
                            <td>
                                <div class="order-actions">
                                    <form method="POST" action="{{ route('admin.knowledge.move', $entry) }}" title="Move up">
                                        @csrf
                                        <input type="hidden" name="direction" value="up">
                                        <button type="submit" class="icon-btn icon-btn--sm" {{ $loop->first && $entries->onFirstPage() ? 'disabled' : '' }} aria-label="Move up">
                                            <i class="fa-solid fa-chevron-up"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.knowledge.move', $entry) }}" title="Move down">
                                        @csrf
                                        <input type="hidden" name="direction" value="down">
                                        <button type="submit" class="icon-btn icon-btn--sm" {{ $loop->last && !$entries->hasMorePages() ? 'disabled' : '' }} aria-label="Move down">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td class="cell-muted" style="max-width:340px;">{{ \Illuminate\Support\Str::limit($entry->content, 110) }}</td>
                            <td class="cell-muted" style="max-width:180px;">{{ $entry->keywords ? \Illuminate\Support\Str::limit($entry->keywords, 48) : '—' }}</td>
                            <td class="cell-muted">{{ $entry->updated_at?->diffForHumans() }}</td>
                            <td><span class="badge {{ $class }}">{{ $label }}</span></td>
                            <td style="text-align:right;white-space:nowrap;">
                                <a class="btn btn--ghost btn--sm" href="{{ route('admin.knowledge.edit', $entry) }}">
                                    <svg class="icon icon--sm" aria-hidden="true"><use href="#i-edit"/></svg>
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.knowledge.destroy', $entry) }}" style="display:inline-block;"
                                    data-confirm="This knowledge entry will be permanently deleted. The AI will no longer use it to answer visitor questions."
                                    data-confirm-title="Delete knowledge entry?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn--sm">
                                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-trash"/></svg>
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    <div class="empty__icon"><svg class="icon" aria-hidden="true"><use href="#i-book"/></svg></div>
                                    <div class="empty__title">No knowledge entries yet</div>
                                    <div class="empty__text">This is where you teach the Nas Digital AI assistant. Add entries so it can answer visitor questions with accurate, on-brand information.</div>
                                    <a class="btn btn--primary" href="{{ route('admin.knowledge.create') }}" style="margin-top:10px;">
                                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-plus"/></svg>
                                        Add your first entry
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-foot">
            <div class="table-foot__info">
                Showing {{ $entries->firstItem() ?? 0 }}–{{ $entries->lastItem() ?? 0 }} of {{ $entries->total() }} entries
            </div>
            <div class="pagination">{{ $entries->links('admin.partials.pagination') }}</div>
        </div>
    </div>
@endsection
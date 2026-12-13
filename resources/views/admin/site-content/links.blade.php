@extends('admin.layouts.app')

@section('title', 'Link Cards')
@section('crumb-page', 'Link Cards')
@section('page-title', 'Link Cards')
@section('page-desc', 'The cards shown in the "Main links" section of the details page.')

@section('header-actions')
    <a class="btn btn--primary" href="{{ route('admin.site-content.links.create') }}">
        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-plus"/></svg>
        Add Link Card
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card__head">
            <div>
                <div class="card__title">Link Cards</div>
                <div class="card__sub">Reorder them with the arrows — the order here is the order visitors see.</div>
            </div>
            <a class="btn btn--primary btn--sm" href="{{ route('admin.site-content.links.create') }}">
                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-plus"/></svg>
                Add Card
            </a>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Icon</th>
                        <th>Title</th>
                        <th>Sub</th>
                        <th>URL</th>
                        <th>About</th>
                        <th style="width:90px;">Visible</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($links as $link)
                        <tr>
                            <td>
                                <div class="order-actions">
                                    <form method="POST" action="{{ route('admin.site-content.links.move', $link) }}" title="Move up">
                                        @csrf
                                        <input type="hidden" name="direction" value="up">
                                        <button type="submit" class="icon-btn icon-btn--sm" {{ $loop->first ? 'disabled' : '' }} aria-label="Move up">
                                            <i class="fa-solid fa-chevron-up"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.site-content.links.move', $link) }}" title="Move down">
                                        @csrf
                                        <input type="hidden" name="direction" value="down">
                                        <button type="submit" class="icon-btn icon-btn--sm" {{ $loop->last ? 'disabled' : '' }} aria-label="Move down">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td>
                                @if ($link->icon)
                                    <i class="{{ $link->icon }}" aria-label="{{ $link->icon }}" title="{{ $link->icon }}"></i>
                                @else
                                    <span class="cell-muted">—</span>
                                @endif
                            </td>
                            <td class="cell-muted" style="max-width:180px;">{{ $link->title }}</td>
                            <td class="cell-muted" style="max-width:150px;">{{ $link->sub ?: '—' }}</td>
                            <td class="cell-muted" style="max-width:220px;"><a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer">{{ \Illuminate\Support\Str::limit($link->url, 40) }}</a></td>
                            <td class="cell-muted" style="max-width:260px;">{{ $link->about ? \Illuminate\Support\Str::limit($link->about, 60) : '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.site-content.links.toggle', $link) }}" title="{{ $link->is_active ? 'Click to hide' : 'Click to show' }}">
                                    @csrf
                                    <button type="submit" class="icon-btn icon-btn--sm" aria-label="{{ $link->is_active ? 'Hide card' : 'Show card' }}"
                                        {{ $link->is_active ? '' : 'style="color:var(--ink-4);"' }}>
                                        <svg class="icon icon--sm" aria-hidden="true"><use href="{{ $link->is_active ? '#i-eye' : '#i-x' }}"/></svg>
                                    </button>
                                </form>
                            </td>
                            <td style="text-align:right;white-space:nowrap;">
                                <a class="btn btn--ghost btn--sm" href="{{ route('admin.site-content.links.edit', $link) }}">
                                    <svg class="icon icon--sm" aria-hidden="true"><use href="#i-edit"/></svg>
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.site-content.links.destroy', $link) }}" style="display:inline-block;"
                                    data-confirm="This link card will be removed from the details page."
                                    data-confirm-title="Delete link card?">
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
                            <td colspan="8">
                                <div class="empty">
                                    <div class="empty__icon"><svg class="icon" aria-hidden="true"><use href="#i-globe"/></svg></div>
                                    <div class="empty__title">No link cards yet</div>
                                    <div class="empty__text">Add cards to show quick links in the details page "Main links" section.</div>
                                    <a class="btn btn--primary" href="{{ route('admin.site-content.links.create') }}" style="margin-top:10px;">
                                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-plus"/></svg>
                                        Add your first card
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
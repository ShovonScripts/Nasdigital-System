@extends('admin.layouts.app')

@section('title', 'Conversations')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.conversations.index') }}">
            <select class="form-control" name="status" onchange="this.form.submit()">
                <option value="">All statuses</option>
                @foreach (['active', 'waiting', 'resolved', 'human_requested'] as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
        </form>
        <span class="muted">{{ $conversations->total() }} conversations</span>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Visitor</th>
                    <th>Status</th>
                    <th>Messages</th>
                    <th>Page</th>
                    <th>Started</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($conversations as $conversation)
                    <tr>
                        <td>{{ $conversation->visitor->name ?? 'Anonymous' }}</td>
                        <td><span class="pill-status {{ $conversation->status }}">{{ $conversation->status }}</span></td>
                        <td>{{ $conversation->message_count }}</td>
                        <td style="max-width:200px;">{{ \Illuminate\Support\Str::limit($conversation->current_page ?? '—', 40) }}</td>
                        <td>{{ $conversation->started_at?->diffForHumans() }}</td>
                        <td><a class="btn btn-gold btn-sm" href="{{ route('admin.conversations.show', $conversation) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No conversations found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $conversations->links() }}</div>
    </div>
@endsection
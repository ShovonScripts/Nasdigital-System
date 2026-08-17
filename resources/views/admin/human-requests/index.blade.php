@extends('admin.layouts.app')

@section('title', 'Human Requests')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.human-requests.index') }}">
            <select class="form-control" name="status" onchange="this.form.submit()">
                <option value="">All statuses</option>
                @foreach (['pending', 'contacted', 'resolved'] as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
        </form>
        <span class="muted">{{ $requests->total() }} requests</span>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Telegram</th>
                    <th>Latest Message</th>
                    <th>Status</th>
                    <th>Requested</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $request)
                    <tr>
                        <td>{{ $request->caller_name ?? $request->visitor->name ?? 'Anonymous' }}</td>
                        <td>{{ $request->telegram ? '@' . ltrim($request->telegram, '@') : '—' }}</td>
                        <td style="max-width:220px;">{{ \Illuminate\Support\Str::limit($request->latest_message ?? '—', 60) }}</td>
                        <td><span class="pill-status {{ $request->status }}">{{ $request->status }}</span></td>
                        <td>{{ $request->requested_at?->diffForHumans() }}</td>
                        <td style="white-space:nowrap;">
                            @if ($request->status === 'pending')
                                <form method="POST" action="{{ route('admin.human-requests.update', $request) }}" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="contacted">
                                    <button class="btn btn-gold btn-sm" type="submit">Mark Contacted</button>
                                </form>
                            @elseif ($request->status === 'contacted')
                                <form method="POST" action="{{ route('admin.human-requests.update', $request) }}" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="resolved">
                                    <button class="btn btn-gray btn-sm" type="submit">Mark Resolved</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No human requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $requests->links() }}</div>
    </div>
@endsection
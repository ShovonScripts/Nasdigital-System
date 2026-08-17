@extends('admin.layouts.app')

@section('title', 'Visitors')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.visitors.index') }}">
            <input class="search-input" type="text" name="q" placeholder="Search name, IP, country..." value="{{ request('q') }}">
            <button class="btn btn-gold" type="submit">Search</button>
        </form>
        <span class="muted">{{ $visitors->total() }} visitors</span>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>IP</th>
                    <th>Location</th>
                    <th>Device</th>
                    <th>Chats</th>
                    <th>Last Visit</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($visitors as $visitor)
                    <tr>
                        <td>{{ $visitor->name ?? 'Anonymous' }}</td>
                        <td>{{ $visitor->ip_address }}</td>
                        <td>{{ $visitor->city }}, {{ $visitor->country }}</td>
                        <td>{{ $visitor->device }} · {{ $visitor->browser }}</td>
                        <td>{{ $visitor->total_conversations }}</td>
                        <td>{{ $visitor->last_visit?->diffForHumans() }}</td>
                        <td><a class="btn btn-gold btn-sm" href="{{ route('admin.visitors.show', $visitor) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">No visitors found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $visitors->links() }}</div>
    </div>
@endsection
@extends('admin.layouts.app')

@section('title', 'Knowledge Base')

@section('content')
    <div class="toolbar">
        <a class="btn btn-gold" href="{{ route('admin.knowledge.create') }}">+ Add Entry</a>
        <span class="muted">{{ $entries->total() }} entries</span>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Content</th>
                    <th>Keywords</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($entries as $entry)
                    <tr>
                        <td><code>{{ $entry->category }}</code></td>
                        <td style="max-width:340px;">{{ \Illuminate\Support\Str::limit($entry->content, 90) }}</td>
                        <td style="max-width:180px;" class="muted">{{ \Illuminate\Support\Str::limit($entry->keywords, 40) }}</td>
                        <td>
                            <span class="pill-status {{ $entry->active ? 'active' : 'inactive' }}">
                                {{ $entry->active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="white-space:nowrap;">
                            <a class="btn btn-gold btn-sm" href="{{ route('admin.knowledge.edit', $entry) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.knowledge.destroy', $entry) }}" style="display:inline;"
                                onsubmit="return confirm('Delete this entry?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-red btn-sm" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">No knowledge entries yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $entries->links() }}</div>
    </div>
@endsection
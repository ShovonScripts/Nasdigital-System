@extends('admin.layouts.app')

@section('title', $entry->exists ? 'Edit Knowledge Entry' : 'New Knowledge Entry')

@section('content')
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ $entry->exists ? route('admin.knowledge.update', $entry) : route('admin.knowledge.store') }}">
            @csrf
            @if ($entry->exists)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="category">Category</label>
                <input class="form-control" id="category" name="category" value="{{ old('category', $entry->category) }}" placeholder="e.g. about_founder" required>
            </div>

            <div class="form-group">
                <label for="content">Content</label>
                <textarea class="form-control" id="content" name="content" placeholder="What should the AI know about this topic?" required>{{ old('content', $entry->content) }}</textarea>
            </div>

            <div class="form-group">
                <label for="keywords">Keywords</label>
                <input class="form-control" id="keywords" name="keywords" value="{{ old('keywords', $entry->keywords) }}" placeholder="comma separated: nasir uddin, founder, mr nas">
                <span class="muted">Used to match visitor questions to this entry.</span>
            </div>

            <div class="form-group">
                <div class="checkbox-line">
                    <input type="checkbox" id="active" name="active" value="1" {{ old('active', $entry->exists ? $entry->active : true) ? 'checked' : '' }}>
                    <label for="active">Active (used by the AI)</label>
                </div>
            </div>

            <div style="display:flex;gap:10px;">
                <button class="btn btn-gold" type="submit">{{ $entry->exists ? 'Update Entry' : 'Create Entry' }}</button>
                <a class="btn btn-gray" href="{{ route('admin.knowledge.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
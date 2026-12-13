@extends('admin.layouts.app')

@section('title', $knowledge->exists ? 'Edit Knowledge Entry' : 'New Knowledge Entry')
@section('crumb-page', $knowledge->exists ? 'Edit Entry' : 'New Entry')

@section('content')
    <div class="card" style="max-width:760px;">
        <div class="card__head">
            <div>
                <div class="card__title">{{ $knowledge->exists ? 'Edit Knowledge Entry' : 'New Knowledge Entry' }}</div>
                <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">What should the AI know about this topic?</div>
            </div>
        </div>

        <div class="card__body">
            <form method="POST" action="{{ $knowledge->exists ? route('admin.knowledge.update', $knowledge) : route('admin.knowledge.store') }}">
                @csrf
                @if ($knowledge->exists)
                    @method('PUT')
                @endif

                <div class="field">
                    <label class="field__label" for="category">Category</label>
                    <input class="input" id="category" name="category" value="{{ old('category', $knowledge->category) }}"
                        placeholder="e.g. about_founder" required>
                    <div class="field__hint">A short machine-friendly label used to group related knowledge.</div>
                </div>

                <div class="field">
                    <label class="field__label" for="content">Content</label>
                    <textarea class="textarea" id="content" name="content" placeholder="Describe what the AI should know..." required>{{ old('content', $knowledge->content) }}</textarea>
                    <div class="field__hint">This is the source of truth the AI uses to answer visitors about this topic.</div>
                </div>

                <div class="field">
                    <label class="field__label" for="keywords">Keywords</label>
                    <input class="input" id="keywords" name="keywords" value="{{ old('keywords', $knowledge->keywords) }}"
                        placeholder="nasir uddin, founder, mr nas">
                    <div class="field__hint">Comma-separated terms used to match visitor questions to this entry.</div>
                </div>

                <div class="field" style="margin-bottom:28px;">
                    <label class="checkbox">
                        <input type="checkbox" id="active" name="active" value="1" {{ old('active', $knowledge->exists ? $knowledge->active : true) ? 'checked' : '' }}>
                        <span>Active — used by the AI assistant</span>
                    </label>
                </div>

                <div style="display:flex;gap:10px;align-items:center;">
                    <button class="btn btn--primary" type="submit">{{ $knowledge->exists ? 'Save Changes' : 'Create Entry' }}</button>
                    <a class="btn btn--ghost" href="{{ route('admin.knowledge.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

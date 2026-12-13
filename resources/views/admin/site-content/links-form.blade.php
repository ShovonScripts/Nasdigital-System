@extends('admin.layouts.app')

@section('title', $siteLink->exists ? 'Edit Link Card' : 'New Link Card')
@section('crumb-page', $siteLink->exists ? 'Edit Link Card' : 'New Link Card')

@section('content')
    <div class="card card--narrow">
        <div class="card__head">
            <div>
                <div class="card__title">{{ $siteLink->exists ? 'Edit Link Card' : 'New Link Card' }}</div>
                <div class="card__sub">A card shown in the details page "Main links" section.</div>
            </div>
        </div>

        <div class="card__body">
            <form method="POST" action="{{ $siteLink->exists ? route('admin.site-content.links.update', $siteLink) : route('admin.site-content.links.store') }}">
                @csrf
                @if ($siteLink->exists)
                    @method('PUT')
                @endif

                <div class="field">
                    <label class="field__label" for="title">Title</label>
                    <input class="input" id="title" name="title" value="{{ old('title', $siteLink->title) }}"
                        placeholder="e.g. NasHub" required>
                </div>

                @include('admin.partials.icon-picker', ['icon' => old('icon', $siteLink->icon)])

                <div class="field">
                    <label class="field__label" for="sub">Sub</label>
                    <input class="input" id="sub" name="sub" value="{{ old('sub', $siteLink->sub) }}"
                        placeholder="e.g. Build your portfolio">
                    <div class="field__hint">The small line under the title.</div>
                </div>

                <div class="field">
                    <label class="field__label" for="url">URL</label>
                    <input class="input" id="url" name="url" value="{{ old('url', $siteLink->url) }}"
                        placeholder="https://..." required>
                </div>

                <div class="field">
                    <label class="field__label" for="about">About</label>
                    <textarea class="textarea" id="about" name="about" placeholder="Short description shown when the card is opened.">{{ old('about', $siteLink->about) }}</textarea>
                </div>

                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', session()->hasOldInput() ? false : $siteLink->is_active))>
                        <span>Show this card on the details page</span>
                    </label>
                </div>

                <div class="form-actions">
                    <button class="btn btn--primary" type="submit">{{ $siteLink->exists ? 'Save Changes' : 'Create Card' }}</button>
                    <a class="btn btn--ghost" href="{{ route('admin.site-content.links.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

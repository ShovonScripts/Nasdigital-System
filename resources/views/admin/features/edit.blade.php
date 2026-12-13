@extends('admin.layouts.app')

@section('title', 'Hero')
@section('crumb-page', 'Hero')
@section('page-title', 'Hero')
@section('page-desc', 'The home page hero — image, name, title and description.')

@section('content')
    <div class="card card--narrow">
        <div class="card__head">
            <div>
                <div class="card__title">Features Hero</div>
                <div class="card__sub">This is the first thing visitors see at the root page. The full details page stays unchanged at /details.</div>
            </div>
        </div>

        <div class="card__body">
            <form method="POST" action="{{ route('admin.features.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="field">
                    <label class="field__label">Hero image</label>
                    <div class="hero-preview-row">
                        <div class="hero-preview" data-hero-preview data-hero-name="features_name">
                            <img class="hero-preview__img" src="{{ $features['image'] }}" alt="Hero image preview">
                            <div class="hero-preview__name">{{ $features['name'] }}</div>
                        </div>
                        <div class="hero-preview__controls">
                            <input class="input" type="file" name="features_image" data-hero-file accept="image/jpeg,image/png,image/webp" aria-label="Upload hero image">
                            <label class="checkbox" style="margin-top:10px;">
                                <input type="checkbox" name="remove_features_image" value="1" data-hero-restore>
                                <span>Restore the default image</span>
                            </label>
                            <div class="field__hint">JPG, PNG or WebP, up to 2 MB. The name floats over the bottom of the photo, just like on the homepage.</div>
                        </div>
                    </div>
                </div>

                <div class="field">
                    <label class="field__label" for="features_image_alt">Image alt text</label>
                    <input class="input" id="features_image_alt" name="features_image_alt" value="{{ old('features_image_alt', $features['image_alt']) }}" maxlength="200">
                    <div class="field__hint">Describes the photo for screen readers and SEO.</div>
                </div>

                <div class="field">
                    <label class="field__label" for="features_name">Name</label>
                    <input class="input" id="features_name" name="features_name" value="{{ old('features_name', $features['name']) }}" maxlength="100">
                </div>

                <div class="field">
                    <label class="field__label" for="features_eyebrow">Eyebrow text</label>
                    <input class="input" id="features_eyebrow" name="features_eyebrow" value="{{ old('features_eyebrow', $features['eyebrow']) }}" maxlength="100" placeholder="Digital Growth Studio">
                    <div class="field__hint">The small label shown above the main title on the homepage. Leave blank to hide it.</div>
                </div>

                <div class="field">
                    <label class="field__label" for="features_title">Title</label>
                    <label class="checkbox" style="margin-bottom:10px;">
                        <input type="checkbox" name="features_title_enabled" value="1" @checked(old('features_title_enabled', session()->hasOldInput() ? '0' : $features['title_enabled']))>
                        <span>Show the title on the homepage</span>
                    </label>
                    <input class="input" id="features_title" name="features_title" value="{{ old('features_title', $features['title']) }}" maxlength="100">
                    <div class="field__hint">The main headline above the description. Untick the checkbox or leave blank to hide it.</div>
                </div>

                <div class="field">
                    <label class="field__label" for="features_description">Short description</label>
                    <textarea name="features_description" id="features_description" hidden>{!! old('features_description', $features['description']) !!}</textarea>
                    <div class="rte-toolbar" role="toolbar" aria-label="Formatting tools">
                        <button type="button" class="icon-btn rte-btn" data-rte="bold" title="Bold" aria-label="Bold"><i class="fa-solid fa-bold"></i></button>
                        <button type="button" class="icon-btn rte-btn" data-rte="italic" title="Italic" aria-label="Italic"><i class="fa-solid fa-italic"></i></button>
                        <button type="button" class="icon-btn rte-btn" data-rte="link" title="Insert link" aria-label="Insert link"><i class="fa-solid fa-link"></i></button>
                        <button type="button" class="icon-btn rte-btn" data-rte="unlink" title="Remove link" aria-label="Remove link"><i class="fa-solid fa-link-slash"></i></button>
                        <button type="button" class="icon-btn rte-btn" data-rte="removeFormat" title="Clear formatting" aria-label="Clear formatting"><i class="fa-solid fa-eraser"></i></button>
                    </div>
                    <div class="rte-area" data-richtext data-richtext-target="features_description" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Short description with formatting"></div>
                    <div class="field__hint">A short one or two line summary shown under the name. Highlight text to make it <strong>bold</strong>, <em>italic</em>, or add a link.</div>
                </div>

                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="features_content_enabled" value="1" @checked(old('features_content_enabled', session()->hasOldInput() ? '0' : $features['content_enabled']))>
                        <span>Show the title and description section on the homepage</span>
                    </label>
                </div>

                <div class="field">
                    <label class="field__label">Headline ticker</label>
                    <label class="checkbox" style="margin-bottom:10px;">
                        <input type="checkbox" name="features_ticker_enabled" value="1" @checked(old('features_ticker_enabled', session()->hasOldInput() ? '0' : $features['ticker_enabled']))>
                        <span>Show the running headline below the image</span>
                    </label>
                    <input class="input" id="features_ticker_text" name="features_ticker_text" value="{{ old('features_ticker_text', $features['ticker_text']) }}" maxlength="220" placeholder="Your latest update or announcement">
                    <div class="field__hint">The headline continuously scrolls from right to left on the homepage.</div>
                </div>

                <div class="field">
                    <label class="field__label" for="features_ticker_link">Ticker link (optional)</label>
                    <input class="input" id="features_ticker_link" name="features_ticker_link" value="{{ old('features_ticker_link', $features['ticker_link']) }}" maxlength="2048" placeholder="https://example.com or /details">
                    <div class="field__hint">When a link is set, the entire ticker is clickable like a button. Leave it blank for text only.</div>
                </div>

                <div class="field">
                    <label class="field__label" for="features_scroll_label">Scroll indicator label</label>
                    <input class="input" id="features_scroll_label" name="features_scroll_label" value="{{ old('features_scroll_label', $features['scroll_label']) }}" maxlength="40">
                    <div class="field__hint">The small label with the down arrow under the description.</div>
                </div>

                <div class="field">
                    <label class="field__label">Swap button</label>
                    <label class="checkbox" style="margin-bottom:10px;">
                        <input type="checkbox" name="features_swap_fab_enabled" value="1" @checked(old('features_swap_fab_enabled', session()->hasOldInput() ? '0' : $features['swap_fab_enabled']))>
                        <span>Show the &quot;Swap for Details&quot; floating button</span>
                    </label>
                    <input class="input" id="features_swap_fab_label" name="features_swap_fab_label" value="{{ old('features_swap_fab_label', $features['swap_fab_label']) }}" maxlength="40">
                    <div class="field__hint">The floating button in the corner that opens the details page.</div>
                </div>

                <div class="field">
                    <label class="field__label">AI chatbot</label>
                    <label class="checkbox" style="margin-bottom:10px;">
                        <input type="checkbox" name="features_chatbot_enabled" value="1" @checked(old('features_chatbot_enabled', session()->hasOldInput() ? '0' : $features['chatbot_enabled']))>
                        <span>Show the AI chatbot widget on the homepage</span>
                    </label>
                    <textarea class="input" id="features_chatbot_welcome" name="features_chatbot_welcome" rows="3" maxlength="500">{{ old('features_chatbot_welcome', $features['chatbot_welcome']) }}</textarea>
                    <div class="field__hint">The chatbot's welcome message.</div>
                    <textarea class="input" id="features_chatbot_questions" name="features_chatbot_questions" rows="5" style="margin-top:10px;">{{ old('features_chatbot_questions', implode("\n", $features['chatbot_questions'])) }}</textarea>
                    <div class="field__hint">Suggestion questions — one per line, up to 10. These appear as clickable chips in the chat.</div>
                </div>

                <div class="form-actions">
                    <button class="btn btn--primary" type="submit">
                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-check"/></svg>
                        Save features
                    </button>
                    <a class="btn btn--ghost" href="{{ route('admin.features.edit') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

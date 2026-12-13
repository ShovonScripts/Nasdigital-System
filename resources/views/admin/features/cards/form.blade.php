@extends('admin.layouts.app')

@section('title', $card->exists ? 'Edit Card' : 'New Card')
@section('crumb-page', $card->exists ? 'Edit Card' : 'New Card')
@section('page-title', $card->exists ? 'Edit Card' : 'New Card')

@section('content')
    <div class="card" style="max-width:760px;">
        <div class="card__head">
            <div>
                <div class="card__title">{{ $card->exists ? 'Edit Card' : 'New Card' }}</div>
                <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">A content card shown below the hero on the home page.</div>
            </div>
        </div>

        <div class="card__body">
            <form method="POST" action="{{ $card->exists ? route('admin.features.cards.update', $card) : route('admin.features.cards.store') }}" enctype="multipart/form-data">
                @csrf
                @if ($card->exists)
                    @method('PUT')
                @endif

                <div class="field">
                    <label class="field__label" for="type">Card type</label>
                    <select class="select" id="type" name="type" data-card-type required>
                        <option value="promo" @selected(old('type', $card->type) === 'promo')>Promotional banner</option>
                        <option value="carousel" @selected(old('type', $card->type) === 'carousel')>Carousel (image slider)</option>
                        <option value="youtube" @selected(old('type', $card->type) === 'youtube')>YouTube video</option>
                        <option value="quote" @selected(old('type', $card->type) === 'quote')>Quote / testimonial</option>
                    </select>
                    <div class="field__hint">Each type shows different content on the homepage.</div>
                </div>

                <div class="field">
                    <label class="field__label" for="title">Title (optional)</label>
                    <input class="input" id="title" name="title" value="{{ old('title', $card->title) }}" maxlength="200" placeholder="e.g. What people are saying">
                    <div class="field__hint">Shown as the heading above the card. Leave blank for none.</div>
                </div>

                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', session()->hasOldInput() ? false : $card->is_active))>
                        <span>Visible on the homepage</span>
                    </label>
                </div>

                <div class="card-panel" data-card-panel="promo" hidden>
                    <div class="panel-title">Promotional banner</div>
                    <div class="field">
                        <label class="field__label">Banner image</label>
                        <div class="hero-preview-row">
                            <div class="hero-preview hero-preview--banner" data-card-image-preview-wrap>
                                <img class="hero-preview__img" data-card-image-preview src="{{ $card->image ?? '' }}" alt="Banner preview">
                            </div>
                            <div class="hero-preview__controls">
                                <input class="input" type="file" name="promo_image" data-card-image-file accept="image/jpeg,image/png,image/webp" aria-label="Upload banner image">
                                @if ($card->exists && $card->image)
                                    <label class="checkbox" style="margin-top:10px;">
                                        <input type="checkbox" name="remove_promo_image" value="1" data-card-image-remove>
                                        <span>Remove the current banner</span>
                                    </label>
                                @endif
                                <div class="field__hint">JPG, PNG or WebP, up to 2 MB. Wide images work best (e.g. 1200×600).</div>
                            </div>
                        </div>
                    </div>
                    <div class="field">
                        <label class="field__label" for="promo_link">Link / button URL (optional)</label>
                        <input class="input" id="promo_link" name="promo_link" value="{{ old('promo_link', $card->link) }}" maxlength="2048" placeholder="https://example.com or /details">
                        <div class="field__hint">When set, the banner becomes clickable.</div>
                    </div>
                    <div class="field">
                        <label class="field__label" for="cta_label">Button text (optional)</label>
                        <input class="input" id="cta_label" name="cta_label" value="{{ old('cta_label', $card->cta_label) }}" maxlength="60" placeholder="Learn more">
                        <div class="field__hint">Custom label for the button. Defaults to "Learn more".</div>
                    </div>
                </div>

                <div class="card-panel" data-card-panel="carousel" hidden>
                    <div class="panel-title">Carousel — image slider</div>
                    <div class="field">
                        <label class="field__label">Slide images</label>
                        @if ($card->exists && !empty($card->options['carousel_images']))
                            <div class="carousel-existing">
                                @foreach ($card->options['carousel_images'] as $i => $path)
                                    <div class="carousel-existing__item" data-carousel-remove>
                                        <img src="{{ $path }}" alt="Slide {{ $i + 1 }}" loading="lazy">
                                        <label class="checkbox">
                                            <input type="checkbox" name="remove_carousel_image[]" value="{{ $path }}">
                                            <span>Remove</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        <input class="input" type="file" name="carousel_images[]" data-carousel-files multiple accept="image/jpeg,image/png,image/webp" aria-label="Upload slide images">
                        <div class="field__hint">Add more slides (up to 12). Existing slides are kept unless you tick Remove.</div>
                    </div>
                </div>

                <div class="card-panel" data-card-panel="youtube" hidden>
                    <div class="panel-title">YouTube video</div>
                    <div class="field">
                        <label class="field__label" for="youtube">Video URL or ID</label>
                        <input class="input" id="youtube" name="youtube" value="{{ old('youtube', $card->options['youtube'] ?? '') }}" maxlength="500" placeholder="https://www.youtube.com/watch?v=..." >
                        <div class="field__hint">Paste the full link or the video ID.</div>
                    </div>
                </div>

                <div class="card-panel" data-card-panel="quote" hidden>
                    <div class="panel-title">Quote / testimonial</div>
                    <div class="field">
                        <label class="field__label" for="quote">Quote text</label>
                        <textarea class="textarea" id="quote" name="quote" rows="3" placeholder="The quote itself...">{{ old('quote', $card->options['quote'] ?? '') }}</textarea>
                    </div>
                    <div class="field">
                        <label class="field__label" for="quote_author">Author (optional)</label>
                        <input class="input" id="quote_author" name="quote_author" value="{{ old('quote_author', $card->options['author'] ?? '') }}" maxlength="200" placeholder="e.g. Jane Doe, Founder">
                    </div>
                </div>

                <div style="display:flex;gap:10px;align-items:center;">
                    <button class="btn btn--primary" type="submit">{{ $card->exists ? 'Save Changes' : 'Create Card' }}</button>
                    <a class="btn btn--ghost" href="{{ route('admin.features.cards.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
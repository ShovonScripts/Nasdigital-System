@extends('admin.layouts.app')

@section('title', 'Hero & Banner')
@section('crumb-page', 'Hero & Banner')
@section('page-title', 'Hero & Banner')
@section('page-desc', 'Banner slides, title and intro text for the details page.')

@section('content')
    <div class="card card--narrow">
        <div class="card__head">
            <div>
                <div class="card__title">Section settings</div>
                <div class="card__sub">Show or hide whole sections of the details page.</div>
            </div>
        </div>
        <div class="card__body">
            <form method="POST" action="{{ route('admin.site-content.sections.update') }}">
                @csrf
                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="details_hero_enabled" value="1" @checked(old('details_hero_enabled', session()->hasOldInput() ? '0' : $sections['hero_enabled']))>
                        <span>Banner carousel (top images)</span>
                    </label>
                </div>
                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="details_title_enabled" value="1" @checked(old('details_title_enabled', session()->hasOldInput() ? '0' : $sections['title_enabled']))>
                        <span>Page title</span>
                    </label>
                </div>
                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="details_subtitle_enabled" value="1" @checked(old('details_subtitle_enabled', session()->hasOldInput() ? '0' : $sections['subtitle_enabled']))>
                        <span>Intro text</span>
                    </label>
                </div>
                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="details_links_enabled" value="1" @checked(old('details_links_enabled', session()->hasOldInput() ? '0' : $sections['links_enabled']))>
                        <span>Main links cards</span>
                    </label>
                </div>
                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="details_socials_enabled" value="1" @checked(old('details_socials_enabled', session()->hasOldInput() ? '0' : $sections['socials_enabled']))>
                        <span>Social icons row</span>
                    </label>
                </div>
                <div class="form-actions">
                    <button class="btn btn--primary btn--sm" type="submit">Save sections</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card card--narrow">
        <div class="card__head">
            <div>
                <div class="card__title">Page title &amp; intro</div>
                <div class="card__sub">The headline and rich intro shown under the banner on the details page.</div>
            </div>
        </div>

        <div class="card__body">
            <form method="POST" action="{{ route('admin.site-content.hero.update') }}">
                @csrf
                <div class="field">
                    <label class="field__label" for="hero_title">Page title</label>
                    <input class="input" id="hero_title" name="hero_title" value="{{ old('hero_title', $heroTitle) }}" maxlength="100">
                    <div class="field__hint">Leave blank to hide the heading.</div>
                </div>

                <div class="field">
                    <label class="field__label">Intro text</label>
                    <textarea name="subtitle_html" id="subtitle_html" hidden>{!! old('subtitle_html', App\Models\SiteSetting::get('subtitle_html', '')) !!}</textarea>
                    <div class="rte-toolbar" role="toolbar" aria-label="Formatting tools">
                        <button type="button" class="icon-btn rte-btn" data-rte="bold" title="Bold" aria-label="Bold"><i class="fa-solid fa-bold"></i></button>
                        <button type="button" class="icon-btn rte-btn" data-rte="italic" title="Italic" aria-label="Italic"><i class="fa-solid fa-italic"></i></button>
                        <button type="button" class="icon-btn rte-btn" data-rte="link" title="Insert link" aria-label="Insert link"><i class="fa-solid fa-link"></i></button>
                        <button type="button" class="icon-btn rte-btn" data-rte="unlink" title="Remove link" aria-label="Remove link"><i class="fa-solid fa-link-slash"></i></button>
                        <button type="button" class="icon-btn rte-btn" data-rte="removeFormat" title="Clear formatting" aria-label="Clear formatting"><i class="fa-solid fa-eraser"></i></button>
                    </div>
                    <div class="rte-area" data-richtext data-richtext-target="subtitle_html" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Intro text with formatting"></div>
                    <div class="field__hint">Shown under the page title. Highlight text to make it <strong>bold</strong>, <em>italic</em>, or add a link.</div>
                </div>

                <div class="form-actions">
                    <button class="btn btn--primary" type="submit">Save text</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card card--narrow">
        <div class="card__head">
            <div>
                <div class="card__title">Banner slides</div>
                <div class="card__sub">Images for the full-width carousel at the top of the details page.</div>
            </div>
        </div>

        <div class="card__body">
            <form method="POST" action="{{ route('admin.site-content.hero.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="field">
                    @foreach($heroSlides as $i => $slide)
                    <div class="slide-row">
                        <div class="slide-row__thumb">
                            <img src="{{ $slide['image'] }}" alt="">
                        </div>
                        <div class="slide-row__fields">
                            <div class="slide-row__line">
                                <input class="input" type="file" name="slide_image[]" accept="image/jpeg,image/png,image/webp" aria-label="Replace slide {{ $i + 1 }} image">
                                <label class="checkbox checkbox--nowrap">
                                    <input type="checkbox" name="remove_slide[]" value="{{ $i }}"
                                        @checked(in_array((string) $i, (array) old('remove_slide', [])))>
                                    <span>Remove</span>
                                </label>
                            </div>
                            <input class="input" type="text" name="slide_alt[]" value="{{ old('slide_alt.'.$i, $slide['alt'] ?? '') }}" placeholder="Alt text (optional)" maxlength="200">
                            <input class="input" type="text" name="slide_link[]" value="{{ old('slide_link.'.$i, $slide['link'] ?? '') }}" placeholder="Link URL (optional, https://…)" maxlength="500">
                        </div>
                    </div>
                    @endforeach

                    <div class="slide-new">
                        <div class="field__hint">Add new slide:</div>
                        <input class="input" type="file" name="slide_image[]" accept="image/jpeg,image/png,image/webp" aria-label="New slide image">
                        <input class="input" type="text" name="slide_alt[]" placeholder="Alt text (optional)" maxlength="200">
                        <input class="input" type="text" name="slide_link[]" placeholder="Link URL (optional)" maxlength="500">
                    </div>
                    <div class="field__hint">JPG, PNG or WebP, up to 2 MB each. Links must start with https://, / or mailto:.</div>
                </div>

                <div class="form-actions">
                    <button class="btn btn--primary" type="submit">
                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-check"/></svg>
                        Save slides
                    </button>
                    <a class="btn btn--ghost" href="{{ route('admin.site-content.hero') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@extends('admin.layouts.app')

@section('title', 'Cards')
@section('crumb-page', 'Cards')
@section('page-title', 'Cards')
@section('page-desc', 'Content cards shown below the hero on the home page — banners, carousels, videos and quotes.')

@section('header-actions')
<a class="btn btn--primary" href="{{ route('admin.features.cards.create') }}">
    <svg class="icon icon--sm" aria-hidden="true">
        <use href="#i-plus" />
    </svg>
    Add Card
</a>
@endsection

@section('content')
<div class="card" style="max-width:860px;margin-bottom:20px;">
    <div class="card__head">
        <div>
            <div class="card__title">Section settings</div>
            <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">Show or hide the cards section and the contact CTA, and edit their texts.</div>
        </div>
    </div>

    <div class="card__body">
        <form method="POST" action="{{ route('admin.features.cards.settings.update') }}">
            @csrf

            <div class="field">
                <label class="checkbox">
                    <input type="checkbox" name="cards_enabled" value="1" @checked(old('cards_enabled', session()->hasOldInput() ? '0' : $settings['cards_enabled']))>
                    <span>Show the feature cards section on the homepage</span>
                </label>
            </div>

            <div class="field">
                <label class="field__label" for="cards_eyebrow">Section eyebrow text</label>
                <input class="input" id="cards_eyebrow" name="cards_eyebrow" value="{{ old('cards_eyebrow', $settings['cards_eyebrow']) }}" maxlength="100">
                <div class="field__hint">The small label above the section heading.</div>
            </div>

            <div class="field">
                <label class="field__label" for="cards_heading">Section heading</label>
                <input class="input" id="cards_heading" name="cards_heading" value="{{ old('cards_heading', $settings['cards_heading']) }}" maxlength="100">
            </div>

            <hr style="border:none;border-top:1px solid #eee6d8;margin:22px 0;">

            <div class="field">
                <label class="checkbox">
                    <input type="checkbox" name="contact_enabled" value="1" @checked(old('contact_enabled', session()->hasOldInput() ? '0' : $settings['contact_enabled']))>
                    <span>Show the contact CTA section (and its form)</span>
                </label>
            </div>

            <div class="field">
                <label class="field__label" for="contact_title">Contact title</label>
                <input class="input" id="contact_title" name="contact_title" value="{{ old('contact_title', $settings['contact_title']) }}" maxlength="100">
            </div>

            <div class="field">
                <label class="field__label" for="contact_subtitle">Contact subtitle</label>
                <textarea class="input" id="contact_subtitle" name="contact_subtitle" rows="2" maxlength="300">{{ old('contact_subtitle', $settings['contact_subtitle']) }}</textarea>
            </div>

            <div class="field">
                <label class="field__label" for="contact_button">Contact button label</label>
                <input class="input" id="contact_button" name="contact_button" value="{{ old('contact_button', $settings['contact_button']) }}" maxlength="60">
            </div>

            <button class="btn btn--primary" type="submit">
                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-check"/></svg>
                Save section settings
            </button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card__head">
        <div>
            <div class="card__title">Features Cards</div>
            <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">Reorder with the arrows — the order here is the order visitors see. Use the power switch to show or hide a card.</div>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Type</th>
                    <th>Preview</th>
                    <th>Title</th>
                    <th>Visible</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cards as $card)
                <tr>
                    <td>
                        <div class="order-actions">
                            <form method="POST" action="{{ route('admin.features.cards.move', $card) }}" title="Move up">
                                @csrf
                                <input type="hidden" name="direction" value="up">
                                <button type="submit" class="icon-btn icon-btn--sm" {{ $loop->first ? 'disabled' : '' }} aria-label="Move up">
                                    <i class="fa-solid fa-chevron-up"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.features.cards.move', $card) }}" title="Move down">
                                @csrf
                                <input type="hidden" name="direction" value="down">
                                <button type="submit" class="icon-btn icon-btn--sm" {{ $loop->last ? 'disabled' : '' }} aria-label="Move down">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    <td>
                        <span class="type-badge type-badge--{{ $card->type }}">{{ $card->typeLabel() }}</span>
                    </td>
                    <td>
                        @php
                        $options = (array) $card->options;
                        $thumb = $card->type === 'carousel'
                        ? ($options['carousel_images'][0] ?? null)
                        : $card->image;
                        @endphp
                        @if ($thumb)
                        <img class="card-thumb" src="{{ $thumb }}" alt="" loading="lazy">
                        @else
                        <span class="card-thumb card-thumb--empty">
                            <i class="fa-solid fa-{{ $card->type === 'youtube' ? 'video' : ($card->type === 'quote' ? 'quote-left' : 'image') }}"></i>
                        </span>
                        @endif
                    </td>
                    <td class="cell-muted" style="max-width:220px;">{{ $card->title ?: '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.features.cards.toggle', $card) }}" class="toggle-form" title="{{ $card->is_active ? 'Click to hide' : 'Click to show' }}">
                            @csrf
                            <button type="submit" class="toggle-pill {{ $card->is_active ? 'toggle-pill--on' : '' }}" aria-pressed="{{ $card->is_active ? 'true' : 'false' }}" aria-label="{{ $card->is_active ? 'Hide card' : 'Show card' }}">
                                <span class="toggle-pill__dot"></span>
                                <span class="toggle-pill__label">{{ $card->is_active ? 'On' : 'Off' }}</span>
                            </button>
                        </form>
                    </td>
                    <td style="text-align:right;white-space:nowrap;">
                        <a class="btn btn--ghost btn--sm" href="{{ route('admin.features.cards.edit', $card) }}">
                            <svg class="icon icon--sm" aria-hidden="true">
                                <use href="#i-edit" />
                            </svg>
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.features.cards.destroy', $card) }}" style="display:inline-block;"
                            data-confirm="This card will be removed from the homepage."
                            data-confirm-title="Delete card?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--danger btn--sm">
                                <svg class="icon icon--sm" aria-hidden="true">
                                    <use href="#i-trash" />
                                </svg>
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty">
                            <div class="empty__icon"><svg class="icon" aria-hidden="true">
                                    <use href="#i-grid" />
                                </svg></div>
                            <div class="empty__title">No cards yet</div>
                            <div class="empty__text">Add a banner, carousel, video or quote to the homepage.</div>
                            <a class="btn btn--primary" href="{{ route('admin.features.cards.create') }}" style="margin-top:10px;">
                                <svg class="icon icon--sm" aria-hidden="true">
                                    <use href="#i-plus" />
                                </svg>
                                Add your first card
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@extends('admin.layouts.app')

@section('title', 'Social Links')
@section('crumb-page', 'Social Links')
@section('page-title', 'Social Links')
@section('page-desc', 'The round social buttons shown on the details page.')

@section('content')
    <div class="card" style="max-width:860px;">
        <div class="card__head">
            <div>
                <div class="card__title">Social Links</div>
                <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">One round button per network — Telegram, YouTube, Facebook and more.</div>
            </div>
        </div>

        <div class="card__body">
            <form method="POST" action="{{ route('admin.site-content.socials.update') }}">
                @csrf

                <div class="field" data-repeater data-next-index="{{ max(count(old('social_links', $socials)), 1) }}">
                    <label class="field__label">Social links</label>
                    <div class="repeater-rows" data-repeater-rows>
                        @forelse (old('social_links', $socials) as $i => $social)
                            @php
                                $icon = is_array($social) ? ($social['icon'] ?? '') : '';
                            @endphp
                            <div class="repeater-row repeater-row--pill" data-repeater-row>
                                <input class="input" name="social_links[{{ $i }}][label]" value="{{ is_array($social) ? ($social['label'] ?? '') : '' }}" placeholder="Label" aria-label="Social label">
                                <input class="input" name="social_links[{{ $i }}][url]" value="{{ is_array($social) ? ($social['url'] ?? '') : '' }}" placeholder="https://..." aria-label="Social URL">
                                <span class="pill-icon" data-icon-picker>
                                    <input type="hidden" name="social_links[{{ $i }}][icon]" data-icon-value value="{{ $icon }}">
                                    <button type="button" class="icon-picker__preview icon-picker__preview--sm" data-icon-preview title="Choose icon" aria-label="Choose icon">
                                        <i class="icon-picker__preview-icon {{ $icon }}"></i>
                                        <span class="icon-picker__preview-label">{{ $icon ? trim(str_replace(['fa-solid', 'fa-regular', 'fa-brands'], '', $icon)) : 'Icon' }}</span>
                                        <span class="icon-picker__preview-action">Pick</span>
                                    </button>
                                </span>
                                <button type="button" class="icon-btn icon-btn--sm" data-repeater-remove aria-label="Remove social link"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                        @empty
                            <div class="repeater-row repeater-row--pill" data-repeater-row>
                                <input class="input" name="social_links[0][label]" placeholder="Label" aria-label="Social label">
                                <input class="input" name="social_links[0][url]" placeholder="https://..." aria-label="Social URL">
                                <span class="pill-icon" data-icon-picker>
                                    <input type="hidden" name="social_links[0][icon]" data-icon-value value="">
                                    <button type="button" class="icon-picker__preview icon-picker__preview--sm" data-icon-preview title="Choose icon" aria-label="Choose icon">
                                        <i class="icon-picker__preview-icon"></i>
                                        <span class="icon-picker__preview-label">Icon</span>
                                        <span class="icon-picker__preview-action">Pick</span>
                                    </button>
                                </span>
                                <button type="button" class="icon-btn icon-btn--sm" data-repeater-remove aria-label="Remove social link"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                        @endforelse
                    </div>
                    <button type="button" class="btn btn--ghost btn--sm" data-repeater-add><i class="fa-solid fa-plus" style="margin-right:6px;"></i>Add social link</button>
                    <div class="field__hint">Rows without a label are ignored when saving.</div>
                    <template data-repeater-template>
                        <div class="repeater-row repeater-row--pill" data-repeater-row>
                            <input class="input" name="social_links[__INDEX__][label]" placeholder="Label" aria-label="Social label">
                            <input class="input" name="social_links[__INDEX__][url]" placeholder="https://..." aria-label="Social URL">
                            <span class="pill-icon" data-icon-picker>
                                <input type="hidden" name="social_links[__INDEX__][icon]" data-icon-value value="">
                                <button type="button" class="icon-picker__preview icon-picker__preview--sm" data-icon-preview title="Choose icon" aria-label="Choose icon">
                                    <i class="icon-picker__preview-icon"></i>
                                    <span class="icon-picker__preview-label">Icon</span>
                                    <span class="icon-picker__preview-action">Pick</span>
                                </button>
                            </span>
                            <button type="button" class="icon-btn icon-btn--sm" data-repeater-remove aria-label="Remove social link"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    </template>
                </div>

                <div style="display:flex;gap:10px;align-items:center;">
                    <button class="btn btn--primary" type="submit">
                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-check"/></svg>
                        Save social links
                    </button>
                    <a class="btn btn--ghost" href="{{ route('admin.site-content.socials') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    @include('admin.partials.icon-picker-modal')
@endsection
@extends('admin.layouts.app')

@section('title', 'Pills')
@section('crumb-page', 'Pills')
@section('page-title', 'Pills')
@section('page-desc', 'Quick action buttons shown on the home page below the title.')

@section('content')
    <div class="card" style="max-width:860px;">
        <div class="card__head">
            <div>
                <div class="card__title">Pills</div>
                <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">Each pill links to a page — add, reorder or remove them freely.</div>
            </div>
        </div>

        <div class="card__body">
            <form method="POST" action="{{ route('admin.features.pills.update') }}">
                @csrf

                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="pills_enabled" value="1" @checked(old('pills_enabled', session()->hasOldInput() ? false : $pills_enabled))>
                        <span>Show the pills row on the homepage</span>
                    </label>
                </div>

                <div class="field" data-repeater data-next-index="{{ max(count(old('pills', $pills)), 1) }}">
                    <label class="field__label">Pills</label>
                    <div class="repeater-rows" data-repeater-rows>
                        @forelse (old('pills', $pills) as $i => $pill)
                            @php
                                $icon = is_array($pill) ? ($pill['icon'] ?? '') : '';
                            @endphp
                            <div class="repeater-row repeater-row--pill" data-repeater-row>
                                <input class="input" name="pills[{{ $i }}][label]" value="{{ is_array($pill) ? ($pill['label'] ?? '') : '' }}" placeholder="Label" aria-label="Pill label">
                                <input class="input" name="pills[{{ $i }}][url]" value="{{ is_array($pill) ? ($pill['url'] ?? '') : '' }}" placeholder="https://..." aria-label="Pill URL">
                                <span class="pill-icon" data-icon-picker>
                                    <input type="hidden" name="pills[{{ $i }}][icon]" data-icon-value value="{{ $icon }}">
                                    <button type="button" class="icon-picker__preview icon-picker__preview--sm" data-icon-preview title="Choose icon" aria-label="Choose icon">
                                        <i class="icon-picker__preview-icon {{ $icon }}"></i>
                                        <span class="icon-picker__preview-label">{{ $icon ? trim(str_replace(['fa-solid', 'fa-regular', 'fa-brands'], '', $icon)) : 'Icon' }}</span>
                                        <span class="icon-picker__preview-action">Pick</span>
                                    </button>
                                </span>
                                <button type="button" class="icon-btn icon-btn--sm" data-repeater-remove aria-label="Remove pill"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                        @empty
                            <div class="repeater-row repeater-row--pill" data-repeater-row>
                                <input class="input" name="pills[0][label]" placeholder="Label" aria-label="Pill label">
                                <input class="input" name="pills[0][url]" placeholder="https://..." aria-label="Pill URL">
                                <span class="pill-icon" data-icon-picker>
                                    <input type="hidden" name="pills[0][icon]" data-icon-value value="">
                                    <button type="button" class="icon-picker__preview icon-picker__preview--sm" data-icon-preview title="Choose icon" aria-label="Choose icon">
                                        <i class="icon-picker__preview-icon"></i>
                                        <span class="icon-picker__preview-label">Icon</span>
                                        <span class="icon-picker__preview-action">Pick</span>
                                    </button>
                                </span>
                                <button type="button" class="icon-btn icon-btn--sm" data-repeater-remove aria-label="Remove pill"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                        @endforelse
                    </div>
                    <button type="button" class="btn btn--ghost btn--sm" data-repeater-add><i class="fa-solid fa-plus" style="margin-right:6px;"></i>Add pill</button>
                    <div class="field__hint">Pick an icon from the Font Awesome pack, or type a class directly (e.g. fa-brands fa-telegram).</div>
                    <template data-repeater-template>
                        <div class="repeater-row repeater-row--pill" data-repeater-row>
                            <input class="input" name="pills[__INDEX__][label]" placeholder="Label" aria-label="Pill label">
                            <input class="input" name="pills[__INDEX__][url]" placeholder="https://..." aria-label="Pill URL">
                            <span class="pill-icon" data-icon-picker>
                                <input type="hidden" name="pills[__INDEX__][icon]" data-icon-value value="">
                                <button type="button" class="icon-picker__preview icon-picker__preview--sm" data-icon-preview title="Choose icon" aria-label="Choose icon">
                                    <i class="icon-picker__preview-icon"></i>
                                    <span class="icon-picker__preview-label">Icon</span>
                                    <span class="icon-picker__preview-action">Pick</span>
                                </button>
                            </span>
                            <button type="button" class="icon-btn icon-btn--sm" data-repeater-remove aria-label="Remove pill"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    </template>
                </div>

                <div style="display:flex;gap:10px;align-items:center;">
                    <button class="btn btn--primary" type="submit">
                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-check"/></svg>
                        Save pills
                    </button>
                    <a class="btn btn--ghost" href="{{ route('admin.features.pills') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    @include('admin.partials.icon-picker-modal')
@endsection

@php
    $currentIcon = isset($icon) ? (string) $icon : "";
@endphp

<div class="field" data-icon-picker>
    <label class="field__label" for="icon">Icon</label>
    <input type="hidden" name="icon" id="icon" data-icon-value value="{{ old('icon', $currentIcon) }}">

    <button type="button" class="icon-picker__preview" data-icon-preview aria-haspopup="dialog" aria-controls="iconPickerModal">
        <i class="icon-picker__preview-icon {{ $currentIcon }}"></i>
        <span class="icon-picker__preview-label">
            {{ $currentIcon ? trim(str_replace(['fa-solid', 'fa-regular', 'fa-brands'], '', $currentIcon)) : 'No icon selected' }}
        </span>
        <span class="icon-picker__preview-action">Choose icon</span>
    </button>
    <button type="button" class="btn btn--ghost btn--sm icon-picker__clear" data-icon-clear>Clear</button>
    <div class="field__hint">Pick an icon from the Font Awesome pack — the same icon family used on the public site.</div>
</div>

@include('admin.partials.icon-picker-modal')

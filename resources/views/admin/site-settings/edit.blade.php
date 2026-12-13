@extends('admin.layouts.app')

@section('title', 'Site Settings')
@section('page-title', 'Site Settings')
@section('page-desc', 'General, contact, SEO and branding settings for the site.')

@section('content')
    <form method="POST" action="{{ route('admin.site-settings.update') }}">
        @csrf

        <div class="settings-grid">
            <div class="card">
                <div class="card__head">
                    <div>
                        <div class="card__title">General</div>
                        <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">Basic identity used across the site and page titles.</div>
                    </div>
                </div>
                <div class="card__body">
                    <div class="field">
                        <label class="field__label" for="site_name">Site name</label>
                        <input class="input" id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" maxlength="120" required>
                        <div class="field__hint">Shown in the browser title, footer and social previews.</div>
                    </div>
                    <div class="field">
                        <label class="field__label" for="site_tagline">Tagline</label>
                        <input class="input" id="site_tagline" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline']) }}" maxlength="200">
                        <div class="field__hint">A short one-liner describing what the site is about.</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card__head">
                    <div>
                        <div class="card__title">Branding</div>
                        <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">Browser tab icon used across the site.</div>
                    </div>
                </div>
                <div class="card__body">
                    <div class="field">
                        <label class="field__label">Favicon</label>
                        <div class="hero-image-row">
                            <img class="hero-img-preview" src="{{ $settings['favicon'] }}" alt="Favicon" style="width:56px;height:56px;">
                            <div>
                                <input class="input" type="file" name="favicon" accept="image/png,image/x-icon,image/jpeg,image/webp" aria-label="Upload favicon">
                                <label class="checkbox" style="margin-top:10px;">
                                    <input type="checkbox" name="remove_favicon" value="1">
                                    <span>Restore the default favicon</span>
                                </label>
                                <div class="field__hint">PNG, ICO, JPG or WebP, up to 1 MB. Best sized at 32×32 or 48×48.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card__head">
                    <div>
                        <div class="card__title">SEO &amp; Meta</div>
                        <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">Tags used by search engines and social networks.</div>
                    </div>
                </div>
                <div class="card__body">
                    <div class="field">
                        <label class="field__label" for="meta_title">Meta title</label>
                        <input class="input" id="meta_title" name="meta_title" value="{{ old('meta_title', $settings['meta_title']) }}" maxlength="180">
                        <div class="field__hint">Ideal length is around 50–60 characters.</div>
                    </div>
                    <div class="field">
                        <label class="field__label" for="meta_description">Meta description</label>
                        <textarea class="textarea" id="meta_description" name="meta_description" rows="3" maxlength="500">{{ old('meta_description', $settings['meta_description']) }}</textarea>
                    </div>
                    <div class="field">
                        <label class="field__label" for="meta_keywords">Meta keywords</label>
                        <textarea class="textarea" id="meta_keywords" name="meta_keywords" rows="2" maxlength="500">{{ old('meta_keywords', $settings['meta_keywords']) }}</textarea>
                        <div class="field__hint">Comma-separated keywords.</div>
                    </div>
                    <div class="field">
                        <label class="field__label" for="meta_author">Meta author</label>
                        <input class="input" id="meta_author" name="meta_author" value="{{ old('meta_author', $settings['meta_author']) }}" maxlength="120">
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card__head">
                    <div>
                        <div class="card__title">Footer &amp; Analytics</div>
                        <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">Copyright text and optional tracking code.</div>
                    </div>
                </div>
                <div class="card__body">
                    <div class="field">
                        <label class="field__label" for="footer_copyright">Footer copyright</label>
                        <input class="input" id="footer_copyright" name="footer_copyright" value="{{ old('footer_copyright', $settings['footer_copyright']) }}" maxlength="200" placeholder="Nas Digital. All rights reserved.">
                        <div class="field__hint">The year is added automatically.</div>
                    </div>
                    <div class="field">
                        <label class="field__label" for="google_analytics_id">Google Analytics ID</label>
                        <input class="input" id="google_analytics_id" name="google_analytics_id" value="{{ old('google_analytics_id', $settings['google_analytics_id']) }}" maxlength="60" placeholder="G-XXXXXXXXXX">
                        <div class="field__hint">Leave empty to disable tracking.</div>
                    </div>
                    <div class="field">
                        <label class="field__label" for="contact_notify_email">Contact form notification email</label>
                        <input class="input" id="contact_notify_email" type="email" name="contact_notify_email" value="{{ old('contact_notify_email', $settings['contact_notify_email']) }}" maxlength="150" placeholder="{{ config('mail.from.address') }}">
                        <div class="field__hint">Every new contact submission sends an email alert + Telegram message to you. Leave empty to use the server default ({{ config('mail.from.address') }}).</div>
                    </div>
                </div>
            </div>

            <div class="card card--wide">
                <div class="card__head">
                    <div>
                        <div class="card__title">Admin Access</div>
                        <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">Change the administrator login email and password. Leave password blank to keep the current one.</div>
                    </div>
                </div>
                <div class="card__body">
                    <div class="field">
                        <label class="field__label" for="admin_email">Admin email</label>
                        <input class="input" id="admin_email" name="admin_email" type="email" value="{{ old('admin_email', $adminEmail) }}" maxlength="200">
                    </div>
                    <div class="field">
                        <label class="field__label" for="password">New password</label>
                        <input class="input" id="password" name="password" type="password" autocomplete="new-password" maxlength="72">
                        <div class="field__hint">At least 8 characters. Leave blank to keep the current password.</div>
                    </div>
                    <div class="field">
                        <label class="field__label" for="password_confirmation">Confirm new password</label>
                        <input class="input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" maxlength="72">
                    </div>
                    <div class="field">
                        <label class="field__label" for="current_password">Current password</label>
                        <input class="input" id="current_password" name="current_password" type="password" autocomplete="current-password" maxlength="72">
                        <div class="field__hint">Required only when changing the email or password.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="max-width:none;margin-top:20px;">
            <div class="card__body" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                <button class="btn btn--primary" type="submit">
                    <svg class="icon icon--sm" aria-hidden="true"><use href="#i-check"/></svg>
                    Save settings
                </button>
                <a class="btn btn--ghost" href="{{ route('admin.site-settings.edit') }}">Reset changes</a>
            </div>
        </div>
    </form>
@endsection
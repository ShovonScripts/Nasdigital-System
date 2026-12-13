@extends('admin.layouts.app')

@section('title', 'Coffee Support')
@section('crumb-page', 'Coffee Support')
@section('page-title', 'Coffee Support')
@section('page-desc', 'Show or hide the "Support my work" section on the details page.')

@section('content')
    <div class="card card--narrow">
        <div class="card__head">
            <div>
                <div class="card__title">Coffee Support</div>
                <div class="card__sub">The Buy-me-a-coffee box lets visitors support your work.</div>
            </div>
        </div>

        <div class="card__body">
            <form method="POST" action="{{ route('admin.site-content.coffee.update') }}">
                @csrf

                <div class="field">
                    <label class="switch-field">
                        <input type="checkbox" name="coffee_enabled" value="1" class="switch" @checked(old('coffee_enabled', session()->hasOldInput() ? false : $coffee_enabled))>
                        <span class="switch__track" aria-hidden="true"><span class="switch__thumb"></span></span>
                        <span class="switch__label">
                            <span class="switch__title">Show "Support my work" section</span>
                            <span class="switch__hint">When on, visitors see the Buy-me-a-coffee button under the main links on the details page.</span>
                        </span>
                    </label>
                </div>

                <div class="coffee-preview" aria-hidden="true">
                    <div class="coffee-preview__box">
                        <span class="coffee-preview__title">Support my work</span>
                        <span class="coffee-preview__text">If my content helps you, you can fuel the next idea.</span>
                        <span class="coffee-preview__btn"><i class="fa-solid fa-mug-hot"></i> Buy me a coffee</span>
                    </div>
                    <div class="field__hint">Live preview of the section on the details page.</div>
                </div>

                <div class="form-actions">
                    <button class="btn btn--primary" type="submit">
                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-check"/></svg>
                        Save preference
                    </button>
                    <a class="btn btn--ghost" href="{{ route('admin.site-content.coffee') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
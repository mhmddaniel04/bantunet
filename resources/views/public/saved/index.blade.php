@extends('layouts.public')

@section('title', __('Saved initiatives'))

@section('content')

    <section class="page-hero">
        <div class="container">
            <p class="eyebrow"><x-icon name="heart" size="14" tone="brand" /> {{ __('Saved') }}</p>
            <h1 class="page-title">{{ __('Your saved initiatives') }}</h1>
            <p class="lead">{{ __('Saved on this device only — no account needed. Clearing your browser data removes them.') }}</p>
        </div>
    </section>

    <section class="section-block section-block--tight">
        {{-- Filled by app.js (section 13) from localStorage --}}
        <div class="container saved" data-saved-page
             data-cards-url="{{ route('saved.cards') }}">

            <div class="saved__bar">
                <button type="button" class="btn btn--ghost btn--sm" data-saved-clear hidden
                        data-confirm="{{ __('Remove all saved initiatives from this device?') }}">
                    <x-icon name="x" size="16" /> {{ __('Clear all') }}
                </button>
            </div>

            <p class="saved__loading" data-saved-loading>
                <x-icon name="loader" class="icon--spin" /> {{ __('Loading your saved initiatives…') }}
            </p>

            <p class="alert alert--error" data-saved-error hidden>
                {{ __('Could not load your saved initiatives. Please refresh the page.') }}
            </p>

            <div data-saved-list aria-live="polite"></div>

            <div data-saved-empty hidden>
                <x-empty-state :title="__('Nothing saved yet')"
                               :action="route('events.index')" :action-label="__('Browse all initiatives')">
                    {{ __('Tap the heart on any initiative to keep it here for later.') }}
                </x-empty-state>
            </div>

            <noscript>
                <p class="alert alert--warning">{{ __('Saving needs JavaScript turned on in your browser.') }}</p>
            </noscript>
        </div>
    </section>

@endsection
@extends('layouts.public')

@section('title', __('Smart Match'))

@section('content')
@php
    $examples = [
        __('Student teacher') => __("I'm a university student studying education. I love teaching children to read and do maths, and I'm free on weekends."),
        __('Outdoor lover')   => __("I enjoy hiking and being in nature. I'm physically fit and happy to do outdoor work like planting trees or cleaning rivers."),
        __('Caring listener') => __("I'm patient and a good listener. I'd like to spend time with elderly people and make them feel less lonely."),
        __('Has a car')       => __("I have a car and a driving licence. I can help deliver food or supplies to people in need, especially during floods."),
    ];
@endphp

    <section class="page-hero">
        <div class="container">
            <span class="ai-badge"><x-icon name="sparkles" size="14" class="icon--twinkle" /> {{ __('Smart AI Match') }}</span>
            <h1 class="page-title">{{ __('Find initiatives that fit you') }}</h1>
            <p class="lead">
                {{ __('Tell us a little about yourself. Our AI reads your answers, compares them with every open initiative and ranks the best matches in a few seconds. No account needed.') }}
            </p>
        </div>
    </section>

    <section class="section-block section-block--tight">
        <div class="container match-layout">

            <form method="GET" action="{{ route('match.results') }}" class="card" data-ai-loading="#ai-loading">

                <section class="form-section">
                    <h2 class="form-section__title">1. {{ __('Tell us about yourself') }}</h2>
                    <p class="form-section__text">{{ __("Write freely: what you enjoy, what you're good at, who you'd like to help.") }}</p>

                    <div class="form">
                        <x-form.textarea name="about" :label="__('About you')" rows="5" maxlength="600" required
                                         :value="$values['about'] ?? null"
                                         :placeholder="__('e.g. I\'m a university student who enjoys teaching kids and I\'m free on weekends.')" />

                        <div>
                            <p class="field__hint">{{ __('Need ideas? Try an example:') }}</p>
                            <div class="examples">
                                @foreach ($examples as $label => $text)
                                    <button type="button" class="chip chip--button" data-fill="#about" data-text="{{ $text }}">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <h2 class="form-section__title">2. {{ __('Your skills') }} <span class="text-muted">({{ __('optional') }})</span></h2>
                    <p class="form-section__text">{{ __('Pick up to 6.') }}</p>

                    <div class="form">
                        <x-form.checkbox-group name="skills" :label="__('Skills')" :options="$skills"
                                               :selected="$values['skills'] ?? []" />
                    </div>
                </section>

                <section class="form-section">
                    <h2 class="form-section__title">3. {{ __('Preferences') }}</h2>

                    <div class="form">
                        <div class="form-row form-row--2">
                            <x-form.select name="availability" :label="__('When are you free?')" :options="$availability"
                                           :value="$values['availability'] ?? 'Any'" required />
                            <x-form.select name="category" :label="__('Cause you care about')" :options="$categories"
                                           :value="$values['category'] ?? null" :placeholder="__('Any cause')" />
                        </div>

                        <x-form.select name="state" :label="__('Where? (optional)')" :options="$states"
                                       :value="$values['state'] ?? null" :placeholder="__('Anywhere in Malaysia')" />
                    </div>
                </section>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary" data-loading-text="{{ __('Finding your matches…') }}"><x-icon name="sparkles" /> {{ __('Find my matches') }}</button>
                </div>
            </form>

            <aside class="card match-layout__aside">
                <h2 class="card__title">{{ __('How it works') }}</h2>
                <ol class="how-list">
                    <li><strong>1.</strong> <span>{!! __('Google Gemini turns your answers into a list of numbers that captures their :meaning.', ['meaning' => '<strong>'.e(__('meaning')).'</strong>']) !!}</span></li>
                    <li><strong>2.</strong> <span>{{ __('Every initiative was converted the same way when it was published.') }}</span></li>
                    <li><strong>3.</strong> <span>{!! __('We measure how close they are (:cosine) and add your skills, cause, schedule and location.', ['cosine' => '<strong>'.e(__('cosine similarity')).'</strong>']) !!}</span></li>
                    <li><strong>4.</strong> <span>{{ __('You get a ranked list with the reasons for each match.') }}</span></li>
                </ol>
                <p class="field__hint" style="margin-top: 20px;">
                    {{ __('Your answers are not linked to your name or email. They are only stored anonymously to improve the matching.') }}
                </p>
            </aside>
        </div>
    </section>

    {{-- Shown while Gemini is matching (A6: AI thinking skeleton) --}}
    <x-ai-loading />
@endsection
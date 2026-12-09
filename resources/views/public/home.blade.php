@extends('layouts.public')

@section('title', 'Volunteer where your skills matter')

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ filemtime(public_path('css/home.css')) }}">
@endpush

@php
    $heroStats = [
        [$stats['open_events'], 'initiatives open now', 'calendar'],
        [$stats['organizations'], 'non-profits on BantuNet', 'building-2'],
        [$stats['volunteers_placed'], 'volunteers placed', 'users'],
    ];

    $tryExamples = [
        'Teaching kids'  => "I'm a student who loves teaching children to read and do maths.",
        'Outdoor work'   => "I enjoy being outdoors and I'm happy to plant trees or clean beaches.",
        'Elderly care'   => "I'm patient and a good listener, and I'd like to keep elderly people company.",
        'Tech skills'    => "I'm good with computers and can teach basic digital skills or design posters.",
    ];
@endphp

    {{-- Hero --}}
    <section class="hero hero--home">
        {{-- 4. Faint heart watermark (the BantuNet logo) --}}
        <svg class="hero__watermark" viewBox="0 8 64 48" aria-hidden="true" focusable="false">
            <path d="M29 53 C 11 41, 2 31, 7 20 C 11 11, 24 10, 29 20 Z"/>
            <path d="M35 20 C 40 10, 53 11, 57 20 C 62 31, 53 41, 35 53 Z"/>
        </svg>

        <div class="container hero__grid">
            <div class="hero__copy">
                {{-- 3. Powered by Gemini badge --}}
                <span class="ai-badge ai-badge--soft">
                    <x-icon name="sparkles" size="14" class="icon--twinkle" /> Powered by Google Gemini AI
                </span>

                <h1 class="hero__title" data-split>Find where your skills <em>matter most.</em></h1>
                <p class="hero__lead">
                    BantuNet connects you with registered non-profits across Malaysia.
                    Tell our AI what you enjoy, and get matched with initiatives that fit you in seconds.
                </p>

                {{-- 2. Mini Smart Match form (sends to the same results page as /match) --}}
                <form method="GET" action="{{ route('match.results') }}" class="hero-match" data-ai-loading="#ai-loading">
                    <label for="hero-about" class="hero-match__label">
                        <x-icon name="sparkles" size="14" tone="brand" /> Smart AI Match · no account needed
                    </label>

                    <input id="hero-about" name="about" type="text" class="hero-match__input"
                           required minlength="15" maxlength="600" autocomplete="off"
                           placeholder="e.g. I enjoy teaching kids and I'm free on weekends">

                    <div class="hero-match__options">
                        <select name="availability" aria-label="When are you free?">
                            @foreach ($availability as $value => $label)
                                <option value="{{ $value }}" @selected($value === 'Any')>{{ $label }}</option>
                            @endforeach
                        </select>

                        <select name="state" aria-label="Where?">
                            <option value="">Anywhere in Malaysia</option>
                            @foreach ($states as $state)
                                <option value="{{ $state }}">{{ $state }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn--primary" data-loading-text="Matching…">
                            <x-icon name="sparkles" /> Match me
                        </button>
                    </div>

                    <div class="hero-match__try">
                        <span>Try:</span>
                        @foreach ($tryExamples as $label => $text)
                            <button type="button" class="chip chip--button" data-fill="#hero-about" data-text="{{ $text }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </form>

                <div class="hero__links">
                    <a href="{{ route('events.index') }}" class="link">Browse all initiatives <x-icon name="arrow-right" class="icon--nudge" /></a>
                    <a href="{{ route('register') }}" class="link link--muted">I represent an NPO <x-icon name="arrow-right" class="icon--nudge" /></a>
                </div>
            </div>

            {{-- 1. Photo collage + 5. floating stat cards --}}
            <div class="hero__visual">
                @if ($photos->isNotEmpty())
                    <div class="collage collage--{{ $photos->count() }}">
                        @foreach ($photos as $photo)
                            <a href="{{ route('events.show', $photo) }}" class="collage__photo"
                               style="--n: {{ $loop->index }}"
                               title="{{ $photo->title }}{{ $photo->image_credit ? ' · Photo: '.$photo->image_credit : '' }}">
                                <img src="{{ $photo->imageUrl() }}" alt="{{ $photo->title }}">
                                <span class="collage__tag">{{ $photo->category->name }}</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="collage collage--empty" aria-hidden="true">
                        <svg viewBox="0 8 64 48">
                            <path d="M29 53 C 11 41, 2 31, 7 20 C 11 11, 24 10, 29 20 Z"/>
                            <path d="M35 20 C 40 10, 53 11, 57 20 C 62 31, 53 41, 35 53 Z"/>
                        </svg>
                    </div>
                @endif

                <div class="float-stats">
                    @foreach ($heroStats as [$value, $label, $icon])
                        <div class="float-stat" style="--n: {{ $loop->index }}">
                            <x-icon-chip :name="$icon" size="sm" />
                            <div>
                                <p class="float-stat__value" data-count="{{ $value }}">{{ number_format($value) }}</p>
                                <p class="float-stat__label">{{ $label }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Partner NPO strip (A7 marquee: scrolls slowly, pauses on hover) --}}
    @if ($partners->isNotEmpty())
        <section class="partners" aria-labelledby="partners-title">
            <div class="container">
                <p id="partners-title" class="partners__title">Trusted by registered non-profits across Malaysia</p>
            </div>

            <div class="marquee partners__marquee">
                <div class="marquee__track">
                    {{-- The list is printed twice so the loop is seamless; screen readers only read the first copy --}}
                    @foreach ([false, true] as $isCopy)
                        @foreach ($partners as $partner)
                            <div class="partner" @if ($isCopy) aria-hidden="true" @endif>
                                <x-org-avatar :organization="$partner" size="sm" dark />
                                <div>
                                    <p class="partner__name">{{ $partner->org_name }}</p>
                                    <p class="partner__meta">
                                        @if ($partner->is_verified)
                                            <x-icon name="badge-check" size="13" /> ROS verified ·
                                        @endif
                                        {{ $partner->initiatives_count }} {{ Str::plural('initiative', $partner->initiatives_count) }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Featured initiatives --}}
    <section class="section-block">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Happening soon</p>
                    <h2 class="section-title">Featured initiatives</h2>
                </div>
                <a href="{{ route('events.index') }}" class="link">See all initiatives <x-icon name="arrow-right" class="icon--nudge" /></a>
            </div>

            @if ($featured->isEmpty())
                <x-empty-state title="No initiatives yet">
                    New volunteer opportunities will appear here as soon as organisations publish them.
                </x-empty-state>
            @else
                <div class="event-grid">
                    @foreach ($featured as $event)
                        <x-event-card :event="$event" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- How it works --}}
    <section class="section-block section-block--dark">
        <div class="container">
            <p class="eyebrow">How it works</p>
            <h2 class="section-title">From good intentions to real impact</h2>

            <div class="steps">
                @foreach ([
                    ['Tell us about you', 'Share your skills, causes you care about and when you are free.', 'user'],
                    ['Get matched', 'Our AI compares your profile with every open initiative and ranks the best fits.', 'sparkles'],
                    ['Apply & track', 'Apply in minutes — no account needed — and follow your status with a tracking code.', 'circle-check'],
                ] as [$title, $text, $icon])
                    <div class="step">
                        <div class="step__top">
                            <x-icon-chip :name="$icon" />
                            <p class="step__number">0{{ $loop->iteration }}</p>
                        </div>
                        <h3 class="step__title">{{ $title }}</h3>
                        <p class="step__text">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="section-block">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Causes</p>
                    <h2 class="section-title">Browse by category</h2>
                </div>
            </div>

            <div class="category-grid">
                @foreach ($categories as $category)
                    <a href="{{ route('events.index', ['category' => $category->slug]) }}" class="category-tile">
                        <span class="category-tile__name">{{ $category->name }} <x-icon name="arrow-right" size="16" tone="brand" class="icon--nudge" /></span>
                        <span @class(['category-tile__count', 'has-events' => $category->open_events_count > 0])>
                            {{ $category->open_events_count }} open {{ Str::plural('initiative', $category->open_events_count) }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- NPO call to action --}}
    <section class="section-block" style="padding-top: 0;">
        <div class="container">
            <div class="cta-band">
                <div>
                    <h2 class="cta-band__title">Running a non-profit?</h2>
                    <p class="cta-band__text">
                        Publish initiatives, receive matched volunteers and export reports for your funders —
                        free for registered Malaysian NPOs.
                    </p>
                </div>
                <a href="{{ route('register') }}" class="btn">Register your NPO <x-icon name="arrow-right" class="icon--nudge" /></a>
            </div>
        </div>
    </section>

    {{-- Shown while the hero Smart Match form is sending --}}
    <x-ai-loading />

@endsection
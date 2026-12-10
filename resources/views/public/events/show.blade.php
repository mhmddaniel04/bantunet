@extends('layouts.public')

@section('title', $event->title)

@section('content')
@php
    use App\Models\Event;

    // Why volunteers can't apply (null = applications are open)
    $closedMessage = match (true) {
        $event->status === Event::STATUS_CANCELLED => __('This initiative has been cancelled.'),
        $event->status === Event::STATUS_COMPLETED,
        $event->event_date->lt(today())            => __('This initiative has already taken place.'),
        $event->isFull()                           => __('All volunteer slots have been filled.'),
        ! $event->isOpen()                         => __('Applications closed on :date.', ['date' => $event->closingDate()->translatedFormat('j F Y')]),
        default                                    => null,
    };

    $organization = $event->organization;
    $mapUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($event->location.', '.$event->state);
@endphp

    @if ($event->hasCoordinates())
        <x-leaflet />
    @endif

    <section class="section-block section-block--tight">
        <div class="container">
            <nav class="breadcrumb" aria-label="{{ __('Breadcrumb') }}">
                <a href="{{ route('events.index') }}"><x-icon name="arrow-left" /> {{ __('All initiatives') }}</a>
            </nav>

            <div class="event-detail">

                {{-- Main content --}}
                <article>
                    <div class="event-detail__media">
                        @if ($event->imageUrl())
                            <img src="{{ $event->imageUrl() }}" alt="{{ $event->title }}">
                        @else
                            <div class="event-placeholder">{{ __($event->category->name) }}</div>
                        @endif
                    </div>

                    @if ($event->imageUrl() && $event->image_credit)
                        <p class="photo-credit">
                            {{ __('Photo:') }}
                            @if ($event->image_source_url)
                                <a href="{{ $event->image_source_url }}" target="_blank" rel="noopener nofollow">{{ $event->image_credit }}</a>
                            @else
                                {{ $event->image_credit }}
                            @endif
                        </p>
                    @endif

                    <div class="chips event-detail__tags">
                        <a href="{{ route('events.index', ['category' => $event->category->slug]) }}" class="chip">
                            {{ __($event->category->name) }}
                        </a>
                        @if ($event->is_featured)
                            <span class="chip"><x-icon name="star" size="13" tone="brand" /> {{ __('Featured') }}</span>
                        @endif
                    </div>

                    <h1 class="event-detail__title">{{ $event->title }}</h1>

                    <p class="event-detail__org">
                        <x-org-avatar :organization="$organization" size="sm" dark />
                        {!! __('by :org', ['org' => '<strong>'.e($organization->org_name).'</strong>']) !!}
                        @if ($organization->is_verified)
                            <span class="badge badge--approved"><x-icon name="badge-check" size="13" /> {{ __('ROS verified') }}</span>
                        @endif
                    </p>

                    <section class="content-block">
                        <h2 class="content-block__title">{{ __('About this initiative') }}</h2>
                        <div class="prose">{!! nl2br(e($event->description)) !!}</div>
                    </section>

                    @if ($event->requirements)
                        <section class="content-block">
                            <h2 class="content-block__title">{{ __('Before you join') }}</h2>
                            <div class="prose">{!! nl2br(e($event->requirements)) !!}</div>
                        </section>
                    @endif

                    @if ($event->skills->isNotEmpty())
                        <section class="content-block">
                            <h2 class="content-block__title">{{ __('Skills that help') }}</h2>
                            <div class="chips">
                                @foreach ($event->skills as $skill)
                                    <a href="{{ route('events.index', ['skill' => $skill->slug]) }}" class="chip">{{ __($skill->name) }}</a>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </article>

                {{-- Side panel --}}
                <aside class="event-detail__aside">
                    <div class="card">
                        <dl class="detail-list">
                            <div>
                                <dt>{{ __('Date') }}</dt>
                                <dd>{{ $event->event_date->translatedFormat('l, j F Y') }}</dd>
                            </div>
                            <div>
                                <dt>{{ __('Time') }}</dt>
                                <dd>{{ $event->timeRange() }}</dd>
                            </div>
                            <div>
                                <dt>{{ __('Location') }}</dt>
                                <dd>
                                    {{ $event->location }}, {{ $event->state }}<br>
                                    <a href="{{ $mapUrl }}" class="link" target="_blank" rel="noopener">{{ __('Open in Google Maps') }} <x-icon name="arrow-up-right" class="icon--nudge" /></a>

                                    @if ($event->hasCoordinates())
                                        <div class="mini-map" data-location-map
                                             data-lat="{{ $event->latitude }}" data-lng="{{ $event->longitude }}"
                                             data-title="{{ $event->location }}"
                                             data-failed="{{ __('The map could not load.') }}"
                                             role="img" aria-label="{{ __('Map of :place', ['place' => $event->location.', '.$event->state]) }}"></div>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt>{{ __('Apply by') }}</dt>
                                <dd>{{ $event->closingDate()->translatedFormat('j F Y') }}</dd>
                            </div>
                            <div>
                                <dt>{{ __('Volunteers') }}</dt>
                                <dd><x-spots-meter :event="$event" /></dd>
                            </div>
                        </dl>

                        <div class="detail-card__action">
                            @if ($closedMessage)
                                <p class="status-banner">{{ $closedMessage }}</p>
                            @else
                                <a href="{{ route('events.apply', $event) }}" class="btn btn--primary btn--block">{{ __('Apply now') }}</a>

                                {{-- Bookmark in this browser (app.js section 13) --}}
                                <button type="button" class="btn btn--secondary btn--block save-toggle"
                                        data-save="{{ $event->event_id }}" aria-pressed="false">
                                    <x-icon name="heart" />
                                    <span class="save-toggle__off">{{ __('Save for later') }}</span>
                                    <span class="save-toggle__on">{{ __('Saved') }}</span>
                                </button>

                                <p class="detail-card__note">{{ __('No account needed · takes about 3 minutes') }}</p>
                            @endif
                        </div>

                        {{-- Save the date + tell a friend (hidden when cancelled or past) --}}
                        <x-share-actions :event="$event" class="detail-card__share" />
                    </div>

                    <div class="card org-card">
                        <div class="org-card__row">
                            <x-org-avatar :organization="$organization" dark />
                            <div>
                                <p class="org-card__name">{{ $organization->org_name }}</p>
                                <p class="text-muted">{{ $organization->state }}</p>
                            </div>
                        </div>

                        @if ($organization->description)
                            <p class="org-card__text">{{ Str::limit($organization->description, 180) }}</p>
                        @endif

                        @if ($organization->website)
                            <a href="{{ $organization->website }}" class="link" target="_blank" rel="noopener nofollow">{{ __('Visit website') }} <x-icon name="arrow-up-right" class="icon--nudge" /></a>
                        @endif
                    </div>
                </aside>
            </div>

            {{-- AI: similar initiatives (cosine similarity between initiative vectors) --}}
            @if ($similarEvents->isNotEmpty())
                <div class="section-head" style="margin-top: 64px;">
                    <div>
                        <p class="eyebrow"><x-icon name="sparkles" size="14" class="icon--twinkle" /> {{ __('Recommended by AI') }}</p>
                        <h2 class="section-title">{{ __('You may also like') }}</h2>
                    </div>
                    <a href="{{ route('match.index') }}" class="link">{{ __('Get personal matches') }} <x-icon name="arrow-right" class="icon--nudge" /></a>
                </div>

                <div class="event-grid">
                    @foreach ($similarEvents as $similar)
                        <x-event-card :event="$similar" :similarity="$similar->similarity" />
                    @endforeach
                </div>
            @endif

            {{-- More from the same NPO --}}
            @if ($moreEvents->isNotEmpty())
                <div class="section-head" style="margin-top: 64px;">
                    <div>
                        <p class="eyebrow">{{ __('Same organisation') }}</p>
                        <h2 class="section-title">{{ __('More from :org', ['org' => $organization->org_name]) }}</h2>
                    </div>
                </div>

                <div class="event-grid">
                    @foreach ($moreEvents as $more)
                        <x-event-card :event="$more" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
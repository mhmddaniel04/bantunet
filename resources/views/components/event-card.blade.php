{{--
    Usage: <x-event-card :event="$event" />
    Optional: :similarity="0.87" shows "87% similar" with a sparkles icon (used by "You may also like").
    The heart (A8) saves the initiative in this browser — see app.js section 13.
--}}
@props(['event', 'similarity' => null])

@php
    $url = route('events.show', $event);
    $extraSkills = $event->skills->count() - 3;
@endphp

<article {{ $attributes->class('event-card') }}>
    <a href="{{ $url }}" class="event-card__media" tabindex="-1" aria-hidden="true">
        @if ($event->imageUrl())
            <img src="{{ $event->imageUrl() }}" alt="" loading="lazy">
        @else
            <div class="event-placeholder">{{ __($event->category->name) }}</div>
        @endif

        <span class="event-card__tag">{{ __($event->category->name) }}</span>

        @if ($event->is_featured)
            <span class="event-card__tag event-card__tag--featured"><x-icon name="star" size="13" /> {{ __('Featured') }}</span>
        @endif
    </a>

    {{-- Outside the photo link, because a button cannot sit inside a link --}}
    <button type="button" class="save-btn event-card__save" data-save="{{ $event->event_id }}" aria-pressed="false"
            aria-label="{{ __('Save :title', ['title' => $event->title]) }}">
        <x-icon name="heart" />
    </button>

    <div class="event-card__body">
        <p class="event-card__meta">
            <span><x-icon name="calendar" size="15" tone="brand" /> {{ $event->event_date->translatedFormat('D, j M Y') }}</span>
            <span><x-icon name="map-pin" size="15" tone="brand" /> {{ $event->state }}</span>
        </p>
        <h3 class="event-card__title"><a href="{{ $url }}">{{ $event->title }}</a></h3>
        <p class="event-card__org"><x-icon name="building-2" size="14" /> {{ $event->organization->org_name }}</p>

        @if ($similarity !== null)
            <p class="event-card__similar"><x-icon name="sparkles" size="15" class="icon--twinkle" /> {{ __(':percent% similar', ['percent' => round((float) $similarity * 100)]) }}</p>
        @endif

        <p class="event-card__excerpt">{{ $event->description }}</p>

        @if ($event->skills->isNotEmpty())
            <div class="chips">
                @foreach ($event->skills->take(3) as $skill)
                    <span class="chip">{{ __($skill->name) }}</span>
                @endforeach
                @if ($extraSkills > 0)
                    <span class="chip">+{{ $extraSkills }}</span>
                @endif
            </div>
        @endif

        <x-spots-meter :event="$event" class="event-card__spots" />
    </div>

    <div class="event-card__footer">
        <a href="{{ $url }}" class="btn btn--primary btn--sm">{{ __('View details') }} <x-icon name="arrow-right" class="icon--nudge" /></a>
    </div>
</article>
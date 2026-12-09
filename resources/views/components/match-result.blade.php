{{-- One ranked recommendation. Usage: <x-match-result :result="$result" :rank="1" /> --}}
@props(['result', 'rank'])

@php
    $event = $result->event;
    $percent = $result->percent();
    $detailUrl = route('events.show', $event);
    $applyUrl = route('events.apply', ['event' => $event, 'via' => 'smart_match', 'score' => $percent]);
@endphp

<article class="match-card">
    <a href="{{ $detailUrl }}" class="match-card__media" tabindex="-1" aria-hidden="true">
        @if ($event->imageUrl())
            <img src="{{ $event->imageUrl() }}" alt="" loading="lazy">
        @else
            <div class="event-placeholder">{{ $event->category->name }}</div>
        @endif
        <span class="match-card__rank">#{{ $rank }}</span>
    </a>

    <div>
        <p class="event-card__meta">
            <span><x-icon name="calendar" size="15" tone="brand" /> {{ $event->event_date->format('D, j M Y') }}</span>
            <span><x-icon name="map-pin" size="15" tone="brand" /> {{ $event->state }}</span>
            <span>{{ $event->category->name }}</span>
        </p>
        <h3 class="match-card__title"><a href="{{ $detailUrl }}">{{ $event->title }}</a></h3>
        <p class="event-card__org">by {{ $event->organization->org_name }} · <x-slots :event="$event" /></p>

        @if ($result->reasons)
            <ul class="reasons">
                @foreach ($result->reasons as $reason)
                    <li>{{ $reason }}</li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="match-card__score">
        {{-- Score ring: fills up when it scrolls into view (motion.js) --}}
        <div class="score-ring" style="--value: {{ $percent }}" data-ring="{{ $percent }}"
             role="img" aria-label="{{ $percent }} percent match">
            <svg viewBox="0 0 120 120" aria-hidden="true">
                <circle class="score-ring__track" cx="60" cy="60" r="52" />
                <circle class="score-ring__fill" cx="60" cy="60" r="52" pathLength="100" />
            </svg>
            <p class="score-ring__value"><span data-count="{{ $percent }}">{{ $percent }}</span>%</p>
        </div>
        <p class="match-score__label">match</p>
        <a href="{{ $applyUrl }}" class="btn btn--primary btn--sm btn--block">Apply <x-icon name="arrow-right" class="icon--nudge" /></a>
        <a href="{{ $detailUrl }}" class="btn btn--ghost btn--sm btn--block">Details</a>
    </div>
</article>
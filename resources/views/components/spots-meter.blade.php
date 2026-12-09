{{--
    Spots left bar + application deadline countdown.
    "3 of 20 spots left"  [■■■■■■■■■□]   "Closes in 2 days"
    In the last 48 hours the deadline counts down live (app.js, section 10).

    Usage: <x-spots-meter :event="$event" />
--}}
@props(['event'])

@php
    $capacity = $event->capacity;
    $left = $event->slotsLeft();
    $taken = $capacity !== null
        ? $capacity - $left
        : ($event->approved_submissions_count ?? $event->approvedSubmissions()->count());
    $fill = $capacity ? (int) min(100, round($taken / $capacity * 100)) : null;

    [$spotsText, $spotsState] = match (true) {
        $capacity === null => ["{$taken} joined · no limit", null],
        $left === 0        => ['Fully booked', 'full'],
        $left <= 5         => ["Only {$left} of {$capacity} ".Str::plural('spot', $capacity).' left', 'low'],
        default            => ["{$left} of {$capacity} spots left", null],
    };

    // Whole days until the last day to apply (negative = already closed)
    $closingDay = $event->closingDate()->copy()->startOfDay();
    $days = (int) today()->diffInDays($closingDay, false);
    $closesAt = $event->closingDate()->copy()->endOfDay();

    [$deadlineText, $urgent] = match (true) {
        $days < 0   => ['Applications closed', false],
        $days === 0 => ['Closes today', true],
        $days === 1 => ['Closes tomorrow', true],
        $days <= 7  => ["Closes in {$days} days", $days <= 3],
        default     => ['Apply by '.$closingDay->format('j M'), false],
    };

    $liveCountdown = $days >= 0 && $days <= 1 && $left !== 0;
@endphp

<div {{ $attributes->class('spots') }}>
    <div class="spots__row">
        <span @class(['spots__text', 'slots--low' => $spotsState === 'low', 'spots__text--full' => $spotsState === 'full'])>
            @unless ($spotsState === 'low')
                <x-icon name="users" size="14" />
            @endunless
            {{ $spotsText }}
        </span>

        @if ($left !== 0)
            <span @class(['spots__deadline', 'is-urgent' => $urgent])
                  @if ($liveCountdown) data-countdown="{{ $closesAt->toIso8601String() }}" @endif>
                <x-icon name="clock" size="14" />
                <span data-countdown-text>{{ $deadlineText }}</span>
            </span>
        @endif
    </div>

    @if ($fill !== null)
        <div class="spots__bar" role="progressbar" aria-label="{{ $taken }} of {{ $capacity }} spots filled"
             aria-valuemin="0" aria-valuemax="{{ $capacity }}" aria-valuenow="{{ $taken }}">
            <span @class(['is-low' => $spotsState === 'low', 'is-full' => $spotsState === 'full']) style="width: {{ $fill }}%"></span>
        </div>
    @endif
</div>
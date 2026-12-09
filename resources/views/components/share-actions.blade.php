{{--
    "Save the date" (Google Calendar, Apple / Outlook .ics) and "Tell a friend" (WhatsApp, copy link, phone share sheet).
    Hidden for cancelled or past initiatives.

    Usage:
        <x-share-actions :event="$event" />
        <x-share-actions :event="$event" :share="false" note="Your tracking code: BN-1234" />
--}}
@props([
    'event',
    'note' => null,       // extra line at the top of the Google Calendar description
    'calendar' => true,   // show "Save the date"
    'share' => true,      // show "Tell a friend"
])

@php
    use App\Models\Event;
    use App\Services\EventShareService;

    $links = app(EventShareService::class);
    $url = route('events.show', $event);
    $active = $event->status !== Event::STATUS_CANCELLED && ! $event->event_date->lt(today());
@endphp

@if ($active)
    <div {{ $attributes->class('share') }}>
        @if ($calendar)
            <div class="share__group">
                <p class="share__label">{{ __('Save the date') }}</p>
                <div class="share__buttons">
                    <a href="{{ $links->googleCalendarUrl($event, $note) }}" class="share-btn" target="_blank" rel="noopener">
                        <span class="share-btn__icon"><x-icon name="calendar-plus" size="16" /></span>
                        Google Calendar
                    </a>
                    <a href="{{ route('events.calendar', $event) }}" class="share-btn" download>
                        <span class="share-btn__icon"><x-icon name="download" size="16" /></span>
                        {{ __('Apple / Outlook') }}
                    </a>
                </div>
            </div>
        @endif

        @if ($share)
            <div class="share__group">
                <p class="share__label">{{ __('Tell a friend') }}</p>
                <div class="share__buttons">
                    <a href="{{ $links->whatsappUrl($event) }}" class="share-btn share-btn--whatsapp" target="_blank" rel="noopener">
                        <span class="share-btn__icon"><x-icon name="message-circle" size="16" /></span>
                        WhatsApp
                    </a>
                    <button type="button" class="share-btn" data-copy="{{ $url }}"
                            data-copied="{{ __('Link copied!') }}" data-copy-prompt="{{ __('Copy this link:') }}">
                        <span class="share-btn__icon"><x-icon name="link" size="16" /></span>
                        <span data-copy-label>{{ __('Copy link') }}</span>
                    </button>
                    {{-- Phone share sheet: app.js shows it only where the browser supports it (needs HTTPS) --}}
                    <button type="button" class="share-btn" hidden data-share
                            data-share-title="{{ $event->title }}"
                            data-share-text="{{ $links->shareText($event, withLink: false) }}"
                            data-share-url="{{ $url }}">
                        <span class="share-btn__icon"><x-icon name="share-2" size="16" /></span>
                        {{ __('More') }}
                    </button>
                </div>
            </div>
        @endif
    </div>
@endif
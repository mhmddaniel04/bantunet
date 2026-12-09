<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Links that help volunteers save and spread an initiative:
 *  - Add to Google Calendar
 *  - .ics file for Apple Calendar / Outlook (with a reminder 1 day before)
 *  - Share on WhatsApp
 *
 * Event dates and times are saved as Malaysian local time, so every
 * calculation here uses Asia/Kuala_Lumpur whatever APP_TIMEZONE says.
 */
class EventShareService
{
    public const TIMEZONE = 'Asia/Kuala_Lumpur';

    /** Used as the length when an initiative has no end time. */
    private const DEFAULT_HOURS = 3;

    /** @return array{0: Carbon, 1: Carbon} Start and end, in Malaysian time */
    public function period(Event $event): array
    {
        $date = $event->event_date->format('Y-m-d');

        $start = Carbon::parse($date.' '.($event->start_time ?: '09:00'), self::TIMEZONE);
        $end = $event->end_time
            ? Carbon::parse($date.' '.$event->end_time, self::TIMEZONE)
            : $start->copy()->addHours(self::DEFAULT_HOURS);

        // Ends after midnight (e.g. a night patrol 10 PM – 2 AM)
        if ($end->lte($start)) {
            $end->addDay();
        }

        return [$start, $end];
    }

    /** Opens Google Calendar with the event filled in. $note goes on top of the description. */
    public function googleCalendarUrl(Event $event, ?string $note = null): string
    {
        [$start, $end] = $this->period($event);

        return 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action'   => 'TEMPLATE',
            'text'     => $event->title,
            'dates'    => $start->format('Ymd\THis').'/'.$end->format('Ymd\THis'),
            'ctz'      => self::TIMEZONE,
            'details'  => $this->details($event, $note),
            'location' => $this->location($event),
        ], '', '&', PHP_QUERY_RFC3986);
    }

    /** Opens WhatsApp (app on phones, WhatsApp Web on computers) with a ready message. */
    public function whatsappUrl(Event $event): string
    {
        return 'https://wa.me/?text='.rawurlencode($this->shareText($event));
    }

    /** The message friends receive (in the language the volunteer is using). */
    public function shareText(Event $event, bool $withLink = true): string
    {
        $lines = [
            __('Join me as a volunteer! :title', ['title' => $event->title]),
            $event->event_date->translatedFormat('D, j M Y').', '.$event->timeRange(),
            $this->location($event),
        ];

        if ($withLink) {
            $lines[] = __('Apply on BantuNet: :url', ['url' => route('events.show', $event)]);
        }

        return implode("\n", $lines);
    }

    /** iCalendar file (RFC 5545) for Apple Calendar, Outlook and others. */
    public function ics(Event $event): string
    {
        [$start, $end] = $this->period($event);
        $utc = fn (Carbon $time) => $time->copy()->utc()->format('Ymd\THis\Z');
        $host = parse_url(config('app.url'), PHP_URL_HOST) ?: 'bantunet';

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//BantuNet//Volunteer Initiatives//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:event-'.$event->event_id.'@'.$host,
            'DTSTAMP:'.$utc(now()),
            'DTSTART:'.$utc($start),
            'DTEND:'.$utc($end),
            'SUMMARY:'.$this->escape($event->title),
            'DESCRIPTION:'.$this->escape($this->details($event)),
            'LOCATION:'.$this->escape($this->location($event)),
            'URL:'.route('events.show', $event),
            'BEGIN:VALARM',
            'TRIGGER:-P1D',
            'ACTION:DISPLAY',
            'DESCRIPTION:'.$this->escape(__('Tomorrow: :title', ['title' => $event->title])),
            'END:VALARM',
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return implode("\r\n", array_map(fn (string $line) => $this->fold($line), $lines))."\r\n";
    }

    public function icsFilename(Event $event): string
    {
        return (Str::slug($event->title) ?: 'initiative').'.ics';
    }

    /* ------------------------------------------------------------------ */

    private function details(Event $event, ?string $note = null): string
    {
        return implode("\n\n", array_filter([
            $note,
            Str::limit($event->description, 300),
            __('Organised by :org', ['org' => $event->organization->org_name]),
            __('Details: :url', ['url' => route('events.show', $event)]),
        ]));
    }

    private function location(Event $event): string
    {
        return "{$event->location}, {$event->state}, Malaysia";
    }

    /** Escape text for an .ics file: backslash, ; , and new lines. */
    private function escape(string $text): string
    {
        return str_replace(
            ['\\', ';', ',', "\r\n", "\n"],
            ['\\\\', '\;', '\,', '\n', '\n'],
            $text
        );
    }

    /** .ics lines must be at most 75 bytes; longer ones continue on a new line starting with a space. */
    private function fold(string $line): string
    {
        $parts = [];

        while (strlen($line) > 75) {
            $chunk = mb_strcut($line, 0, 75, 'UTF-8');
            $parts[] = $chunk;
            $line = ' '.substr($line, strlen($chunk));
        }

        $parts[] = $line;

        return implode("\r\n", $parts);
    }
}